@extends('frontend.layouts.app')
@section('content')

    <!-- Single Product Detail Section Start -->
    <div class="col-lg-7 col-xl-9 wow fadeInUp" data-wow-delay="0.1s">
        <div class="row g-4 single-product">
            <!-- Product Image / Carousel Gallery -->
            <div class="col-xl-6">
                @php
                    $imgPath = ($product->image && file_exists(public_path('images/product/' . $product->image)))
                                ? asset('images/product/' . $product->image)
                                : asset('images/product/default.jpg');
                @endphp

                <div class="single-carousel owl-carousel">
                    <div class="single-item" data-dot="<img class='img-fluid' src='{{ $imgPath }}' alt='{{ $product->name }}'>">
                        <div class="single-inner bg-light rounded">
                            <img src="{{ $imgPath }}" class="img-fluid rounded w-100" alt="{{ $product->name }}" style="max-height: 450px; object-fit: contain;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Information & Details -->
            <div class="col-xl-6">
                <h4 class="fw-bold mb-3">{{ $product->name }}</h4>
                <p class="mb-3">{{ $product->description }}</p>
                <h5 class="fw-bold mb-3">${{ number_format($product->price, 2) }}</h5>
                <div class="d-flex mb-4">
                    <i class="fa fa-star text-secondary"></i>
                    <i class="fa fa-star text-secondary"></i>
                    <i class="fa fa-star text-secondary"></i>
                    <i class="fa fa-star text-secondary"></i>
                    <i class="fa fa-star"></i>
                </div>

                <div class="mb-3">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">

                        <button type="submit" class="btn btn-primary d-inline-block rounded text-white py-2 px-4">
                            <i class="fa fa-shopping-cart me-2"></i> Add To Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Single Product Detail Section End -->

@endsection
