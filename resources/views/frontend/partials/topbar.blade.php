<!-- Topbar Start -->
<div class="container-fluid px-5 d-none border-bottom d-lg-block">
    <div class="row gx-0 align-items-center">
        <div class="col-lg-4 text-center text-lg-start mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="#" class="text-muted me-2"> Help</a><small> / </small>
                <a href="#" class="text-muted mx-2"> Support</a><small> / </small>
                <a href="{{route('contact.index')}}" class="text-muted ms-2"> Contact</a>
            </div>
        </div>
        <div class="col-lg-4 text-center d-flex align-items-center justify-content-center">
            <small class="text-dark">Call Us:</small>
            <a href="tel:+0121234567890" class="text-muted ms-1">03447118087</a>
        </div>

        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <!-- Currency Dropdown -->
                <div class="dropdown me-2">
                    <a href="#" class="dropdown-toggle text-muted" data-bs-toggle="dropdown"><small>USD</small></a>
                    <div class="dropdown-menu rounded">
                        <a href="#" class="dropdown-item"> Euro</a>
                        <a href="#" class="dropdown-item"> Dollar</a>
                    </div>
                </div>

                <!-- Language Dropdown -->
                <div class="dropdown mx-2">
                    <a href="#" class="dropdown-toggle text-muted" data-bs-toggle="dropdown"><small>English</small></a>
                    <div class="dropdown-menu rounded">
                        <a href="#" class="dropdown-item"> English</a>
                        <a href="#" class="dropdown-item"> Turkish</a>
                        <a href="#" class="dropdown-item"> Spanish</a>
                        <a href="#" class="dropdown-item"> Italian</a>
                    </div>
                </div>

                <!-- Account / Authentication Dropdown -->
                <div class="dropdown ms-2">
                    <a href="#" class="dropdown-toggle text-muted" data-bs-toggle="dropdown">
                        <small>
                            <i class="fa fa-user me-1"></i>
                            {{ Auth::check() ? Auth::user()->name : 'My Account' }}
                        </small>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end rounded shadow-sm">
                        @guest
                            <a href="{{ route('login') }}" class="dropdown-item"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
                            <a href="{{ route('register') }}" class="dropdown-item"><i class="fas fa-user-plus me-2"></i> Register</a>
                        @else
                            <a href="#" class="dropdown-item"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                            <a href="#" class="dropdown-item"><i class="fas fa-heart me-2"></i> Wishlist</a>
                            <a href="#" class="dropdown-item"><i class="fas fa-cog me-2"></i> Account Settings</a>
                            <hr class="dropdown-divider">

                            <!-- Logout Form -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger border-0 bg-transparent">
                                    <i class="fas fa-sign-out-alt me-2"></i> Log Out
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4 d-none d-lg-block">
    <div class="row gx-0 align-items-center text-center">
        <!-- Logo -->
        <div class="col-md-4 col-lg-3 text-center text-lg-start">
            <div class="d-inline-flex align-items-center">
                <a href="{{ route('home') }}" class="navbar-brand p-0">
                    <h1 class="display-5 text-primary m-0"><i class="fas fa-shopping-bag text-secondary me-2"></i>Electro</h1>
                </a>
            </div>
        </div>

        <!-- Dynamic Search & Category Form -->
        <div class="col-md-4 col-lg-6 text-center">
            <div class="position-relative ps-4">
                <form action="{{ route('search') }}" method="GET" class="d-flex border rounded-pill">

                    <!-- Search Input -->
                    <input class="form-control border-0 rounded-pill w-100 py-3 ps-4"
                           type="text"
                           name="query"
                           value="{{ request('query') }}"
                           placeholder="Search Looking For?">

                    <!-- Dynamic Categories Dropdown -->
                    <select name="category_id" class="form-select text-dark border-0 border-start rounded-0 p-3" style="width: 200px;">
                        <option value="">All Categories</option>
                        @if(isset($globalCategories) && $globalCategories->count() > 0)
                            @foreach($globalCategories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary rounded-pill py-3 px-5 border-0">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Header Action Icons -->
        <div class="col-md-4 col-lg-3 text-center text-lg-end">
            <div class="d-inline-flex align-items-center">
                <a href="#" class="text-muted d-flex align-items-center justify-content-center me-3" title="Compare">
                    <span class="rounded-circle btn-md-square border"><i class="fas fa-random"></i></span>
                </a>
                <a href="#" class="text-muted d-flex align-items-center justify-content-center me-3" title="Wishlist">
                    <span class="rounded-circle btn-md-square border"><i class="fas fa-heart"></i></span>
                </a>

                <!-- Cart Link with Badge Count & Live Total -->
                <a href="{{ route('cart.index') }}" class="text-muted d-flex align-items-center justify-content-center position-relative">
                    <span class="rounded-circle btn-md-square border position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        @if(isset($globalCartCount) && $globalCartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                {{ $globalCartCount }}
                            </span>
                        @endif
                    </span>
                    <span class="text-dark ms-2 fw-bold">Rs. {{ number_format($globalCartTotal ?? 0, 2) }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->
