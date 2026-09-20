@extends('admin.master.admin')

@section('content')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">
                    <span class="page-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">Add Product</h1>
                        <p class="text-muted mb-0">Create and list new products in your catalog.</p>
                    </div>
                </div>
            </div>

            <section class="row g-3">
                <!-- Product Form -->
                <div class="col-12 col-xl-7">
                    <form class="panel needs-validation"
                          action="{{ route('products.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate>

                        @csrf

                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-box-seam" aria-hidden="true"></i>
                                    <span>Product Information</span>
                                </h2>
                                <p class="text-muted mb-0">
                                    Fill in the primary details of the product.
                                </p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Category Select -->
                            <div class="col-md-6">
                                <label class="form-label" for="formCategory">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror"
                                        id="formCategory"
                                        name="category_id"
                                        required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                                @error('category_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product Name -->
                            <div class="col-md-6">
                                <label class="form-label" for="formName">Product Name</label>
                                <input class="form-control @error('name') is-invalid @enderror"
                                       id="formName"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="e.g. Apple iPad Mini"
                                       required>
                                <div class="invalid-feedback">Product name is required.</div>
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div class="col-md-6">
                                <label class="form-label" for="formPrice">Selling Price ($)</label>
                                <input type="number" step="0.01"
                                       class="form-control @error('price') is-invalid @enderror"
                                       id="formPrice"
                                       name="price"
                                       value="{{ old('price') }}"
                                       placeholder="1050.00"
                                       required>
                                <div class="invalid-feedback">Valid price is required.</div>
                                @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Old Price -->
                            <div class="col-md-6">
                                <label class="form-label" for="formOldPrice">Old Price / Original ($)</label>
                                <input type="number" step="0.01"
                                       class="form-control @error('old_price') is-invalid @enderror"
                                       id="formOldPrice"
                                       name="old_price"
                                       value="{{ old('old_price') }}"
                                       placeholder="1250.00">
                                @error('old_price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Badge Type (Electro Specific) -->
                            <div class="col-md-6">
                                <label class="form-label" for="formBadge">Badge Tag</label>
                                <select class="form-select @error('badge_type') is-invalid @enderror"
                                        id="formBadge"
                                        name="badge_type"
                                        required>
                                    <option value="none" {{ old('badge_type') == 'none' ? 'selected' : '' }}>None</option>
                                    <option value="new" {{ old('badge_type') == 'new' ? 'selected' : '' }}>New Badge</option>
                                    <option value="sale" {{ old('badge_type') == 'sale' ? 'selected' : '' }}>Sale Badge</option>
                                </select>
                                <div class="invalid-feedback">Choose badge type.</div>
                                @error('badge_type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image Upload -->
                            <div class="col-md-6">
                                <label class="form-label" for="formImage">Product Image</label>
                                <input class="form-control @error('image') is-invalid @enderror"
                                       id="formImage"
                                       type="file"
                                       name="image"
                                       accept="image/*">
                                <div class="invalid-feedback">Please select an image.</div>
                                @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label" for="formDescription">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="formDescription"
                                          name="description"
                                          rows="4"
                                          placeholder="Enter detailed product description...">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-send me-1" aria-hidden="true"></i>
                                Save Product
                            </button>
                        </div>

                </div>

                <!-- Product Display Settings Panel -->
                <div class="col-12 col-xl-5">
                    <div class="panel h-100">
                        <h2 class="h5 mb-3 section-title">
                            <i class="bi bi-sliders" aria-hidden="true"></i>
                            <span>Display Options & Visibility</span>
                        </h2>
                        <p class="text-muted small mb-4">Control where and how this product appears on the frontend store.</p>

                        <!-- Visibility Switch -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input"
                                   type="checkbox"
                                   role="switch"
                                   id="statusCheck"
                                   name="status"
                                   value="1"
                                {{ old('status', '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="statusCheck">
                                Product Status (Active)
                            </label>
                            <div class="form-text">When checked, product will be visible in shop.</div>
                        </div>

                        <hr class="my-3">

                        <h6 class="fw-bold mb-3">Homepage Filter Tabs</h6>

                        <!-- Featured Option -->
                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="featuredCheck"
                                   name="is_featured"
                                   value="1"
                                {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="featuredCheck">
                                <span class="fw-semibold">Featured Product</span>
                                <span class="d-block text-muted small">Show in 'Featured' tab on homepage</span>
                            </label>
                        </div>

                        <!-- Top Selling Option -->
                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="topSellingCheck"
                                   name="is_top_selling"
                                   value="1"
                                {{ old('is_top_selling') ? 'checked' : '' }}>
                            <label class="form-check-label" for="topSellingCheck">
                                <span class="fw-semibold">Top Selling</span>
                                <span class="d-block text-muted small">Show in 'Top Selling' tab on homepage</span>
                            </label>
                        </div>

                        <!-- New Arrival Option -->
                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="newArrivalCheck"
                                   name="is_new_arrival"
                                   value="1"
                                {{ old('is_new_arrival') ? 'checked' : '' }}>
                            <label class="form-check-label" for="newArrivalCheck">
                                <span class="fw-semibold">New Arrival</span>
                                <span class="d-block text-muted small">Show in 'New Arrivals' tab on homepage</span>
                            </label>
                        </div>

                    </div>
                </div>
                </form>
            </section>

        </div>
    </main>
@endsection
