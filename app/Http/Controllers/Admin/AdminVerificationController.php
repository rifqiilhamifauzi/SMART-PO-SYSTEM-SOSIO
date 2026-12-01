<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Store;
use App\Models\StoreVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminVerificationController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->input('status', 'pending');

        $query = StoreVerification::with(['store.user', 'store.category', 'store.campusLocation', 'admin'])
            ->latest('submitted_at');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $verifications = $query->paginate(10)->withQueryString();

        $counts = [
            'pending' => StoreVerification::where('status', 'pending')->count(),
            'approved' => StoreVerification::where('status', 'approved')->count(),
            'rejected' => StoreVerification::where('status', 'rejected')->count(),
        ];

        return Inertia::render('Admin/Verifications/Index', [
            'verifications' => $verifications,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function approve(Request $request, StoreVerification $verification): RedirectResponse
    {
        $admin = $request->user();

        $verification->update([
            'status' => 'approved',
            'admin_id' => $admin->id,
            'verified_at' => now(),
            'notes' => $request->input('notes', 'Verifikasi data mahasiswa dan legalitas usaha disetujui.'),
        ]);

        $store = $verification->store;
        $store->update([
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
        ]);

        // Promote user role to seller if buyer or user
        if (in_array($store->user->role, ['buyer', 'user'])) {
            $newRole = ($store->type === 'canteen') ? 'seller_store' : 'seller_student';
            $store->user->update(['role' => $newRole]);
        }

        AppNotification::create([
            'user_id' => $store->user_id,
            'title' => 'Toko Mahasiswa Anda Disetujui!',
            'message' => "Selamat! Toko \"{$store->name}\" telah diverifikasi dan disetujui oleh Administrator. Anda kini dapat mulai mengunggah produk dan membuka Pre-Order.",
            'link' => '/seller/dashboard',
            'type' => 'store',
        ]);

        return back()->with('success', "Toko {$store->name} berhasil diverifikasi dan diaktifkan.");
    }

    public function reject(Request $request, StoreVerification $verification): RedirectResponse
    {
        $admin = $request->user();

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $verification->update([
            'status' => 'rejected',
            'admin_id' => $admin->id,
            'verified_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $store = $verification->store;
        $store->update([
            'status' => 'rejected',
            'is_open' => false,
            'po_status' => 'closed',
        ]);

        AppNotification::create([
            'user_id' => $store->user_id,
            'title' => 'Pendaftaran Toko Ditolak',
            'message' => "Mohon maaf, pengajuan toko \"{$store->name}\" ditolak: {$validated['rejection_reason']}",
            'link' => '/store/status',
            'type' => 'store',
        ]);

        return back()->with('success', "Pengajuan toko {$store->name} telah ditolak.");
    }
}

