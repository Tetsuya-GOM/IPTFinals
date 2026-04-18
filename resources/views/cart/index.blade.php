<x-layouts.store title="FoodHub | Cart">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Cart</p>
            <h1 class="mt-2 text-4xl font-black text-white">Review your order</h1>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1.3fr_0.7fr]">
            <div class="space-y-4">
                @forelse ($cartItems as $item)
                    <article class="flex flex-col gap-5 rounded-[2rem] border border-white/10 bg-white/5 p-5 sm:flex-row">
                        <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="h-32 w-full rounded-[1.5rem] object-cover sm:w-40">
                        <div class="flex-1">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h2 class="text-2xl font-black text-white">{{ $item['name'] }}</h2>
                                    <p class="mt-2 text-sm text-stone-400">Ready in about {{ $item['prep_time'] }} mins</p>
                                </div>
                                <p class="text-lg font-black text-orange-200">PHP {{ number_format($item['price'], 2) }}</p>
                            </div>
                            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <form method="POST" action="{{ route('cart.update', $item['id']) }}" class="flex items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" min="1" max="20" name="quantity" value="{{ $item['quantity'] }}" class="w-24 rounded-full border border-white/10 bg-stone-950/60 px-4 py-3 text-center text-sm text-white focus:border-orange-300 focus:outline-none">
                                    <button class="rounded-full border border-white/15 px-4 py-3 text-xs font-bold uppercase tracking-[0.2em] text-white hover:border-white/30">Update</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $item['id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-sm font-semibold text-rose-300 hover:text-rose-200">Remove</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-white/15 bg-white/5 p-10 text-center">
                        <p class="text-xl font-bold text-white">Your cart is empty.</p>
                        <p class="mt-3 text-stone-400">Start with a few crowd favorites from the menu.</p>
                        <a href="{{ route('menu.index') }}" class="mt-6 inline-flex rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Browse Menu</a>
                    </div>
                @endforelse
            </div>

            <aside class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-black text-white">Summary</h2>
                <div class="mt-6 space-y-4 text-sm text-stone-300">
                    <div class="flex items-center justify-between">
                        <span>Subtotal</span>
                        <span>PHP {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Delivery Fee</span>
                        <span>PHP {{ number_format($deliveryFee, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-white/10 pt-4 text-base font-black text-white">
                        <span>Total</span>
                        <span>PHP {{ number_format($subtotal + $deliveryFee, 2) }}</span>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <a href="{{ route('checkout.create') }}" class="block rounded-full bg-orange-500 px-5 py-3 text-center text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400 {{ $cartItems->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">Proceed to Checkout</a>
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button class="w-full rounded-full border border-white/15 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/30 {{ $cartItems->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">Clear Cart</button>
                    </form>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.store>
