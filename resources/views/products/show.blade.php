@extends('layouts.app')

@section('content')
    <div class="container">
        <a href="{{ route('products.index') }}">Назад в каталог</a>

        <div class="row mt-3">
            <div class="col-md-4">
                <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
            </div>
            <div class="col-md-8">
                <h1 class="h3">{{ $product->name }}</h1>
                <p>{{ $product->description }}</p>
                <p class="fw-bold">{{ $product->price }} ₽</p>
            </div>
        </div>
    </div>
@endsection
