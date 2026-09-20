@extends('frontend.layouts.app')
@section('content')

    @include('frontend.partials.services')
    @include('frontend.partials.productsoffer')

    <!-- Shop Page Start -->
    <div class="container-fluid shop py-5">
        <div class="container py-5">

            <!-- Success / Error Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">

                <!-- Left Sidebar Start -->
                <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="sidebar">

                        <!-- 1. Dynamic Products Categories Widget -->
                        <div class="product-categories mb-4">
                            <h4>Products Categories</h4>
                            <ul class="list-unstyled">
                                <li>
                                    <div class="categories-item">
                                        <a href="{{ route('shop.index') }}" class="text-dark {{ !request('category') ? 'fw-bold text-primary' : '' }}">
                                            <i class="fas fa-apple-alt text-secondary me-2"></i> All Categories
                                        </a>
                                    </div>
                                </li>
                                @foreach($categories as $category)
                                    <li>
                                        <div class="categories-item d-flex justify-content-between align-items-center">
                                            <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $category->slug])) }}"
                                               class="text-dark {{ request('category') == $category->slug ? 'fw-bold text-primary' : '' }}">
                                                <i class="fas fa-apple-alt text-secondary me-2"></i> {{ $category->name }}
                                            </a>
                                            <span>({{ $category->products_count }})</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- 2. Dynamic Price Filter Widget -->
                        <div class="price mb-4">
                            <h4 class="mb-2">Price Filter</h4>
                            <form action="{{ route('shop.index') }}" method="GET" id="priceFilterForm">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                                @if(request('sort'))
                                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                                @endif

                                <input type="range" class="form-range w-100" id="rangeInput" name="price_range"
                                       min="0" max="{{ $maxPrice }}"
                                       value="{{ request('price_range', $maxPrice) }}"
                                       onchange="document.getElementById('priceFilterForm').submit()"
                                       oninput="amount.value = rangeInput.value">

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span>Max Price: $<output id="amount" name="amount">{{ request('price_range', $maxPrice) }}</output></span>
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Filter</button>
                                </div>
                            </form>
                        </div>

                        <!-- 3. Dynamic Featured Products Widget -->
                        <div class="featured-product mb-4">
                            <h4 class="mb-3">Featured products</h4>
                            @foreach($featuredProducts as $featured)
                                <div class="featured-product-item d-flex mb-3 align-items-center">
                                    <div class="rounded me-3" style="width: 80px; height: 80px; flex-shrink: 0;">
                                        <img src="{{ asset('images/product/' . $featured->image) }}" class="img-fluid rounded w-100 h-100" style="object-fit: cover;" alt="{{ $featured->name }}">
                                    </div>
                                    <div>
                                        <h6 class="mb-1 text-truncate" style="max-width: 130px;">
                                            <a href="#" class="text-dark text-decoration-none">{{ $featured->name }}</a>
                                        </h6>
                                        <div class="d-flex mb-1 text-secondary">
                                            <i class="fa fa-star text-primary"></i>
                                            <i class="fa fa-star text-primary"></i>
                                            <i class="fa fa-star text-primary"></i>
                                            <i class="fa fa-star text-primary"></i>
                                            <i class="fa fa-star text-primary"></i>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h6 class="fw-bold me-2 mb-0">${{ number_format($featured->price, 2) }}</h6>
                                            @if(!empty($featured->old_price))
                                                <small class="text-danger text-decoration-line-through">${{ number_format($featured->old_price, 2) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- 4. Sidebar Banner -->
                        <a href="#">
                            <div class="position-relative mb-4">
                                <img src="{{ asset('frontend/img/product-banner-2.jpg') }}" class="img-fluid w-100 rounded" alt="Offer Banner">
                                <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4" style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                                    <h5 class="display-6 text-primary">SALE</h5>
                                    <h4 class="text-secondary">Get UP To 50% Off</h4>
                                    <span class="btn btn-primary rounded-pill px-4">Shop Now</span>
                                </div>
                            </div>
                        </a>

                        <!-- 5. Product Tags Widget -->
                        <div class="product-tags py-2 mb-4">
                            <h4 class="mb-3">PRODUCT TAGS</h4>
                            <div class="product-tags-items bg-light rounded p-3 d-flex flex-wrap gap-1">
                                <a href="{{ route('shop.index', ['search' => 'New']) }}" class="border rounded py-1 px-2 mb-1 text-dark">New</a>
                                <a href="{{ route('shop.index', ['search' => 'Brand']) }}" class="border rounded py-1 px-2 mb-1 text-dark">Brand</a>
                                <a href="{{ route('shop.index', ['search' => 'Laptop']) }}" class="border rounded py-1 px-2 mb-1 text-dark">Laptops</a>
                                <a href="{{ route('shop.index', ['search' => 'Phone']) }}" class="border rounded py-1 px-2 mb-1 text-dark">Phone</a>
                                <a href="{{ route('shop.index', ['search' => 'Camera']) }}" class="border rounded py-1 px-2 mb-1 text-dark">Camera</a>
                                <a href="{{ route('shop.index', ['search' => 'TV']) }}" class="border rounded py-1 px-2 mb-1 text-dark">Television</a>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Left Sidebar End -->

                <!-- Right Content Area Start -->
                <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">

                    <!-- Top Banner -->
                    <div class="rounded mb-4 position-relative">
                        <img src="{{ asset('frontend/img/product-banner-3.jpg') }}" class="img-fluid rounded w-100" style="height: 250px; object-fit: cover;" alt="Banner">
                        <div class="position-absolute rounded d-flex flex-column align-items-center justify-content-center text-center" style="width: 100%; height: 250px; top: 0; left: 0; background: rgba(242, 139, 0, 0.3);">
                            <h4 class="display-5 text-primary">SALE</h4>
                            <h3 class="display-4 text-white mb-4">Get UP To 50% Off</h3>
                            <a href="#" class="btn btn-primary rounded-pill">Shop Now</a>
                        </div>
                    </div>

                    <!-- Dynamic Search & Sort Section -->
                    <div class="row g-4 mb-4 align-items-center">
                        <!-- Search Form -->
                        <div class="col-xl-7">
                            <form action="{{ route('shop.index') }}" method="GET" id="searchForm">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('price_range'))
                                    <input type="hidden" name="price_range" value="{{ request('price_range') }}">
                                @endif
                                @if(request('sort'))
                                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                                @endif

                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" name="search" class="form-control p-3" placeholder="Search products..." value="{{ request('search') }}" aria-describedby="search-icon-1">
                                    <button type="submit" id="search-icon-1" class="input-group-text p-3 border-0 bg-primary text-white">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Sorting Dropdown -->
                        <div class="col-xl-3 text-end">
                            <form action="{{ route('shop.index') }}" method="GET" id="sortForm">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('price_range'))
                                    <input type="hidden" name="price_range" value="{{ request('price_range') }}">
                                @endif
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif

                                <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between align-items-center">
                                    <label for="electronics" class="mb-0 me-2">Sort By:</label>
                                    <select id="electronics" name="sort" class="border-0 form-select-sm bg-light me-3" onchange="document.getElementById('sortForm').submit()">
                                        <option value="newness" {{ request('sort') == 'newness' ? 'selected' : '' }}>Newness</option>
                                        <option value="low-high" {{ request('sort') == 'low-high' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="high-low" {{ request('sort') == 'high-low' ? 'selected' : '' }}>Price: High to Low</option>
                                    </select>
                                </div>
                            </form>
                        </div>

                        <!-- View Switcher -->
                        <div class="col-lg-4 col-xl-2">
                            <ul class="nav nav-pills d-inline-flex text-center py-2 px-2 rounded bg-light mb-0">
                                <li class="nav-item me-2">
                                    <a class="bg-light active p-2 d-inline-block" data-bs-toggle="pill" href="#tab-5">
                                        <i class="fas fa-th fa-2x text-primary"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="bg-light p-2 d-inline-block" data-bs-toggle="pill" href="#tab-6">
                                        <i class="fas fa-bars fa-2x text-primary"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Dynamic Products Grid Start -->
                    <div class="tab-content">
                        <!-- Grid View Tab -->
                        <div id="tab-5" class="tab-pane fade show p-0 active">
                            <div class="row g-4 product">

                                @forelse($products as $product)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="product-item rounded border d-flex flex-column h-100 wow fadeInUp" data-wow-delay="0.1s">
                                            <div class="product-item-inner">
                                                <div class="product-item-inner-item position-relative">
                                                    <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid w-100 rounded-top" style="height: 200px; object-fit: cover;" alt="{{ $product->name }}">
                                                    <div class="product-new position-absolute top-0 start-0 bg-primary text-white px-2 py-1 m-2 rounded">New</div>
                                                    <div class="product-details">
                                                        <a href="#"><i class="fa fa-eye fa-1x"></i></a>
                                                    </div>
                                                </div>
                                                <div class="text-center rounded-bottom p-4">
                                                    <a href="#" class="d-block mb-2 text-muted">
                                                        {{ $product->category->name ?? 'General' }}
                                                    </a>
                                                    <a href="#" class="d-block h4 text-dark text-truncate">{{ $product->name }}</a>
                                                    <div class="mt-2">
                                                        @if(!empty($product->old_price))
                                                            <del class="me-2 fs-5 text-muted">${{ number_format($product->old_price, 2) }}</del>
                                                        @endif
                                                        <span class="text-primary fs-5 fw-bold">${{ number_format($product->price, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="product-item-add border-top text-center p-4 pt-0 mt-auto">
                                                <!-- Add To Cart Form Grid View -->
                                                <form action="{{ route('cart.add') }}" method="POST" class="my-3">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary border-secondary rounded-pill py-2 px-4">
                                                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                                    </button>
                                                </form>

                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex text-primary">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <a href="#" class="text-primary d-flex align-items-center justify-content-center">
                                                            <span class="rounded-circle btn-sm-square border p-2"><i class="fas fa-random"></i></span>
                                                        </a>
                                                        <a href="#" class="text-primary d-flex align-items-center justify-content-center">
                                                            <span class="rounded-circle btn-sm-square border p-2"><i class="fas fa-heart"></i></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center py-5">
                                        <h4 class="text-muted">No products found matching your search or filters.</h4>
                                        <a href="{{ route('shop.index') }}" class="btn btn-primary rounded-pill mt-3 px-4">Reset All Filters</a>
                                    </div>
                                @endforelse

                            </div>
                        </div>

                        <!-- List View Tab -->
                        <div id="tab-6" class="tab-pane fade p-0">
                            <div class="row g-4 product">
                                @forelse($products as $product)
                                    <div class="col-12">
                                        <div class="product-item rounded border p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                                            <img src="{{ asset('images/product/' . $product->image) }}" class="rounded" style="width: 150px; height: 120px; object-fit: cover;" alt="{{ $product->name }}">
                                            <div class="flex-grow-1 ms-3">
                                                <small class="text-muted d-block">{{ $product->category->name ?? 'General' }}</small>
                                                <h4 class="text-dark mb-2">{{ $product->name }}</h4>
                                                <p class="text-muted mb-0 small">{{ Str::limit($product->short_description ?? $product->description, 100) }}</p>
                                            </div>
                                            <div class="text-end pe-3">
                                                <div class="mb-2">
                                                    @if(!empty($product->old_price))
                                                        <del class="me-2 text-muted">${{ number_format($product->old_price, 2) }}</del>
                                                    @endif
                                                    <span class="text-primary fs-5 fw-bold">${{ number_format($product->price, 2) }}</span>
                                                </div>

                                                <!-- Add To Cart Form List View -->
                                                <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary border-secondary rounded-pill py-2 px-4">
                                                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center py-5">
                                        <h4 class="text-muted">No products found matching your search or filters.</h4>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <!-- Products Grid End -->

                    <!-- Pagination Links -->
                    <div class="col-12 mt-5">
                        <div class="d-flex justify-content-center">
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
                <!-- Right Content Area End -->

            </div>
        </div>
    </div>
    <!-- Shop Page End -->

@endsection
