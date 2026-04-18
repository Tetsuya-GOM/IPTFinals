<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = collect(session('cart', []));
        $subtotal = $cart->sum(fn (array $item) => $item['price'] * $item['quantity']);

        return view('cart.index', [
            'cartItems' => $cart,
            'subtotal' => $subtotal,
            'deliveryFee' => $cart->isNotEmpty() ? 49 : 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return back()->with('error', 'Please log in to add items to cart.');
        }

        // Check if user is admin and trying to add their own product
        if (auth()->user()->is_admin) {
            $menuItem = MenuItem::findOrFail($request->input('menu_item_id'));
            return back()->with('error', 'Admins cannot add their own products to cart.');
        }

        $validated = $request->validate([
            'menu_item_id' => ['required', 'exists:menu_items,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $menuItem = MenuItem::findOrFail($validated['menu_item_id']);
        $quantity = $validated['quantity'] ?? 1;
        $cart = session('cart', []);

        if (isset($cart[$menuItem->id])) {
            $cart[$menuItem->id]['quantity'] += $quantity;
        } else {
            $cart[$menuItem->id] = [
                'id' => $menuItem->id,
                'name' => $menuItem->name,
                'price' => (float) $menuItem->price,
                'image_url' => $menuItem->image_url,
                'prep_time' => $menuItem->prep_time,
                'quantity' => $quantity,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('status', "{$menuItem->name} added to your cart.");
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$menuItem->id])) {
            $cart[$menuItem->id]['quantity'] = $validated['quantity'];
            session(['cart' => $cart]);
        }

        return back()->with('status', 'Cart updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$menuItem->id]);
        session(['cart' => $cart]);

        return back()->with('status', 'Item removed from your cart.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('status', 'Cart cleared.');
    }
}
