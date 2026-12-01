<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\CampusLocation;
use App\Models\Store;
use App\Models\StoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminStoreController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $type = $request->input('type');
        $status = $request->input('status');

        $query = Store::with(['user', 'campusLocation', 'category', 'verification'])
            ->withCount('products', 'orders')
            ->latest();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $stores = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Stores/Index', [
            'stores' => $stores,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status,
            ],
        ]);
    }

    public function updateStatus(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:active,suspended,rejected',
            'reason' => 'nullable|string|max:500',
        ]);

        $store->update([
            'status' => $validated['status'],
        ]);

        AppNotification::create([
            'user_id' => $store->user_id,
            'title' => 'Perubahan Status Toko',
            'message' => "Status toko \"{$store->name}\" diubah oleh Administrator menjadi {$validated['status']}. " . ($validated['reason'] ?? ''),
            'link' => '/store/status',
            'type' => 'store',
        ]);

        return back()->with('success', "Status toko {$store->name} berhasil diperbarui.");
    }

    public function destroy(Store $store): RedirectResponse
    {
        $store->delete();
        return back()->with('success', 'Toko berhasil dihapus.');
    }
}

