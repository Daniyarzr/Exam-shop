@extends('layouts.app')

@section('content')
    <h1>Create Product</h1>
    <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" placeholder="Name">
        @error('name')
            <span class="text-red-500">{{ $message }}</span>
        @enderror


        <input type="text" name="description" placeholder="Description">
        @error('description')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
        <input type="number" name="price" placeholder="Price">
        @error('price')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
        <input type="file" name="image" placeholder="Image">
        @error('image')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
        <button type="submit">Create</button>
    </form>
@endsection