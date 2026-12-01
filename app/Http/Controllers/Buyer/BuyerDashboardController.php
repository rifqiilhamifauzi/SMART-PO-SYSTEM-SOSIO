<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BuyerDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        // 1. Stats
        $activeOrdersQuery = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'processing', 'ready_for_pickup', 'shipped']);

        $activeOrdersCount = (clone $activeOrdersQuery)->count();

        $completedOrdersCount = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        // 2. Active Orders (detailed with store and items)
        $activeOrders = $activeOrdersQuery
            ->with(['store.campusLocation', 'items.product'])
            ->latest()
            ->take(3)
            ->get();

        // 3. Recent Orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with(['store.campusLocation', 'items.product', 'review'])
            ->latest()
            ->take(5)
            ->get();

        // 4. Recommended Products for today
        $recommendedProducts = Product::where('is_available', true)
            ->whereHas('store', function ($q) {
                $q->where('status', 'active');
            })
            ->with(['store.campusLocation', 'category'])
            ->orderByDesc('rating_avg')
            ->orderByDesc('total_sold')
            ->take(4)
            ->get();

        // 5. Unread Chat Messages Count
        $unreadMessagesCount = Conversation::where('buyer_id', $user->id)
            ->get()
            ->sum(fn ($c) => $c->unreadCountFor($user->id));

        // 6. User store status
        $userStore = $user->store()->with('verification')->first();

        return Inertia::render('Buyer/Dashboard', [
            'stats' => [
                'activeOrdersCount' => $activeOrdersCount,
                'completedOrdersCount' => $completedOrdersCount,
                'totalSpent' => (float) $totalSpent,
                'unreadMessagesCount' => $unreadMessagesCount,
            ],
            'activeOrders' => $activeOrders,
            'recentOrders' => $recentOrders,
            'recommendedProducts' => $recommendedProducts,
            'userStore' => $userStore,
        ]);
    }
}

