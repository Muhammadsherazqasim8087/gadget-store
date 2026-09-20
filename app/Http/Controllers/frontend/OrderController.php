<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(){
        if(!Auth::check()){
            return redirect()->route('login');
        }
        $orders = Order::where('user_id' , Auth::id())->latest()->get();
        return view('frontend.pages.my-orders' , compact('orders'));
    }
    public function show($id)
    {
        $order = Order::with('orderItems.product')->where('user_id' , Auth::id())->findOrFail($id);
        return view('frontend.pages.order-details' , compact('order'));
    }
}
