@extends('frontend.layouts.app')

@section('content')

    <!-- Category Header Start -->
    <div class="col-12 mb-4 wow fadeInUp" data-wow-delay="0.1s">
        <h3 class="fw-bold">{{ $category->name }}</h3>
        <p class="text-muted">Showing all products in {{ $category->name }}</p>
        <hr>
    </div>
    <!-- Category Header End -->

    <!-- Category Products Grid Section Start -->
    <div class="col-lg-7 col-xl-9 wow fadeInUp" data-wow-delay="0.1s">
        <div class="row g-4 single-product">

            @forelse($products as $product)
                @php
                    $imgPath = ($product->image && file_exists(public_path('images/product/' . $product->image)))
                                ? asset('images/product/' . $product->image)
                                : asset('images/product/default.jpg');
                @endphp

                    <!-- Product Card Start -->
                <div class="col-md-6 col-xl-4">
                    <div class="single-inner bg-light rounded p-3 h-100 d-flex flex-column justify-content-between">

                        <!-- Product Image -->
                        <div class="text-center mb-3">
                            <a href="{{ route('category.show', $product->slug ?? $product->id) }}">
                                <img src="{{ $imgPath }}"
                                     class="img-fluid rounded w-100"
                                     alt="{{ $product->name }}"
                                     style="max-height: 250px; object-fit: contain;">
                            </a>
                        </div>

                        <!-- Product Information & Details -->
                        <div>
                            <a href="{{ route('category.show', $product->slug ?? $product->id) }}" class="text-decoration-none text-dark">
                                <h5 class="fw-bold mb-2">{{ $product->name }}</h5>
                            </a>

                            <p class="mb-2 text-muted" style="font-size: 0.9rem; height: 40px; overflow: hidden;">
                                {{ Str::limit($product->description, 60) }}
                            </p>

                            <h5 class="fw-bold text-primary mb-2">${{ number_format($product->price, 2) }}</h5>

                            <div class="d-flex mb-3">
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-muted"></i>
                            </div>
                        </div>

                        <!-- Add to Cart Form -->
                        <div class="mt-auto">
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">

                                <button type="submit" class="btn btn-primary w-100 rounded text-white py-2 px-3">
                                    <i class="fa fa-shopping-cart me-2"></i> Add To Cart
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
                <!-- Product Card End -->

            @empty
                <!-- No Products Found State -->
                <div class="col-12 text-center py-5">
                    <div class="bg-light rounded p-5">
                        <i class="fa fa-box-open fa-3x text-muted mb-3"></i>
                        <h4 class="fw-bold">No products found</h4>
                        <p class="text-muted">There are currently no products available in this category.</p>
                    </div>
                </div>
            @endforelse

            <!-- Pagination Links -->
            @if($products->hasPages())
                <div class="col-12 mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
    <!-- Category Products Grid Section End -->

@endsection
