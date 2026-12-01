<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Clock,
    CheckCircle2,
    XCircle,
    Store,
    ArrowRight,
    MapPin,
    Calendar,
    ShieldAlert,
    LayoutDashboard
} from 'lucide-vue-next';

const props = defineProps({
    store: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <AppLayout title="Status Pendaftaran Toko - Smart PO">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 space-y-6">
            <!-- Pending State Card -->
            <div
                v-if="store.status === 'pending'"
                class="bg-white rounded-3xl border border-amber-200 shadow-sm p-8 text-center space-y-4"
            >
                <div class="w-16 h-16 rounded-3xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto shadow-inner animate-pulse">
                    <Clock class="w-8 h-8" />
                </div>

                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Dalam Proses Peninjauan</span>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                        Pendaftaran Toko "{{ store.name }}" Sedang Diverifikasi
                    </h1>
                    <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                        Pengajuan Anda telah berhasil dikirim pada tanggal {{ new Date(store.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }} dan sedang diperiksa oleh Tim Administrator Inkubator Bisnis Kampus UIN Sunan Gunung Djati.
                    </p>
                </div>

                <!-- Submission Details Card -->
                <div class="bg-slate-50/80 rounded-2xl p-4 text-xs text-left space-y-2 border border-slate-100 max-w-md mx-auto">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Jenis Marketplace:</span>
                        <span class="font-bold text-slate-800 capitalize">{{ store.type === 'canteen' ? 'Kios Kantin Kampus' : 'Student Marketplace' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kategori Usaha:</span>
                        <span class="font-bold text-slate-800">{{ store.category?.name || '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kontak WhatsApp:</span>
                        <span class="font-bold text-slate-800">{{ store.whatsapp_number }}</span>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-center gap-3">
                    <Link
                        :href="route('home')"
                        class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-colors"
                    >
                        Kembali ke Marketplace
                    </Link>
                </div>
            </div>

            <!-- Rejected State Card -->
            <div
                v-else-if="store.status === 'rejected'"
                class="bg-white rounded-3xl border border-rose-200 shadow-sm p-8 text-center space-y-4"
            >
                <div class="w-16 h-16 rounded-3xl bg-rose-100 text-rose-700 flex items-center justify-center mx-auto shadow-inner">
                    <XCircle class="w-8 h-8" />
                </div>

                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Pendaftaran Ditolak</span>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                        Mohon Maaf, Pengajuan Toko Ditolak
                    </h1>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Pengajuan toko Anda belum dapat disetujui oleh tim verifikator kampus.
                    </p>
                </div>

                <div v-if="store.verification?.rejection_reason" class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 text-left max-w-md mx-auto space-y-1">
                    <span class="font-bold block">Alasan Penolakan:</span>
                    <p>{{ store.verification.rejection_reason }}</p>
                </div>

                <div class="pt-4 flex items-center justify-center gap-3">
                    <Link
                        :href="route('home')"
                        class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-colors"
                    >
                        Kembali ke Beranda
                    </Link>
                </div>
            </div>

            <!-- Active / Approved State Card -->
            <div
                v-else
                class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-8 text-center space-y-4"
            >
                <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto shadow-inner">
                    <CheckCircle2 class="w-8 h-8" />
                </div>

                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Terverifikasi Aktif</span>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                        Toko "{{ store.name }}" Aktif & Siap Berjualan!
                    </h1>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Selamat! Toko Anda telah diverifikasi. Anda sekarang dapat mengunggah menu dan membuka kuota Pre-Order.
                    </p>
                </div>

                <div class="pt-4 flex items-center justify-center gap-3">
                    <Link
                        :href="route('seller.dashboard')"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-emerald-700 text-white font-bold text-xs hover:bg-emerald-800 shadow-md transition-colors"
                    >
                        <LayoutDashboard class="w-4 h-4" />
                        Buka Dashboard Penjual
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

