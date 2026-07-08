@extends('layouts.app')

@section('content')

<h1>Edit Brand</h1>

<form action="{{ route('brands.update', $brand->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Brand Name</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $brand->name) }}">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>

        <input type="text"
               name="slug"
               class="form-control"
               value="{{ old('slug', $brand->slug) }}">

        @error('slug')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea name="description"
                  class="form-control"
                  rows="4">{{ old('description', $brand->description) }}</textarea>

        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-check mb-3">

        <input type="checkbox"
               name="status"
               class="form-check-input"
               id="status"
               {{ $brand->status ? 'checked' : '' }}>

        <label class="form-check-label" for="status">
            Active
        </label>

    </div>

    <button type="submit" class="btn btn-primary">
        Update Brand
    </button>

    <a href="{{ route('brands.index') }}" class="btn btn-secondary">
        Back
    </a>

</form>

@endsection