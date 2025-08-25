@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">{{ $product->name }}</h1>

<div class="card mx-auto p-4" style="max-width:600px;">
    <!-- Product Image -->
    @if($product->image)
    <img src="{{ asset($product->image) }}" class="mb-3 w-100" style="height:300px; object-fit:cover; border-radius:10px;">
    @endif

    <h5 class="card-title">{{ $product->name }}</h5>
    <p class="card-text">{{ $product->description }}</p>
    <p class="fw-bold text-success">Price: ${{ $product->price }}</p>
    <p><span class="badge bg-warning text-dark">{{ $product->category_name }}</span></p>

    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
        </form>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Products</a>
    </div>
</div>
@endsection
