<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'featuredItems' => MenuItem::with('category')
                ->where('is_featured', true)
                ->where('is_available', true)
                ->latest()
                ->take(6)
                ->get(),
            'featuredCategories' => Category::where('is_featured', true)->take(4)->get(),
            'stats' => [
                'menu_items' => MenuItem::count(),
                'orders' => Order::count(),
                'categories' => Category::count(),
            ],
        ]);
    }
}
