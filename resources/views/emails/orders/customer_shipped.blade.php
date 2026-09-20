<h2>Order Shipped Notification</h2>
<p><strong>Customer Name:</strong> {{ $order->name }}</p>
<p><strong>Order ID:</strong> #{{ $order->id }}</p>
<p><strong>Old Status:</strong> {{ $oldStatus }}</p>
<p><strong>New Status:</strong> {{ $newStatus }}</p>
<p><strong>Total Amount:</strong> {{ $order->total_price ?? $order->amount }}</p>
<p><strong>Message:</strong></p>
<p>email mili if(yes= ok) {'han g mili gai' }else { codeing sahi likho apni bachy😂😂😂😂 }</p>
{{--<p>Your order has been successfully shipped and is on its way!</p>--}}
