<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Badge from '@/Components/Badge.vue';
import {
    ShieldCheck,
    CheckCircle2,
    XCircle,
    User,
    Store,
    Calendar,
    FileText,
    ArrowRight
} from 'lucide-vue-next';

const props = defineProps({
    verifications: {
        type: Object,
        required: true,
    },
    counts: {
        type: Object,
        default: () => ({}),
    },
    currentStatus: {
        type: String,
        default: 'pending',
    },
});

const approveStore = (verif) => {
    if (confirm(`Setujui dan aktifkan toko "${verif.store?.name}"? Pemilik akan mendapatkan akses Seller.`)) {
        router.post(route('admin.verifications.approve', verif.id));
    }
};

const rejectStore = (verif) => {
    const reason = prompt(`Masukkan alasan penolakan untuk toko "${verif.store?.name}":`);
    if (reason) {
        router.post(route('admin.verifications.reject', verif.id), {
            rejection_reason: reason,
        });
    }
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <ShieldCheck class="w-6 h-6 text-purple-700" />
                    Antrean Verifikasi Toko Mahasiswa
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Verifikasi identitas mahasiswa, proposal usaha, dan keabsahan unit wirausaha kampus UIN SGD
                </p>
            </div>

            <!-- Tabs -->
            <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
                <Link
                    :href="route('admin.verifications.index', { status: 'pending' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-bold transition-all',
                        currentStatus === 'pending'
                            ? 'bg-purple-700 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Menunggu Verifikasi ({{ counts.pending || 0 }})
                </Link>

                <Link
                    :href="route('admin.verifications.index', { status: 'approved' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all',
                        currentStatus === 'approved'
                            ? 'bg-purple-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Telah Disetujui ({{ counts.approved || 0 }})
                </Link>

                <Link
                    :href="route('admin.verifications.index', { status: 'rejected' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all',
                        currentStatus === 'rejected'
                            ? 'bg-purple-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Ditolak ({{ counts.rejected || 0 }})
                </Link>
            </div>

            <!-- Verifications List -->
            <div v-if="verifications.data.length > 0" class="space-y-4">
                <div
                    v-for="verif in verifications.data"
                    :key="verif.id"
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4 hover:border-purple-300 transition-colors"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-800 font-bold flex items-center justify-center text-sm">
                                {{ verif.store?.name?.substring(0, 1) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-sm text-slate-900">{{ verif.store?.name }}</h3>
                                    <span
                                        :class="[
                                            'px-2 py-0.5 rounded text-[10px] font-bold',
                                            verif.store?.type === 'canteen'
                                                ? 'bg-emerald-100 text-emerald-800'
                                                : 'bg-amber-100 text-amber-800'
                                        ]"
                                    >
                                        {{ verif.store?.type === 'canteen' ? 'Kantin Resmi UIN' : 'Wirausaha Mahasiswa' }}
                                    </span>
                                </div>
                                <span class="text-[11px] text-slate-400">
                                    Diajukan pada: {{ new Date(verif.submitted_at || verif.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                                </span>
                            </div>
                        </div>

                        <Badge :status="verif.status" />
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs bg-slate-50/80 p-4 rounded-2xl border border-slate-100">
                        <div>
                            <span class="text-slate-400 block text-[10px]">Pemohon:</span>
                            <span class="font-bold text-slate-900">{{ verif.store?.user?.name }}</span>
                            <span class="text-slate-500 block text-[11px] mt-0.5">NIM/ID: {{ verif.student_id_number || verif.store?.user?.nim || '-' }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px]">Kategori & Kontak:</span>
                            <span class="font-bold text-slate-900">{{ verif.store?.category?.name || 'Kuliner' }}</span>
                            <span class="text-slate-500 block text-[11px] mt-0.5">WA: {{ verif.store?.whatsapp_number }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px]">Lokasi Gedung & Stand:</span>
                            <span class="font-bold text-slate-900">{{ verif.store?.campus_location?.name || 'Area Kampus' }}</span>
                            <span class="text-slate-500 block text-[11px] mt-0.5">{{ verif.store?.booth_number || 'Stand Pengambilan' }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px]">Dokumen Verifikasi:</span>
                            <a
                                v-if="verif.student_id_card"
                                :href="`/storage/${verif.student_id_card}`"
                                target="_blank"
                                class="inline-flex items-center gap-1 font-bold text-purple-700 hover:text-purple-900 underline mt-1"
                            >
                                <FileText class="w-3.5 h-3.5" />
                                <span>Lihat Berkas KTM/Izin</span>
                            </a>
                            <span v-else class="text-slate-400 italic block mt-1">Tidak ada berkas</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-xs text-slate-600 leading-relaxed">
                        <span class="font-bold text-slate-800">Deskripsi Usaha: </span>
                        {{ verif.store?.description }}
                    </p>

                    <!-- Rejection Reason if rejected -->
                    <div v-if="verif.status === 'rejected'" class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                        <span class="font-bold block">Alasan Penolakan:</span>
                        {{ verif.rejection_reason }}
                    </div>

                    <!-- Actions for Pending -->
                    <div v-if="verif.status === 'pending'" class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button
                            type="button"
                            @click="rejectStore(verif)"
                            class="px-4 py-2 border border-rose-200 text-rose-700 hover:bg-rose-50 font-bold text-xs rounded-xl transition-colors"
                        >
                            Tolak Pendaftaran
                        </button>

                        <button
                            type="button"
                            @click="approveStore(verif)"
                            class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                        >
                            Setujui & Aktifkan Toko
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty Queue -->
            <div v-else class="p-12 bg-white rounded-3xl border border-dashed border-slate-300 text-center text-xs text-slate-400">
                Tidak ada pendaftaran toko pada kategori status ini.
            </div>
        </div>
    </AdminLayout>
</template>

