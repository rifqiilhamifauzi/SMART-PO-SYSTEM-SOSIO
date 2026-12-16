<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user to Google OAuth consent screen.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')
                ->with('error', 'Layanan Google OAuth belum dikonfigurasi pada server (GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET di file .env).');
        }

        try {
            return Socialite::driver('google')->redirect();
        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Tidak dapat terhubung ke Google OAuth: ' . $e->getMessage());
        }
    }

    /**
     * Handle callback from Google OAuth.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi akun Google dibatalkan atau gagal: ' . $e->getMessage());
        }

        return $this->authenticateGoogleUser(
            $googleUser->getId(),
            $googleUser->getName(),
            $googleUser->getEmail(),
            $googleUser->getAvatar()
        );
    }

    /**
     * Process Google User authentication & role-based routing.
     */
    public function authenticateGoogleUser(string $googleId, string $name, string $email, ?string $avatar): RedirectResponse
    {
        // 1. Check if user already exists
        $user = User::where('google_id', $googleId)->first();

        if (!$user) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update([
                    'google_id' => $googleId,
                    'avatar' => $avatar ?? $user->avatar,
                ]);
            }
        }

        // 2. Check if user is inactive
        if ($user && !$user->isActive()) {
            return redirect()->route('login')
                ->with('error', 'Akun Anda dinonaktifkan oleh Super Admin. Silakan hubungi administrator kampus.');
        }

        // 3. Create new user automatically if not exists
        if (!$user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $avatar,
                'role' => 'user',
                'is_active' => true,
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, remember: true);

        // 4. Role-Based Redirection
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', "Selamat datang di Dashboard Super Admin, {$user->name}!");
        }

        if ($user->isSellerStore()) {
            return redirect()->route('seller.dashboard')
                ->with('success', "Selamat datang di Dashboard Seller Toko, {$user->name}!");
        }

        if ($user->isSellerStudent()) {
            return redirect()->route('seller.dashboard')
                ->with('success', "Selamat datang di Dashboard Seller Mahasiswa, {$user->name}!");
        }

        // Default: Check if user came from Buka Toko flow, otherwise Homepage Marketplace
        $intended = session()->pull('url.intended');
        if ($intended === route('open-store.create')) {
            return redirect()->route('open-store.create')
                ->with('success', "Selamat datang, {$user->name}! Silakan lengkapi pendaftaran toko Anda.");
        }

        return redirect()->route('home')
            ->with('success', "Selamat datang di Smart PO System, {$user->name}!");
    }
}
