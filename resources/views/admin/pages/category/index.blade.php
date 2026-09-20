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
                        <h1 class="h3 mb-1">Categories</h1>
                        <p class="text-muted mb-0">Manage and organize your product categories.</p>
                    </div>
                </div>
            </div>

            {{-- Success Message Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Main Table Section -->
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="h5 mb-1 section-title">
                            <i class="bi bi-tags" aria-hidden="true"></i>
                            <span>Categories List</span>
                        </h2>
                        <p class="text-muted mb-0">All registered product categories.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <input
                            class="form-control form-control-sm table-search"
                            type="search"
                            placeholder="Search categories"
                            data-table-search="categoriesTable"
                            aria-label="Search categories"
                        >

                        <a href="{{ route('categories.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>
                            Add Category
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table
                        class="table align-middle mb-0"
                        id="categoriesTable"
                        data-searchable-table
                    >
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Slug</th>
                            <th>Image Status</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($categories as $category)
                            <tr>
                                {{-- ID --}}
                                <td class="fw-semibold">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Category Name & Thumbnail --}}
                                <td>
                                    <div class="table-media">
                                        @if($category->image && file_exists(public_path('images/category/' . $category->image)))
                                            <img
                                                class="product-thumb"
                                                src="{{ asset('images/category/' . $category->image) }}"
                                                alt="{{ $category->name }}"
                                            >
                                        @else
                                            <div class="product-thumb d-flex align-items-center justify-content-center bg-light border">
                                                <i class="bi bi-tags text-muted"></i>
                                            </div>
                                        @endif

                                        <span>
                                            {{ $category->name }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Slug --}}
                                <td>
                                    <code>{{ $category->slug }}</code>
                                </td>

                                {{-- Image Badge --}}
                                <td>
                                    @if($category->image)
                                        <span class="badge text-bg-success">Available</span>
                                    @else
                                        <span class="badge text-bg-secondary">No Image</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($category->status)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-danger">Inactive</span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td>
                                    {{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <a
                                        href="{{ route('categories.edit', $category->id) }}"
                                        class="btn btn-light btn-sm text-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('categories.destroy', $category->id) }}"
                                        method="POST"
                                        class="d-inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-light btn-sm text-danger"
                                            type="submit"
                                            onclick="return confirm('Are you sure you want to delete this category?')"
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-tags fs-3 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">
                                        No categories found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>
@endsection
