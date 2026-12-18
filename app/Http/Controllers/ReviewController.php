<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user')->where('is_approved', true)->latest()->get();

        return view('reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Поставьте оценку',
            'rating.integer' => 'Оценка должна быть числом',
            'rating.min' => 'Оценка от 1 до 5',
            'rating.max' => 'Оценка от 1 до 5',
            'body.required' => 'Напишите отзыв',
            'body.max' => 'Отзыв не длиннее 1000 символов',
        ]);

        $data['user_id'] = $request->user()->id;
        Review::create($data);

        return redirect()->route('reviews.index')->with('status', 'Отзыв отправлен на модерацию');
    }

    public function moderate()
    {
        $reviews = Review::with('user')->latest()->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews.index');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index');
    }
}
