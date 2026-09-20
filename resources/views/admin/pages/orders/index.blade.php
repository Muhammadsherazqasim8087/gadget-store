@extends('admin.master.admin')

@section('content')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-box-seam" aria-hidden="true"></i>
                </span>

                    <div>
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">Orders</h1>
                        <p class="text-muted mb-0">
                            Manage and view customer orders.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Success Message Alert --}}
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

            <!-- Main Table Section -->
            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h2 class="h5 mb-1 section-title">
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                            <span>Orders List</span>
                        </h2>

                        <p class="text-muted mb-0">
                            All customer orders.
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <input
                            class="form-control form-control-sm table-search"
                            type="search"
                            placeholder="Search orders"
                            data-table-search="ordersTable"
                            aria-label="Search orders"
                        >
                    </div>
                </div>

                <div class="table-responsive">
                    <table
                        class="table align-middle mb-0"
                        id="ordersTable"
                        data-searchable-table
                    >

                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            {{-- Method 1: Check karein ke order pichle 24 ghante mein bana h ya nahi --}}
                            @php
                                $isNew = $order->created_at && $order->created_at->gt(now()->subDays(2));
                            @endphp

                            <tr class="{{ $isNew ? 'table-warning' : '' }}">

                                {{-- Serial Number --}}
                                <td class="fw-semibold">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Order ID --}}
                                <td>
                                    #{{ $order->id }}
                                    @if($isNew)
                                        <span class="badge text-bg-danger text-uppercase ms-1">New</span>
                                    @endif
                                </td>

                                {{-- Customer --}}
                                <td>
                                    <div class="d-flex flex-column">
                                    <span class="fw-semibold">
                                        {{ $order->first_name }}
                                        {{ $order->last_name }}
                                    </span>

                                        <small class="text-muted">
                                            {{ $order->email }}
                                        </small>
                                    </div>
                                </td>

                                {{-- Total --}}
                                <td>
                                <span class="fw-bold text-info">
                                    ${{ number_format($order->total_price, 2) }}
                                </span>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($order->status)
                                        <span class="badge text-bg-success">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @else
                                        <span class="badge text-bg-warning">
                                        Pending
                                    </span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td>
                                    {{ $order->created_at
                                        ? $order->created_at->format('M d, Y')
                                        : 'N/A'
                                    }}
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">

                                    <a
                                        href="{{ route('orders.show', $order->id) }}"
                                        class="btn btn-light btn-sm text-primary"
                                    >
                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>

                                    <form
                                        action="{{ route('orders.destroy', $order->id) }}"
                                        method="POST"
                                        class="d-inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-light btn-sm text-danger"
                                            type="submit"
                                            onclick="return confirm('Are you sure you want to delete this order?')"
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">

                                    <i class="bi bi-box-seam fs-3 text-muted"></i>

                                    <p class="text-muted mb-0 mt-2">
                                        No orders found.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>
                </div>

                {{-- Pagination Links --}}
                @if(method_exists($orders, 'links') && $orders->hasPages())
                    <div class="p-3 border-top d-flex justify-content-end">
                        {{ $orders->links() }}
                    </div>
                @endif

            </section>

        </div>
    </main>
@endsection

