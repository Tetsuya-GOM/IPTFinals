<x-layouts.store title="FoodHub | Home">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div>
                <p class="mb-3 inline-flex rounded-full border border-orange-400/30 bg-orange-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.35em] text-orange-200">Food ordering system</p>
                <h1 class="max-w-3xl text-5xl font-black leading-tight text-white sm:text-6xl">FoodHub serves bold comfort food for hungry campus days.</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-300">Browse fresh meals, add favorites to your cart, place orders, and manage everything from a full admin dashboard built with Laravel and Breeze.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('menu.index') }}" class="rounded-full bg-orange-500 px-6 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Order Now</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/35">Track Orders</a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/35">Create Account</a>
                    @endauth
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-3xl font-black text-white">{{ $stats['menu_items'] }}+</p>
                        <p class="mt-2 text-sm text-stone-400">Menu items ready to browse</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-3xl font-black text-white">{{ $stats['categories'] }}</p>
                        <p class="mt-2 text-sm text-stone-400">Curated food categories</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-3xl font-black text-white">{{ $stats['orders'] }}</p>
                        <p class="mt-2 text-sm text-stone-400">Orders handled in this demo</p>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-3 shadow-2xl shadow-orange-950/40">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80" alt="Food spread" class="h-[560px] w-full rounded-[1.6rem] object-cover">
                <div class="absolute bottom-8 left-8 right-8 rounded-[1.75rem] border border-white/10 bg-stone-950/80 p-6 backdrop-blur">
                    <p class="text-sm uppercase tracking-[0.35em] text-orange-200">Trending tonight</p>
                    <p class="mt-3 text-3xl font-black text-white">Fast ordering. Warm meals. Clean admin workflow.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Categories</p>
                <h2 class="mt-2 text-3xl font-black text-white">What FoodHub is serving</h2>
            </div>
            <a href="{{ route('menu.index') }}" class="text-sm font-semibold text-orange-200 hover:text-orange-100">View full menu</a>
        </div>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($featuredCategories as $category)
                <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="rounded-[2rem] border border-white/10 bg-white/5 p-6 transition hover:-translate-y-1 hover:border-orange-300/30 hover:bg-white/10">
                    <p class="text-sm uppercase tracking-[0.25em] text-orange-200">{{ $category->name }}</p>
                    <p class="mt-4 text-sm leading-7 text-stone-300">{{ $category->description }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Featured dishes</p>
                <h2 class="mt-2 text-3xl font-black text-white">Campus favorites with real images</h2>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($featuredItems as $item)
                <article class="flex h-full flex-col overflow-hidden rounded-[2rem] border border-white/10 bg-white/5">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-60 w-full object-cover">
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-orange-200">{{ $item->category->name }}</p>
                                <h3 class="mt-2 text-2xl font-black text-white">{{ $item->name }}</h3>
                            </div>
                            <p class="text-xl font-black text-orange-200">PHP {{ number_format($item->price, 2) }}</p>
                        </div>
                        <p class="mt-4 text-sm leading-7 text-stone-300">{{ $item->description }}</p>
                        <div class="mt-5 flex items-center justify-between text-sm text-stone-400">
                            <span>{{ $item->prep_time }} mins</span>
                            <span>{{ $item->calories }} cal</span>
                        </div>
                        @guest
                            <div class="mt-auto pt-6">
                                <button onclick="window.location.href='{{ route('login') }}'" class="w-full rounded-full border border-white/15 px-6 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/35">
                                    {{ __('Login to Order') }}
                                </button>
                            </div>
                        @else
                            @if(auth()->user()->is_admin)
                                <div class="mt-auto pt-6 text-center">
                                    <p class="text-orange-400 text-sm">{{ __('Admins cannot order their own products') }}</p>
                                </div>
                            @else
                                <form method="POST" action="{{ route('cart.store') }}" class="mt-auto flex items-center gap-3 pt-6">
                                    @csrf
                                    <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                    <input type="number" min="1" max="20" value="1" name="quantity" class="w-20 rounded-full border border-white/10 bg-stone-950/60 px-4 py-3 text-center text-sm text-white focus:border-orange-300 focus:outline-none">
                                    <button class="flex-1 rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Add To Cart</button>
                                </form>
                            @endif
                        @endguest
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.store>
