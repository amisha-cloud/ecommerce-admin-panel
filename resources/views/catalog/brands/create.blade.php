@extends('layouts.app')

@section('content')

<h1>Add Brand</h1>

<form action="{{ route('brands.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Brand Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name') }}">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text"
               name="slug"
               class="form-control"
               value="{{ old('slug') }}">

        @error('slug')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea name="description"
                  class="form-control"
                  rows="4">{{ old('description') }}</textarea>

        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-check mb-3">

        <input type="checkbox"
               name="status"
               class="form-check-input"
               id="status">

        <label class="form-check-label" for="status">
            Active
        </label>

    </div>

    <button type="submit" class="btn btn-success">
        Save Brand
    </button>

    <a href="{{ route('brands.index') }}" class="btn btn-secondary">
        Back
    </a>

</form>

@endsection