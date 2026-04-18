<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();
        $search = $request->string('search')->toString();

        $items = MenuItem::with('category')
            ->where('is_available', true)
            ->when($categorySlug, fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)
            ))
            ->when($search, fn ($query) => $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('menu.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'selectedCategory' => $categorySlug,
            'search' => $search,
        ]);
    }
}
