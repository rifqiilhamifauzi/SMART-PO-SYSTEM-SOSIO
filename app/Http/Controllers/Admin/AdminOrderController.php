<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminOrderController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $storeId = $request->input('store_id');

        $query = Order::with(['user', 'store.campusLocation', 'items'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        $orders = $query->paginate(15)->withQueryString();
        $stores = Store::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'stores' => $stores,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'store_id' => $storeId,
            ],
        ]);
    }
}

