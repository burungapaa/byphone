<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $featuredProduct = Product::query()
            ->active()
            ->with('category')
            ->where('slug', 'iphone-16-pro-max-256gb')
            ->first()
            ?? Product::query()->active()->with('category')->latest()->first();

        $latestProducts = Product::query()
            ->active()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $bestSellingProducts = Product::query()
            ->active()
            ->with('category')
            ->withSum('orderItems', 'quantity')
            ->orderByDesc('order_items_sum_quantity')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('user.home', [
            'categories' => $categories,
            'featuredProduct' => $featuredProduct,
            'latestProducts' => $latestProducts,
            'bestSellingProducts' => $bestSellingProducts,
        ]);
    }
}
