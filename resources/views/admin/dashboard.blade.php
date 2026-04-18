<x-layouts.store title="FoodHub | Admin Dashboard">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Admin</p>
            <h1 class="mt-2 text-4xl font-black text-white">FoodHub dashboard</h1>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6"><p class="text-sm text-stone-400">Total Sales</p><p class="mt-2 text-3xl font-black text-white">PHP {{ number_format($metrics['sales'], 2) }}</p></div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6"><p class="text-sm text-stone-400">Orders</p><p class="mt-2 text-3xl font-black text-white">{{ $metrics['orders'] }}</p></div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6"><p class="text-sm text-stone-400">Customers</p><p class="mt-2 text-3xl font-black text-white">{{ $metrics['customers'] }}</p></div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6"><p class="text-sm text-stone-400">Menu Items</p><p class="mt-2 text-3xl font-black text-white">{{ $metrics['menu_items'] }}</p></div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl font-black text-white">Recent Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-orange-200">Manage</a>
                </div>
                <div class="space-y-4">
                    @foreach ($recentOrders as $order)
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-4 text-sm">
                            <div>
                                <p class="font-bold text-white">{{ $order->order_number }}</p>
                                <p class="text-stone-400">{{ $order->customer_name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-orange-200">PHP {{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-stone-400">{{ str_replace('_', ' ', $order->status) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <h2 class="mb-5 text-2xl font-black text-white">Top Ordered Items</h2>
                <div class="space-y-4">
                    @foreach ($topItems as $item)
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-4 text-sm">
                            <p class="font-bold text-white">{{ $item->item_name }}</p>
                            <p class="text-orange-200">{{ $item->total_sold }} sold</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('admin.categories.index') }}" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Manage Categories</a>
            <a href="{{ route('admin.menu-items.index') }}" class="rounded-full border border-white/15 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/30">Manage Menu</a>
            <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-white/15 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/30">Manage Orders</a>
        </div>
    </section>
</x-layouts.store>
