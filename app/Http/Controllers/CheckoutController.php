<?php

namespace App\Http\Controllers;

use App\Mail\OrderReceiptMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = collect(session('cart', []));

        if ($cart->isEmpty()) {
            return redirect()->route('menu.index')->with('status', 'Your cart is empty. Add something delicious first.');
        }

        $subtotal = $cart->sum(fn (array $item) => $item['price'] * $item['quantity']);

        return view('checkout.index', [
            'cartItems' => $cart,
            'subtotal' => $subtotal,
            'deliveryFee' => 49,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = collect(session('cart', []));

        if ($cart->isEmpty()) {
            return redirect()->route('menu.index')->with('status', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash_on_delivery,gcash'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $subtotal = $cart->sum(fn (array $item) => $item['price'] * $item['quantity']);
        $deliveryFee = 49;

        $order = DB::transaction(function () use ($request, $validated, $cart, $subtotal, $deliveryFee) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'FH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                ...$validated,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $subtotal + $deliveryFee,
                'ordered_at' => now(),
            ]);

            foreach ($cart as $item) {
                $order->items()->create([
                    'menu_item_id' => $item['id'],
                    'item_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        $statusMessage = 'Order placed successfully. Your receipt has been emailed to you.';

        try {
            Mail::to($order->customer_email)->send(new OrderReceiptMail($order));
        } catch (Throwable $exception) {
            Log::warning('Order receipt email failed to send.', [
                'order_id' => $order->id,
                'email' => $order->customer_email,
                'error' => $exception->getMessage(),
            ]);

            $statusMessage = 'Order placed successfully. We could not email the receipt right now, but you can download it from the order page.';
        }

        return redirect()->route('orders.show', $order)->with('status', $statusMessage);
    }
}
