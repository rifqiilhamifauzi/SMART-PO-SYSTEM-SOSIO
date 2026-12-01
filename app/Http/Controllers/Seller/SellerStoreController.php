<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\CampusLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\StoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SellerStoreController extends Controller
{
    public function edit(Request $request): Response
    {
        $store = $request->user()->store;
        $store->load(['campusLocation', 'category']);

        $locations = CampusLocation::where('is_active', true)->get();
        $categories = StoreCategory::all();

        return Inertia::render('Seller/Store/Edit', [
            'store' => $store,
            'locations' => $locations,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $store = $request->user()->store;

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name,' . $store->id,
            'description' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'whatsapp_number' => 'required|string|max:20',
            'booth_number' => 'nullable|string|max:100',
            'campus_location_id' => 'nullable|exists:campus_locations,id',
            'estimated_prep_time' => 'nullable|string|max:100',
            'po_batch_info' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $validated['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($store->banner) {
                Storage::disk('public')->delete($store->banner);
            }
            $validated['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        $store->update($validated);

        return back()->with('success', 'Profil toko Anda berhasil diperbarui!');
    }

    public function reviews(Request $request): Response
    {
        $store = $request->user()->store;

        $reviews = Review::where('store_id', $store->id)
            ->with(['user', 'product', 'order'])
            ->latest()
            ->paginate(15);

        $breakdown = [
            5 => Review::where('store_id', $store->id)->where('rating', 5)->count(),
            4 => Review::where('store_id', $store->id)->where('rating', 4)->count(),
            3 => Review::where('store_id', $store->id)->where('rating', 3)->count(),
            2 => Review::where('store_id', $store->id)->where('rating', 2)->count(),
            1 => Review::where('store_id', $store->id)->where('rating', 1)->count(),
        ];

        return Inertia::render('Seller/Reviews/Index', [
            'reviews' => $reviews,
            'ratingAvg' => (float) $store->rating_avg,
            'ratingCount' => (int) $store->rating_count,
            'breakdown' => $breakdown,
        ]);
    }

    public function replyReview(Request $request, Review $review): RedirectResponse
    {
        $store = $request->user()->store;
        if ($review->store_id !== $store->id) {
            abort(403);
        }

        $validated = $request->validate([
            'seller_reply' => 'required|string|max:1000',
        ]);

        $review->update($validated);

        return back()->with('success', 'Balasan ulasan berhasil dikirim.');
    }

    public function statistics(Request $request): Response
    {
        $store = $request->user()->store;

        $topProducts = Product::where('store_id', $store->id)
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $recentRevenue = Order::where('store_id', $store->id)
            ->where('status', 'completed')
            ->selectRaw('DATE(completed_at) as date, SUM(total_amount) as total, COUNT(id) as count')
            ->groupBy('date')
            ->orderByDesc('date')
            ->take(7)
            ->get();

        $stats = [
            'total_sales_value' => (float) Order::where('store_id', $store->id)->where('status', 'completed')->sum('total_amount'),
            'total_items_sold' => (int) OrderItem::whereHas('order', function ($q) use ($store) {
                $q->where('store_id', $store->id)->where('status', 'completed');
            })->sum('quantity'),
            'completion_rate' => Order::where('store_id', $store->id)->count() > 0
                ? round((Order::where('store_id', $store->id)->where('status', 'completed')->count() / Order::where('store_id', $store->id)->count()) * 100, 1)
                : 0,
        ];

        return Inertia::render('Seller/Statistics', [
            'topProducts' => $topProducts,
            'recentRevenue' => $recentRevenue,
            'stats' => $stats,
        ]);
    }
}

