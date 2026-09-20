<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function admin()
    {
        /*
        |--------------------------------------------------------------------------
        | Dashboard Cards
        |--------------------------------------------------------------------------
        */

        // Total Revenue
        $revenue = Order::sum('total_price');

        // Total Orders
        $orders = Order::count();

        // Total Customers
        $customers = User::count();

        // Total Products
        $products = Product::count();


        /*
        |--------------------------------------------------------------------------
        | Monthly Sales Performance
        |--------------------------------------------------------------------------
        */

        $currentYear = Carbon::now()->year;

        $monthlySales = [];

        for ($month = 1; $month <= 12; $month++) {

            $monthlySales[$month] = Order::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->sum('total_price');
        }


        /*
        |--------------------------------------------------------------------------
        | Find Highest Monthly Sale
        |--------------------------------------------------------------------------
        */

        $maxMonthlySale = max($monthlySales);

        /*
        |--------------------------------------------------------------------------
        | Convert Monthly Sales Into Chart Percentage
        |--------------------------------------------------------------------------
        */

        $monthlyPercentages = [];

        foreach ($monthlySales as $month => $sale) {

            if ($maxMonthlySale > 0) {
                $percentage = ($sale / $maxMonthlySale) * 100;
            } else {
                $percentage = 0;
            }

            $monthlyPercentages[$month] = round($percentage);
        }


        /*
        |--------------------------------------------------------------------------
        | Recent Users
        |--------------------------------------------------------------------------
        */

        $recentUsers = User::latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('admin.admin-dashboard', compact(
            'revenue',
            'orders',
            'customers',
            'products',
            'monthlySales',
            'monthlyPercentages',
            'currentYear',
            'recentUsers'
        ));
    }
}



