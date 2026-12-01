<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CampusLocation;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\StoreVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StoreRegistrationController extends Controller
{
    public function create(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->store) {
            return redirect()->route('store.status');
        }

        $categories = StoreCategory::all();
        $locations = CampusLocation::where('is_active', true)->get();

        return Inertia::render('Store/Register', [
            'categories' => $categories,
            'locations' => $locations,
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->store) {
            return redirect()->route('store.status');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name',
            'type' => 'required|in:student,canteen',
            'store_category_id' => 'required|exists:store_categories,id',
            'campus_location_id' => 'nullable|exists:campus_locations,id',
            'description' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'whatsapp_number' => 'required|string|max:20',
            'booth_number' => 'nullable|string|max:100',
            'estimated_prep_time' => 'nullable|string|max:100',
            'student_id_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
            'student_id_card' => 'nullable|image|max:2048',
            'logo' => 'nullable|image|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('stores/logos', 'public');
        }

        $ktmPath = null;
        if ($request->hasFile('student_id_card')) {
            $ktmPath = $request->file('student_id_card')->store('stores/verifications', 'public');
        }

        // Canteen stores created by admin are active, but user submissions start as pending
        $store = Store::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'type' => $validated['type'],
            'store_category_id' => $validated['store_category_id'],
            'campus_location_id' => $validated['campus_location_id'] ?? null,
            'description' => $validated['description'],
            'phone' => $validated['phone'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'booth_number' => $validated['booth_number'] ?? null,
            'estimated_prep_time' => $validated['estimated_prep_time'] ?? '1-2 jam',
            'logo' => $logoPath,
            'status' => 'pending',
            'is_open' => false,
            'po_status' => 'closed',
        ]);

        StoreVerification::create([
            'store_id' => $store->id,
            'student_id_number' => $validated['student_id_number'] ?? $user->nim,
            'student_id_card' => $ktmPath,
            'notes' => $validated['notes'] ?? 'Pengajuan toko baru melalui formulir registrasi wirausaha mahasiswa.',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            AppNotification::create([
                'user_id' => $admin->id,
                'title' => 'Pengajuan Pendaftaran Toko Baru',
                'message' => "Toko \"{$store->name}\" oleh {$user->name} menunggu proses verifikasi dan persetujuan.",
                'link' => '/admin/verifications',
                'type' => 'store',
            ]);
        }

        return redirect()->route('store.status')->with('success', 'Pendaftaran toko Anda berhasil dikirim! Menunggu verifikasi dari administrator.');
    }

    public function status(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('store.register');
        }

        if ($store->status === 'active') {
            return redirect()->route('seller.dashboard');
        }

        $store->load(['category', 'campusLocation', 'verification']);

        return Inertia::render('Store/Status', [
            'store' => $store,
        ]);
    }
}

