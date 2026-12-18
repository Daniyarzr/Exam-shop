@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h3 mb-4">Заказ №{{ $order->id }}</h1>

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
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price * $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Итого</td>
                    <td>{{ $order->total }}</td>
                </tr>
            </tfoot>
        </table>

        <a href="{{ route('products.index') }}" class="btn btn-primary">В каталог</a>
    </div>
@endsection
