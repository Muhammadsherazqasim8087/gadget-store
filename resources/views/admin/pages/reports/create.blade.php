@extends('admin.master.admin')

@section('content')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">

            <!-- Page Heading -->
            <div class="page-heading mb-4">
                <div class="page-heading-copy">
                    <span class="page-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">Add Category</h1>
                        <p class="text-muted mb-0">Create and organize new product categories.</p>
                    </div>
                </div>
            </div>

            <section class="row g-3">
                <!-- Category Form -->
                <div class="col-12 col-xl-7">
                    <form class="panel needs-validation"
                          action="{{ route('categories.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate>

                        @csrf

                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-tags" aria-hidden="true"></i>
                                    <span>Add Category</span>
                                </h2>
                                <p class="text-muted mb-0">
                                    Create a new product category.
                                </p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="formName">Category Name</label>
                                <input class="form-control @error('name') is-invalid @enderror"
                                       id="formName"
                                       name="name"
                                       value="{{ old('name') }}"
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
                                       value="{{ old('slug') }}"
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
                                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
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
                                          rows="5">{{ old('description') }}</textarea>
                                <div class="invalid-feedback">Description is required.</div>
                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-send" aria-hidden="true"></i>
                                Add Category
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Input States Preview Panel -->
                <div class="col-12 col-xl-5">
                    <div class="panel h-100">
                        <h2 class="h5 mb-3 section-title">
                            <i class="bi bi-input-cursor-text" aria-hidden="true"></i>
                            <span>Category Information</span>
                        </h2>

                        <input class="form-control mb-3" value="Category name">
                        <input class="form-control is-valid mb-3" value="mobile-phones">
                        <input class="form-control is-invalid mb-3" value="Invalid category">

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sampleCheck" checked>
                            <label class="form-check-label" for="sampleCheck">
                                Category is active
                            </label>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
