@extends('layouts.app')

@section('content')

<h2 class="mb-4">Products</h2>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="d-flex justify-content-between mb-3">

    <a href="{{ route('products.create') }}"
       class="btn btn-primary">
        Add Product
    </a>

    <form action="{{ route('products.index') }}"
          method="GET"
          class="d-flex">

        <input
            type="text"
            name="search"
            class="form-control me-2"
            placeholder="Search Product"
            value="{{ $search }}">

        <button
            class="btn btn-success">
            Search
        </button>

    </form>

</div>

<table class="table table-bordered">

    <thead>

        <tr>

            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Action</th>

        </tr>

    </thead>

    <tbody>

        @forelse($products as $product)

        <tr>

            <td>{{ $product->id }}</td>

            <td>

                @if($product->image)

                    <img src="{{ asset('uploads/products/' . $product->image) }}"
                         width="70"
                         height="70">

                @else

                    No Image

                @endif

            </td>

            <td>{{ $product->name }}</td>

            <td>{{ $product->category->name }}</td>

            <td>{{ $product->brand->name }}</td>

            <td>₹ {{ $product->price }}</td>

            <td>{{ $product->quantity }}</td>

            <td>

                @if($product->status)

                    <span class="badge bg-success">
                        Active
                    </span>

                @else

                    <span class="badge bg-danger">
                        Inactive
                    </span>

                @endif

            </td>

            <td>

    <a href="{{ route('products.edit', $product->id) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('products.destroy', $product->id) }}"
          method="POST"
          class="d-inline">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Are you sure you want to delete this product?')">

            Delete

        </button>

    </form>

</td>

        </tr>

        @empty

        <tr>

            <td colspan="9" class="text-center">
                No Products Found
            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection