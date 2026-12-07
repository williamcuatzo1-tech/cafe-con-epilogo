<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::detailed();

        return view('cart.index', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'type'     => 'required|in:book,coffee',
            'id'       => 'required|integer',
            'quantity' => 'nullable|integer|min:1|max:20',
            'options'  => 'nullable|array',
        ]);

        $options = $data['type'] === 'coffee' ? (array) $request->input('options', []) : [];

        if (! Cart::add($data['type'], (int) $data['id'], (int) ($data['quantity'] ?? 1), $options)) {
            return back()->with('error', 'Lo sentimos, ese producto está agotado.');
        }

        return back()->with('success', $data['type'] === 'coffee' ? '¡Tu bebida se agregó al carrito!' : 'Producto agregado al carrito.');
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0']);
        Cart::update($key, (int) $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function remove(string $key)
    {
        Cart::remove($key);

        return redirect()->route('cart.index')->with('success', 'Producto quitado del carrito.');
    }
}