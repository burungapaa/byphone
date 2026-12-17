<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'min_price', 'max_price', 'stock', 'sort']);

        $products = Product::query()
            ->active()
            ->with('category')
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        return view('user.catalog.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $filters,
            'sortOptions' => Product::SORT_OPTIONS,
            'stockOptions' => Product::STOCK_OPTIONS,
        ]);
    }

    public function show(Product $product): View
    {
        if (! $product->is_active) {
            abort(404);
        }

        $product->load('category');

        $relatedProducts = Product::query()
            ->active()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('user.catalog.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
