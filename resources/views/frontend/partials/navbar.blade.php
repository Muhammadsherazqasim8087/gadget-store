<div class="container-fluid nav-bar p-0">
    <div class="row gx-0 bg-primary px-5 align-items-center">
        {{-- All Categories --}}
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="navbar navbar-light position-relative" style="width: 250px;">

                <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#allCat">

                    <h4 class="m-0">
                        <i class="fa fa-bars me-2"></i>
                        All Categories
                    </h4>

                </button>

                <div class="collapse navbar-collapse rounded-bottom" id="allCat">

                    <div class="navbar-nav ms-auto py-0">
                        <ul class="list-unstyled categories-bars">

                            @foreach($globalCategories as $category)
                                <li>
                                    <div class="categories-bars-item">
                                        <a href="{{ route('category.show', $category->slug) }}">
                                            {{ $category->name }}
                                        </a>
                                        <span>({{ $category->products_count ?? $category->products->count() }})</span>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    </div>

                </div>
            </nav>
        </div>


        {{-- Main Navbar --}}
        <div class="col-12 col-lg-9">

            <nav class="navbar navbar-expand-lg navbar-light bg-primary">

                <a href="/" class="navbar-brand d-block d-lg-none">
                    <h1 class="display-5 text-secondary m-0">
                        <i class="fas fa-shopping-bag text-white me-2"></i>
                        Electro
                    </h1>
                </a>

                <button class="navbar-toggler ms-auto"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">

                    <span class="fa fa-bars fa-1x"></span>

                </button>

                <div class="collapse navbar-collapse" id="navbarCollapse">

                    <div class="navbar-nav ms-auto py-0">

                        <a href="/" class="nav-item nav-link active">
                            Home
                        </a>

                        <a href="{{route('shop.index')}}" class="nav-item nav-link">
                            Shop
                        </a>


                        <div class="nav-item dropdown">

                            <a href="#"
                               class="nav-link dropdown-toggle"
                               data-bs-toggle="dropdown">
                                Pages
                            </a>

                            <div class="dropdown-menu m-0">

                                <a href="{{route('bestseller')}}" class="dropdown-item">
                                    Bestseller
                                </a>

                                <a href="{{route('cart.index')}}" class="dropdown-item">
                                    Cart Page
                                </a>

                                <a href="{{route('checkout')}}" class="dropdown-item">
                                    Checkout
                                </a>

                                <a href="{{route('error')}}" class="dropdown-item">
                                    404 Page
                                </a>

                            </div>

                        </div>

                        <a href="{{route('contact.index')}}" class="nav-item nav-link me-2">
                            Contact
                        </a>

                    </div>

                    <a href="#"
                       class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">

                        <i class="fa fa-mobile-alt me-2"></i>
                        +923447118087

                    </a>

                </div>

            </nav>

        </div>

    </div>
</div>
