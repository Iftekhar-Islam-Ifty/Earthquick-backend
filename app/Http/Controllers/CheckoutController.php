<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/* =========================================================================
 * CHECKOUT CONTROLLER
 * Orchestrates checkout form initialization, delivery fee calculation,
 * customer input validation, and atomic database transaction order placement.
 * ========================================================================= */

class CheckoutController extends Controller
{
    private const DELIVERY_FEE_INSIDE_CTG = 80.00;

    private const DELIVERY_FEE_OUTSIDE_CTG = 150.00;

    /* =========================================================================
     * CHECKOUT FORM DISPLAY
     * Prepares line items, subtotal, and delivery tiers for customer view.
     * ========================================================================= */

    /**
     * Display the checkout form with line items and delivery charges.
     */
    public function index(): View
    {
        $cart = session()->get('cart', []);
        if ($cart && ! session()->has('checkout_nonce')) {
            session()->put('checkout_nonce', Str::random(32));
        }
        $subtotal = 0;
        $count = 0;

        foreach ($cart as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
            $count += (int) $item['quantity'];
        }

        // Validate and compute coupon discount if active in session
        $coupon = null;
        $discount = 0.00;
        if (session()->has('coupon')) {
            $sessionCoupon = session('coupon');
            $couponModel = Coupon::find($sessionCoupon['id'] ?? null);
            if ($couponModel && $couponModel->isValid($subtotal)['valid']) {
                $discount = $couponModel->calculateDiscount($subtotal);
                $coupon = [
                    'id' => $couponModel->id,
                    'code' => $couponModel->code,
                    'name' => $couponModel->name,
                    'type' => $couponModel->type,
                    'value' => $couponModel->value,
                    'discount' => $discount,
                ];
                session()->put('coupon', $coupon);
            } else {
                session()->forget('coupon');
            }
        }

        // Chattogram delivery rates: BDT 80 inside city, BDT 150 outside city
        $deliveryFeeInside = self::DELIVERY_FEE_INSIDE_CTG;
        $deliveryFeeOutside = self::DELIVERY_FEE_OUTSIDE_CTG;
        $freeShippingThreshold = CartController::FREE_SHIPPING_THRESHOLD;

        return view('checkout', compact(
            'cart',
            'subtotal',
            'count',
            'deliveryFeeInside',
            'deliveryFeeOutside',
            'freeShippingThreshold',
            'coupon',
            'discount'
        ));
    }

    /* =========================================================================
     * ORDER SUBMISSION & PROCESSING
     * Validates input, calculates final totals, and persists order transaction.
     * ========================================================================= */

    /**
     * Store a newly created customer order in MySQL via database transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => ['required', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'customer_email' => 'nullable|email|max:255',
            'delivery_zone' => 'required|in:inside_ctg,outside_ctg',
            'district' => 'required|string|max:100',
            'area' => 'required|string|max:100',
            'address' => 'required|string|max:1000',
            'order_notes' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|string|in:cod,bkash',
            'checkout_nonce' => 'nullable|string|size:32',
        ], [
            'customer_name.required' => 'Customer name is required.',
            'customer_phone.required' => 'Mobile phone number is required.',
            'customer_phone.regex' => 'Please provide a valid 11-digit Bangladeshi mobile number (e.g., 017XXXXXXXX or 018XXXXXXXX).',
            'delivery_zone.required' => 'Please select a delivery zone (Inside Chattogram or Outside Chattogram).',
            'district.required' => 'District is required.',
            'area.required' => 'Thana or area is required.',
            'address.required' => 'Full street address is required.',
        ]);

        $cart = session()->get('cart', []);
        $requestFingerprint = $this->checkoutRequestFingerprint($request);

        // Guard against empty checkout submissions
        if (empty($cart)) {
            $lastCheckout = session('last_checkout');
            if (is_array($lastCheckout)
                && ($lastCheckout['request_fingerprint'] ?? null) === $requestFingerprint
                && now()->timestamp - (int) ($lastCheckout['completed_at'] ?? 0) <= 1800
                && ($order = $this->matchingCompletedOrder((string) ($lastCheckout['order_number'] ?? ''), $request))) {
                return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
            }

            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty. Please add items before checking out.');
        }

        $paymentMethod = $request->input('payment_method', 'cod');
        $submittedNonce = $request->input('checkout_nonce');
        if ($submittedNonce !== null && ! hash_equals((string) session('checkout_nonce', ''), $submittedNonce)) {
            throw ValidationException::withMessages([
                'checkout' => 'Your checkout session has changed. Please reload checkout and try again.',
            ]);
        }

        // A bKash selection must never create an order or reserve stock until
        // the gateway initiation and verified callback flow is implemented.
        if ($paymentMethod === 'bkash') {
            throw ValidationException::withMessages([
                'payment_method' => 'bKash online checkout is not available yet. Please choose Cash on Delivery.',
            ]);
        }

        // The order number doubles as a persisted idempotency key. Identical
        // submissions from this session produce the same value until placement.
        $orderNumber = $this->checkoutOrderNumber($cart, $requestFingerprint, $submittedNonce);
        if ($existingOrder = $this->matchingCompletedOrder($orderNumber, $request)) {
            $this->rememberCompletedCheckout($existingOrder, $requestFingerprint);

            return redirect()->route('checkout.success', ['order_number' => $existingOrder->order_number]);
        }

        // Execute atomic order persistence transaction
        try {
            $order = DB::transaction(function () use ($request, $orderNumber, $paymentMethod, $cart) {
                $items = [];
                $subtotal = 0.00;

                // Reserve the unique order number before stock/coupon work. A
                // concurrent retry must wait here, then reuse the committed order.
                $newOrder = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => auth()->id(),
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'customer_email' => $request->customer_email,
                    'delivery_zone' => $request->delivery_zone,
                    'district' => $request->district,
                    'area' => $request->area,
                    'address' => $request->address,
                    'order_notes' => $request->order_notes,
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'due_on_delivery',
                    'subtotal' => 0,
                    'delivery_fee' => 0,
                    'total' => 0,
                    'status' => 'pending',
                ]);
                $productIds = collect($cart)->map(fn ($item) => (int) ($item['product_id'] ?? $item['id'] ?? 0))
                    ->filter()->unique()->sort()->values()->all();
                $variantIds = collect($cart)->map(fn ($item) => (int) ($item['variant_id'] ?? 0))
                    ->filter()->unique()->sort()->values()->all();

                // Lock each inventory row once and in a stable order before checking any cart line.
                $products = Product::with(['vendor', 'brand.warrantyProvider'])
                    ->whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $variants = ProductVariant::query()->whereIn('id', $variantIds)
                    ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $activeVariantProducts = [];
                $stockPools = [];

                foreach ($cart as $item) {
                    $productId = $item['product_id'] ?? $item['id'] ?? null;
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $product = $products->get((int) $productId);
                    $variantId = $item['variant_id'] ?? null;
                    $variant = $variantId ? $variants->get((int) $variantId) : null;
                    $hasActiveVariants = $product
                        ? ($activeVariantProducts[$product->id] ??= $product->activeVariants()->exists())
                        : false;

                    if (! $product || $quantity < 1 || ! $product->isPubliclyAvailable()
                        || ! $product->in_stock
                        || ($variantId && (! $variant || $variant->product_id !== $product->id || ! $variant->is_active))
                        || ($hasActiveVariants && ! $variant)) {
                        throw ValidationException::withMessages([
                            'cart' => 'One or more items are no longer available in the requested quantity.',
                        ]);
                    }

                    // Legacy size labels share product stock; real variants each own a stock pool.
                    $poolKey = $variant ? 'variant:'.$variant->id : 'product:'.$product->id;
                    $stockPools[$poolKey] ??= [
                        'product' => $product,
                        'variant' => $variant,
                        'available' => (int) ($variant?->stock_quantity ?? $product->stock_quantity),
                        'quantity' => 0,
                    ];
                    $stockPools[$poolKey]['quantity'] += $quantity;

                    $unitPrice = $variant?->price !== null
                        ? (float) $variant->price
                        : (float) $product->price;

                    $items[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'quantity' => $quantity,
                        'size' => $variant?->label ?? ($item['size'] ?? 'Standard'),
                        'unit_price' => $unitPrice,
                    ];
                    $subtotal += $unitPrice * $quantity;
                }

                foreach ($stockPools as $pool) {
                    if ($pool['available'] < $pool['quantity']) {
                        throw ValidationException::withMessages([
                            'cart' => 'One or more items are no longer available in the requested quantity.',
                        ]);
                    }
                }

                $deliveryFee = $subtotal >= CartController::FREE_SHIPPING_THRESHOLD
                    ? 0.00
                    : ($request->delivery_zone === 'inside_ctg'
                        ? self::DELIVERY_FEE_INSIDE_CTG
                        : self::DELIVERY_FEE_OUTSIDE_CTG);

                // Re-validate and apply coupon discount safely inside transaction
                $couponCode = null;
                $couponId = null;
                $discountAmount = 0.00;

                if (session()->has('coupon')) {
                    $sessionCoupon = session('coupon');
                    // Serialize redemption-limit checks for concurrent checkouts.
                    $coupon = Coupon::query()->lockForUpdate()->find($sessionCoupon['id'] ?? null);
                    if ($coupon && $coupon->isValid($subtotal)['valid']) {
                        $discountAmount = $coupon->calculateDiscount($subtotal);
                        $couponCode = $coupon->code;
                        $couponId = $coupon->id;
                        $coupon->increment('used_count');
                    }
                }

                $total = max(0, $subtotal - $discountAmount) + $deliveryFee;

                $newOrder->update([
                    'coupon_code' => $couponCode,
                    'coupon_id' => $couponId,
                    'discount_amount' => $discountAmount,
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'total' => $total,
                ]);

                $newOrder->statusEvents()->create([
                    'actor_user_id' => auth()->id(),
                    'source' => 'checkout',
                    'from_status' => null,
                    'to_status' => 'pending',
                ]);

                $productsWithVariants = [];
                foreach ($stockPools as $pool) {
                    $remainingStock = $pool['available'] - $pool['quantity'];
                    if ($pool['variant']) {
                        $pool['variant']->update(['stock_quantity' => $remainingStock]);
                        $productsWithVariants[$pool['product']->id] = $pool['product'];
                    } else {
                        $pool['product']->update([
                            'stock_quantity' => $remainingStock,
                            'in_stock' => $remainingStock > 0,
                        ]);
                    }
                }
                foreach ($productsWithVariants as $product) {
                    $remainingStock = (int) $product->activeVariants()->sum('stock_quantity');
                    $product->update(['stock_quantity' => $remainingStock, 'in_stock' => $remainingStock > 0]);
                }

                foreach ($items as $item) {
                    $product = $item['product'];
                    $variant = $item['variant'];
                    $quantity = $item['quantity'];
                    $size = $item['size'];
                    $unitPrice = $item['unit_price'];

                    OrderItem::create([
                        'order_id' => $newOrder->id,
                        'vendor_id' => $product->vendor_id,
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'product_name' => $product->name.(! $variant && $size !== 'Standard' ? " ({$size})" : ''),
                        'vendor_name' => $product->vendor?->name,
                        'product_brand_name' => $product->brand?->name,
                        'warranty_provider_name' => $product->brand?->warrantyProvider?->name,
                        'variant_sku' => $variant?->sku,
                        'variant_label' => $variant?->label,
                        'variant_attributes' => $variant?->attributes,
                        'delivery_class' => $product->delivery_class,
                        'is_returnable' => $product->is_returnable,
                        'return_window_days' => $product->return_window_days,
                        'return_policy_note' => $product->return_policy_note,
                        'product_image' => $product->image,
                        'unit_price' => $unitPrice,
                        'quantity' => $quantity,
                        'total_price' => $unitPrice * $quantity,
                    ]);
                }

                return $newOrder;
            });
        } catch (QueryException $exception) {
            $existingOrder = $this->matchingCompletedOrder($orderNumber, $request);
            if (! $existingOrder) {
                throw $exception;
            }

            $this->rememberCompletedCheckout($existingOrder, $requestFingerprint);

            return redirect()->route('checkout.success', ['order_number' => $existingOrder->order_number]);
        }

        // Clear active shopping cart and applied coupon upon successful placement
        $this->rememberCompletedCheckout($order, $requestFingerprint);

        app(\App\Services\CustomerCommunications::class)->order($order, 'placed');

        return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
    }

    /** Identical session/cart/form submissions use the existing unique order number constraint. */
    private function checkoutOrderNumber(array $cart, string $requestFingerprint, ?string $submittedNonce): string
    {
        $payload = implode('|', [
            // The form nonce survives session-ID rotation on a repeated POST.
            // Legacy clients without the hidden field keep the old session-bound key.
            $submittedNonce ?? session()->getId().'|'.session('checkout_nonce', 'initial'),
            hash('sha256', serialize($cart)),
            $requestFingerprint,
        ]);
        $digest = strtoupper(substr(hash_hmac('sha256', $payload, (string) config('app.key')), 0, 24));

        return 'EQ-'.substr($digest, 0, 12).'-'.substr($digest, 12, 12);
    }

    private function checkoutRequestFingerprint(Request $request): string
    {
        return hash('sha256', serialize($request->only([
            'customer_name', 'customer_phone', 'customer_email', 'delivery_zone',
            'district', 'area', 'address', 'order_notes', 'payment_method',
        ])));
    }

    private function matchingCompletedOrder(string $orderNumber, Request $request): ?Order
    {
        if ($orderNumber === '') {
            return null;
        }

        $order = Order::query()->where('order_number', $orderNumber)->first();

        if (! $order || $order->user_id !== auth()->id()
            || $order->customer_phone !== $request->input('customer_phone')
            || $order->customer_name !== $request->input('customer_name')) {
            return null;
        }

        return $order;
    }

    private function rememberCompletedCheckout(Order $order, string $requestFingerprint): void
    {
        session()->forget(['cart', 'coupon']);
        session()->put('checkout_nonce', Str::random(32));
        session()->put('checkout_order_numbers', array_values(array_unique([
            ...session('checkout_order_numbers', []),
            $order->order_number,
        ])));
        session()->put('last_checkout', [
            'order_number' => $order->order_number,
            'request_fingerprint' => $requestFingerprint,
            'completed_at' => now()->timestamp,
        ]);
    }

    /* =========================================================================
     * ORDER CONFIRMATION & RECEIPT
     * Displays successful placement message and detailed invoice summary.
     * ========================================================================= */

    /**
     * Display the order confirmation and receipt screen.
     */
    public function success(string $order_number): View
    {
        $order = Order::with(['items', 'cancellationRequests', 'returnRequests.refund', 'statusEvents'])->where('order_number', $order_number)->firstOrFail();

        $isOrderOwner = $order->user_id !== null
            ? auth()->id() === $order->user_id
            : in_array($order->order_number, session('checkout_order_numbers', []), true);

        abort_unless($isOrderOwner, 404);

        return view('order-success', compact('order'));
    }
}
