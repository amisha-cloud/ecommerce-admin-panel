<div class="p-3">

    <h5 class="text-white">MENU</h5>

    <ul class="nav flex-column mt-4">

        <!-- Dashboard -->
        <li class="nav-item mb-2">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'text-warning fw-bold' : 'text-white' }}">
                Dashboard
            </a>
        </li>

        <!-- Catalog -->
        <li class="nav-item mt-3 mb-2">
            <strong class="text-secondary">CATALOG</strong>
        </li>

        <!-- Categories -->
        <li class="nav-item">
            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'text-warning fw-bold' : 'text-white' }}">
                Categories
            </a>
        </li>

        <!-- Brands -->
        <li class="nav-item">
            <a href="{{ route('brands.index') }}"
               class="nav-link {{ request()->routeIs('brands.*') ? 'text-warning fw-bold' : 'text-white' }}">
                Brands
            </a>
        </li>

        <li class="nav-item">
    <a href="{{ route('products.index') }}"
       class="nav-link {{ request()->routeIs('products.*') ? 'text-warning fw-bold' : 'text-white' }}">
        Products
    </a>
</li>

        <!-- Sales -->
        <li class="nav-item mt-3 mb-2">
            <strong class="text-secondary">SALES</strong>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                Orders
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                Coupons
            </a>
        </li>

        <!-- Users -->
        <li class="nav-item mt-3 mb-2">
            <strong class="text-secondary">USERS</strong>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                Customers
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">
                Admins
            </a>
        </li>

    </ul>

</div>