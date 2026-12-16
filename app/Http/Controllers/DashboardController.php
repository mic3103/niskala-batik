<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $topProducts = Product::query()
                ->leftJoin('order_items', 'product.productID', '=', 'order_items.productID')
                ->leftJoin('orders', 'order_items.orderID', '=', 'orders.orderID')
                ->select(
                    'product.productID',
                    'product.productName',
                    DB::raw("COALESCE(SUM(CASE WHEN orders.paymentStatus = 'paid' THEN order_items.quantity ELSE 0 END), 0) as units_sold"),
                    DB::raw("COALESCE(SUM(CASE WHEN orders.paymentStatus = 'paid' THEN order_items.subtotal ELSE 0 END), 0) as revenue"),
                )
                ->groupBy('product.productID', 'product.productName')
                ->orderByDesc('units_sold')
                ->take(5)
                ->get();

            return view('dashboard.index', [
                'productCount' => Product::count(),
                'orderCount' => Order::count(),
                'paidRevenue' => Order::where('paymentStatus', 'paid')->sum('totalAmount'),
                'lowStockCount' => Product::where('stock', '<=', 5)->count(),
                'topProducts' => $topProducts,
                'recentOrders' => Order::with('user')->latest('createdAt')->take(5)->get(),
            ]);
        }

        return view('dashboard.index', [
            'orderCount' => $user->orders()->count(),
            'recentOrders' => $user->orders()->latest('createdAt')->take(5)->get(),
        ]);
    }
}
