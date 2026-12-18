@extends('layouts.app')

@section('content')
    <h1>Edit Product</h1>
    <form action="{{ route('admin.products.update', $product) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="name" placeholder="Name" value="{{ $product->name }}">
        <input type="text" name="description" placeholder="Description" value="{{ $product->description }}">
        <input type="number" name="price" placeholder="Price" value="{{ $product->price }}">
        <input type="file" name="image" placeholder="Image">
        <button type="submit">Update</button>
    </form>
@endsection