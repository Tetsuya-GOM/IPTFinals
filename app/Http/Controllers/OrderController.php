<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\OrderReceiptPdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('orders.show', [
            'order' => $order->load('items'),
        ]);
    }

    public function receipt(Request $request, Order $order, OrderReceiptPdf $orderReceiptPdf): StreamedResponse
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $pdf = $orderReceiptPdf->generate($order);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf;
        }, 'FoodHub-'.$order->order_number.'-receipt.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
