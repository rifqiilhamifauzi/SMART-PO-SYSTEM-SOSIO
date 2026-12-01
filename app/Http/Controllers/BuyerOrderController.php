<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BuyerOrderController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->input('status');

        $query = Order::where('user_id', $request->user()->id)
            ->with(['store.campusLocation', 'items'])
            ->latest();

        if ($status && $status !== 'all') {
            if ($status === 'in_progress') {
                $query->whereIn('status', ['confirmed', 'processing', 'ready_for_pickup', 'shipped']);
            } else {
                $query->where('status', $status);
            }
        }

        $orders = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => Order::where('user_id', $request->user()->id)->count(),
            'pending' => Order::where('user_id', $request->user()->id)->where('status', 'pending')->count(),
            'in_progress' => Order::where('user_id', $request->user()->id)->whereIn('status', ['confirmed', 'processing', 'ready_for_pickup', 'shipped'])->count(),
            'completed' => Order::where('user_id', $request->user()->id)->where('status', 'completed')->count(),
            'cancelled' => Order::where('user_id', $request->user()->id)->whereIn('status', ['rejected', 'cancelled'])->count(),
        ];

        return Inertia::render('Buyer/Orders/Index', [
            'orders' => $orders,
            'counts' => $counts,
            'currentStatus' => $status ?? 'all',
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load([
            'store.campusLocation',
            'store.user',
            'items.product',
            'statusHistories.changedByUser',
            'review',
        ]);

        return Inertia::render('Buyer/Orders/Show', [
            'order' => $order,
        ]);
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah dikonfirmasi atau diproses tidak dapat dibatalkan secara sepihak.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'buyer_notes' => $order->buyer_notes . ($validated['reason'] ? " [Alasan pembatalan: {$validated['reason']}]" : ''),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'cancelled',
            'notes' => 'Pesanan dibatalkan oleh pembeli. ' . ($validated['reason'] ?? ''),
            'changed_by_user_id' => $request->user()->id,
        ]);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product && !$item->product->is_unlimited_stock) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        // Notify seller
        AppNotification::create([
            'user_id' => $order->store->user_id,
            'title' => 'Pesanan Dibatalkan Pembeli',
            'message' => "Pesanan #{$order->order_number} telah dibatalkan oleh pembeli ({$request->user()->name}).",
            'link' => "/seller/orders/{$order->id}",
            'type' => 'order',
        ]);

        return back()->with('success', 'Pesanan Anda berhasil dibatalkan.');
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if (!in_array($order->status, ['ready_for_pickup', 'shipped'])) {
            return back()->with('error', 'Status pesanan belum siap diambil atau dikirim.');
        }

        $order->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'completed',
            'notes' => 'Pesanan telah diterima dan diselesaikan oleh pembeli.',
            'changed_by_user_id' => $request->user()->id,
        ]);

        AppNotification::create([
            'user_id' => $order->store->user_id,
            'title' => 'Pesanan Selesai!',
            'message' => "Pesanan #{$order->order_number} telah dikonfirmasi selesai diterima oleh {$request->user()->name}.",
            'link' => "/seller/orders/{$order->id}",
            'type' => 'order',
        ]);

        return back()->with('success', 'Terima kasih telah mengonfirmasi penyelesaian pesanan!');
    }

    public function review(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($order->status !== 'completed') {
            return back()->with('error', 'Hanya pesanan yang sudah selesai yang dapat diberi ulasan.');
        }

        if ($order->review) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $firstItem = $order->items->first();

        $review = Review::create([
            'order_id' => $order->id,
            'store_id' => $order->store_id,
            'product_id' => $firstItem?->product_id,
            'user_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        // Recalculate store rating
        $order->store->recalculateRating();

        // If product exists, recalculate product rating
        if ($firstItem && $firstItem->product) {
            $prodAvg = Review::where('product_id', $firstItem->product_id)->avg('rating') ?? 0;
            $firstItem->product->update(['rating_avg' => round($prodAvg, 2)]);
        }

        // Notify seller
        AppNotification::create([
            'user_id' => $order->store->user_id,
            'title' => 'Ulasan Baru Diterima!',
            'message' => "{$request->user()->name} memberikan rating {$validated['rating']} bintang untuk pesanan #{$order->order_number}.",
            'link' => "/seller/reviews",
            'type' => 'order',
        ]);

        return back()->with('success', 'Terima kasih atas ulasan dan rating yang Anda berikan!');
    }
}

