<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            🛒 E-Commerce Admin
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- Left Menu -->
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <!-- Catalog -->
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        Catalog

                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('categories.index') }}">
                                Categories
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('brands.index') }}">
                                Brands
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('products.index') }}">
                                Products
                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

            <!-- Right Side -->
            @auth

            <ul class="navbar-nav align-items-center">

                <li class="nav-item me-3">

                    <span class="navbar-text text-white">

                        Welcome,
                        <strong>{{ Auth::user()->name }}</strong>

                    </span>

                </li>

                <li class="nav-item">

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button class="btn btn-light btn-sm">

                            Logout

                        </button>

                    </form>

                </li>

            </ul>

            @endauth

        </div>

    </div>

</nav>