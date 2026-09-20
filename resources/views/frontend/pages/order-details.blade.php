@extends('frontend.layouts.app')

@section('content')

    ```
    <!-- Order Details Start -->
    <div class="container-fluid py-5">
        <div class="container">

            <!-- Page Heading -->
            <div class="text-center mb-5">
                <h1 class="fw-bold">Order Details</h1>
                <p class="text-muted">
                    Order #{{ $order->id }}
                </p>
            </div>

            <div class="row g-4">

                <!-- Order Information -->
                <div class="col-lg-8">

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-light py-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fa fa-shopping-bag me-2"></i>
                                Ordered Products
                            </h5>
                        </div>

                        <div class="card-body">

                            @foreach($order->orderItems as $item)

                                <div class="row align-items-center border-bottom py-3">

                                    <!-- Product Image -->
                                    <div class="col-md-2">
                                        @php
                                            $imgPath = ($item->product->image &&
                                                file_exists(public_path('images/product/' . $item->product->image)))
                                                ? asset('images/product/' . $item->product->image)
                                                : asset('images/product/default.jpg');
                                        @endphp

                                        <img src="{{ $imgPath }}"
                                             class="img-fluid rounded"
                                             alt="{{ $item->product->name }}"
                                             style="height: 80px; width: 80px; object-fit: contain;">
                                    </div>

                                    <!-- Product Name -->
                                    <div class="col-md-4">
                                        <h6 class="fw-bold mb-1">
                                            {{ $item->product->name }}
                                        </h6>

                                        <small class="text-muted">
                                            Price:
                                            ${{ number_format($item->price, 2) }}
                                        </small>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-md-2">
                                        <small class="text-muted">Quantity</small>
                                        <p class="fw-bold mb-0">
                                            {{ $item->quantity }}
                                        </p>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="col-md-4 text-md-end">
                                        <small class="text-muted">Subtotal</small>
                                        <p class="fw-bold mb-0">
                                            ${{ number_format($item->price * $item->quantity, 2) }}
                                        </p>
                                    </div>

                                </div>

                            @endforeach

                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-light py-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fa fa-user me-2"></i>
                                Customer Information
                            </h5>
                        </div>

                        <div class="card-body">

                            <p class="mb-2">
                                <strong>Name:</strong>
                                {{ $order->first_name }} {{ $order->last_name }}
                            </p>

                            <p class="mb-2">
                                <strong>Email:</strong>
                                {{ $order->email }}
                            </p>

                            <p class="mb-2">
                                <strong>Phone:</strong>
                                {{ $order->phone }}
                            </p>

                            <p class="mb-2">
                                <strong>Address:</strong>
                                {{ $order->address }}
                            </p>

                            <p class="mb-2">
                                <strong>City:</strong>
                                {{ $order->city }}
                            </p>

                            <p class="mb-0">
                                <strong>Country:</strong>
                                {{ $order->country }}
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-light py-3">
                            <h5 class="fw-bold mb-0">
                                Order Summary
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">
                                <span>Order ID</span>
                                <strong>#{{ $order->id }}</strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Order Date</span>
                                <strong>
                                    {{ $order->created_at->format('d M Y') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Payment Method</span>
                                <strong>
                                    {{ ucfirst($order->payment_method) }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Status</span>

                                <span class="badge bg-warning text-dark">
                                {{ ucfirst($order->status) }}
                            </span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <h5 class="fw-bold">Total</h5>

                                <h5 class="fw-bold">
                                    ${{ number_format($order->total_price, 2) }}
                                </h5>
                            </div>

                        </div>

                    </div>

                    <!-- Back Button -->
                    <div class="mt-4">
                        <a href="{{ route('my-orders') }}"
                           class="btn btn-primary rounded py-2 px-4 w-100">
                            <i class="fa fa-arrow-left me-2"></i>
                            Back To My Orders
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
    <!-- Order Details End -->
    ```

@endsection
