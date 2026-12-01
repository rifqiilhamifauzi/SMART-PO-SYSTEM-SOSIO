<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SellerDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $store = $user->store;

        $orders = Order::where('store_id', $store->id)
            ->with(['user', 'items'])
            ->latest()
            ->take(8)
            ->get();

        $metrics = [
            'total_revenue' => (float) Order::where('store_id', $store->id)->where('status', 'completed')->sum('total_amount'),
            'total_orders' => Order::where('store_id', $store->id)->count(),
            'pending_orders' => Order::where('store_id', $store->id)->where('status', 'pending')->count(),
            'processing_orders' => Order::where('store_id', $store->id)->whereIn('status', ['confirmed', 'processing', 'ready_for_pickup', 'shipped'])->count(),
            'completed_orders' => Order::where('store_id', $store->id)->where('status', 'completed')->count(),
            'total_products' => Product::where('store_id', $store->id)->count(),
            'rating_avg' => (float) $store->rating_avg,
            'rating_count' => (int) $store->rating_count,
        ];

        return Inertia::render('Seller/Dashboard', [
            'store' => $store,
            'orders' => $orders,
            'metrics' => $metrics,
        ]);
    }

    public function toggleStoreStatus(Request $request): RedirectResponse
    {
        $store = $request->user()->store;
        $store->update([
            'is_open' => !$store->is_open,
        ]);

        $statusStr = $store->is_open ? 'dibuka (menerima pesanan)' : 'ditutup sementara';
        return back()->with('success', "Status toko berhasil diubah menjadi {$statusStr}.");
    }

    public function togglePoStatus(Request $request): RedirectResponse
    {
        $store = $request->user()->store;

        $validated = $request->validate([
            'po_status' => 'required|in:open,closed',
            'po_batch_info' => 'nullable|string|max:255',
            'po_end_time' => 'nullable|date',
            'estimated_prep_time' => 'nullable|string|max:100',
        ]);

        $store->update($validated);

        return back()->with('success', 'Pengaturan periode Pre-Order berhasil disimpan.');
    }
}

