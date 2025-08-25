@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">Edit Product</h1>

<!-- Validation Errors -->
@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width:600px;">
    @csrf
    @method('PUT')

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
    </div>

    <!-- Price -->
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}">
    </div>

    <!-- Category -->
    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category_name" class="form-control" value="{{ old('category_name', $product->category_name) }}">
    </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control">
        @if($product->image)
        <img src="{{ asset($product->image) }}" alt="Current Image" class="mt-2 w-100" style="height:150px; object-fit:cover; border-radius:10px;">
        @endif
    </div>

    <button type="submit" class="btn btn-primary w-100">Update Product</button>
</form>
@endsection
