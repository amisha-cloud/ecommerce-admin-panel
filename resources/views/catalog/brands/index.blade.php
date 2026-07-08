@extends('layouts.app')

@section('content')

<h1>Brands</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('brands.create') }}" class="btn btn-primary mb-3">
    Add Brand
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    @foreach($brands as $brand)

        <tr>

            <td>{{ $brand->id }}</td>

            <td>{{ $brand->name }}</td>

            <td>{{ $brand->slug }}</td>

            <td>{{ $brand->description }}</td>

            <td>
                @if($brand->status)
                    Active
                @else
                    Inactive
                @endif
            </td>

            <td>

                <a href="{{ route('brands.edit', $brand->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('brands.destroy', $brand->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this brand?')">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@endsection