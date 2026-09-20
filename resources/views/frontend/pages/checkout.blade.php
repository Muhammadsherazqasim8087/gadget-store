@extends('frontend.layouts.app')
@section('content')
    @include('frontend.partials.services')
    <!-- Checkout Page Start -->
    <div class="container-fluid bg-light overflow-hidden py-5">
        <div class="container py-5">
            <h1 class="mb-4 wow fadeInUp" data-wow-delay="0.1s">Billing details</h1>

            {{-- Form Submission --}}
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="row g-5">

                    <!-- LEFT COLUMN: BILLING INPUTS -->
                    <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="0.1s">

                        <div class="row">
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">
                                        First Name<sup>*</sup>
                                    </label>
                                    <input type="text" name="first_name" value="{{ old('first_name', auth()->user()->name ?? '') }}" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">
                                        Last Name<sup>*</sup>
                                    </label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Company Name (Optional)
                            </label>
                            <input type="text" name="company" value="{{ old('company') }}" class="form-control">
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Address <sup>*</sup>
                            </label>
                            <input type="text"
                                   name="address"
                                   value="{{ old('address') }}"
                                   class="form-control"
                                   placeholder="House Number Street Name" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Town/City<sup>*</sup>
                            </label>
                            <input type="text" name="city" value="{{ old('city') }}" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Country<sup>*</sup>
                            </label>
                            <input type="text" name="country" value="{{ old('country') }}" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Postcode/Zip<sup>*</sup>
                            </label>
                            <input type="text" name="zip" value="{{ old('zip') }}" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Mobile<sup>*</sup>
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">
                                Email Address<sup>*</sup>
                            </label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control" required>
                        </div>

                        <div class="form-item mt-3">
                            <textarea name="order_notes"
                                      class="form-control"
                                      spellcheck="false"
                                      cols="30"
                                      rows="5"
                                      placeholder="Order Notes (Optional)">{{ old('order_notes') }}</textarea>
                        </div>

                    </div>


                    <!-- RIGHT COLUMN: CART SUMMARY & PAYMENT -->
                    <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="0.3s">

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr class="text-center">
                                    <th scope="col" class="text-start">Name</th>
                                    <th scope="col">Model</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total</th>
                                </tr>
                                </thead>
                                <tbody>

                                {{-- Dynamic Cart Products --}}
                                @foreach($cartItems as $item)
                                    <tr class="text-center">
                                        <th scope="row" class="text-start py-4">
                                            {{ $item->product->name }}
                                        </th>
                                        <td class="py-4">
                                            {{ $item->product->id }}
                                        </td>
                                        <td class="py-4">
                                            ${{ number_format($item->product->price, 2) }}
                                        </td>
                                        <td class="py-4 text-center">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="py-4">
                                            ${{ number_format($item->product->price * $item->quantity, 2) }}
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Subtotal --}}
                                <tr>
                                    <th scope="row"></th>
                                    <td class="py-4"></td>
                                    <td class="py-4"></td>
                                    <td class="py-4">
                                        <p class="mb-0 text-dark py-2">Subtotal</p>
                                    </td>
                                    <td class="py-4">
                                        <div class="py-2 text-center border-bottom border-top">
                                            <p class="mb-0 text-dark">${{ number_format($subTotal, 2) }}</p>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Total --}}
                                <tr>
                                    <th scope="row"></th>
                                    <td class="py-4">
                                        <p class="mb-0 text-dark text-uppercase py-2">TOTAL</p>
                                    </td>
                                    <td class="py-4"></td>
                                    <td class="py-4"></td>
                                    <td class="py-4">
                                        <div class="py-2 text-center border-bottom border-top">
                                            <p class="mb-0 text-dark">${{ number_format($subTotal, 2) }}</p>
                                        </div>
                                    </td>
                                </tr>

                                </tbody>
                            </table>
                        </div>

                        <!-- Payment Options (Radio Group) -->
                        <div class="my-4">
                            <div class="form-check text-start my-2">
                                <input type="radio" class="form-check-input" id="bank" name="payment_method" value="bank_transfer">
                                <label class="form-check-label" for="bank">Direct Bank Transfer</label>
                            </div>

                            <div class="form-check text-start my-2">
                                <input type="radio" class="form-check-input" id="check" name="payment_method" value="check_payment">
                                <label class="form-check-label" for="check">Check Payments</label>
                            </div>

                            <div class="form-check text-start my-2">
                                <input type="radio" class="form-check-input" id="cod" name="payment_method" value="cod" checked>
                                <label class="form-check-label" for="cod">Cash On Delivery</label>
                            </div>

                            <div class="form-check text-start my-2">
                                <input type="radio" class="form-check-input" id="paypal" name="payment_method" value="paypal">
                                <label class="form-check-label" for="paypal">Paypal</label>
                            </div>
                        </div>

                        <!-- Place Order Button -->
                        <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                            <button type="submit"
                                    class="btn btn-primary border-secondary py-3 px-4 text-uppercase w-100 text-white">
                                Place Order
                            </button>
                        </div>

                    </div>

                </div>
            </form>

        </div>
    </div>
    <!-- Checkout Page End -->

@endsection
