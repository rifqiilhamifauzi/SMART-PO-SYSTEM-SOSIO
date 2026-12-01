<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SellerOrderController extends Controller
{
    public function index(Request $request): Response
    {
        $store = $request->user()->store;
        $status = $request->input('status');

        $query = Order::where('store_id', $store->id)
            ->with(['user', 'items.product'])
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(12)->withQueryString();

        $counts = [
            'all' => Order::where('store_id', $store->id)->count(),
            'pending' => Order::where('store_id', $store->id)->where('status', 'pending')->count(),
            'confirmed' => Order::where('store_id', $store->id)->where('status', 'confirmed')->count(),
            'processing' => Order::where('store_id', $store->id)->where('status', 'processing')->count(),
            'ready_for_pickup' => Order::where('store_id', $store->id)->where('status', 'ready_for_pickup')->count(),
            'shipped' => Order::where('store_id', $store->id)->where('status', 'shipped')->count(),
            'completed' => Order::where('store_id', $store->id)->where('status', 'completed')->count(),
            'rejected' => Order::where('store_id', $store->id)->where('status', 'rejected')->count(),
            'cancelled' => Order::where('store_id', $store->id)->where('status', 'cancelled')->count(),
        ];

        return Inertia::render('Seller/Orders/Index', [
            'orders' => $orders,
            'counts' => $counts,
            'currentStatus' => $status ?? 'all',
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        $store = $request->user()->store;
        if ($order->store_id !== $store->id) {
            abort(403);
        }

        $order->load([
            'user',
            'items.product',
            'statusHistories.changedByUser',
            'review',
        ]);

        return Inertia::render('Seller/Orders/Show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $store = $request->user()->store;
        if ($order->store_id !== $store->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,processing,ready_for_pickup,shipped,completed,rejected',
            'notes' => 'nullable|string|max:500',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:500',
            'estimated_ready_at' => 'nullable|date',
        ]);

        $newStatus = $validated['status'];
        $notes = $validated['notes'] ?? null;

        $updateData = [
            'status' => $newStatus,
        ];

        if ($newStatus === 'rejected') {
            $updateData['rejection_reason'] = $validated['rejection_reason'];
            // Restore product stock
            foreach ($order->items as $item) {
                if ($item->product && !$item->product->is_unlimited_stock) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        if (!empty($validated['estimated_ready_at'])) {
            $updateData['estimated_ready_at'] = $validated['estimated_ready_at'];
        }

        if ($newStatus === 'completed') {
            $updateData['completed_at'] = now();
        }

        if ($notes) {
            $updateData['seller_notes'] = $notes;
        }

        $order->update($updateData);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $newStatus,
            'notes' => $notes ?? ($newStatus === 'rejected' ? "Alasan: {$validated['rejection_reason']}" : "Status diperbarui oleh penjual."),
            'changed_by_user_id' => $request->user()->id,
        ]);

        // Notify Buyer
        $statusLabels = [
            'confirmed' => 'Pesanan Dikonfirmasi Penjual',
            'processing' => 'Pesanan Sedang Diproses',
            'ready_for_pickup' => 'Pesanan Siap Diambil!',
            'shipped' => 'Pesanan Dalam Pengiriman',
            'completed' => 'Pesanan Telah Diselesaikan',
            'rejected' => 'Pesanan Ditolak Penjual',
        ];

        AppNotification::create([
            'user_id' => $order->user_id,
            'title' => $statusLabels[$newStatus] ?? 'Update Status Pesanan',
            'message' => "Pesanan #{$order->order_number} dari {$store->name} kini berstatus: " . ($order->status_label),
            'link' => "/orders/{$order->id}",
            'type' => 'status',
        ]);

        return back()->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui menjadi {$order->status_label}.");
    }
}

