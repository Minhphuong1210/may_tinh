<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ===== Bộ lọc ngày =====
        $from = $request->from_date 
            ? Carbon::parse($request->from_date)->startOfDay() 
            : now()->subDays(30)->startOfDay();

        $to = $request->to_date 
            ? Carbon::parse($request->to_date)->endOfDay() 
            : now()->endOfDay();

        // ===== Filter sản phẩm =====
        $productId = $request->product_id;

        // ===== Query orders =====
        $orderQuery = DB::table('orders')
            ->whereBetween('created_at', [$from, $to]);

        // ===== Tổng doanh thu =====
        $totalRevenue = (clone $orderQuery)
            ->where('status', 'delivered')
            ->sum('total');

        // ===== Tổng đơn =====
        $totalOrders = (clone $orderQuery)->count();

        // ===== Tổng sản phẩm bán =====
        $totalSold = DB::table('order_items')
            ->whereBetween('created_at', [$from, $to])
            ->sum('quantity');

        // ===== Top sản phẩm =====
        $topProducts = DB::table('order_items')
            ->select('product_name', DB::raw('SUM(quantity) as total'))
            ->whereBetween('created_at', [$from, $to])
            ->when($productId, function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })
            ->groupBy('product_name')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // ===== Doanh thu theo ngày =====
        $revenues = DB::table('orders')
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->whereBetween('created_at', [$from, $to])
            ->where('status', 'delivered')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        // ===== Trạng thái đơn =====
        $orderStatus = DB::table('orders')
            ->select('status', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('status')
            ->pluck('total', 'status');

        // ===== Thanh toán =====
        $paymentStats = DB::table('orders')
            ->select('payment_method', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        // ===== Danh sách sản phẩm (để filter) =====
        $products = DB::table('products')->pluck('name', 'id');

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalSold',
            'topProducts',
            'revenues',
            'orderStatus',
            'paymentStats',
            'products',
            'from',
            'to',
            'productId'
        ));
    }
}