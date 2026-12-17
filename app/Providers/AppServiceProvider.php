<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.storefront', 'layouts.guest'], function ($view): void {
            try {
                $navCategories = Category::query()->orderBy('id')->take(6)->get(['id', 'name', 'slug']);
                $navCartCount = Auth::check()
                    ? (int) CartItem::query()->where('user_id', Auth::id())->sum('quantity')
                    : 0;
            } catch (Throwable) {
                $navCategories = collect();
                $navCartCount = 0;
            }

            $view->with([
                'navCategories' => $navCategories,
                'navCartCount' => $navCartCount,
            ]);
        });
    }
}
