<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderShippedCustomerMail;
use App\Mail\OrderShippedAdminMail;
use Illuminate\Support\Facades\Mail;

class OrdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.pages.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        return view('admin.pages.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        // 1. Validation me 'shipped' status allow karein
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
        ]);

        // 2. Old aur New status values extract karein
        $oldStatus = strtolower($order->status);
        $newStatus = strtolower($request->status);

        // 3. Status Database me update karein
        $order->update([
            'status' => $request->status,
        ]);

        // 4. Condition check: Old != 'shipped' AND New == 'shipped'
        if ($oldStatus !== 'shipped' && $newStatus === 'shipped') {

            // Customer ko email bhejo
            Mail::to($order->email)->send(
                new OrderShippedCustomerMail($order, $oldStatus, $newStatus)
            );

            // Admin ko email bhejo
            $adminEmail = config('mail.from.address', 'admin@example.com');
            Mail::to($adminEmail)->send(
                new OrderShippedAdminMail($order, $oldStatus, $newStatus)
            );
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Order status has been updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
