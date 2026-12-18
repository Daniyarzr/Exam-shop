@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Товары</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Отзывы</a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Добавить</a>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Цена</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }} ₽</td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Товаров нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
