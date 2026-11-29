@extends('layouts.app')

@section('title', $product->name . ' — ' . ($product->vendor ? $product->vendor->name . ' | Rthquick' : 'Rthquick'))
@section('meta_description', $product->short_desc ?? ('View price, availability and product details for ' . $product->name . ' from ' . ($product->vendor->name ?? 'Rthquick') . '.'))
@section('meta_keywords', $product->name . ', ' . ($product->fabric ? $product->fabric . ' fabric, ' : '') . ($product->category ? $product->category->name . ', ' : '') . ($product->vendor ? strtolower($product->vendor->name) . ', ' : '') . 'rthquick')
@section('canonical_url', route('product.show', $product->slug))
@section('og_type', 'product')
@section('og_title', $product->name . ' — ' . ($product->vendor->name ?? 'Rthquick') . ' | Rthquick')
@section('og_description', $product->short_desc ?? ($product->description ?? 'Discover curated collections at Rthquick.'))
@section('og_image', asset($product->image))
@section('body_class', 'eq-product-page')

@php
  $storeCategoryUrl = $product->category ? route('category.show', $product->category->slug) : route('stores.index');
  $storeSubcategoryUrl = $product->subcategory
    ? route('subcategory.show', ['categorySlug' => $product->category->slug, 'subcategorySlug' => $product->subcategory->slug])
    : null;
  $relatedCatalogUrl = $product->category ? route('category.show', $product->category->slug) : route('stores.index');
  if ($product->vendor) {
    $storeCatalogParams = ['slug' => $product->vendor->slug];
    if ($product->vendor->slug !== 'bright' && $product->category) {
      $storeCatalogParams['category'] = $product->category->slug;
    }
    $storeCategoryUrl = route('stores.catalog', $storeCatalogParams);
    $relatedCatalogUrl = route('stores.catalog', $storeCatalogParams);
    if ($product->subcategory) {
      $storeSubcategoryParams = $storeCatalogParams;
      $storeSubcategoryParams['subcategory'] = $product->subcategory->slug;
      $storeSubcategoryUrl = route('stores.catalog', $storeSubcategoryParams);
    }
  }
@endphp

@section('scroll_motion', '1')

@section('content')
  @php
    $initialVariant = $product->variants->first(fn ($variant) => $variant->stock_quantity > 0)
      ?? $product->variants->first();
    $displayPrice = $initialVariant?->price ?? $product->price;
    $displayStock = $initialVariant?->stock_quantity ?? $product->stock_quantity;
    $galleryMedia = $product->images->where('role', '!=', 'size_chart');
    $sizeChartMedia = $product->images->firstWhere('role', 'size_chart');
    $deliveryLabel = config('catalog.delivery_classes.'.($product->delivery_class ?? 'standard'), 'Standard Courier');
  @endphp
  <!-- ===================================================================
       BREADCRUMB BAR
       =================================================================== -->
  <nav class="eq-breadcrumb" aria-label="Breadcrumb" style="padding: 0.85rem 0; border-bottom: 1px solid var(--eq-line);">
    <div class="eq-container">
      <ol class="eq-breadcrumb__list" id="eq-breadcrumb-list" style="display: flex; align-items: center; flex-wrap: wrap; gap: 0.45rem; list-style: none; margin: 0; padding: 0; font-size: 0.82rem; color: var(--eq-charcoal-soft);">
        <li><a href="{{ route('home') }}" style="color: inherit; text-decoration: none;">Home</a></li>
        <li style="color: var(--eq-line-dark);">&rsaquo;</li>
        @if($product->vendor)
          <li id="bc-store"><a href="{{ route('stores.show', $product->vendor->slug) }}" style="color: inherit; text-decoration: none;">{{ $product->vendor->name }}</a></li>
          <li style="color: var(--eq-line-dark);">&rsaquo;</li>
        @endif
        <li id="bc-category"><a href="{{ $storeCategoryUrl }}" style="color: inherit; text-decoration: none;">{{ $product->category->name }}</a></li>
        @if($product->subcategory)
          <li style="color: var(--eq-line-dark);">&rsaquo;</li>
          <li id="bc-subcategory"><a href="{{ $storeSubcategoryUrl }}" style="color: inherit; text-decoration: none;">{{ $product->subcategory->name }}</a></li>
        @endif
        <li style="color: var(--eq-line-dark);">&rsaquo;</li>
        <li id="bc-product" style="color: var(--eq-charcoal); font-weight: 500;" aria-current="page">{{ $product->name }}</li>
      </ol>
    </div>
  </nav>

  <!-- ===================================================================
       PRODUCT DETAIL SECTION
       =================================================================== -->
  <main id="main-content" class="eq-product-main">
    <div class="eq-container">
      <div class="eq-product-detail" id="product-detail-container">
        
        <!-- TOP SECTION / HERO: GALLERY + PRIMARY INFO (SIDE-BY-SIDE ON MOBILE & DESKTOP) -->
        <div class="eq-product-hero">
          <!-- LEFT: GALLERY -->
          <div class="eq-product-gallery">
            <div class="eq-product-gallery__main" id="gallery-main-wrap">
              <img id="main-product-img" src="{{ asset($product->optimized_image) }}" alt="{{ $product->name }}" fetchpriority="high" decoding="async" />
              @if($product->badge)
                <span class="eq-product-card__badge" id="product-badge">{{ $product->badge }}</span>
              @endif
            </div>

            <!-- Thumbnails Strip -->
            <div class="eq-product-gallery__thumbs" id="gallery-thumbs">
              <button type="button" class="is-active" data-src="{{ asset($product->optimized_image) }}" aria-label="View product image 1" onclick="switchMainImage(this, this.dataset.src)">
                <img id="thumb-1" src="{{ asset($product->optimized_image) }}" alt="{{ $product->name }} thumbnail 1" />
              </button>
              @if($product->alt_image)
                <button type="button" data-src="{{ asset($product->optimized_alt_image) }}" aria-label="View product image 2" onclick="switchMainImage(this, this.dataset.src)">
                  <img id="thumb-2" src="{{ asset($product->optimized_alt_image) }}" alt="{{ $product->name }} thumbnail 2" />
                </button>
              @endif
              @if($galleryMedia->isNotEmpty())
                @foreach($galleryMedia as $idx => $img)
                  <button type="button" data-src="{{ asset($img->image_path) }}" data-role="{{ $img->role }}" aria-label="View {{ config('catalog.media_roles.'.$img->role, 'gallery') }} image" onclick="switchMainImage(this, '{{ asset($img->image_path) }}')">
                    <img src="{{ asset($img->image_path) }}" alt="{{ $img->alt_text ?? ($product->name.' image '.($idx + 3)) }}" />
                  </button>
                @endforeach
              @endif
            </div>
          </div>

          <div class="eq-product-content">
          <!-- RIGHT: PRIMARY INFO (SITS BESIDE THE PICTURE) -->
          <div class="eq-product-header">
            <div class="eq-product-info__category" id="product-category-label">
              {{ strtoupper($product->category->name) }}@if($product->subcategory) &bull; {{ strtoupper($product->subcategory->name) }}@endif
            </div>
            <h1 id="product-name">{{ $product->name }}</h1>

            @if($product->reviews_count > 0 && $product->rating > 0)
              @php $fullStars = min(5, max(0, (int) round($product->rating))); @endphp
              <div class="eq-product-rating-row" id="product-rating-row">
                <div class="eq-rating-stars" id="rating-stars" aria-label="Rating {{ number_format($product->rating, 1) }} out of 5">{{ str_repeat('★', $fullStars) }}{{ str_repeat('☆', 5 - $fullStars) }}</div>
                <span class="eq-rating-text" id="product-rating-text">{{ number_format($product->rating, 1) }} ({{ $product->reviews_count }} reviews)</span>
              </div>
            @endif

            <!-- Price row -->
            <div class="eq-product-info__price" id="product-price-row">
              <span id="product-price">৳{{ number_format($displayPrice) }}</span>
              @if($product->old_price)
                <span id="product-old-price" @if($product->old_price <= $displayPrice) hidden @endif>৳{{ number_format($product->old_price) }}</span>
                @php
                  $savings = max(0, round((($product->old_price - $displayPrice) / $product->old_price) * 100));
                @endphp
                <span id="product-discount-tag" @if($product->old_price <= $displayPrice) hidden @endif>SAVE {{ $savings }}%</span>
              @endif
            </div>

            <!-- Stock & Urgency Notice -->
            <div class="eq-stock-notice" id="stock-notice">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              <span id="stock-text">
                @if($product->in_stock && $displayStock > 0)
                  In Stock &mdash; Ready to ship ({{ $displayStock }} left in stock)
                @else
                  Out of Stock
                @endif
              </span>
            </div>

            @if($product->variants->isNotEmpty())
              <div class="eq-product-info__row eq-size-row" id="product-size-row">
                <span class="eq-product-info__label">Choose Option:</span>
                <div class="eq-size-options" id="size-options">
                  @foreach($product->variants as $variant)
                    <button
                      type="button"
                      class="{{ $initialVariant?->id === $variant->id ? 'is-active' : '' }}"
                      data-variant-id="{{ $variant->id }}"
                      data-label="{{ $variant->label }}"
                      data-price="{{ $variant->price ?? $product->price }}"
                      data-stock="{{ $variant->stock_quantity }}"
                      onclick="selectVariant(this)"
                      {{ $variant->stock_quantity < 1 ? 'disabled' : '' }}
                    >{{ $variant->label }}{{ $variant->stock_quantity < 1 ? ' — Sold Out' : '' }}</button>
                  @endforeach
                </div>
              </div>
            @elseif(($product->product_type ?? 'general') === 'apparel')
              <div class="eq-product-info__row eq-size-row" id="product-size-row">
                <span class="eq-product-info__label">Size / Fit:</span>
                <div class="eq-size-options" id="size-options">
                  <button type="button" class="is-active" data-size="Standard / Free Size" onclick="selectSize(this, 'Standard / Free Size')">Free Size (5.5m)</button>
                  <button type="button" data-size="Custom Stitched" onclick="selectSize(this, 'Custom Stitched')">Custom Blouse</button>
                </div>
              </div>
            @endif
          </div>

        <!-- PURCHASE ACTIONS AND ASSURANCES -->
        <div class="eq-product-body">
          <!-- Quantity and Action Buttons -->
          <form action="{{ route('cart.add') }}" method="POST" id="product-actions-form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="variant_id" id="product-variant-input" value="{{ $initialVariant?->id }}">
            <input type="hidden" name="size" id="product-size-input" value="{{ $initialVariant?->label ?? ((($product->product_type ?? 'general') === 'apparel') ? 'Standard / Free Size' : 'Standard') }}">
            <input type="hidden" name="quantity" id="product-qty-input" value="1">

            <div class="eq-product-actions" id="product-actions-bar">
              <!-- Qty Stepper -->
              <div class="eq-qty-selector" id="product-qty-selector">
                <button type="button" id="btn-qty-minus" aria-label="Decrease quantity" onclick="changeQty(-1)">&minus;</button>
                <span id="qty-display">1</span>
                <button type="button" id="btn-qty-plus" aria-label="Increase quantity" onclick="changeQty(1)">&plus;</button>
              </div>

              <!-- Add to Cart -->
              <button type="submit" class="eq-btn eq-btn--primary" id="btn-add-to-cart" @disabled(! $product->in_stock || $displayStock < 1)>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                  <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span>{{ $product->in_stock && $displayStock > 0 ? 'Add to Bag' : 'Sold Out' }}</span>
              </button>

              <!-- Buy Now -->
              <button type="button" class="eq-btn eq-btn--secondary" id="btn-buy-now" onclick="buyNowDirect()" @disabled(! $product->in_stock || $displayStock < 1)>
                Buy Now
              </button>
            </div>
          </form>

          @if($product->short_desc)
            <p class="eq-product-info__desc" id="product-description">{{ $product->short_desc }}</p>
          @endif

          <!-- Highlights & Assurance Metadata -->
          <div class="eq-product-meta-list">
            <div class="eq-product-meta-list__item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="1" y="3" width="15" height="13"></rect>
                <polygon points="16 8 20 8 23 11 23 16 16 16"></polygon>
                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                <circle cx="18.5" cy="18.5" r="2.5"></circle>
              </svg>
              <span><strong>Delivery:</strong> {{ $deliveryLabel }}. <a href="{{ route('policies.delivery-returns') }}#delivery" style="color: inherit; text-underline-offset: 2px;">View delivery charges</a>.</span>
            </div>
            <div class="eq-product-meta-list__item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              </svg>
              <span><strong>Store:</strong> @if($product->vendor)<a href="{{ route('stores.show', $product->vendor->slug) }}" style="color: inherit; text-underline-offset: 2px;">{{ $product->vendor->name }}</a>@else Rthquick @endif @if($product->brand) &bull; <strong>Brand:</strong> {{ $product->brand->name }}@endif</span>
            </div>
            <div class="eq-product-meta-list__item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 4 23 10 17 10"></polyline>
                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
              </svg>
              <span>
                <strong>Returns:</strong>
                @if($product->is_returnable)
                  Eligible within {{ $product->return_window_days ?? 7 }} days{{ $product->return_policy_note ? ' — '.$product->return_policy_note : '' }}.
                @else
                  Final sale; return is available only where required for damaged or incorrect items.
                @endif
              </span>
            </div>
          </div>
        </div>
          </div>
        </div>

      </div>

      <!-- ===============================================================
           SECTION: PRODUCT DETAILS ACCORDION
           =============================================================== -->
      <section class="eq-product-accordion-section eq-reveal">
        <div style="max-width: 800px; margin: 0 auto;">
          <h2 class="eq-product-accordion-section__title">
            Product Information
          </h2>

          <div class="eq-product-accordion">
            <!-- Tab 1 -->
            <details open class="eq-product-accordion__item">
              <summary class="eq-product-accordion__summary">
                Product Details
              </summary>
              <div class="eq-product-accordion__body" id="tab-fabric-desc">
                @if($product->fabric)
                  <p><strong>Material:</strong> {{ $product->fabric }}</p>
                @endif
                @if($product->description)
                  <p>{{ $product->description }}</p>
                @endif
                @if(!$product->fabric && !$product->description)
                  <p>Product details are being prepared by the Rthquick team.</p>
                @endif
                @if(is_array($product->specifications) && count($product->specifications) > 0)
                  <dl class="eq-product-spec-list">
                    @foreach($product->specifications as $label => $value)
                      @if(is_scalar($value) && $value !== '')
                        <div class="eq-product-spec-list__item">
                          <dt>{{ $label }}</dt>
                          <dd>{{ $value }}</dd>
                        </div>
                      @endif
                    @endforeach
                  </dl>
                @endif
              </div>
            </details>

            <!-- Tab 2 -->
            <details class="eq-product-accordion__item">
              <summary class="eq-product-accordion__summary">
                {{ in_array($product->product_type, ['apparel', 'home']) ? 'Care & Longevity Instructions' : 'Usage & Support' }}
              </summary>
              <div class="eq-product-accordion__body">
                Follow the product-specific use, care and safety information supplied with this item.
                Contact the seller or Rthquick support if you need product-specific guidance.

                @if($sizeChartMedia)
                  <figure style="margin: 1rem 0 0;">
                    <img src="{{ asset($sizeChartMedia->image_path) }}" alt="{{ $sizeChartMedia->alt_text ?? ($product->name.' size chart') }}" style="max-width: 100%; height: auto; border: 1px solid var(--eq-line); border-radius: 6px;" />
                  </figure>
                @endif
              </div>
            </details>

            <!-- Tab 3 -->
            <details class="eq-product-accordion__item">
              <summary class="eq-product-accordion__summary">
                Warranty &amp; Support
              </summary>
              <div class="eq-product-accordion__body">
                @if($product->warranty_info)
                  <p><strong>Warranty / Support:</strong> {{ $product->warranty_info }}</p>
                @endif
                @if($product->brand?->warrantyProvider)
                  <p><strong>Warranty provider:</strong> {{ $product->brand->warrantyProvider->name }}</p>
                @endif
                @if(!$product->warranty_info && !($product->brand?->warrantyProvider))
                  <p>No warranty information is currently listed for this item.</p>
                @endif
                <p>Return eligibility and window are shown above. <a href="{{ route('policies.delivery-returns') }}#returns">Rthquick's returns policy</a>.</p>
              </div>
            </details>
          </div>
        </div>
      </section>

      <!-- ===============================================================
           SECTION: RELATED PRODUCTS
           =============================================================== -->
      @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <section class="eq-reveal" style="margin-top: 4.5rem;">
          <div style="display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 1.75rem; border-bottom: 1px solid var(--eq-line); padding-bottom: 0.75rem;">
            <div>
              <span style="font-size: 0.82rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--eq-teal-dark);">Curated Suggestions</span>
              <h2 style="font-family: var(--font-display); font-size: 1.65rem; color: var(--eq-charcoal); margin: 0.25rem 0 0;">You May Also Admire</h2>
            </div>
            <a href="{{ $relatedCatalogUrl }}" id="related-view-all" style="font-size: 0.88rem; font-weight: 600; color: var(--eq-teal-dark); text-decoration: none;">{{ $product->vendor?->slug === 'bright' ? 'View all Bright products' : ($product->vendor ? 'View all '.$product->category->name : 'View Entire Category') }} &rarr;</a>
          </div>

          <div class="eq-catalog-grid" id="related-products-grid">
            @foreach($relatedProducts as $rel)
              <article class="eq-product-card{{ $rel->vendor?->slug === 'bright' ? ' eq-bright-product-card' : '' }}" id="card-{{ $rel->id }}" data-id="{{ $rel->id }}" data-product-description="{{ $rel->short_desc ?? '' }}" data-brand-name="{{ $rel->brand?->name ?? '' }}" data-vendor-name="{{ $rel->vendor?->name ?? '' }}">
                <div class="eq-product-card__frame">
                  @if($rel->badge)
                    <span class="eq-product-badge eq-product-badge--{{ $rel->badge_type ?? 'ready' }}">{{ $rel->badge }}</span>
                  @endif
                  <img src="{{ asset($rel->optimized_image) }}" alt="{{ $rel->name }}" loading="lazy" />
                  @if($rel->alt_image)
                    <img src="{{ asset($rel->optimized_alt_image) }}" alt="{{ $rel->name }} alternate" class="eq-product-card__img--alt" loading="lazy" />
                  @endif
                  <button type="button" class="eq-product-card__quick-add" data-action="quick-view" aria-label="Quick view {{ $rel->name }}">
                    Quick view
                  </button>
                </div>
                <div class="eq-product-card__body">
                  <span class="eq-product-card__category">
                    {{ $rel->subcategory?->name ?? $rel->category?->name }}
                    @if($rel->brand) &bull; Brand: {{ $rel->brand->name }} @elseif($rel->fabric) &bull; Material: {{ $rel->fabric }} @endif
                  </span>
                  <h3 class="eq-product-card__name">
                    <a href="{{ route('product.show', $rel->slug) }}" class="eq-product-card__link">{{ $rel->name }}</a>
                  </h3>
                  <div class="eq-product-card__price">
                    @if($rel->old_price && $rel->old_price > $rel->price)
                      <span class="eq-price--old">৳{{ number_format($rel->old_price) }}</span>
                    @endif
                    <span>৳{{ number_format($rel->price) }}</span>
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif

    </div>
  </main>
@endsection

@push('scripts')
<script>
  // Image switcher for gallery
  function switchMainImage(button, src) {
    const mainImg = document.getElementById('main-product-img');
    if (mainImg) mainImg.src = src;
    document.querySelectorAll('#gallery-thumbs button').forEach(btn => btn.classList.remove('is-active'));
    button.classList.add('is-active');
  }

  // Size option selector
  function selectSize(button, size) {
    document.querySelectorAll('#size-options button').forEach(btn => btn.classList.remove('is-active'));
    button.classList.add('is-active');
    const input = document.getElementById('product-size-input');
    if (input) input.value = size;
  }

  // Database-backed option selector (size, color, storage, or any combination)
  function selectVariant(button) {
    if (button.disabled) return;
    document.querySelectorAll('#size-options button').forEach(btn => btn.classList.remove('is-active'));
    button.classList.add('is-active');

    const variantInput = document.getElementById('product-variant-input');
    const sizeInput = document.getElementById('product-size-input');
    const price = document.getElementById('product-price');
    const oldPrice = document.getElementById('product-old-price');
    const discountTag = document.getElementById('product-discount-tag');
    const stock = document.getElementById('stock-text');
    const amount = Number(button.dataset.price || 0);
    const available = Number(button.dataset.stock || 0);
    const canPurchase = @json((bool) $product->in_stock) && available > 0;
    const addButton = document.getElementById('btn-add-to-cart');
    const buyButton = document.getElementById('btn-buy-now');
    if (addButton) {
      addButton.disabled = !canPurchase;
      addButton.querySelector('span').textContent = canPurchase ? 'Add to Bag' : 'Sold Out';
    }
    if (buyButton) buyButton.disabled = !canPurchase;

    if (variantInput) variantInput.value = button.dataset.variantId || '';
    if (sizeInput) sizeInput.value = button.dataset.label || 'Standard';
    if (price) price.textContent = '৳' + amount.toLocaleString('en-IN');
    if (oldPrice) {
      const previousAmount = Number(@json($product->old_price));
      oldPrice.hidden = previousAmount <= amount;
      if (discountTag) {
        discountTag.hidden = oldPrice.hidden;
        discountTag.textContent = 'SAVE ' + Math.round((previousAmount - amount) / previousAmount * 100) + '%';
      }
    }
    if (stock) {
      stock.textContent = canPurchase
        ? `In Stock — Ready to ship (${available} left in stock)`
        : 'This option is currently sold out';
    }
  }

  // Quantity stepper
  function changeQty(delta) {
    const qtySpan = document.getElementById('qty-display');
    const qtyInput = document.getElementById('product-qty-input');
    let current = parseInt(qtySpan.textContent, 10) || 1;
    current = Math.max(1, current + delta);
    qtySpan.textContent = current;
    qtyInput.value = current;
  }

  // Direct Buy Now handler
  function buyNowDirect() {
    const form = document.getElementById('product-actions-form');
    if (form) {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'buy_now';
      input.value = '1';
      form.appendChild(input);
      form.submit();
    }
  }
</script>

<!-- Schema.org Product Structured Data (JSON-LD) -->
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org/',
  '@type' => 'Product',
  'name' => $product->name,
  'image' => [
    asset($product->image)
  ],
  'description' => strip_tags($product->short_desc ?? ($product->description ?? '')),
  'sku' => $initialVariant?->sku ?? $product->sku ?? ('PRODUCT-' . $product->id),
  'brand' => [
    '@type' => 'Brand',
    'name' => $product->vendor->name ?? 'Rthquick',
  ],
  'offers' => [
    '@type' => 'Offer',
    'url' => route('product.show', $product->slug),
    'priceCurrency' => 'BDT',
    'price' => (string) $displayPrice,
    'itemCondition' => 'https://schema.org/NewCondition',
    'availability' => ($product->in_stock && $displayStock > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
    'seller' => [
      '@type' => 'Organization',
      'name' => 'Rthquick',
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endpush
