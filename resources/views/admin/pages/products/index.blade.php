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
                        <h1 class="h3 mb-1">Products</h1>
                        <p class="text-muted mb-0">Manage and organize your store products.</p>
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
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                            <span>Products List</span>
                        </h2>
                        <p class="text-muted mb-0">All registered store products.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <input
                            class="form-control form-control-sm table-search"
                            type="search"
                            placeholder="Search products"
                            data-table-search="productsTable"
                            aria-label="Search products"
                        >

                        <a href="{{ route('products.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>
                            Add Product
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table
                        class="table align-middle mb-0"
                        id="productsTable"
                        data-searchable-table
                    >
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Badge</th>
                            <th>Tags</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($products as $product)
                            <tr>
                                {{-- ID --}}
                                <td class="fw-semibold">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Product Name & Thumbnail --}}
                                <td>
                                    <div class="table-media">
                                        @if($product->image && file_exists(public_path('images/product/' . $product->image)))
                                            <img
                                                class="product-thumb"
                                                src="{{ asset('images/product/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                            >
                                        @else
                                            <div class="product-thumb d-flex align-items-center justify-content-center bg-light border">
                                                <i class="bi bi-box-seam text-muted"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <span class="fw-semibold d-block">
                                                {{ $product->name }}
                                            </span>
                                            <small class="text-muted"><code>{{ $product->slug }}</code></small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Category Name --}}
                                <td>
                                    <span class="badge text-bg-light border">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                {{-- Price --}}
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">${{ number_format($product->price, 2) }}</span>
                                        @if($product->old_price)
                                            <small class="text-muted text-decoration-line-through">${{ number_format($product->old_price, 2) }}</small>
                                        @endif
                                    </div>
                                </td>

                                {{-- Badge --}}
                                <td>
                                    @if($product->badge_type == 'new')
                                        <span class="badge text-bg-info">NEW</span>
                                    @elseif($product->badge_type == 'sale')
                                        <span class="badge text-bg-warning">SALE</span>
                                    @else
                                        <span class="badge text-bg-secondary">None</span>
                                    @endif
                                </td>

                                {{-- Visibility Flags --}}
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($product->is_featured)
                                            <span class="badge text-bg-primary" title="Featured">Featured</span>
                                        @endif
                                        @if($product->is_top_selling)
                                            <span class="badge text-bg-success" title="Top Selling">Top</span>
                                        @endif
                                        @if($product->is_new_arrival)
                                            <span class="badge text-bg-dark" title="New Arrival">Arrival</span>
                                        @endif
                                        @if(!$product->is_featured && !$product->is_top_selling && !$product->is_new_arrival)
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($product->status)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-danger">Inactive</span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td>
                                    {{ $product->created_at ? $product->created_at->format('M d, Y') : 'N/A' }}
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <a
                                        href="{{ route('products.edit', $product->id) }}"
                                        class="btn btn-light btn-sm text-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('products.destroy', $product->id) }}"
                                        method="POST"
                                        class="d-inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-light btn-sm text-danger"
                                            type="submit"
                                            onclick="return confirm('Are you sure you want to delete this product?')"
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-box-seam fs-3 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">
                                        No products found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if(method_exists($products, 'links') && $products->hasPages())
                    <div class="p-3 border-top d-flex justify-content-end">
                        {{ $products->links() }}
                    </div>
                @endif
            </section>

        </div>
    </main>
@endsection
