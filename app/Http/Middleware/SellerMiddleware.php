<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan oleh Administrator.');
        }

        if (!$user->isSeller()) {
            return redirect()->route('open-store.create')
                ->with('warning', 'Halaman ini khusus untuk Seller yang telah diverifikasi oleh Super Admin. Anda dapat mendaftarkan toko Anda di sini.');
        }

        return $next($request);
    }
}

