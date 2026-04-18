<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Item Name</span>
        <input type="text" name="name" value="{{ old('name', $menuItem->name ?? '') }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
        @error('name') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Category</span>
        <select name="category_id" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $menuItem->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Price</span>
        <input type="number" step="0.01" name="price" value="{{ old('price', $menuItem->price ?? '') }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
        @error('price') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Image URL</span>
        <input type="url" name="image_url" value="{{ old('image_url', $menuItem->image_url ?? '') }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
        @error('image_url') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Prep Time (mins)</span>
        <input type="number" name="prep_time" value="{{ old('prep_time', $menuItem->prep_time ?? 15) }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
        @error('prep_time') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="mb-2 block text-sm font-semibold text-stone-200">Calories</span>
        <input type="number" name="calories" value="{{ old('calories', $menuItem->calories ?? '') }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
        @error('calories') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
    </label>

    @isset($menuItem)
        <label class="block md:col-span-2">
            <span class="mb-2 block text-sm font-semibold text-stone-200">Slug</span>
            <input type="text" name="slug" value="{{ old('slug', $menuItem->slug) }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
            @error('slug') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
        </label>
    @endisset
</div>

<label class="mt-5 block">
    <span class="mb-2 block text-sm font-semibold text-stone-200">Description</span>
    <textarea name="description" rows="5" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">{{ old('description', $menuItem->description ?? '') }}</textarea>
    @error('description') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
</label>

<div class="mt-5 flex flex-wrap gap-6 text-sm text-stone-200">
    <label class="flex items-center gap-3">
        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menuItem->is_available ?? true)) class="h-5 w-5 rounded border-white/15 bg-stone-950 text-orange-500 focus:ring-orange-400">
        Available for ordering
    </label>
    <label class="flex items-center gap-3">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $menuItem->is_featured ?? false)) class="h-5 w-5 rounded border-white/15 bg-stone-950 text-orange-500 focus:ring-orange-400">
        Feature on homepage
    </label>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Save Item</button>
    <a href="{{ route('admin.menu-items.index') }}" class="rounded-full border border-white/15 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/30">Cancel</a>
</div>
