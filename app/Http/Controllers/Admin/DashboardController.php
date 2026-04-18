<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $topItems = OrderItem::selectRaw('item_name, SUM(quantity) as total_sold')
            ->groupBy('item_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'metrics' => [
                'sales' => Order::sum('total_amount'),
                'orders' => Order::count(),
                'customers' => User::where('is_admin', false)->count(),
                'menu_items' => MenuItem::count(),
            ],
            'recentOrders' => Order::latest()->take(5)->get(),
            'topItems' => $topItems,
        ]);
    }
}
