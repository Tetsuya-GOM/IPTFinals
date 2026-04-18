<x-layouts.store title="FoodHub | Edit Menu Item">
    <section class="mx-auto max-w-4xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Admin Menu</p>
            <h1 class="mt-2 text-4xl font-black text-white">Edit {{ $menuItem->name }}</h1>
        </div>

        <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
            @csrf
            @method('PUT')
            @include('admin.menu-items.partials.form', ['menuItem' => $menuItem])
        </form>
    </section>
</x-layouts.store>
