<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;

class OrderController extends Controller
{
    public function profile()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $reviews = Review::where('user_id', auth()->id())->latest()->get();

        return view('profile.index', compact('orders', 'reviews'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}
