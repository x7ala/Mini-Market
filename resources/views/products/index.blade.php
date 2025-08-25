@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">Our Products</h1>

<!-- Success message -->
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search & Category Filter -->
<form method="GET" class="row g-2 mb-5">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<!-- Product Cards -->
<div class="row g-4">
    @foreach($products as $product)
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <!-- Product Image -->
            @if($product->image)
            <img src="{{ asset($product->image) }}" class="card-img-top mb-2" style="height:200px; object-fit:cover; border-radius:10px;">
            @endif

            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text text-muted">{{ $product->description }}</p>
            <p class="fw-bold text-success">${{ $product->price }}</p>
            <p><span class="badge bg-warning text-dark">{{ $product->category_name }}</span></p>

            <div class="d-flex justify-content-between mt-auto">
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $products->withQueryString()->links() }}
</div>
@endsection
