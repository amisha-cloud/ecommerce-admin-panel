@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between mb-4">

    <div>

        <h2>Dashboard</h2>

        <h5>Welcome, {{ Auth::user()->name }}</h5>

    </div>

</div>

<div class="row">

<div class="col-md-3 mb-3">

<div class="card bg-primary text-white">

<div class="card-body">

<h5>Total Categories</h5>

<h2>{{ $totalCategories }}</h2>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-success text-white">

<div class="card-body">

<h5>Total Brands</h5>

<h2>{{ $totalBrands }}</h2>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-warning">

<div class="card-body">

<h5>Total Products</h5>

<h2>{{ $totalProducts }}</h2>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-danger text-white">

<div class="card-body">

<h5>Active Products</h5>

<h2>{{ $activeProducts }}</h2>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="card">

<div class="card-header">

Products by Category

</div>

<div class="card-body">

<canvas id="categoryChart"></canvas>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-header">

Products by Brand

</div>

<div class="card-body">

<canvas id="brandChart"></canvas>

</div>

</div>

</div>

</div>

<br>

<div class="card">

<div class="card-header">

Recent Products

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Price</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($recentProducts as $product)

<tr>

<td>{{ $product->id }}</td>

<td>{{ $product->name }}</td>

<td>{{ $product->price }}</td>

<td>

@if($product->status)

<span class="badge bg-success">Active</span>

@else

<span class="badge bg-danger">Inactive</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const categoryChart = new Chart(document.getElementById('categoryChart'),{

type:'pie',

data:{

labels:@json($categoryLabels),

datasets:[{

data:@json($categoryData)

}]

}

});

const brandChart = new Chart(document.getElementById('brandChart'),{

type:'bar',

data:{

labels:@json($brandLabels),

datasets:[{

label:'Products',

data:@json($brandData)

}]

}

});

</script>

@endsection -->