<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = (int) Product::query()->count();
        $totalUsers = (int) User::query()->where('role', User::ROLE_USER)->count();
        $totalOrders = (int) Order::query()->count();
        $totalRevenue = (int) Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_price');

        $pendingOrdersCount = (int) Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->count();

        $recentOrders = Order::query()
            ->with('user')
            ->withCount('items')
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('stock', '<', Product::LOW_STOCK_THRESHOLD)
            ->orderBy('stock', 'asc')
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'pendingOrdersCount' => $pendingOrdersCount,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
