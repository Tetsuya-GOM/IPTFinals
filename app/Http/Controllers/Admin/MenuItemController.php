<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(): View
    {
        return view('admin.menu-items.index', [
            'menuItems' => MenuItem::with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.menu-items.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:1'],
            'image_url' => ['required', 'url', 'max:2000'],
            'prep_time' => ['required', 'integer', 'min:1', 'max:180'],
            'calories' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        MenuItem::create([
            ...$validated,
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'is_available' => (bool) ($validated['is_available'] ?? false),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu item created.');
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('admin.menu-items.edit', [
            'menuItem' => $menuItem,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:1'],
            'image_url' => ['required', 'url', 'max:2000'],
            'prep_time' => ['required', 'integer', 'min:1', 'max:180'],
            'calories' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'slug' => ['nullable', 'string', Rule::unique('menu_items')->ignore($menuItem->id)],
        ]);

        $menuItem->update([
            ...$validated,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'is_available' => (bool) ($validated['is_available'] ?? false),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu item deleted.');
    }
}
