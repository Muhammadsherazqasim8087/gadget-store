<h2>Order Status Updated to Shipped</h2>
<p><strong>Customer Name:</strong> {{ $order->name }}</p>
<p><strong>Customer Email:</strong> {{ $order->email }}</p>
<p><strong>Order ID:</strong> #{{ $order->id }}</p>
<p><strong>Old Status:</strong> {{ $oldStatus }}</p>
<p><strong>New Status:</strong> {{ $newStatus }}</p>
<p><strong>Total Amount:</strong> {{ $order->total_price ?? $order->amount }}</p>
