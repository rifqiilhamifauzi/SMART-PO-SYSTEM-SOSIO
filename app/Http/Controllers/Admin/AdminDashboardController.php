<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\StoreVerification;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function index(): Response
    {
        $pendingApplicationsCount = SellerApplication::where('status', 'pending')->count();
        $legacyPendingCount = StoreVerification::where('status', 'pending')->count();

        $metrics = [
            'total_users' => User::count(),
            'total_students' => User::whereIn('role', ['user', 'buyer'])->count(),
            'total_sellers' => User::whereIn('role', ['seller_store', 'seller_student', 'seller'])->count(),
            'total_stores' => Store::count(),
            'canteen_stores' => Store::canteen()->count(),
            'student_stores' => Store::student()->count(),
            'pending_verifications' => $pendingApplicationsCount + $legacyPendingCount,
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_gmv' => (float) Order::where('status', 'completed')->sum('total_amount'),
        ];

        $pendingVerifications = SellerApplication::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($app) {
                return [
                    'id' => $app->id,
                    'student_id_number' => $app->additional_data['nim'] ?? $app->user?->nim ?? '-',
                    'store' => [
                        'name' => $app->store_name,
                        'user' => [
                            'name' => $app->user?->name,
                        ],
                    ],
                ];
            });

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

