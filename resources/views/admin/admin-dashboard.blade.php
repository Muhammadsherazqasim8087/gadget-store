```blade
@extends('admin.master.admin')

@section('content')

    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading">
                <div class="page-heading-copy">
                    <span class="page-icon">
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    </span>

                    <div>
                        <p class="eyebrow mb-1">Overview</p>

                        <h1 class="h3 mb-1">
                            Dashboard
                        </h1>

                        <p class="text-muted mb-0">
                            Monitor performance, sales, users, and products from one clean workspace.
                        </p>
                    </div>
                </div>

                <div class="heading-actions">

                    <button class="btn btn-outline-secondary btn-sm" type="button">
                        <i class="bi bi-download" aria-hidden="true"></i>
                        Export
                    </button>

                    <button class="btn btn-primary btn-sm" type="button">
                        <i class="bi bi-file-earmark-plus" aria-hidden="true"></i>
                        Create Report
                    </button>

                </div>
            </div>


            <!-- Metrics Cards -->
            <section class="row g-3 mt-1" aria-label="Dashboard metrics">

                <!-- Revenue -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="metric-card metric-primary">

                        <div class="metric-top">
                            <span class="metric-label">
                                Revenue
                            </span>

                            <span class="metric-icon">
                                <i class="bi bi-currency-dollar" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="metric-value">
                            ${{ number_format($revenue, 2) }}
                        </div>

                        <div class="metric-meta">
                            <span class="text-success">
                                Total
                            </span>

                            <span>
                                all orders
                            </span>
                        </div>

                    </article>
                </div>


                <!-- Orders -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="metric-card metric-success">

                        <div class="metric-top">
                            <span class="metric-label">
                                Orders
                            </span>

                            <span class="metric-icon">
                                <i class="bi bi-bag-check" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="metric-value">
                            {{ number_format($orders) }}
                        </div>

                        <div class="metric-meta">
                            <span class="text-success">
                                Total
                            </span>

                            <span>
                                orders placed
                            </span>
                        </div>

                    </article>
                </div>


                <!-- Customers -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="metric-card metric-warning">

                        <div class="metric-top">
                            <span class="metric-label">
                                Customers
                            </span>

                            <span class="metric-icon">
                                <i class="bi bi-people" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="metric-value">
                            {{ number_format($customers) }}
                        </div>

                        <div class="metric-meta">
                            <span class="text-success">
                                Total
                            </span>

                            <span>
                                registered users
                            </span>
                        </div>

                    </article>
                </div>


                <!-- Products -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="metric-card metric-danger">

                        <div class="metric-top">
                            <span class="metric-label">
                                Products
                            </span>

                            <span class="metric-icon">
                                <i class="bi bi-box-seam" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="metric-value">
                            {{ number_format($products) }}
                        </div>

                        <div class="metric-meta">
                            <span class="text-success">
                                Total
                            </span>

                            <span>
                                products
                            </span>
                        </div>

                    </article>
                </div>

            </section>


            <!-- Charts & Activity -->
            <section class="row g-3 mt-1">

                <!-- Sales Performance -->
                <div class="col-12 col-xl-8">

                    <div class="panel">

                        <div class="panel-header">

                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-graph-up-arrow" aria-hidden="true"></i>

                                    <span>
                                        Sales Performance
                                    </span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Monthly revenue for {{ $currentYear }}.
                                </p>

                            </div>

                            <a class="btn btn-light btn-sm" href="{{ route('reports.index') }}">
                                View Details
                            </a>

                        </div>


                        <!-- Dynamic Sales Chart -->
                        <div class="chart-bars" aria-label="Monthly sales performance chart">

                            @php
                                $months = [
                                    1 => 'Jan',
                                    2 => 'Feb',
                                    3 => 'Mar',
                                    4 => 'Apr',
                                    5 => 'May',
                                    6 => 'Jun',
                                    7 => 'Jul',
                                    8 => 'Aug',
                                    9 => 'Sep',
                                    10 => 'Oct',
                                    11 => 'Nov',
                                    12 => 'Dec',
                                ];
                            @endphp


                            @foreach($months as $monthNumber => $monthName)

                                <div
                                    class="chart-column"
                                    title="{{ $monthName }}: ${{ number_format($monthlySales[$monthNumber], 2) }}"
                                >

                                    <span
                                        style="height: {{ $monthlyPercentages[$monthNumber] }}%;"
                                    ></span>

                                    <small>
                                        {{ $monthName }}
                                    </small>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>


                <!-- Dashboard Activity -->
                <div class="col-12 col-xl-4">

                    <div class="panel h-100">

                        <div class="panel-header">

                            <div>

                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-activity" aria-hidden="true"></i>

                                    <span>
                                        Dashboard Activity
                                    </span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Current workspace information.
                                </p>

                            </div>

                        </div>


                        <div class="activity-list">

                            <!-- Revenue -->
                            <div class="activity-item">

                                <span class="activity-dot bg-primary"></span>

                                <div>

                                    <p class="mb-1 fw-semibold">
                                        Total Revenue
                                    </p>

                                    <p class="text-muted small mb-0">
                                        ${{ number_format($revenue, 2) }} generated from orders.
                                    </p>

                                </div>

                            </div>


                            <!-- Orders -->
                            <div class="activity-item">

                                <span class="activity-dot bg-success"></span>

                                <div>

                                    <p class="mb-1 fw-semibold">
                                        Total Orders
                                    </p>

                                    <p class="text-muted small mb-0">
                                        {{ number_format($orders) }} orders are recorded.
                                    </p>

                                </div>

                            </div>


                            <!-- Customers -->
                            <div class="activity-item">

                                <span class="activity-dot bg-warning"></span>

                                <div>

                                    <p class="mb-1 fw-semibold">
                                        Customers
                                    </p>

                                    <p class="text-muted small mb-0">
                                        {{ number_format($customers) }} users are registered.
                                    </p>

                                </div>

                            </div>


                            <!-- Products -->
                            <div class="activity-item">

                                <span class="activity-dot bg-danger"></span>

                                <div>

                                    <p class="mb-1 fw-semibold">
                                        Products
                                    </p>

                                    <p class="text-muted small mb-0">
                                        {{ number_format($products) }} products are available.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- Recent Users Table -->
            <section class="panel mt-3">

                <div class="panel-header">

                    <div>

                        <h2 class="h5 mb-1 section-title">

                            <i class="bi bi-people" aria-hidden="true"></i>

                            <span>
                                Recent Users
                            </span>

                        </h2>

                        <p class="text-muted mb-0">
                            Latest users registered in the system.
                        </p>

                    </div>


                    <a
                        class="btn btn-outline-secondary btn-sm"
                        href="#"
                    >
                        Manage Users
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead>

                        <tr>

                            <th scope="col">
                                User
                            </th>

                            <th scope="col">
                                Email
                            </th>

                            <th scope="col">
                                Role
                            </th>

                            <th scope="col">
                                Status
                            </th>

                            <th scope="col">
                                Joined
                            </th>

                            <th scope="col" class="text-end">
                                Action
                            </th>

                        </tr>

                        </thead>


                        <tbody>

                        @forelse($recentUsers as $user)

                            <tr>

                                <!-- User -->
                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        <img
                                            class="avatar-img avatar-sm"
                                            src="{{ asset('assets/images/avatar/avatar.jpg') }}"
                                            alt="{{ $user->name }}"
                                        >

                                        <div>

                                            <p class="fw-semibold mb-0">
                                                {{ $user->name }}
                                            </p>

                                            <p class="text-muted small mb-0">
                                                User ID: #{{ $user->id }}
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                <!-- Email -->
                                <td>
                                    {{ $user->email }}
                                </td>


                                <!-- Role -->
                                <td>

                                    @if(isset($user->role))
                                        {{ ucfirst($user->role) }}
                                    @else
                                        User
                                    @endif

                                </td>


                                <!-- Status -->
                                <td>

                                    @if(isset($user->status))

                                        @if($user->status == 1 || $user->status === 'active')

                                            <span class="badge text-bg-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge text-bg-secondary">
                                                Inactive
                                            </span>

                                        @endif

                                    @else

                                        <span class="badge text-bg-success">
                                            Active
                                        </span>

                                    @endif

                                </td>


                                <!-- Joined -->
                                <td>

                                    {{ $user->created_at
                                        ? $user->created_at->format('M d, Y')
                                        : '-' }}

                                </td>


                                <!-- Action -->
                                <td class="text-end">

                                    <a
                                        class="btn btn-light btn-sm"
                                        href="#"
                                    >
                                        View
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center text-muted py-4"
                                >
                                    No users found.
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </div>
    </main>

@endsection
