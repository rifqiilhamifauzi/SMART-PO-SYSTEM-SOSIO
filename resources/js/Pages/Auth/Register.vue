<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ShieldCheck, ShoppingBag, Store, CheckCircle2, ArrowRight, Info } from 'lucide-vue-next';

const page = usePage();
const flashInfo = computed(() => page.props.flash?.info);
</script>

<template>
    <GuestLayout>
        <Head title="Daftar Akun Baru - Smart Pre-Order UIN SGD" />

        <div class="space-y-6">
            <!-- Header Section -->
            <div class="text-center space-y-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold uppercase tracking-wider">
                    <ShieldCheck class="w-3.5 h-3.5 text-emerald-600" />
                    Registrasi Akun Pengguna
                </span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight pt-1">
                    Daftar ke Smart PO
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
                    Satu akun untuk memesan menu kantin kampus dan berbelanja produk mahasiswa tanpa antre.
                </p>
            </div>

            <!-- Info Alert when redirected from Buka Toko -->
            <div
                v-if="flashInfo"
                class="p-3.5 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-2.5 text-xs text-amber-900 font-medium"
            >
                <Info class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
                <span>{{ flashInfo }}</span>
            </div>

            <!-- Primary Action: Continue with Google -->
            <div class="space-y-3 pt-2">
                <a
                    :href="route('auth.google.redirect')"
                    class="w-full flex items-center justify-center gap-3 px-5 py-3.5 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-800 font-bold text-sm shadow-xs hover:shadow-md transition-all duration-200 group"
                >
                    <!-- Official Google 4-Color SVG Icon -->
                    <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                        <path
                            fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                        />
                        <path
                            fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                        />
                        <path
                            fill="#FBBC05"
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                        />
                        <path
                            fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                        />
                    </svg>
                    <span>Daftar dengan Akun Google</span>
                </a>

                <!-- Security Statement -->
                <div class="flex items-center justify-center gap-1.5 text-center text-[11px] text-slate-500 font-medium">
                    <ShieldCheck class="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                    <span>Dilindungi oleh Google Single Sign-On &bull; Aman & Terenkripsi</span>
                </div>
            </div>

            <!-- How It Works Information Cards -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-3 text-xs text-slate-600">
                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                    <CheckCircle2 class="w-4 h-4 text-emerald-600" />
                    <span>Alur Pendaftaran Mudah & Otomatis:</span>
                </div>

                <div class="space-y-2.5 text-[11px] leading-relaxed">
                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">
                            1
                        </div>
                        <div>
                            <span class="font-semibold text-slate-800">Otomatis Terdaftar sebagai User / Pembeli:</span>
                            <p class="text-slate-500">Cukup klik masuk dengan Google untuk mulai memesan PO kantin dan produk mahasiswa.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">
                            2
                        </div>
                        <div>
                            <span class="font-semibold text-slate-800">Ingin Berjualan? Ajukan "Buka Toko":</span>
                            <p class="text-slate-500">Setelah login, pilih menu Buka Toko untuk kategori Kantin UIN atau Toko Mahasiswa.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">
                            3
                        </div>
                        <div>
                            <span class="font-semibold text-slate-800">Verifikasi Resmi Super Admin:</span>
                            <p class="text-slate-500">Super Admin akan meninjau data Anda. Begitu disetujui, akses Seller otomatis aktif!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Switch to Login Link -->
            <div class="pt-2 text-center text-xs text-slate-500 border-t border-slate-100">
                <span>Sudah memiliki akun? </span>
                <Link
                    :href="route('login')"
                    class="font-bold text-emerald-800 hover:text-emerald-950 transition-colors inline-flex items-center gap-1"
                >
                    <span>Masuk di sini</span>
                    <ArrowRight class="w-3 h-3" />
                </Link>
            </div>
        </div>
    </GuestLayout>
</template>
