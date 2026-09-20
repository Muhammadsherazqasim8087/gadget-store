@extends('frontend.layouts.app')

@section('content')

    ```
    <!-- My Orders Start -->
    <div class="container-fluid py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h1 class="fw-bold">My Orders</h1>
                <p class="text-muted">View your previous orders and order details</p>
            </div>

            @if($orders->count() > 0)

                @foreach($orders as $order)

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light py-3">
                            <div class="row align-items-center">

                                <div class="col-md-6">
                                    <h5 class="fw-bold mb-1">
                                        Order #{{ $order->id }}
                                    </h5>

                                    <small class="text-muted">
                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                    </small>
                                </div>

                                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                <span class="badge bg-success">
                                    {{ ucfirst($order->payment_status ?? 'Pending') }}
                                </span>
                                </div>

                            </div>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <!-- Customer Information -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold mb-3">Customer Information</h6>

                                    <p class="mb-1">
                                        <strong>Name:</strong>
                                        {{ $order->first_name }} {{ $order->last_name }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Email:</strong>
                                        {{ $order->email }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Phone:</strong>
                                        {{ $order->phone }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Address:</strong>
                                        {{ $order->address }}, {{ $order->city }}
                                    </p>
                                </div>

                                <!-- Order Information -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold mb-3">Order Information</h6>

                                    <p class="mb-1">
                                        <strong>Total:</strong>
                                        ${{ number_format($order->total_price, 2) }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Payment:</strong>
                                        {{ ucfirst($order->payment_method ?? 'Cash on Delivery') }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Status:</strong>

                                        <span class="badge bg-warning text-dark">
                                        {{ ucfirst($order->status ?? 'Pending') }}
                                    </span>
                                    </p>
                                </div>

                            </div>

                            <hr>

                            <!-- View Order Button -->
                            <div class="text-end">
                                <a href="{{route('order.details',$order->id)}}" class="btn btn-primary rounded py-2 px-4">
                                    <i class="fa fa-eye me-2"></i>
                                    View Order
                                </a>
                            </div>

                        </div>
                    </div>

                @endforeach

            @else

                <!-- No Orders -->
                <div class="text-center py-5">

                    <i class="fa fa-shopping-bag fa-4x text-muted mb-4"></i>

                    <h4 class="fw-bold">No Orders Found</h4>

                    <p class="text-muted mb-4">
                        You haven't placed any orders yet.
                    </p>

                    <a href="{{ route('products') }}"
                       class="btn btn-primary rounded py-2 px-4">
                        <i class="fa fa-shopping-cart me-2"></i>
                        Continue Shopping
                    </a>

                </div>

            @endif

        </div>
    </div>
    <!-- My Orders End -->
    ```

@endsection

