<x-layouts.store title="FoodHub | Checkout">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Checkout</p>
            <h1 class="mt-2 text-4xl font-black text-white">Complete your order</h1>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <form method="POST" action="{{ route('checkout.store') }}" class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                @csrf
                <div class="grid gap-5 md:grid-cols-2">
                    <label class="block">
                        <span class="mb-2 block text-sm font-semibold text-stone-200">Full Name</span>
                        <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
                        @error('customer_name') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-semibold text-stone-200">Email Address</span>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $user->email) }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
                        @error('customer_email') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-semibold text-stone-200">Phone Number</span>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
                        @error('customer_phone') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-semibold text-stone-200">Payment Method</span>
                        <select name="payment_method" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
                            <option value="cash_on_delivery" @selected(old('payment_method') === 'cash_on_delivery')>Cash on Delivery</option>
                            <option value="gcash" @selected(old('payment_method') === 'gcash')>GCash</option>
                        </select>
                        @error('payment_method') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="mt-5 block">
                    <span class="mb-2 block text-sm font-semibold text-stone-200">Delivery Address</span>
                    <textarea name="delivery_address" rows="4" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">{{ old('delivery_address', $user->address) }}</textarea>
                    @error('delivery_address') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>

                <label class="mt-5 block">
                    <span class="mb-2 block text-sm font-semibold text-stone-200">Notes for Delivery</span>
                    <textarea name="notes" rows="3" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">{{ old('notes') }}</textarea>
                    @error('notes') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>

                <button class="mt-6 w-full rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Place Order</button>
            </form>

            <aside class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-black text-white">Order Summary</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-4 text-sm text-stone-300">
                            <div>
                                <p class="font-semibold text-white">{{ $item['name'] }}</p>
                                <p>x{{ $item['quantity'] }}</p>
                            </div>
                            <span>PHP {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 space-y-3 text-sm text-stone-300">
                    <div class="flex justify-between"><span>Subtotal</span><span>PHP {{ number_format($subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span>Delivery Fee</span><span>PHP {{ number_format($deliveryFee, 2) }}</span></div>
                    <div class="flex justify-between border-t border-white/10 pt-4 text-base font-black text-white"><span>Total</span><span>PHP {{ number_format($subtotal + $deliveryFee, 2) }}</span></div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.store>
