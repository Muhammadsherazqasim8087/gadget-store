<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index() {
      if (!Auth::check()) {
          return redirect()->route('login');
      }
      $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
      $subTotal = $cartItems->sum(function ($item) {
          return ($item->product->price ?? 0) * $item->quantity;
      });
      return view('frontend.pages.checkout', compact('cartItems', 'subTotal'));
    }
    public function store(Request $request) {
        $request->validate([
         'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'zip' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|string|email|max:255',
            'order_notes' => 'nullable|string',
            'payment_method' => 'required|string',
        ]);
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        if($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }
        $subTotal = $cartItems->sum(function ($item) {
            return ($item->product->price ?? 0) * $item->quantity;
        });
        $order = Order::create([
            'user_id' => Auth::id(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'company' => $request->company,
            'address' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
            'zip' => $request->zip,
            'phone' => $request->phone,
            'email' => $request->email,
            'order_notes' => $request->order_notes,
            'total_price' => $subTotal,
            'payment_method' => $request->payment_method,
            'status' => 'pending',

        ]);
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,

            ]);
        }
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('order.success');
    }
}

