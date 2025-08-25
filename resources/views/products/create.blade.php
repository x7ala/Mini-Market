@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">Add New Product</h1>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width:600px;">
    @csrf
    <div class="mb-3">
    <label>Product Image</label>
    <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter product name" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" placeholder="Enter product description">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter price" value="{{ old('price') }}">
    </div>
    <div class="mb-3">
        <label>Category</label>
        <input type="text" name="category_name" class="form-control" placeholder="Enter category" value="{{ old('category_name') }}">
    </div>
    <button type="submit" class="btn btn-primary w-100">Add Product</button>
</form>
@endsection
