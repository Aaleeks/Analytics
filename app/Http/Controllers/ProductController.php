<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticKey;
use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticRecorder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, AnalyticRecorder $analytics): View
    {
        $filters = [
            'search' => $request->string('search')->trim()->toString(),
            'category' => $request->string('category')->trim()->toString(),
            'brand' => $request->string('brand')->trim()->toString(),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'in_stock' => $request->boolean('in_stock'),
            'sort' => $request->string('sort')->trim()->toString(),
        ];

        $products = Product::query()
            ->active()
            ->with('category')
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        $hasActiveFilter = $filters['search'] !== ''
            || $filters['category'] !== ''
            || $filters['brand'] !== ''
            || ($filters['min_price'] !== null && $filters['min_price'] !== '')
            || ($filters['max_price'] !== null && $filters['max_price'] !== '')
            || $filters['in_stock']
            || $filters['sort'] !== '';

        if ($hasActiveFilter) {
            $analytics->recordCatalogSearch(
                filters: $filters,
                resultsCount: $products->total(),
                products: $products->getCollection(),
                request: $request,
            );
        }

        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('name')
            ->get();

        $brands = Product::query()
            ->active()
            ->whereNotNull('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => $filters,
        ]);
    }

    public function show(Product $product, Request $request, AnalyticRecorder $analytics): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $analytics->record(
            key: AnalyticKey::ProductViewed,
            product: $product,
            metadata: [
                'category' => $product->category?->slug,
                'price' => (float) $product->price,
                'stock' => $product->stock,
            ],
            request: $request,
        );

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with('category')
            ->limit(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
