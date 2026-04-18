<div style="font-family: Arial, Helvetica, sans-serif; color: #1f2937; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">FoodHub Order Confirmed</h1>
    <p style="margin: 0 0 12px;">Thanks for ordering with FoodHub. Your receipt is attached as a PDF.</p>
    <p style="margin: 0 0 12px;">
        <strong>Order Number:</strong> {{ $order->order_number }}<br>
        <strong>Total:</strong> PHP {{ number_format($order->total_amount, 2) }}<br>
        <strong>Payment Method:</strong> {{ str_replace('_', ' ', $order->payment_method) }}
    </p>
    <p style="margin: 0;">We’ll update you as soon as your order moves from preparation to delivery.</p>
</div>
