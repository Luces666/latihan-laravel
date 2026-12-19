<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        $today = today();

        $totalProducts = Product::query()->count();
        $lowStockCount = Product::query()->where('stock', '<', 10)->count();
        $totalCategories = Category::query()->count();
        $totalMembers = Member::query()->count();
        $activeMembers = Member::query()->where('status', 'Active')->count();
        $totalUsers = User::query()->count();

        $completedOrdersQuery = Order::query()->where('status', 'Completed');
        $totalOrders = (clone $completedOrdersQuery)->count();
        $totalRevenue = (int) (clone $completedOrdersQuery)->sum('total');
        $todayOrders = (clone $completedOrdersQuery)->whereDate('ordered_at', $today)->count();
        $todayRevenue = (int) (clone $completedOrdersQuery)->whereDate('ordered_at', $today)->sum('total');
        $totalItemsSold = (int) OrderItem::query()
            ->whereHas('order', fn ($query) => $query->where('status', 'Completed'))
            ->sum('quantity');

        $recentOrders = Order::query()
            ->with('member:id,name')
            ->withCount('items')
            ->latest('ordered_at')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category:id,name')
            ->where('stock', '<', 10)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'stats' => [
                'total_products' => $totalProducts,
                'low_stock_count' => $lowStockCount,
                'total_categories' => $totalCategories,
                'total_members' => $totalMembers,
                'active_members' => $activeMembers,
                'total_users' => $totalUsers,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'today_orders' => $todayOrders,
                'today_revenue' => $todayRevenue,
                'total_items_sold' => $totalItemsSold,
            ],
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
