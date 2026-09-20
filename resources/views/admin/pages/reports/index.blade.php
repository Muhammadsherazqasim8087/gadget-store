@extends('admin.master.admin')

@section('content')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">
                    <span class="page-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Analytics</p>
                        <h1 class="h3 mb-1">Sales & Profit Reports</h1>
                        <p class="text-muted mb-0">Track daily, weekly, monthly, yearly sales, profit & loss analytics.</p>
                    </div>
                </div>
            </div>

            <!-- 1. Quick Overview Cards -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="panel p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="eyebrow">Today Sales</span>
                            <i class="bi bi-calendar-day text-primary fs-4"></i>
                        </div>
                        <h3 class="h4 mb-0 text-primary font-monospace">Rs. {{ number_format($todaySales, 2) }}</h3>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="panel p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="eyebrow">This Week</span>
                            <i class="bi bi-calendar-week text-info fs-4"></i>
                        </div>
                        <h3 class="h4 mb-0 text-info font-monospace">Rs. {{ number_format($weeklySales, 2) }}</h3>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="panel p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="eyebrow">This Month</span>
                            <i class="bi bi-calendar-month text-warning fs-4"></i>
                        </div>
                        <h3 class="h4 mb-0 text-warning font-monospace">Rs. {{ number_format($monthlySales, 2) }}</h3>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="panel p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="eyebrow">This Year</span>
                            <i class="bi bi-calendar-range text-warning fs-4"></i>
                        </div>
                        <h3 class="h4 mb-0 text-warning font-monospace">Rs. {{ number_format($yearlySales, 2) }}</h3>
                    </div>
                </div>
            </div>

            <!-- 2. Date Range Filter Panel -->
            <div class="panel mb-4">
                <form action="{{ route('reports.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="startDate">Start Date</label>
                            <input type="date"
                                   id="startDate"
                                   name="start_date"
                                   class="form-control"
                                   value="{{ $startDate }}">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label" for="endDate">End Date</label>
                            <input type="date"
                                   id="endDate"
                                   name="end_date"
                                   class="form-control"
                                   value="{{ $endDate }}">
                        </div>

                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel me-1" aria-hidden="true"></i> Filter Report
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Filtered Analytics Summary Strip -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="panel p-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Filtered Range Total Sales</span>
                        <span class="h5 mb-0 font-monospace text-dark">Rs. {{ number_format($filteredTotalSales, 2) }}</span>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="panel p-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Filtered Net {{ $filteredNetProfit >= 0 ? 'Profit' : 'Loss' }}</span>
                        <span class="h5 mb-0 font-monospace {{ $filteredNetProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            Rs. {{ number_format($filteredNetProfit, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Top Selling Products Section -->
            @if(isset($topProducts) && $topProducts->count() > 0)
                <section class="panel mb-4">
                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-trophy" aria-hidden="true"></i>
                                <span>Top Performing Products</span>
                            </h2>
                            <p class="text-muted mb-0">Highest selling items in selected date range.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Quantity Sold</th>
                                <th>Total Revenue</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($topProducts as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $item->product->name ?? 'Product Unavailable' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-secondary">{{ $item->total_quantity_sold }} Units</span>
                                    </td>
                                    <td class="fw-semibold font-monospace">
                                        Rs. {{ number_format($item->total_revenue, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            <!-- 4. Main Sales Transactions Table -->
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="h5 mb-1 section-title">
                            <i class="bi bi-receipt" aria-hidden="true"></i>
                            <span>Sales History</span>
                        </h2>
                        <p class="text-muted mb-0">Itemized sales and customer order details.</p>
                    </div>

                    <input
                        class="form-control form-control-sm table-search"
                        type="search"
                        placeholder="Search sales"
                        data-table-search="reportsTable"
                        aria-label="Search sales"
                    >
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="reportsTable" data-searchable-table>
                        <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date & Time</th>
                            <th>Customer</th>
                            <th>Items Sold</th>
                            <th>Total Sale</th>
                            <th>Net Profit / Loss</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($orders as $order)
                            @php
                                $orderProfit = $order->orderItems->sum(function($item) {
                                    return ($item->price - $item->purchase_price) * $item->quantity;
                                });
                            @endphp
                            <tr>
                                <td class="fw-semibold text-primary">
                                    #{{ $order->id }}
                                </td>

                                <td>
                                    <div>{{ $order->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $order->user->name ?? 'Direct Customer' }}</div>
                                    <small class="text-muted">{{ $order->user->email ?? 'N/A' }}</small>
                                </td>

                                <td>
                                    <ul class="list-unstyled mb-0 small">
                                        @foreach($order->orderItems as $item)
                                            <li>
                                                <span class="fw-semibold">{{ $item->product->name ?? 'Item' }}</span>
                                                <span class="text-muted">(x{{ $item->quantity }})</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td class="fw-semibold font-monospace">
                                    Rs. {{ number_format($order->total_price, 2) }}
                                </td>

                                <td>
                                    @if($orderProfit >= 0)
                                        <span class="badge text-bg-success">
                                            + Rs. {{ number_format($orderProfit, 2) }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-danger">
                                            - Rs. {{ number_format(abs($orderProfit), 2) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">
                                        No sales records found for selected date range.
                                    </p>
                                </td>
                            </tr>

                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="p-3 border-top">
                        <div class="d-flex justify-content-end">
                            {{ $orders->links() }}
                        </div>
                    </div>
                @endif
            </section>

        </div>
    </main>
@endsection
