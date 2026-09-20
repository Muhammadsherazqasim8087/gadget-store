<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use carbon\carbon;
use Illuminate\Support\Facades\DB;
use App\Models\OrderItem;
use App\Models\Order;

class ReportController extends Controller
{
    public function index(Request $request){
        $today = Carbon::today();
        $todaySales = Order::whereDate('created_at', $today)->sum('total_price');
        $weeklySales = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_price');
        $monthlySales = Order::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('total_price');
        $yearlySales = Order::whereYear('created_at', Carbon::now()->year)->sum('total_price');

        $totalProfit = OrderItem::select(DB::raw('SUM((price - purchase_price) * quantity) as net_profit'))->value('net_profit') ?? 0;

        $startDate = $request->input('start_date',carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date',carbon::now()->endOfMonth()->toDateString());

        $formatedStart = $startDate . ' 00:00:00';
        $formatedEnd = $endDate . ' 23:59:59';

        $filteredTotalSales = Order::whereBetween('created_at', [$formatedStart, $formatedEnd])->sum('total_price');

        $filteredNetProfit = OrderItem::whereHas('order', function($query) use ($formatedStart, $formatedEnd){
            $query->whereBetween('created_at', [$formatedStart, $formatedEnd]);
        })    ->select(DB::raw('SUM((price - purchase_price) * quantity) as net_profit'))->value('net_profit') ?? 0;

        $orders = Order::with(['user', 'orderItems.product'])->whereBetween('created_at', [$formatedStart, $formatedEnd])
            ->latest()->paginate(20)->withQueryString();

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_quantity_sold'),
        DB::raw('SUM(price * quantity) as total_revenue'),
        DB::raw('SUM((price - purchase_price) * quantity) as total_profit')
        )->whereHas('order', function($query) use ($formatedStart, $formatedEnd){
            $query->whereBetween('created_at', [$formatedStart, $formatedEnd]);
        })->with('product')->groupBy('product_id')->orderBydesc('total_quantity_sold')->take(5)->get();

        return view('admin.pages.reports.index', compact(
            'todaySales',
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'totalProfit',
            'filteredTotalSales',
            'filteredNetProfit',
            'orders',
            'startDate',
            'endDate',
            'topProducts'
        ));

    }
}
