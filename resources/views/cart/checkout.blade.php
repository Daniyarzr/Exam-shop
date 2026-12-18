@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h3 mb-4">Подтверждение заказа</h1>

        @if ($products->isEmpty())
            <p>Корзина пуста.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">В каталог</a>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $cart[$product->id] }}</td>
                            <td>{{ $product->price * $cart[$product->id] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Итого</td>
                        <td>{{ $total }}</td>
                    </tr>
                </tfoot>
            </table>

            <form action="{{ route('cart.place') }}" method="post">
                @csrf
                <button type="submit" class="btn btn-success">Подтвердить</button>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Назад в корзину</a>
            </form>
        @endif
    </div>
@endsection
