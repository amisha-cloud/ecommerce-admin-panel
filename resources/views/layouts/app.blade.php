<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Add this -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>E-Commerce Admin Panel</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- Navbar --}}
    @include('layouts.navbar')

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-2 bg-dark min-vh-100">
                @include('layouts.sidebar')
            </div>

            {{-- Main Content --}}
            <div class="col-md-10 p-4">
                @yield('content')
            </div>

        </div>
    </div>

    {{-- Footer --}}
    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/category-search.js') }}"></script>
    <script src="{{ asset('js/order.js') }}"></script>

</body>
</html>