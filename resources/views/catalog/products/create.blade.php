@extends('layouts.app')

@section('content')

<h2>Add Product</h2>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Category</label>

        <select name="category_id" class="form-control">

            <option value="">Select Category</option>

            @foreach($categories as $category)

                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Brand</label>

        <select name="brand_id" class="form-control">

            <option value="">Select Brand</option>

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}">
                    {{ $brand->name }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>

        <input
            type="text"
            name="name"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Slug</label>

        <input
            type="text"
            name="slug"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Price</label>

        <input
            type="number"
            step="0.01"
            name="price"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Quantity</label>

        <input
            type="number"
            name="quantity"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea
            name="description"
            class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>

        <input
            type="file"
            name="image"
            class="form-control">
    </div>

    <div class="form-check mb-3">

        <input
            type="checkbox"
            name="status"
            class="form-check-input"
            checked>

        <label class="form-check-label">
            Active
        </label>

    </div>

    <button class="btn btn-success">
        Save Product
    </button>

</form>

@endsection