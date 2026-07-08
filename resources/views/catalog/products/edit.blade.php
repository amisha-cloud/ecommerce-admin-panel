@extends('layouts.app')

@section('content')

<h2>Edit Product</h2>

<form action="{{ route('products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Category</label>

        <select name="category_id" class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Brand</label>

        <select name="brand_id" class="form-control">

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}"
                    {{ $product->brand_id == $brand->id ? 'selected' : '' }}>

                    {{ $brand->name }}

                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ $product->name }}">
    </div>

    <div class="mb-3">
        <label>Slug</label>

        <input type="text"
               name="slug"
               class="form-control"
               value="{{ $product->slug }}">
    </div>

    <div class="mb-3">
        <label>Price</label>

        <input type="number"
               step="0.01"
               name="price"
               class="form-control"
               value="{{ $product->price }}">
    </div>

    <div class="mb-3">
        <label>Quantity</label>

        <input type="number"
               name="quantity"
               class="form-control"
               value="{{ $product->quantity }}">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea name="description"
                  class="form-control">{{ $product->description }}</textarea>
    </div>

    <div class="mb-3">

        <label>Current Image</label><br>

        @if($product->image)

            <img src="{{ asset('uploads/products/'.$product->image) }}"
                 width="120"
                 class="mb-2">

        @else

            No Image

        @endif

    </div>

    <div class="mb-3">

        <label>Change Image</label>

        <input type="file"
               name="image"
               class="form-control">

    </div>

    <div class="form-check mb-3">

        <input type="checkbox"
               name="status"
               class="form-check-input"
               {{ $product->status ? 'checked' : '' }}>

        <label class="form-check-label">
            Active
        </label>

    </div>

    <button class="btn btn-success">
        Update Product
    </button>

    <a href="{{ route('products.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection