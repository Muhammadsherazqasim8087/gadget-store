@extends('admin.master.admin')

@section('content')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">
                    <span class="page-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">Edit Category</h1>
                        <p class="text-muted mb-0">Update product category information.</p>
                    </div>
                </div>
            </div>

            <section class="row g-3">
                <!-- Category Form -->
                <div class="col-12 col-xl-7">
                    <form class="panel needs-validation"
                          action="{{ route('categories.update', $category->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate>

                        @csrf
                        @method('PUT')

                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-tags" aria-hidden="true"></i>
                                    <span>Edit Category</span>
                                </h2>

                                <p class="text-muted mb-0">
                                    Update product category information.
                                </p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="formName">Category Name</label>
                                <input class="form-control @error('name') is-invalid @enderror"
                                       id="formName"
                                       name="name"
                                       value="{{ old('name', $category->name) }}"
                                       required>
                                <div class="invalid-feedback">Category name is required.</div>
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="formSlug">Slug</label>
                                <input class="form-control @error('slug') is-invalid @enderror"
                                       id="formSlug"
                                       name="slug"
                                       value="{{ old('slug', $category->slug) }}"
                                       required>
                                <div class="invalid-feedback">Slug is required.</div>
                                @error('slug')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="formStatus">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                        id="formStatus"
                                        name="status"
                                        required>
                                    <option value="">Choose status</option>
                                    <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <div class="invalid-feedback">Choose status.</div>
                                @error('status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="formImage">Category Image</label>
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

                            <div class="col-12">
                                <label class="form-label" for="formDescription">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="formDescription"
                                          name="description"
                                          rows="5">{{ old('description', $category->description) }}</textarea>
                                <div class="invalid-feedback">Description is required.</div>
                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-save" aria-hidden="true"></i>
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Category Preview & Image Panel -->
                <div class="col-12 col-xl-5">
                    <div class="panel h-100">
                        <h2 class="h5 mb-3 section-title">
                            <i class="bi bi-image" aria-hidden="true"></i>
                            <span>Current Image Preview</span>
                        </h2>

                        <div class="text-center p-3 border rounded bg-light mb-3">
                            @if($category->image && file_exists(public_path('images/category/' . $category->image)))
                                <img src="{{ asset('images/category/' . $category->image) }}"
                                     alt="{{ $category->name }}"
                                     class="img-fluid rounded"
                                     style="max-height: 200px; object-fit: contain;">
                            @else
                                <p class="text-muted small my-4">No image uploaded</p>
                            @endif
                        </div>

                        <div class="mt-3">
                            <p class="mb-1 fw-bold">Current Category Info:</p>
                            <p class="mb-1 text-muted small"><strong>Name:</strong> {{ $category->name }}</p>
                            <p class="mb-1 text-muted small"><strong>Slug:</strong> {{ $category->slug }}</p>
                            <p class="mb-0 text-muted small"><strong>Status:</strong>
                                @if($category->status)
                                    <span class="badge text-bg-success">Active</span>
                                @else
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
