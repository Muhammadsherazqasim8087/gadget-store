@extends('frontend.layouts.app')
@section('content')

    <!-- Bestseller Products Start -->
    <div class="container-fluid products pt-5">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Bestseller Products</h4>
                <p class="mb-0 wow fadeInUp" data-wow-delay="0.2s">
                    Explore our top-selling electronic items highly rated by customers.
                </p>
            </div>
            <div class="row g-4">
                @forelse($bestsellers as $product)
                    <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="products-mini-item border h-100 d-flex flex-column justify-content-between">
                            <div class="row g-0">
                                <div class="col-5">
                                    <div class="products-mini-img border-end h-100 position-relative">
                                        <img src="{{ asset('images/product/' . $product->image) }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="{{ $product->name }}">
                                        <div class="products-mini-icon rounded-circle bg-primary">
                                            <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="products-mini-content p-3">
                                        <a href="#" class="d-block mb-2 text-muted">
                                            {{ $product->category->name ?? 'General' }}
                                        </a>
                                        <a href="#" class="d-block h4 text-truncate" title="{{ $product->name }}">
                                            {{ $product->name }}
                                        </a>
                                        @if(!empty($product->old_price))
                                            <del class="me-2 fs-5 text-muted">${{ number_format($product->old_price, 2) }}</del>
                                        @endif
                                        <span class="text-primary fs-5 fw-bold">${{ number_format($product->price, 2) }}</span>
                                    </div>
                                </div>
                            </div>


                            <!-- Add To Cart Form -->
                            <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary border-secondary rounded-pill py-2 px-4">
                                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                </button>
                            </form>


                            <div class="products-mini-add border-top p-3 d-flex align-items-center justify-content-between">
{{--                                <a href="#" class="btn btn-primary border-secondary rounded-pill py-2 px-4">--}}
{{--                                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart--}}
{{--                                </a>--}}
                                <div class="d-flex">
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                        <span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span>
                                    </a>
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0">
                                        <span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">No Bestseller Products Available.</h4>
                    </div>
                    @endforelse

                        <!-- Pagination Links -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-center">
                                {{ $bestsellers->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
            </div>
        </div>
    </div>
    <!-- Bestseller Products End -->

@endsection
