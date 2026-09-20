@extends('frontend.layouts.app')

@section('content')

    <a href="{{ route('checkout') }}">
        Checkout
    </a>
    <!-- Cart Page Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">

            <div class="table-responsive">

                <table class="table">

                    <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Model</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                        <th scope="col">Handle</th>
                    </tr>
                    </thead>


                    <tbody>

                    @if($cartItem->count() > 0)

                        @foreach($cartItem as $item)

                            <tr>

                                <!-- Product Name -->
                                <th scope="row">

                                    <p class="mb-0 py-4">
                                        {{ $item->product->name }}
                                    </p>

                                </th>


                                <!-- Product Model -->
                                <td>

                                    <p class="mb-0 py-4">
                                        {{ $item->product->slug }}
                                    </p>

                                </td>


                                <!-- Product Price -->
                                <td>

                                    <p class="mb-0 py-4">
                                        ${{ number_format($item->product->price, 2) }}
                                    </p>

                                </td>


                                <!-- Quantity -->
                                <td>

                                    <div class="input-group quantity py-4"
                                         style="width: 100px;">

                                        <div class="input-group-btn">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-minus rounded-circle bg-light border">

                                                <i class="fa fa-minus"></i>

                                            </button>

                                        </div>


                                        <input
                                            type="text"
                                            class="form-control form-control-sm text-center border-0"
                                            value="{{ $item->quantity }}"
                                            readonly>


                                        <div class="input-group-btn">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-plus rounded-circle bg-light border">

                                                <i class="fa fa-plus"></i>

                                            </button>

                                        </div>

                                    </div>

                                </td>


                                <!-- Product Total -->
                                <td>

                                    <p class="mb-0 py-4">

                                        ${{ number_format(
                                        $item->product->price * $item->quantity,
                                        2
                                    ) }}

                                    </p>

                                </td>


                                <!-- Remove Button -->
                                <td class="py-4">

                                    <button
                                        type="button"
                                        class="btn btn-md rounded-circle bg-light border">

                                        <i class="fa fa-times text-danger"></i>

                                    </button>

                                </td>

                            </tr>

                        @endforeach


                    @else

                        <!-- Empty Cart -->
                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <h4>
                                    Your Cart is Empty
                                </h4>

                                <p class="text-muted">
                                    You have no products in your cart.
                                </p>

                            </td>

                        </tr>

                    @endif

                    </tbody>

                </table>

            </div>


            <!-- Coupon -->
            <div class="mt-5">

                <input
                    type="text"
                    class="border-0 border-bottom rounded me-5 py-3 mb-4"
                    placeholder="Coupon Code">


                <button
                    class="btn btn-primary rounded-pill px-4 py-3"
                    type="button">

                    Apply Coupon

                </button>

            </div>


            <!-- Cart Total -->
            <div class="row g-4 justify-content-end">

                <div class="col-8"></div>


                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">

                    <div class="bg-light rounded">


                        <!-- Subtotal -->
                        <div class="p-4">

                            <h1 class="display-6 mb-4">

                                Cart
                                <span class="fw-normal">
                                Total
                            </span>

                            </h1>


                            <div class="d-flex justify-content-between mb-4">

                                <h5 class="mb-0 me-4">
                                    Subtotal:
                                </h5>


                                <p class="mb-0">

                                    ${{ number_format($subTotal, 2) }}

                                </p>

                            </div>


                            <!-- Shipping -->
                            <div class="d-flex justify-content-between">

                                <h5 class="mb-0 me-4">
                                    Shipping
                                </h5>


                                <div>

                                    <p class="mb-0">
                                        Flat rate: $3.00
                                    </p>

                                </div>

                            </div>


                            <p class="mb-0 text-end">
                                Shipping to Pakistan.
                            </p>

                        </div>


                        <!-- Final Total -->
                        <div
                            class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">


                            <h5 class="mb-0 ps-4 me-4">
                                Total
                            </h5>


                            <p class="mb-0 pe-4">

                                ${{ number_format($subTotal + 3, 2) }}

                            </p>

                        </div>


                        <!-- Checkout Button -->
                        <a href="{{route('checkout')}}"

                            class="btn btn-primary rounded-pill px-4 py-3 text-uppercase mb-4 ms-4"
                            type="button">

                            Proceed Checkout


                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>
    <!-- Cart Page End -->


@endsection
