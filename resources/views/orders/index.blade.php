<x-layouts.store title="FoodHub | Orders">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">My Orders</p>
            <h1 class="mt-2 text-4xl font-black text-white">Track your FoodHub orders</h1>
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="block rounded-[2rem] border border-white/10 bg-white/5 p-6 transition hover:border-orange-300/30 hover:bg-white/10">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-orange-200">{{ $order->order_number }}</p>
                            <h2 class="mt-2 text-2xl font-black text-white">{{ $order->customer_name }}</h2>
                            <p class="mt-2 text-sm text-stone-400">{{ $order->items_count }} items • {{ $order->ordered_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="text-left md:text-right">
                            <p class="inline-flex rounded-full border border-white/15 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-white">{{ str_replace('_', ' ', $order->status) }}</p>
                            <p class="mt-3 text-xl font-black text-orange-200">PHP {{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-[2rem] border border-dashed border-white/15 bg-white/5 p-10 text-center">
                    <p class="text-xl font-bold text-white">No orders yet.</p>
                    <a href="{{ route('menu.index') }}" class="mt-5 inline-flex rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Start Ordering</a>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $orders->links() }}
        </div>
    </section>
</x-layouts.store>
