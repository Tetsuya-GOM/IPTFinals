<x-layouts.store title="FoodHub | {{ $order->order_number }}">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Order Details</p>
                <h1 class="mt-2 text-4xl font-black text-white">{{ $order->order_number }}</h1>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('orders.receipt', $order) }}" class="inline-flex items-center justify-center rounded-full border border-orange-300/40 px-5 py-3 text-xs font-bold uppercase tracking-[0.25em] text-orange-100 transition hover:border-orange-200 hover:text-white">Download Receipt PDF</a>
                <span class="inline-flex rounded-full border border-white/15 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-white">{{ str_replace('_', ' ', $order->status) }}</span>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_0.9fr]">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-black text-white">Items</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-4">
                            <div>
                                <p class="text-lg font-bold text-white">{{ $item->item_name }}</p>
                                <p class="text-sm text-stone-400">Quantity: {{ $item->quantity }}</p>
                            </div>
                            <p class="text-sm font-semibold text-orange-200">PHP {{ number_format($item->line_total, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-black text-white">Delivery Info</h2>
                <div class="mt-6 space-y-4 text-sm text-stone-300">
                    <div><p class="text-stone-500">Customer</p><p class="mt-1 text-white">{{ $order->customer_name }}</p></div>
                    <div><p class="text-stone-500">Email</p><p class="mt-1 text-white">{{ $order->customer_email }}</p></div>
                    <div><p class="text-stone-500">Phone</p><p class="mt-1 text-white">{{ $order->customer_phone }}</p></div>
                    <div><p class="text-stone-500">Address</p><p class="mt-1 text-white">{{ $order->delivery_address }}</p></div>
                    <div><p class="text-stone-500">Payment</p><p class="mt-1 text-white">{{ str_replace('_', ' ', $order->payment_method) }}</p></div>
                    <div><p class="text-stone-500">Notes</p><p class="mt-1 text-white">{{ $order->notes ?: 'No special delivery notes.' }}</p></div>
                    <div class="border-t border-white/10 pt-4">
                        <div class="flex justify-between"><span>Subtotal</span><span>PHP {{ number_format($order->subtotal, 2) }}</span></div>
                        <div class="mt-3 flex justify-between"><span>Delivery Fee</span><span>PHP {{ number_format($order->delivery_fee, 2) }}</span></div>
                        <div class="mt-3 flex justify-between text-base font-black text-white"><span>Total</span><span>PHP {{ number_format($order->total_amount, 2) }}</span></div>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.store>
