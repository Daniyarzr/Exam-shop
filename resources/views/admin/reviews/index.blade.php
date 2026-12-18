@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Модерация отзывов</h1>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Товары</a>
        </div>

        @forelse ($reviews as $review)
            <div class="border rounded p-3 mb-2">
                <div class="fw-bold">
                    {{ $review->user->name }} — {{ $review->rating }} / 5
                    @if ($review->is_approved)
                        <span class="badge text-bg-success">на сайте</span>
                    @else
                        <span class="badge text-bg-warning">ждёт</span>
                    @endif
                </div>
                <p>{{ $review->body }}</p>
                <div class="d-flex gap-2">
                    @unless ($review->is_approved)
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Одобрить</button>
                        </form>
                    @endunless
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted">Отзывов нет.</p>
        @endforelse
    </div>
@endsection
