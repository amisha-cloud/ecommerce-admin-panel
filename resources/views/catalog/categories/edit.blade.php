@extends('layouts.app')

@section('content')

<h2>Edit Category</h2>

<form action="{{ route('categories.update', $category->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Category Name</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ $category->name }}"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea
            name="description"
            class="form-control"
        >{{ $category->description }}</textarea>
    </div>

    <div class="form-check mb-3">

        <input
            type="checkbox"
            name="status"
            class="form-check-input"
            value="1"
            {{ $category->status ? 'checked' : '' }}
        >

        <label class="form-check-label">
            Active
        </label>

    </div>

    <button type="submit" class="btn btn-success">
        Update Category
    </button>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection