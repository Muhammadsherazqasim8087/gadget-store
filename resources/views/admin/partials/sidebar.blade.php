<div class="sidebar-backdrop" data-sidebar-close></div>

<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">

    ```
    <div class="sidebar-header">

        <a class="brand-mark"
           href="{{ route('admin.dashboard') }}"
           aria-label="Admin dashboard">

        <span class="brand-icon">
            <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
        </span>

            <span class="brand-copy">
            <span class="brand-title">Electro</span>
            <span class="brand-subtitle">Admin Panel</span>
        </span>

        </a>

    </div>


    <nav class="sidebar-nav">

        <a class="nav-link active"
           href="{{ route('admin.dashboard') }}"
           aria-current="page">

        <span class="nav-icon">
            <i class="bi bi-speedometer2" aria-hidden="true"></i>
        </span>

            <span class="nav-text">Dashboard</span>

        </a>


        <a class="nav-link"
           href="{{ route('categories.index') }}">

        <span class="nav-icon">
            <i class="bi bi-tags" aria-hidden="true"></i>
        </span>

            <span class="nav-text">Categories</span>

        </a>


        <a class="nav-link"
           href="{{ route('products.index') }}">

        <span class="nav-icon">
            <i class="bi bi-tags" aria-hidden="true"></i>
        </span>

            <span class="nav-text">Products</span>

        </a>


        <a class="nav-link"
           href="{{ route('orders.index') }}">

        <span class="nav-icon">
            <i class="bi bi-tags" aria-hidden="true"></i>
        </span>

            <span class="nav-text">Orders</span>

        </a>


        <a class="nav-link"
           href="{{ route('reports.index') }}">

        <span class="nav-icon">
            <i class="bi bi-tags" aria-hidden="true"></i>
        </span>

            <span class="nav-text">Reports</span>

        </a>

    </nav>

    <div class="sidebar-footer">

        <span class="status-dot"></span>

        <span class="sidebar-footer-text">
        System running smoothly
    </span>

    </div>
    ```

</aside>

