<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Store,
    Clock,
    CheckCircle2,
    XCircle,
    AlertCircle,
    ArrowRight,
    MapPin,
    Phone,
    GraduationCap,
    Calendar,
    ShoppingBag,
    LayoutDashboard,
    RefreshCw
} from 'lucide-vue-next';

const props = defineProps({
    application: {
        type: Object,
        required: true,
    },
    user: {
        type: Object,
        required: true,
    },
});

const isPending = computed(() => props.application.status === 'pending');
const isApproved = computed(() => props.application.status === 'approved');
const isRejected = computed(() => props.application.status === 'rejected');

const isStudentStore = computed(() => props.application.seller_type === 'seller_student');
const studentData = computed(() => props.application.additional_data || {});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Status Pengajuan Toko - Smart Pre-Order UIN SGD" />

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header Status Card -->
            <div
                :class="[
                    'rounded-3xl p-6 sm:p-8 border-2 transition-all shadow-sm space-y-4',
                    isPending ? 'bg-amber-50/70 border-amber-200 text-amber-950' : '',
                    isApproved ? 'bg-emerald-50/70 border-emerald-200 text-emerald-950' : '',
                    isRejected ? 'bg-rose-50/70 border-rose-200 text-rose-950' : '',
                ]"
            >
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            :class="[
                                'w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-white shadow-md',
                                isPending ? 'bg-amber-500 shadow-amber-500/20' : '',
                                isApproved ? 'bg-emerald-600 shadow-emerald-600/20' : '',
                                isRejected ? 'bg-rose-600 shadow-rose-600/20' : '',
                            ]"
                        >
                            <Clock v-if="isPending" class="w-6 h-6 animate-pulse" />
                            <CheckCircle2 v-else-if="isApproved" class="w-6 h-6" />
                            <XCircle v-else class="w-6 h-6" />
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider block opacity-75">
                                Status Pengajuan Buka Toko
                            </span>
                            <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                                <span v-if="isPending">Sedang Ditinjau Super Admin</span>
                                <span v-else-if="isApproved">Pengajuan Toko Disetujui!</span>
                                <span v-else>Pengajuan Belum Disetujui</span>
                            </h1>
                        </div>
                    </div>

                    <!-- Badge Pill -->
                    <div>
                        <span
                            :class="[
                                'px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-flex items-center gap-1.5',
                                isPending ? 'bg-amber-200/80 text-amber-900' : '',
                                isApproved ? 'bg-emerald-200 text-emerald-900' : '',
                                isRejected ? 'bg-rose-200 text-rose-900' : '',
                            ]"
                        >
                            <span class="w-2 h-2 rounded-full" :class="isPending ? 'bg-amber-600 animate-ping' : isApproved ? 'bg-emerald-600' : 'bg-rose-600'"></span>
                            {{ application.status }}
                        </span>
                    </div>
                </div>

                <!-- Status Description & Messages -->
                <div class="text-xs sm:text-sm leading-relaxed space-y-2 pt-2 border-t border-current/10">
                    <div v-if="isPending" class="space-y-3">
                        <p>
                            Pengajuan toko Anda <strong class="font-bold">"{{ application.store_name }}"</strong> telah berhasil diterima sistem dan sedang dalam antrean verifikasi oleh Super Admin kampus UIN Sunan Gunung Djati Bandung.
                        </p>

                        <!-- Step Progress Indicator -->
                        <div class="grid grid-cols-3 gap-2 pt-2">
                            <div class="p-3 bg-white/80 rounded-2xl border border-amber-200/60 text-center space-y-1">
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white font-bold text-[10px] inline-flex items-center justify-center">✓</span>
                                <p class="font-bold text-[11px] text-slate-800">Formulir Dikirim</p>
                                <span class="text-[10px] text-slate-500 block">Selesai</span>
                            </div>
                            <div class="p-3 bg-white/90 rounded-2xl border-2 border-amber-400 text-center space-y-1 shadow-xs">
                                <span class="w-5 h-5 rounded-full bg-amber-500 text-white font-bold text-[10px] inline-flex items-center justify-center animate-spin">⏳</span>
                                <p class="font-bold text-[11px] text-amber-900">Verifikasi Admin</p>
                                <span class="text-[10px] text-amber-700 block font-semibold">Sedang Berjalan</span>
                            </div>
                            <div class="p-3 bg-white/50 rounded-2xl border border-amber-200/40 text-center space-y-1 opacity-70">
                                <span class="w-5 h-5 rounded-full bg-slate-300 text-slate-600 font-bold text-[10px] inline-flex items-center justify-center">3</span>
                                <p class="font-bold text-[11px] text-slate-700">Aktivasi Toko</p>
                                <span class="text-[10px] text-slate-400 block">Menunggu</span>
                            </div>
                        </div>

                        <!-- Buyer Notice -->
                        <div class="p-3.5 bg-white/70 rounded-2xl border border-amber-200/80 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2 text-slate-700">
                                <ShoppingBag class="w-4 h-4 text-emerald-700 shrink-0" />
                                <span>Selama proses peninjauan, Anda tetap dapat berbelanja dan memesan menu pre-order.</span>
                            </div>
                            <Link
                                :href="route('home')"
                                class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white font-bold text-[11px] hover:bg-emerald-700 transition-colors shrink-0"
                            >
                                Belanja Sekarang
                            </Link>
                        </div>
                    </div>

                    <div v-else-if="isApproved" class="space-y-3">
                        <p>
                            Selamat! Toko Anda <strong class="font-bold">"{{ application.store_name }}"</strong> telah disetujui. Hak akses akun Anda resmi menjadi
                            <span class="font-bold underline">{{ application.seller_type === 'seller_store' ? 'Seller Kantin (seller_store)' : 'Seller Mahasiswa (seller_student)' }}</span>.
                        </p>
                        <div class="pt-2">
                            <Link
                                :href="route('seller.dashboard')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-emerald-800 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all"
                            >
                                <LayoutDashboard class="w-4 h-4" />
                                <span>Buka Dashboard Toko Sekarang</span>
                                <ArrowRight class="w-3.5 h-3.5" />
                            </Link>
                        </div>
                    </div>

                    <div v-else class="space-y-3">
                        <div class="p-4 bg-white rounded-2xl border border-rose-200 space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 block">Catatan Penolakan Super Admin:</span>
                            <p class="text-xs font-semibold text-rose-950">
                                "{{ application.rejection_reason || 'Mohon maaf, pengajuan toko Anda belum dapat disetujui. Silakan lengkapi atau perbaiki data pendaftaran.' }}"
                            </p>
                        </div>
                        <div class="pt-1 flex items-center gap-3">
                            <Link
                                :href="route('open-store.create')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs shadow-md transition-all"
                            >
                                <RefreshCw class="w-3.5 h-3.5" />
                                <span>Perbaiki & Ajukan Ulang</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Application Summary Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <Store class="w-5 h-5 text-emerald-700" />
                        <h2 class="font-bold text-base text-slate-900">Ringkasan Data Pengajuan Toko</h2>
                    </div>
                    <span class="text-xs text-slate-400">ID: #APP-{{ application.id }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Nama Toko</span>
                        <p class="font-bold text-slate-900 text-sm">{{ application.store_name }}</p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Kategori Toko</span>
                        <p class="font-bold text-slate-900">
                            {{ application.seller_type === 'seller_store' ? 'Toko Umum (Kantin Resmi UIN)' : 'Toko Wirausaha Mahasiswa' }}
                        </p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Lokasi Kampus & Stand / Titik Temu</span>
                        <p class="font-semibold text-slate-800">
                            {{ application.campus_location?.name || application.additional_data?.custom_location || 'Area Kampus' }} &bull; {{ isStudentStore ? 'Titik Temu: ' : 'Stand: ' }}{{ application.booth_number }}
                        </p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Kontak WhatsApp</span>
                        <p class="font-semibold text-emerald-800">{{ application.whatsapp }}</p>
                    </div>

                    <div v-if="isStudentStore" class="md:col-span-2 p-3.5 bg-purple-50/70 border border-purple-100 rounded-2xl space-y-1">
                        <span class="text-[10px] text-purple-700 uppercase font-bold flex items-center gap-1">
                            <GraduationCap class="w-3.5 h-3.5" /> Identitas Mahasiswa Pemohon
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1 text-slate-800 font-medium">
                            <div><span class="text-slate-400 text-[10px] block">NIM:</span> {{ studentData.nim || user.nim || '-' }}</div>
                            <div><span class="text-slate-400 text-[10px] block">Program Studi:</span> {{ studentData.major || user.major || '-' }}</div>
                            <div><span class="text-slate-400 text-[10px] block">Fakultas:</span> {{ studentData.faculty || '-' }}</div>
                        </div>
                    </div>

                    <div class="md:col-span-2 p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Deskripsi Menu Pre-Order</span>
                        <p class="text-slate-700 leading-relaxed">{{ application.description }}</p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Waktu Pengajuan</span>
                        <p class="text-slate-700">{{ formatDate(application.created_at) }}</p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl space-y-1">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Waktu Peninjauan</span>
                        <p class="text-slate-700">
                            {{ application.reviewed_at ? formatDate(application.reviewed_at) : 'Menunggu review' }}
                            <span v-if="application.reviewer" class="text-slate-500 font-semibold block text-[11px]">
                                Oleh: {{ application.reviewer.name }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between border-t border-slate-100 text-xs">
                    <Link
                        :href="route('home')"
                        class="text-slate-500 hover:text-emerald-800 transition-colors flex items-center gap-1"
                    >
                        <span>&larr; Kembali ke Beranda</span>
                    </Link>

                    <Link
                        v-if="isRejected"
                        :href="route('open-store.create')"
                        class="text-emerald-800 font-bold hover:underline"
                    >
                        Buka Formulir Pendaftaran &rarr;
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

