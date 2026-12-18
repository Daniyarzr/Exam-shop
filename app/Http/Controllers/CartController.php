<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        $total = $products->sum(function ($product) use ($cart) {
            return $product->price * $cart[$product->id];
        });
        return view('cart.index', compact('products', 'cart', 'total'));
    }

    public function store(Request $request)
{
    $id = $request->integer('product_id');
    $cart = session('cart', []);
    $cart[$id] = ($cart[$id] ?? 0) + 1;
    session(['cart' => $cart]);
    return redirect()->route('cart.index');
}
public function destroy($id)
{
    $cart = session('cart', []);
    unset($cart[$id]);
    session(['cart' => $cart]);
    return redirect()->route('cart.index');
}
public function update(Request $request, $id)
{
    $cart = session('cart', []);
    $cart[$id] = ($cart[$id] ?? 0) + $request->integer('change');

    if ($cart[$id] < 1) {
        unset($cart[$id]);
    }

    session(['cart' => $cart]);

    return redirect()->route('cart.index');
}

public function checkout()
{
    [$products, $cart, $total] = $this->cartData();

    return view('cart.checkout', compact('products', 'cart', 'total'));
}

public function place(Request $request)
{
    [$products, $cart, $total] = $this->cartData();

    if ($products->isEmpty()) {
        return redirect()->route('cart.index');
    }

    $order = Order::create([
        'user_id' => $request->user()->id,
        'total' => $total,
    ]);

    foreach ($products as $product) {
        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => $cart[$product->id],
            'price' => $product->price,
        ]);
    }

    session()->forget('cart');

    return redirect()->route('orders.show', $order);
}

private function cartData(): array
{
    $cart = session('cart', []);
    $products = Product::whereIn('id', array_keys($cart))->get();
    $total = $products->sum(fn ($product) => $product->price * $cart[$product->id]);

    return [$products, $cart, $total];
}
}
