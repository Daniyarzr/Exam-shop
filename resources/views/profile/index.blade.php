@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h3 mb-3">Профиль</h1>

        <table class="table">
            <tbody>
                <tr>
                    <th>Имя</th>
                    <td>{{ auth()->user()->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ auth()->user()->email }}</td>
                </tr>
                <tr>
                    <th>Роль</th>
                    <td>{{ auth()->user()->is_admin ? 'Администратор' : 'Покупатель' }}</td>
                </tr>
                <tr>
                    <th>Дата регистрации</th>
                    <td>{{ auth()->user()->created_at->format('d.m.Y H:i') }}</td>
                </tr>
            </tbody>
        </table>

        <h2 class="h5 mt-4">Заказы</h2>

        @forelse ($orders as $order)
            <div class="border rounded p-3 mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <a href="{{ route('orders.show', $order) }}">Заказ №{{ $order->id }}</a>
                    <span>{{ $order->created_at->format('d.m.Y H:i') }} — {{ $order->total }} ₽</span>
                </div>
                <ul class="mb-0">
                    @foreach ($order->items as $item)
                        <li>
                            {{ $item->product->name }} —
                            {{ $item->quantity }} шт. × {{ $item->price }} ₽
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="text-muted">Заказов пока нет.</p>
        @endforelse

        <h2 class="h5 mt-4">Мои отзывы</h2>

        @forelse ($reviews as $review)
            <div class="border rounded p-3 mb-2">
                <div class="fw-bold">
                    {{ $review->rating }} / 5
                    @if ($review->is_approved)
                        <span class="badge text-bg-success">на сайте</span>
                    @else
                        <span class="badge text-bg-warning">на модерации</span>
                    @endif
                </div>
                <p class="mb-0">{{ $review->body }}</p>
            </div>
        @empty
            <p class="text-muted">Отзывов пока нет.</p>
        @endforelse
    </div>
@endsection
