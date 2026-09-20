@extends('admin.master.admin')

@section('content')

    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            ```
            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">

            <span class="page-icon">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
            </span>

                    <div>
                        <p class="eyebrow mb-1">Management</p>

                        <h1 class="h3 mb-1">
                            Order #{{ $order->id }}
                        </h1>

                        <p class="text-muted mb-0">
                            View complete order details.
                        </p>
                    </div>

                </div>
            </div>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                    </button>

                </div>
            @endif


            <div class="row g-4">

                {{-- Customer Information --}}
                <div class="col-lg-6">

                    <section class="panel">

                        <div class="panel-header">
                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-person"></i>
                                    <span>Customer Information</span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Customer details for this order.
                                </p>

                            </div>
                        </div>


                        <div class="p-4">

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    Name
                                </small>

                                <strong>
                                    {{ $order->first_name }}
                                    {{ $order->last_name }}
                                </strong>
                            </div>


                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    Email
                                </small>

                                <strong>
                                    {{ $order->email }}
                                </strong>
                            </div>


                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    Phone
                                </small>

                                <strong>
                                    {{ $order->phone }}
                                </strong>
                            </div>


                            @if($order->company)

                                <div class="mb-3">

                                    <small class="text-muted d-block">
                                        Company
                                    </small>

                                    <strong>
                                        {{ $order->company }}
                                    </strong>

                                </div>

                            @endif

                        </div>

                    </section>

                </div>


                {{-- Order Information --}}
                <div class="col-lg-6">

                    <section class="panel">

                        <div class="panel-header">
                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-receipt"></i>
                                    <span>Order Information</span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Basic information about this order.
                                </p>

                            </div>
                        </div>


                        <div class="p-4">

                            <div class="mb-3">

                                <small class="text-muted d-block">
                                    Order ID
                                </small>

                                <strong>
                                    #{{ $order->id }}
                                </strong>

                            </div>


                            <div class="mb-3">

                                <small class="text-muted d-block">
                                    Total Price
                                </small>

                                <strong class="fs-5">
                                    ${{ number_format($order->total_price, 2) }}
                                </strong>

                            </div>


                            <div class="mb-3">

                                <small class="text-muted d-block">
                                    Status
                                </small>

                                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="d-flex gap-2">

                                        <select name="status" class="form-select form-select-sm">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                Processing
                                            </option>

                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                Shipped
                                            </option>

                                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                Delivered
                                            </option>

                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                Cancelled
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Update
                                        </button>

                                    </div>
                                </form>

                            </div>


                            <div>

                                <small class="text-muted d-block">
                                    Order Date
                                </small>

                                <strong>
                                    {{ $order->created_at
                                        ? $order->created_at->format('M d, Y h:i A')
                                        : 'N/A'
                                    }}
                                </strong>

                            </div>

                        </div>

                    </section>

                </div>


                {{-- Shipping Information --}}
                <div class="col-12">

                    <section class="panel">

                        <div class="panel-header">
                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>Shipping Information</span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Delivery address provided by the customer.
                                </p>

                            </div>
                        </div>


                        <div class="p-4">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <small class="text-muted d-block">
                                        Address
                                    </small>

                                    <strong>
                                        {{ $order->address }}
                                    </strong>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <small class="text-muted d-block">
                                        City
                                    </small>

                                    <strong>
                                        {{ $order->city }}
                                    </strong>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <small class="text-muted d-block">
                                        Country
                                    </small>

                                    <strong>
                                        {{ $order->country }}
                                    </strong>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <small class="text-muted d-block">
                                        ZIP Code
                                    </small>

                                    <strong>
                                        {{ $order->zip }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </section>

                </div>

                {{-- Order Items --}}
                <div class="col-12">

                    <section class="panel">

                        <div class="panel-header">
                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-cart3"></i>
                                    <span>Order Items</span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Products included in this order.
                                </p>

                            </div>
                        </div>


                        <div class="p-4">

                            <div class="table-responsive">

                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                    </thead>

                                    <tbody>

                                    @foreach($order->orderItems as $item)

                                        <tr>

                                            <td>
                                                {{ $item->product->name }}
                                            </td>

                                            <td>
                                                ${{ number_format($item->price, 2) }}
                                            </td>

                                            <td>
                                                {{ $item->quantity }}
                                            </td>

                                            <td>
                                                ${{ number_format($item->price * $item->quantity, 2) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </section>

                </div>

                {{-- Order Notes --}}
                @if($order->order_notes)

                    <div class="col-12">

                        <section class="panel">

                            <div class="panel-header">
                                <div>

                                    <h2 class="h5 mb-1 section-title">
                                        <i class="bi bi-chat-left-text"></i>
                                        <span>Order Notes</span>
                                    </h2>

                                </div>
                            </div>


                            <div class="p-4">

                                <p class="mb-0">
                                    {{ $order->order_notes }}
                                </p>

                            </div>

                        </section>

                    </div>

                @endif


                {{-- Actions --}}
                <div class="col-12">

                    <a
                        href="{{ route('orders.index') }}"
                        class="btn btn-secondary"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Orders
                    </a>


                    <form
                        action="{{ route('orders.destroy', $order->id) }}"
                        method="POST"
                        class="d-inline"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete this order?')"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Delete Order
                        </button>

                    </form>

                </div>

            </div>

        </div>
        ```

    </main>

@endsection
