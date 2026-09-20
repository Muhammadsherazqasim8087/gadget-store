@extends('frontend.layouts.app')
@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show container mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Carousel Start -->
    <div class="container-fluid carousel bg-light px-0">
        <div class="row g-0 justify-content-end">
            <div class="col-12 col-lg-7 col-xl-9">
                <div class="header-carousel owl-carousel bg-light py-5">
                    <div class="row g-0 header-carousel-item align-items-center">
                        <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                            <img src="{{ asset('frontend/img/carousel-1.png') }}" class="img-fluid w-100" alt="Slider 1">
                        </div>
                        <div class="col-xl-6 carousel-content p-4">
                            <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s" style="letter-spacing: 3px;">Save Up To $400</h4>
                            <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">On Selected Laptops & Desktop</h1>
                            <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">Terms and Condition Apply</p>
                            <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s" href="{{ route('shop.index') }}">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Header Banner Special Offer Product -->
            <div class="col-12 col-lg-5 col-xl-3 wow fadeInRight" data-wow-delay="0.1s">
                <div class="carousel-header-banner h-100">
                    <img src="{{ asset('frontend/img/header-img.jpg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Banner">
                    <div class="carousel-banner-offer">
                        <p class="bg-primary text-white rounded fs-5 py-2 px-4 mb-0 me-3">Special Offer</p>
                    </div>
                    @if(isset($specialOfferProduct))
                        <div class="carousel-banner">
                            <div class="carousel-banner-content text-center p-4">
                                <a href="#" class="d-block mb-2">{{ $specialOfferProduct->category->name ?? 'Category' }}</a>
                                <a href="{{ route('product.show', ['slug' => $specialOfferProduct->slug]) }}" class="d-block text-white fs-3 text-truncate">
                                    {{ $specialOfferProduct->name }}
                                </a>
                                @if($specialOfferProduct->old_price)
                                    <del class="me-2 text-white fs-5">${{ number_format($specialOfferProduct->old_price, 2) }}</del>
                                @endif
                                <span class="text-primary fs-5">${{ number_format($specialOfferProduct->price, 2) }}</span>
                            </div>

                            <form action="{{ route('cart.add') }}" method="POST" class="text-center pb-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $specialOfferProduct->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary rounded-pill py-2 px-4">
                                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Services Partial Include -->
    @include('frontend.partials.services')

    <!-- Products Offer Start -->
    <div class="container-fluid bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <a href="{{ route('shop.index') }}" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">Find The Best Electronics for You!</p>
                            <h3 class="text-primary">Smart Devices</h3>
                            <h1 class="display-3 text-secondary mb-0">40% <span class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="{{ asset('frontend/img/product-1.png') }}" class="img-fluid" style="max-height: 150px;" alt="Offer">
                    </a>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                    <a href="{{ route('shop.index') }}" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">Find The Best Accessories!</p>
                            <h3 class="text-primary">Smart Accessories</h3>
                            <h1 class="display-3 text-secondary mb-0">20% <span class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="{{ asset('frontend/img/product-2.png') }}" class="img-fluid" style="max-height: 150px;" alt="Offer">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Products Start -->
    <div class="container-fluid product py-5">
        <div class="container py-5">
            <div class="tab-class">
                <div class="row g-4">
                    <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
                        <h1>Our Products</h1>
                    </div>
                    <div class="col-lg-8 text-end wow fadeInRight" data-wow-delay="0.1s">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-1">
                                    <span class="text-dark" style="width: 130px;">All Products</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex py-2 mx-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-2">
                                    <span class="text-dark" style="width: 130px;">New Arrivals</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-3">
                                    <span class="text-dark" style="width: 130px;">Featured</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-4">
                                    <span class="text-dark" style="width: 130px;">Top Selling</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    <!-- Tab 1: All Products -->
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            @forelse($products as $product)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded border d-flex flex-column h-100 wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="product-item-inner">
                                            <div class="product-item-inner-item position-relative">
                                                <a href="{{ route('product.show', ['slug' => $product->slug]) }}">
                                                    <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                                </a>
                                                <div class="product-new position-absolute top-0 start-0 bg-primary text-white px-2 py-1 m-2 rounded">New</div>
                                                <div class="product-details">
                                                    <a href="{{ route('product.show', ['slug' => $product->slug]) }}"><i class="fa fa-eye fa-1x"></i></a>
                                                </div>
                                            </div>
                                            <div class="text-center rounded-bottom p-4">
                                                <a href="#" class="d-block text-muted mb-2">{{ $product->category->name ?? 'General' }}</a>
                                                <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="d-block h5 text-truncate mb-2">{{ $product->name }}</a>
                                                <div class="price-box">
                                                    @if($product->old_price)
                                                        <del class="me-2 text-muted fs-6">${{ number_format($product->old_price, 2) }}</del>
                                                    @endif
                                                    <span class="text-primary fw-bold fs-5">${{ number_format($product->price, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="product-item-add border-top text-center p-4 pt-0 mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST" class="my-3">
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
                                <div class="col-12 text-center py-4"><p class="text-muted">No products available.</p></div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Tab 2: New Arrivals -->
                    <div id="tab-2" class="tab-pane fade p-0">
                        <div class="row g-4">
                            @foreach($newArrivals as $product)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded border d-flex flex-column h-100">
                                        <div class="text-center p-4">
                                            <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid mb-2" style="height: 180px; object-fit: cover;" alt="{{ $product->name }}">
                                            <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="d-block h5 text-truncate">{{ $product->name }}</a>
                                            <span class="text-primary fw-bold fs-5">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <div class="text-center p-3 mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Add To Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tab 3: Featured Products -->
                    <div id="tab-3" class="tab-pane fade p-0">
                        <div class="row g-4">
                            @foreach($featuredProducts as $product)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded border d-flex flex-column h-100">
                                        <div class="text-center p-4">
                                            <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid mb-2" style="height: 180px; object-fit: cover;" alt="{{ $product->name }}">
                                            <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="d-block h5 text-truncate">{{ $product->name }}</a>
                                            <span class="text-primary fw-bold fs-5">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <div class="text-center p-3 mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Add To Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tab 4: Top Selling -->
                    <div id="tab-4" class="tab-pane fade p-0">
                        <div class="row g-4">
                            @foreach($topSellingProducts as $product)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded border d-flex flex-column h-100">
                                        <div class="text-center p-4">
                                            <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid mb-2" style="height: 180px; object-fit: cover;" alt="{{ $product->name }}">
                                            <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="d-block h5 text-truncate">{{ $product->name }}</a>
                                            <span class="text-primary fw-bold fs-5">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <div class="text-center p-3 mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Add To Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Products End -->

    <!-- Product List Mini Carousel Start -->
    <div class="container-fluid products productList overflow-hidden">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                <h4 class="text-primary border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp" data-wow-delay="0.1s">Products</h4>
                <h1 class="mb-0 display-3 wow fadeInUp" data-wow-delay="0.3s">All Product Items</h1>
            </div>

            <div class="row g-4">
                @foreach($miniProducts as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="productImg-item products-mini-item border rounded">
                            <div class="row g-0">
                                <div class="col-5">
                                    <div class="products-mini-img border-end h-100">
                                        <img src="{{ asset('images/product/' . $item->image) }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="{{ $item->name }}">
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="products-mini-content p-3">
                                        <a href="#" class="d-block mb-2 text-muted">{{ $item->category->name ?? 'Category' }}</a>
                                        <a href="{{ route('product.show', ['slug' => $item->slug]) }}" class="d-block h5 text-truncate">{{ $item->name }}</a>
                                        @if($item->old_price)
                                            <del class="me-2 fs-6 text-muted">${{ number_format($item->old_price, 2) }}</del>
                                        @endif
                                        <span class="text-primary fs-5 fw-bold">${{ number_format($item->price, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="products-mini-add border-top p-3 text-center">
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary border-secondary rounded-pill py-2 px-4">
                                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Product List Mini Carousel End -->

@endsection
