<x-layouts.store title="FoodHub | Categories">
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-orange-200">Admin Categories</p>
                <h1 class="mt-2 text-4xl font-black text-white">Manage food categories</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">New Category</a>
        </div>

        <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm text-stone-300">
                <thead class="bg-white/5 text-xs uppercase tracking-[0.25em] text-stone-400">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Items</th>
                        <th class="px-6 py-4">Featured</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">{{ $category->name }}</td>
                            <td class="px-6 py-4">{{ $category->slug }}</td>
                            <td class="px-6 py-4">{{ $category->menu_items_count }}</td>
                            <td class="px-6 py-4">{{ $category->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-orange-200 hover:text-orange-100">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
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

        <div class="mt-10">{{ $categories->links() }}</div>
    </section>
</x-layouts.store>
