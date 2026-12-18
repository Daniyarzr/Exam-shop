@extends('layouts.app')

@section('content')
    <h1>Корзина</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Название</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            <form action="{{ route('cart.update', $product->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="change" value="-1">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">−</button>
                            </form>
                            <span>{{ $cart[$product->id] }}</span>
                            <form action="{{ route('cart.update', $product->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="change" value="1">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">+</button>
                            </form>
                        </div>
                    </td>
                    <td>
                        <form action="{{ route('cart.destroy', $product->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </td>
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
    <a href="{{ route('products.index') }}" class="btn btn-primary">Продолжить покупки</a>
   
    <a href="{{ route('cart.checkout') }}" class="btn btn-success">Оформить заказ</a>
@endsection