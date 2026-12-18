@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h3 mb-4">Отзывы о сервисе</h1>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @forelse ($reviews as $review)
            <div class="border rounded p-3 mb-2">
                <div class="fw-bold">{{ $review->user->name }} — {{ $review->rating }} / 5</div>
                <p class="mb-0">{{ $review->body }}</p>
            </div>
        @empty
            <p class="text-muted">Отзывов пока нет.</p>
        @endforelse

        @auth
            <form action="{{ route('reviews.store') }}" method="post" class="mt-4">
                @csrf
                <div class="mb-2">
                    <label for="rating">Оценка</label>
                    <input type="number" name="rating" id="rating" min="1" max="5" value="{{ old('rating') }}" class="form-control">
                    @error('rating') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="body">Отзыв</label>
                    <textarea name="body" id="body" class="form-control" rows="3">{{ old('body') }}</textarea>
                    @error('body') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        @else
            <p class="mt-3"><a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв.</p>
        @endauth
    </div>
@endsection
