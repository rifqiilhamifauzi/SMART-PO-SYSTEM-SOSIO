<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminReportController extends Controller
{
    public function index(): Response
    {
        $salesVolume = Order::where('status', 'completed')
            ->selectRaw('DATE(completed_at) as date, SUM(total_amount) as total, COUNT(id) as count')
            ->groupBy('date')
            ->orderByDesc('date')
            ->take(14)
            ->get();

        $canteenVsStudent = [
            'canteen_gmv' => (float) Order::where('status', 'completed')->whereHas('store', fn ($q) => $q->where('type', 'canteen'))->sum('total_amount'),
            'student_gmv' => (float) Order::where('status', 'completed')->whereHas('store', fn ($q) => $q->where('type', 'student'))->sum('total_amount'),
            'canteen_orders' => Order::whereHas('store', fn ($q) => $q->where('type', 'canteen'))->count(),
            'student_orders' => Order::whereHas('store', fn ($q) => $q->where('type', 'student'))->count(),
        ];

        $topSellingProducts = Product::with('store')
            ->orderByDesc('total_sold')
            ->take(8)
            ->get();

        $topStoresByRevenue = Store::with(['category', 'campusLocation'])
            ->withSum(['orders' => fn ($q) => $q->where('status', 'completed')], 'total_amount')
            ->orderByDesc('orders_sum_total_amount')
            ->take(8)
            ->get();

        return Inertia::render('Admin/Reports/Index', [
            'salesVolume' => $salesVolume,
            'canteenVsStudent' => $canteenVsStudent,
            'topSellingProducts' => $topSellingProducts,
            'topStoresByRevenue' => $topStoresByRevenue,
        ]);
    }
}

