@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">Categories</h2>

        <div>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Category
            </a>

            <a href="{{ route('categories.export') }}" class="btn btn-success">
                <i class="bi bi-download"></i> Export
            </a>

        </div>

    </div>

    {{-- Import Card --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-light">
            <h5 class="mb-0">Import Categories</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('categories.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="row g-3 align-items-center">

                @csrf

                <div class="col-md-8">

                    <input type="file"
                           name="file"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-4">

                    <button class="btn btn-info w-100">
                        Import Excel
                    </button>

                </div>

            </form>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    {{-- Category List --}}
    <div class="card shadow-sm">

        <div class="card-body">

            {{-- AJAX Search --}}
            <div class="mb-3">

                <input
                    type="text"
                    id="search"
                    class="form-control"
                    placeholder="Type category name...">

            </div>

            <table class="table table-hover table-bordered align-middle mb-0">

                <thead class="table-dark">

                    <tr>

                        <th width="60">ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th width="120">Status</th>
                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody id="categoryTable">

                @forelse($categories as $category)

                    <tr>

                        <td>{{ $category->id }}</td>

                        <td>{{ $category->name }}</td>

                        <td>{{ $category->description }}</td>

                        <td>

                            @if($category->status)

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

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this category?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">
                            No Categories Found
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>

        </div>

    </div>

</div>

@endsection