<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import BrandLogoIcon from '@/Components/BrandLogoIcon.vue';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-slate-50 via-emerald-50/30 to-slate-100 py-12 px-4 sm:px-6 lg:px-8 relative selection:bg-emerald-100 selection:text-emerald-900">
        <!-- Return home shortcut -->
        <Link
            :href="route('home')"
            class="absolute top-6 left-6 text-xs font-semibold text-slate-500 hover:text-emerald-800 flex items-center gap-1.5 transition-colors"
        >
            <ArrowLeft class="w-4 h-4" />
            Kembali ke Beranda
        </Link>

        <!-- Brand Icon & Header -->
        <div class="text-center space-y-2 mb-6">
            <Link :href="route('home')" class="inline-flex items-center gap-2.5 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#145C47] to-[#2E8B68] flex items-center justify-center text-white shadow-lg shadow-emerald-950/20 group-hover:scale-105 transition-transform">
                    <BrandLogoIcon icon-class="w-6 h-6 text-white" />
                </div>
            </Link>
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight">Smart Pre-Ordering System</h1>
                <p class="text-xs text-emerald-800 font-semibold mt-0.5">UIN Sunan Gunung Djati Bandung</p>
            </div>
        </div>

        <!-- Auth Card Container -->
        <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-900/5 p-6 sm:p-8">
            <slot />
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            &copy; 2026 Smart Pre-Order &bull; UIN SGD Bandung
        </p>
    </div>
</template>
