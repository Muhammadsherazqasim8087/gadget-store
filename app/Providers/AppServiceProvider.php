<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {

            // 1. Global Categories Data (For Topbar Search Dropdown)
            $globalCategories = Category::where('status', 1)->get();

            // 2. Global Cart Data
            if (Auth::check()) {
                $globalCartItems = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->get();

                $globalCartCount = $globalCartItems->sum('quantity');

                $globalCartTotal = $globalCartItems->sum(function ($item) {
                    return ($item->product->price ?? 0) * $item->quantity;
                });
            } else {
                $globalCartItems = collect();
                $globalCartCount = 0;
                $globalCartTotal = 0;
            }

            // Sab variables ko views ke sath share karna
            $view->with(
                compact(
                    'globalCategories',
                    'globalCartItems',
                    'globalCartCount',
                    'globalCartTotal'
                )
            );
        });
    }
}






//
//namespace App\Providers;
//
//use Illuminate\Support\ServiceProvider;
//use Illuminate\Support\Facades\View;
//use Illuminate\Support\Facades\Auth;
//use App\Models\Cart;
//use App\Models\Category;
//
//
//class AppServiceProvider extends ServiceProvider
//{
//    /**
//     * Register any application services.
//     */
//    public function register(): void
//    {
//        //
//    }
//
//    /**
//     * Bootstrap any application services.
//     */
//    public function boot(): void
//    {
//        View::composer('*', function ($view) {
//            if (Auth::check()) {
//                $globalCartItems = Cart::with('product')->where('user_id', Auth::id())->get();
//                $globalCartCount = $globalCartItems->sum('quantity');
//                $globalCartTotal = $globalCartItems->sum(function ($item) {
//                    return ($item->product->price ?? 0) * $item->quantity;
//                });
//            } else {
//                $globalCartItems = collect();
//                $globalCartCount = 0;
//                $globalCartTotal = 0;
//            }
//            $view->with(compact('globalCartItems', 'globalCartCount', 'globalCartTotal'));
//
//            // E.g., Controller me
//            $categories = Category::all();
//            return view('your-view', compact('categories'));
//        });
//
//    }
//}
