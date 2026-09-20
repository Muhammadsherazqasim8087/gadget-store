@extends('frontend.layouts.app')

@section('content')

    <!-- Order Success Page Start -->

    <div class="container-fluid py-5">
        <div class="container py-5">

            ```
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">

                    <div class="text-center border rounded p-5 shadow-sm">

                        <div class="mb-4">
                            <i class="fa fa-check-circle text-success"
                               style="font-size: 80px;"></i>
                        </div>

                        <h1 class="mb-3">Order Placed Successfully!</h1>

                        <p class="text-muted mb-4">
                            Thank you for your order.
                            Your order has been received successfully.
                        </p>

                        <a href="{{ route('home') }}"
                           class="btn btn-primary border-secondary py-3 px-5 text-white">
                            Continue Shopping
                        </a>

                    </div>

                </div>
            </div>

        </div>
        ```

    </div>
    <!-- Order Success Page End -->

@endsection
