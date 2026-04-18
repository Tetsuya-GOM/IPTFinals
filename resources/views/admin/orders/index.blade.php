<x-layouts.store title="FoodHub | Manage Orders">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Admin Orders</p>
            <h1 class="mt-2 text-4xl font-black text-white">Manage customer orders</h1>
        </div>

        <div class="space-y-4">
            @foreach ($orders as $order)
                <article class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.25em] text-orange-200">{{ $order->order_number }}</p>
                            <h2 class="mt-2 text-2xl font-black text-white">{{ $order->customer_name }}</h2>
                            <p class="mt-2 text-sm text-stone-400">{{ $order->customer_email }} • {{ $order->customer_phone }}</p>
                            <p class="mt-2 text-sm text-stone-400">{{ $order->delivery_address }}</p>
                        </div>
                        <div class="flex flex-col gap-3 lg:items-end">
                            <p class="text-xl font-black text-orange-200">PHP {{ number_format($order->total_amount, 2) }}</p>
                            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex gap-3">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-full border border-white/10 bg-stone-950/60 px-4 py-3 text-sm text-white focus:border-orange-300 focus:outline-none">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                                    @endforeach
                                </select>
                                <button class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Update</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">{{ $orders->links() }}</div>
    </section>
</x-layouts.store>
