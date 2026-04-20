<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalOrders  = Order::count();
        $totalUsers   = User::whereHas('role', fn($q) => $q->where('slug', 'client'))->count();
        $totalProducts = Product::where('status', 'active')->count();
        $lowStock     = Product::where('stock', '<=', 10)->where('status', '!=', 'inactive')->count();

        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        $ordersByStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $topProducts = DB::table('order_items')
            ->select('product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return response()->json([
            'kpis' => [
                'total_revenue'  => $totalRevenue,
                'total_orders'   => $totalOrders,
                'total_clients'  => $totalUsers,
                'total_products' => $totalProducts,
                'low_stock'      => $lowStock,
            ],
            'recent_orders'   => $recentOrders,
            'orders_by_status'=> $ordersByStatus,
            'top_products'    => $topProducts,
        ]);
    }
}
