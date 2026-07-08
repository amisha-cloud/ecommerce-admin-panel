@extends('layouts.app')

@section('content')

<h2>Add Category</h2>

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Category Name</label>

        <input
            type="text"
            name="name"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea
            name="description"
            class="form-control"
        ></textarea>
    </div>

    <div class="form-check mb-3">

        <input
            type="checkbox"
            class="form-check-input"
            name="status"
            value="1"
            checked
        >

        <label class="form-check-label">
            Active
        </label>

    </div>

    <button class="btn btn-success">
        Save Category
    </button>

</form>

@endsection