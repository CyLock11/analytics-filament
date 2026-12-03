<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Analytic;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
        ]);

        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->whereHas('category', fn($category) => $category->where('is_active', true));

        $query->when($filters['q'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        });

        $query->when($filters['category'] ?? null, function ($query, $slug) {
            $query->whereHas('category', fn($category) => $category->where('slug', $slug));
        });

        $query->when($filters['min_price'] ?? null, fn($query, $price) => $query->where('price', '>=', $price));
        $query->when($filters['max_price'] ?? null, fn($query, $price) => $query->where('price', '<=', $price));

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        Analytic::track('catalog_viewed', properties: [
            'search_used' => ! empty($filters['q']),
            'category' => $filters['category'] ?? null,
            'min_price' => $filters['min_price'] ?? null,
            'max_price' => $filters['max_price'] ?? null,
            'sort' => $filters['sort'] ?? 'newest',
            'result_count' => $products->total(),
        ]);

        foreach ($products as $position => $product) {
            Analytic::track('product_impression', $product, properties: [
                'position' => $position + 1,
                'page' => $products->currentPage(),
            ]);
        }

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);

        return view('products.index', compact('products', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->whereHas('category', fn($category) => $category->where('is_active', true))
            ->where('slug', $slug)
            ->firstOrFail();

        Analytic::track('product_viewed', $product, properties: [
            'category_id' => $product->category_id,
        ]);

        return view('products.show', compact('product'));
    }
}
