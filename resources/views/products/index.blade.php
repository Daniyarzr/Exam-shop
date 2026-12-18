@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h3 mb-3">Каталог</h1>

        <form method="get" action="{{ route('products.index') }}" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Название">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Найти</button>
            </div>
        </form>

        @if ($products->isEmpty())
            <p class="text-muted">Товаров пока нет.</p>
        @else
            <div class="row g-3">
                @foreach ($products as $product)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h2 class="h5 card-title">
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none">{{ $product->name }}</a>
                                </h2>
                                <p class="card-text">{{ $product->description }}</p>
                                <p class="fw-bold mt-auto">{{ $product->price }} ₽</p>
                                <form action="{{ route('cart.store') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-success btn-sm">В корзину</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
