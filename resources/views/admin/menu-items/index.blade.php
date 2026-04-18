<x-layouts.store title="FoodHub | Menu Items">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Admin Menu</p>
                <h1 class="mt-2 text-4xl font-black text-white">Manage menu items</h1>
            </div>
            <a href="{{ route('admin.menu-items.create') }}" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">New Item</a>
        </div>

        <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm text-stone-300">
                <thead class="bg-white/5 text-xs uppercase tracking-[0.25em] text-stone-400">
                    <tr>
                        <th class="px-6 py-4">Item</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Available</th>
                        <th class="px-6 py-4">Featured</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($menuItems as $menuItem)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-bold text-white">{{ $menuItem->name }}</p>
                                <p class="text-xs text-stone-500">{{ $menuItem->slug }}</p>
                            </td>
                            <td class="px-6 py-4">{{ $menuItem->category->name }}</td>
                            <td class="px-6 py-4">PHP {{ number_format($menuItem->price, 2) }}</td>
                            <td class="px-6 py-4">{{ $menuItem->is_available ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-4">{{ $menuItem->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.menu-items.edit', $menuItem) }}" class="text-orange-200 hover:text-orange-100">Edit</a>
                                    <form method="POST" action="{{ route('admin.menu-items.destroy', $menuItem) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-300 hover:text-rose-200">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-10">{{ $menuItems->links() }}</div>
    </section>
</x-layouts.store>
