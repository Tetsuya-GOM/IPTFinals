<label class="block">
    <span class="mb-2 block text-sm font-semibold text-stone-200">Category Name</span>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">
    @error('name') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
</label>

<label class="mt-5 block">
    <span class="mb-2 block text-sm font-semibold text-stone-200">Description</span>
    <textarea name="description" rows="4" class="w-full rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-3 text-white focus:border-orange-300 focus:outline-none">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description') <span class="mt-2 block text-sm text-rose-300">{{ $message }}</span> @enderror
</label>

<label class="mt-5 flex items-center gap-3 text-sm text-stone-200">
    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured ?? false)) class="h-5 w-5 rounded border-white/15 bg-stone-950 text-orange-500 focus:ring-orange-400">
    Mark as featured on the homepage
</label>

<div class="mt-6 flex gap-3">
    <button class="rounded-full bg-orange-500 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 hover:bg-orange-400">Save Category</button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-white/15 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white hover:border-white/30">Cancel</a>
</div>
