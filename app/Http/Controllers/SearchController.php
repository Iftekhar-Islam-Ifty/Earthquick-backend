<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/* =========================================================================
 * SEARCH CONTROLLER
 * Powers instant live search suggestions (AJAX modal) and comprehensive
 * full-text search results page with sorting and category filtering.
 * ========================================================================= */

class SearchController extends Controller
{
    /* =========================================================================
     * LIVE AJAX SEARCH SUGGESTIONS
     * Returns matching products in real-time as user types in search drawer.
     * ========================================================================= */

    /**
     * AJAX Live Search Suggestions Endpoint.
     * Returns up to 6 in-stock products matching name, fabric, or categories.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = $this->searchTerm($request);

        // Match the two-character UI threshold so short direct requests skip the catalog scan.
        if (mb_strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'query' => '',
                'count' => 0,
                'suggestions' => [],
            ]);
        }

        // Query active inventory across product metadata and category associations
        $products = Product::publiclyAvailable()->with(['category', 'subcategory', 'vendor', 'brand'])
            ->where('in_stock', true)
            ->where(fn (Builder $q) => $this->matchProducts($q, $query))
            ->take(6)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => (float) $product->price,
                    'formatted_price' => '৳'.number_format($product->price),
                    'image' => asset($product->image),
                    'category_name' => $product->subcategory ? $product->subcategory->name : ($product->category ? $product->category->name : 'Rthquick catalog'),
                    'brand_name' => $product->brand?->name,
                    'vendor_name' => $product->vendor?->name,
                    'url' => route('product.show', $product->slug),
                ];
            });

        return response()->json([
            'success' => true,
            'query' => $query,
            'count' => $products->count(),
            'suggestions' => $products,
        ]);
    }

    /* =========================================================================
     * DEDICATED SEARCH RESULTS PAGE
     * Renders paginated search catalog with multiple sorting strategies.
     * ========================================================================= */

    /**
     * Dedicated Search Results Page.
     */
    public function index(Request $request): View
    {
        $query = $this->searchTerm($request);
        $sort = $request->input('sort', 'featured');

        $productsQuery = Product::publiclyAvailable()->with(['category', 'subcategory', 'vendor', 'brand']);
        $productsQuery->applyCatalogFilters($request->query());

        if (! empty($query)) {
            $productsQuery->where(fn (Builder $q) => $this->matchProducts($q, $query));
        }

        // Apply selected sorting strategy
        switch ($sort) {
            case 'price-asc':
            case 'price-low':
                $productsQuery->orderBy('price', 'asc');
                break;
            case 'price-desc':
            case 'price-high':
                $productsQuery->orderBy('price', 'desc');
                break;
            case 'latest':
            case 'newest':
                $productsQuery->orderBy('created_at', 'desc');
                break;
            default:
                $productsQuery->orderBy('is_featured', 'desc')->orderBy('id', 'desc');
                break;
        }

        $products = $productsQuery->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $vendors = Vendor::where('is_active', true)->orderBy('name')->get();

        return view('search-results', compact('products', 'query', 'sort', 'categories', 'vendors'));
    }

    private function searchTerm(Request $request): string
    {
        $input = $request->input('q', '');

        return is_string($input) ? mb_substr(trim($input), 0, 100) : '';
    }

    /** Keep live suggestions and the results page on the same search fields. */
    private function matchProducts(Builder $query, string $term): void
    {
        $like = '%'.$term.'%';
        $query->where('name', 'like', $like)
            ->orWhere('fabric', 'like', $like)
            ->orWhere('description', 'like', $like)
            ->orWhere('short_desc', 'like', $like)
            ->orWhere('sku', 'like', $like)
            ->orWhere('specifications', 'like', $like)
            ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', $like))
            ->orWhereHas('subcategory', fn (Builder $subcategory) => $subcategory->where('name', 'like', $like));
    }
}
