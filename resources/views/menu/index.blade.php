<x-layouts.store title="FoodHub | Menu">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Menu</p>
                <h1 class="mt-2 text-4xl font-black text-white">Browse all FoodHub dishes</h1>
            </div>

            <form method="GET" class="grid gap-3 rounded-[2rem] border border-white/10 bg-white/5 p-4 md:grid-cols-[1fr_220px_auto]">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search for burgers, pasta, drinks..." class="rounded-full border border-white/10 bg-stone-950/50 px-5 py-3 text-sm text-white placeholder:text-stone-500 focus:border-orange-300 focus:outline-none">
                <select name="category" class="rounded-full border border-white/10 bg-stone-950/50 px-5 py-3 text-sm text-white focus:border-orange-300 focus:outline-none">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Filter</button>
            </form>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($items as $item)
                <article class="flex h-full flex-col overflow-hidden rounded-[2rem] border border-white/10 bg-white/5">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-60 w-full object-cover">
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center justify-between gap-4">
                            <span class="rounded-full border border-orange-300/25 bg-orange-400/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-orange-200">{{ $item->category->name }}</span>
                            <span class="text-lg font-black text-orange-200">PHP {{ number_format($item->price, 2) }}</span>
                        </div>
                        <h2 class="mt-4 text-2xl font-black text-white">{{ $item->name }}</h2>
                        <p class="mt-3 text-sm leading-7 text-stone-300">{{ $item->description }}</p>
                        <div class="mt-5 flex items-center justify-between text-sm text-stone-400">
                            <span>{{ $item->prep_time }} mins</span>
                            <span>{{ $item->calories ? $item->calories . ' cal' : 'Fresh daily' }}</span>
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
            @empty
                <div class="col-span-full rounded-[2rem] border border-dashed border-white/15 bg-white/5 p-10 text-center text-stone-300">
                    No menu items matched your filters.
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $items->links() }}
        </div>
    </section>
</x-layouts.store>
