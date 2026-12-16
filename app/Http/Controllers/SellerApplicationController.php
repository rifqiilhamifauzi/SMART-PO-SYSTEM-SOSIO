<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CampusLocation;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SellerApplicationController extends Controller
{
    /**
     * Show the Open Store application form.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            $request->session()->put('url.intended', route('open-store.create'));

            return redirect()->route('register')
                ->with('info', 'Silakan daftar atau masuk dengan akun Google terlebih dahulu untuk membuka toko.');
        }

        // 1. If user is already an approved seller with an active store, redirect to seller dashboard
        if ($user->isSeller() && $user->store && $user->store->status === 'active') {
            return redirect()->route('seller.dashboard')
                ->with('info', 'Anda sudah memiliki toko yang aktif.');
        }

        // 2. If user already has a pending application, redirect to application status page
        $pendingApp = SellerApplication::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingApp) {
            return redirect()->route('open-store.status')
                ->with('info', 'Anda memiliki pengajuan toko yang sedang menunggu verifikasi Super Admin.');
        }

        // Check if there's a previous rejected application to prefill
        $previousApp = SellerApplication::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->latest()
            ->first();

        $categories = StoreCategory::all();
        if ($categories->isEmpty()) {
            $defaultCategories = [
                ['name' => 'Makanan Berat & Olahan', 'slug' => 'makanan-berat', 'icon' => 'utensils', 'description' => 'Menu nasi, hidangan utama, dan aneka lauk pauk'],
                ['name' => 'Minuman & Kopi', 'slug' => 'minuman-kopi', 'icon' => 'coffee', 'description' => 'Kopi, teh, boba, jus buah, dan minuman segar'],
                ['name' => 'Jajanan & Camilan', 'slug' => 'jajanan-camilan', 'icon' => 'snack', 'description' => 'Risol, cireng, dimsum, gorengan, dan snack gurih'],
                ['name' => 'Dessert & Bakery', 'slug' => 'dessert-bakery', 'icon' => 'cake', 'description' => 'Dessert box, cookies, kue basah, dan roti bakar'],
                ['name' => 'Merchandise & Produk Kreatif', 'slug' => 'merchandise-kreatif', 'icon' => 'sparkles', 'description' => 'Aksesoris kampus, alat tulis, tote bag, dan pernak-pernik kreatif'],
            ];
            foreach ($defaultCategories as $cat) {
                StoreCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            }
            $categories = StoreCategory::all();
        }

        $locations = CampusLocation::where('is_active', true)->get();
        if ($locations->isEmpty()) {
            $defaultLocations = [
                ['name' => 'Kantin Merah', 'code' => 'KANTIN-MERAH', 'building_name' => 'Kantin Merah UIN SGD', 'campus_area' => 'Kampus 1', 'is_active' => true],
                ['name' => 'Kantin Kampus 1', 'code' => 'KANTIN-KAMPUS-1', 'building_name' => 'Kantin Utama Kampus 1', 'campus_area' => 'Kampus 1', 'is_active' => true],
                ['name' => 'Kantin Kampus 2', 'code' => 'KANTIN-KAMPUS-2', 'building_name' => 'Kantin Kampus 2 (Cipadung)', 'campus_area' => 'Kampus 2', 'is_active' => true],
            ];
            foreach ($defaultLocations as $loc) {
                CampusLocation::updateOrCreate(['code' => $loc['code']], $loc);
            }
            $locations = CampusLocation::where('is_active', true)->get();
        }

        return Inertia::render('Store/OpenStore', [
            'categories' => $categories,
            'locations' => $locations,
            'user' => $user,
            'previousApplication' => $previousApp,
        ]);
    }

    /**
     * Store a new Seller Application.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Check if user is already a seller with active store
        if ($user->isSeller() && $user->store && $user->store->status === 'active') {
            return redirect()->route('seller.dashboard');
        }

        // Prevent multiple pending applications
        $hasPending = SellerApplication::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()->route('open-store.status')
                ->with('warning', 'Pengajuan Anda sebelumnya sedang ditinjau oleh Super Admin.');
        }

        // Backward compatibility normalization for legacy requests
        if (!$request->has('seller_type') && $request->has('type')) {
            $request->merge(['seller_type' => $request->type === 'canteen' ? 'seller_store' : 'seller_student']);
        }
        if (!$request->has('store_name') && $request->has('name')) {
            $request->merge(['store_name' => $request->name]);
        }
        if (!$request->has('whatsapp') && $request->has('whatsapp_number')) {
            $request->merge(['whatsapp' => $request->whatsapp_number]);
        }
        if ($request->input('seller_type') === 'seller_student') {
            if (!$request->has('student_name')) {
                $request->merge(['student_name' => $user->name]);
            }
            if (!$request->has('nim') && $request->has('student_id_number')) {
                $request->merge(['nim' => $request->student_id_number]);
            }
            if (!$request->has('major')) {
                $request->merge(['major' => $user->major ?? 'Teknik Informatika']);
            }
            if (!$request->has('faculty')) {
                $request->merge(['faculty' => 'Sains dan Teknologi']);
            }
            if (!$request->has('custom_location')) {
                $request->merge(['custom_location' => $request->input('campus_area') ?? $request->input('booth_number') ?? 'Area Kampus 1 & 2']);
            }
        }

        // Validate basic fields
        $validated = $request->validate([
            'seller_type' => 'required|in:seller_store,seller_student',
            'store_name' => 'required|string|max:100|unique:stores,name',
            'store_category_id' => 'required|exists:store_categories,id',
            'campus_location_id' => 'required_if:seller_type,seller_store|nullable|exists:campus_locations,id',
            'custom_location' => 'required_if:seller_type,seller_student|nullable|string|max:150',
            'booth_number' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'whatsapp' => ['required', 'string', 'max:25', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,12}$/'],
            'phone' => 'nullable|string|max:25',
            'logo' => 'nullable|image|max:2048',
            // Student specific fields
            'student_name' => 'required_if:seller_type,seller_student|nullable|string|max:100',
            'nim' => 'required_if:seller_type,seller_student|nullable|string|max:30',
            'major' => 'required_if:seller_type,seller_student|nullable|string|max:100',
            'faculty' => 'required_if:seller_type,seller_student|nullable|string|max:100',
            'student_id_card' => 'nullable|image|max:2048',
            'prep_time' => 'nullable|string|max:100',
        ], [
            'store_category_id.required' => 'Pilih kategori produk terlebih dahulu.',
            'campus_location_id.required_if' => 'Pilih area lokasi kantin (Kantin Merah, Kantin Kampus 1, atau Kantin Kampus 2).',
            'custom_location.required_if' => 'Mohon isi area kampus atau titik temu untuk toko mahasiswa.',
            'booth_number.required' => 'Nomor stand / titik temu wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid. Gunakan format seperti 08123456789 atau 628123456789.',
            'store_name.unique' => 'Nama toko tersebut sudah terdaftar. Silakan pilih nama lain.',
            'nim.required_if' => 'NIM wajib diisi untuk kategori Toko Mahasiswa.',
            'major.required_if' => 'Program studi wajib diisi untuk kategori Toko Mahasiswa.',
            'faculty.required_if' => 'Fakultas wajib diisi untuk kategori Toko Mahasiswa.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('stores/logos', 'public');
        }

        $ktmPath = null;
        if ($request->hasFile('student_id_card')) {
            $ktmPath = $request->file('student_id_card')->store('stores/verifications', 'public');
        }

        $additionalData = [];
        if ($validated['seller_type'] === 'seller_student') {
            $additionalData = [
                'student_name' => $validated['student_name'] ?? $user->name,
                'nim' => $validated['nim'] ?? $user->nim,
                'major' => $validated['major'] ?? $user->major,
                'faculty' => $validated['faculty'] ?? null,
                'student_id_card' => $ktmPath,
                'prep_time' => $validated['prep_time'] ?? '1 Hari Sebelum (H-1)',
                'custom_location' => $validated['custom_location'] ?? null,
            ];

            // Save nim and major to user if empty
            if (empty($user->nim) && !empty($validated['nim'])) {
                $user->update([
                    'nim' => $validated['nim'],
                    'major' => $validated['major'] ?? $user->major,
                ]);
            }
        } else {
            $additionalData = [
                'prep_time' => $validated['prep_time'] ?? '30-60 Menit',
            ];
        }

        DB::beginTransaction();
        try {
            $application = SellerApplication::create([
                'user_id' => $user->id,
                'seller_type' => $validated['seller_type'],
                'store_name' => $validated['store_name'],
                'store_category_id' => $validated['store_category_id'],
                'campus_location_id' => $validated['seller_type'] === 'seller_store' ? ($validated['campus_location_id'] ?? null) : ($validated['campus_location_id'] ?? null),
                'booth_number' => $validated['booth_number'],
                'description' => $validated['description'],
                'whatsapp' => $validated['whatsapp'],
                'phone' => $validated['phone'] ?? $validated['whatsapp'],
                'logo' => $logoPath,
                'additional_data' => $additionalData,
                'status' => 'pending',
            ]);

            // Notify all Super Admins
            $superAdmins = User::whereIn('role', ['super_admin', 'admin'])->get();
            $categoryName = $validated['seller_type'] === 'seller_store' ? 'Toko Umum (Kantin)' : 'Toko Mahasiswa';

            foreach ($superAdmins as $admin) {
                AppNotification::create([
                    'user_id' => $admin->id,
                    'title' => 'Pengajuan Toko Baru: ' . $validated['store_name'],
                    'message' => "Pengguna {$user->name} mengajukan pendaftaran {$categoryName}. Menunggu peninjauan dan persetujuan.",
                    'link' => '/admin/seller-applications',
                    'type' => 'store',
                ]);
            }

            DB::commit();

            return redirect()->route('open-store.status')
                ->with('success', 'Pengajuan pembukaan toko Anda berhasil dikirim! Super Admin akan meninjau pendaftaran Anda.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * View current user's Seller Application status.
     */
    public function status(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        // If user already has an active store, redirect to seller dashboard
        if ($user->isSeller() && $user->store && $user->store->status === 'active') {
            return redirect()->route('seller.dashboard');
        }

        $latestApplication = SellerApplication::where('user_id', $user->id)
            ->with(['storeCategory', 'campusLocation', 'reviewer'])
            ->latest()
            ->first();

        if (!$latestApplication) {
            return redirect()->route('open-store.create');
        }

        return Inertia::render('Store/ApplicationStatus', [
            'application' => $latestApplication,
            'user' => $user,
        ]);
    }
}
