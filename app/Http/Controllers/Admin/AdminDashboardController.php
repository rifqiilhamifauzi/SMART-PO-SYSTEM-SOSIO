<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreVerification;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function index(): Response
    {
        $metrics = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'buyer')->count(),
            'total_sellers' => User::where('role', 'seller')->count(),
            'total_stores' => Store::count(),
            'canteen_stores' => Store::canteen()->count(),
            'student_stores' => Store::student()->count(),
            'pending_verifications' => StoreVerification::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_gmv' => (float) Order::where('status', 'completed')->sum('total_amount'),
        ];

        $pendingVerifications = StoreVerification::where('status', 'pending')
            ->with(['store.user', 'store.category'])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        $recentOrders = Order::with(['store', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $topStores = Store::with(['campusLocation', 'category'])
            ->orderByDesc('rating_avg')
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'metrics' => $metrics,
            'pendingVerifications' => $pendingVerifications,
            'recentOrders' => $recentOrders,
            'topStores' => $topStores,
        ]);
    }
}

