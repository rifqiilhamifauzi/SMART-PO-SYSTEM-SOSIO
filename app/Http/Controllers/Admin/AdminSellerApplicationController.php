<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminSellerApplicationController extends Controller
{
    /**
     * Display list of seller applications with filters.
     */
    public function index(Request $request): Response
    {
        $status = $request->input('status', 'pending');
        $type = $request->input('type', 'all');

        $query = SellerApplication::with(['user', 'storeCategory', 'campusLocation', 'reviewer'])
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($type && $type !== 'all') {
            $query->where('seller_type', $type);
        }

        $applications = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => SellerApplication::count(),
            'pending' => SellerApplication::where('status', 'pending')->count(),
            'approved' => SellerApplication::where('status', 'approved')->count(),
            'rejected' => SellerApplication::where('status', 'rejected')->count(),
            'seller_store' => SellerApplication::where('seller_type', 'seller_store')->count(),
            'seller_student' => SellerApplication::where('seller_type', 'seller_student')->count(),
        ];

        return Inertia::render('Admin/SellerApplications/Index', [
            'applications' => $applications,
            'counts' => $counts,
            'currentStatus' => $status,
            'currentType' => $type,
        ]);
    }

    /**
     * Approve a seller application using DB transaction.
     */
    public function approve(Request $request, SellerApplication $application): RedirectResponse
    {
        $admin = $request->user();

        if ($application->status === 'approved') {
            return back()->with('info', 'Pengajuan ini sudah pernah disetujui sebelumnya.');
        }

        DB::beginTransaction();
        try {
            // 1. Update application status
            $application->update([
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            // 2. Promote applicant's role based on application seller_type
            $user = $application->user;
            $newRole = $application->seller_type; // 'seller_store' or 'seller_student'
            $user->update([
                'role' => $newRole,
            ]);

            // 3. Create or activate Store
            $store = Store::firstOrNew(['user_id' => $user->id]);
            $storeType = ($application->seller_type === 'seller_store') ? 'canteen' : 'student';

            $store->application_id = $application->id;
            $store->name = $application->store_name;
            $store->slug = $store->slug ?? (Str::slug($application->store_name) . '-' . Str::random(4));
            $store->type = $storeType;
            $store->store_category_id = $application->store_category_id;
            $store->campus_location_id = $application->campus_location_id;
            $store->booth_number = $application->booth_number;
            $store->description = $application->description;
            $store->whatsapp_number = $application->whatsapp;
            $store->phone = $application->phone ?? $application->whatsapp;
            $store->logo = $application->logo ?? $store->logo;
            $store->status = 'active';
            $store->is_open = true;
            $store->po_status = 'open';
            $store->save();

            // 4. Send notification to applicant
            $typeName = $application->seller_type === 'seller_store' ? 'Toko Umum (Kantin)' : 'Toko Mahasiswa';
            AppNotification::create([
                'user_id' => $user->id,
                'title' => '🎉 Pengajuan Toko Disetujui!',
                'message' => "Selamat! Pengajuan {$typeName} \"{$store->name}\" telah disetujui oleh Super Admin. Anda kini memiliki hak akses Seller dan dapat mengelola menu pre-order.",
                'link' => '/seller/dashboard',
                'type' => 'store',
            ]);

            DB::commit();

            return back()->with('success', "Pengajuan toko \"{$application->store_name}\" berhasil disetujui. Akun pengguna resmi menjadi {$newRole}!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui pengajuan toko: ' . $e->getMessage());
        }
    }

    /**
     * Reject a seller application with reason using DB transaction.
     */
    public function reject(Request $request, SellerApplication $application): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5|max:500',
        ], [
            'rejection_reason.required' => 'Mohon sertakan alasan penolakan agar pemohon dapat memperbaiki pengajuannya.',
        ]);

        $admin = $request->user();

        DB::beginTransaction();
        try {
            $application->update([
                'status' => 'rejected',
                'rejection_reason' => $request->input('rejection_reason'),
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            $user = $application->user;

            // User remains 'user' role
            if (!in_array($user->role, ['super_admin', 'admin'])) {
                $user->update(['role' => 'user']);
            }

            // If a store existed previously, deactivate it
            if ($user->store) {
                $user->store->update([
                    'status' => 'rejected',
                    'is_open' => false,
                    'po_status' => 'closed',
                ]);
            }

            // Send notification to applicant
            AppNotification::create([
                'user_id' => $user->id,
                'title' => 'Pengajuan Toko Belum Disetujui',
                'message' => "Pengajuan toko \"{$application->store_name}\" belum dapat disetujui. Alasan: {$request->input('rejection_reason')}. Anda dapat memperbaiki dan mengajukan ulang melalui menu Buka Toko.",
                'link' => '/open-store/status',
                'type' => 'store',
            ]);

            DB::commit();

            return back()->with('info', "Pengajuan toko \"{$application->store_name}\" telah ditolak dengan catatan yang diberikan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses penolakan pengajuan: ' . $e->getMessage());
        }
    }
}

