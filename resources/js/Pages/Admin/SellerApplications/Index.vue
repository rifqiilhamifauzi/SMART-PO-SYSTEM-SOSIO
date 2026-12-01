<script setup>
import { ref } from 'vue';
import { router, Link, Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    ShieldCheck,
    CheckCircle2,
    XCircle,
    Clock,
    User,
    Store,
    MapPin,
    Phone,
    GraduationCap,
    Eye,
    Filter,
    Search,
    AlertCircle,
    Calendar,
    X,
    ArrowRight,
    FileText,
    ExternalLink
} from 'lucide-vue-next';

const props = defineProps({
    applications: {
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
    currentType: {
        type: String,
        default: 'all',
    },
});

// Filter change
const changeFilter = (status, type) => {
    router.get(route('admin.seller-applications.index'), {
        status: status || props.currentStatus,
        type: type !== undefined ? type : props.currentType,
    }, { preserveState: true });
};

// Selected Application for Detail Modal
const selectedApp = ref(null);
const showDetailModal = ref(false);

const openDetail = (app) => {
    selectedApp.value = app;
    showDetailModal.value = true;
};

// Approval
const approveApplication = (app) => {
    if (confirm(`Setujui pengajuan toko "${app.store_name}"? Akun pengguna "${app.user?.name}" akan resmi ditingkatkan menjadi ${app.seller_type}.`)) {
        router.post(route('admin.seller-applications.approve', app.id), {}, {
            onSuccess: () => {
                showDetailModal.value = false;
            }
        });
    }
};

// Rejection Modal
const showRejectModal = ref(false);
const rejectionReason = ref('');
const rejectingApp = ref(null);

const openRejectModal = (app) => {
    rejectingApp.value = app;
    rejectionReason.value = '';
    showRejectModal.value = true;
};

const submitReject = () => {
    if (!rejectionReason.value || rejectionReason.value.trim().length < 5) {
        alert('Mohon masukkan alasan penolakan minimal 5 karakter agar pemohon memahami perbaikan yang perlu dilakukan.');
        return;
    }

    router.post(route('admin.seller-applications.reject', rejectingApp.value.id), {
        rejection_reason: rejectionReason.value.trim(),
    }, {
        onSuccess: () => {
            showRejectModal.value = false;
            showDetailModal.value = false;
        }
    });
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Verifikasi Pengajuan Toko - Admin Portal" />

        <div class="space-y-6">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <ShieldCheck class="w-6 h-6 text-purple-700" />
                        Pengajuan & Verifikasi Toko (Seller)
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Verifikasi pendaftaran Kios Kantin Resmi UIN dan Toko Mahasiswa sebelum memberikan hak akses Seller
                    </p>
                </div>
            </div>

            <!-- Metric Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div
                    @click="changeFilter('pending')"
                    class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-amber-400 cursor-pointer transition-all shadow-xs"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Menunggu Verifikasi</span>
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">
                            <Clock class="w-4 h-4" />
                        </div>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl font-black text-amber-600">{{ counts.pending || 0 }}</span>
                        <span class="text-[10px] text-slate-400">pengajuan</span>
                    </div>
                </div>

                <div
                    @click="changeFilter('approved')"
                    class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition-all shadow-xs"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Telah Disetujui</span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                            <CheckCircle2 class="w-4 h-4" />
                        </div>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl font-black text-emerald-600">{{ counts.approved || 0 }}</span>
                        <span class="text-[10px] text-slate-400">toko aktif</span>
                    </div>
                </div>

                <div
                    @click="changeFilter(null, 'seller_student')"
                    class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-purple-400 cursor-pointer transition-all shadow-xs"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Toko Mahasiswa</span>
                        <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs">
                            <GraduationCap class="w-4 h-4" />
                        </div>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl font-black text-purple-700">{{ counts.seller_student || 0 }}</span>
                        <span class="text-[10px] text-slate-400">pengajuan</span>
                    </div>
                </div>

                <div
                    @click="changeFilter('rejected')"
                    class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-rose-400 cursor-pointer transition-all shadow-xs"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Ditolak</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs">
                            <XCircle class="w-4 h-4" />
                        </div>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl font-black text-rose-600">{{ counts.rejected || 0 }}</span>
                        <span class="text-[10px] text-slate-400">pengajuan</span>
                    </div>
                </div>
            </div>

            <!-- Filter Controls -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <!-- Status Tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <button
                        type="button"
                        @click="changeFilter('pending')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap',
                            currentStatus === 'pending'
                                ? 'bg-purple-700 text-white shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100'
                        ]"
                    >
                        Menunggu ({{ counts.pending || 0 }})
                    </button>

                    <button
                        type="button"
                        @click="changeFilter('approved')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap',
                            currentStatus === 'approved'
                                ? 'bg-purple-700 text-white shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100'
                        ]"
                    >
                        Disetujui ({{ counts.approved || 0 }})
                    </button>

                    <button
                        type="button"
                        @click="changeFilter('rejected')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap',
                            currentStatus === 'rejected'
                                ? 'bg-purple-700 text-white shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100'
                        ]"
                    >
                        Ditolak ({{ counts.rejected || 0 }})
                    </button>

                    <button
                        type="button"
                        @click="changeFilter('all')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap',
                            currentStatus === 'all'
                                ? 'bg-purple-700 text-white shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100'
                        ]"
                    >
                        Semua ({{ counts.all || 0 }})
                    </button>
                </div>

                <!-- Category Filter Dropdown -->
                <div class="flex items-center gap-2">
                    <Filter class="w-3.5 h-3.5 text-slate-400" />
                    <select
                        :value="currentType"
                        @change="changeFilter(undefined, $event.target.value)"
                        class="rounded-xl border-slate-300 text-xs py-1.5 pl-3 pr-8 focus:border-purple-600 focus:ring-purple-600"
                    >
                        <option value="all">Semua Kategori Toko</option>
                        <option value="seller_store">Toko Umum (Kantin UIN)</option>
                        <option value="seller_student">Toko Mahasiswa (Wirausaha)</option>
                    </select>
                </div>
            </div>

            <!-- Applications List Table -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div v-if="applications.data.length === 0" class="p-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <Store class="w-6 h-6" />
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Tidak ada pengajuan toko ditemukan</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">
                        Belum ada pendaftaran toko dengan status atau filter yang dipilih.
                    </p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="py-3.5 px-4">Pemohon</th>
                                <th class="py-3.5 px-4">Nama Toko & Kategori</th>
                                <th class="py-3.5 px-4">Lokasi / Stand</th>
                                <th class="py-3.5 px-4">Jenis Seller</th>
                                <th class="py-3.5 px-4">Waktu Masuk</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="app in applications.data" :key="app.id" class="hover:bg-slate-50/80 transition-colors">
                                <!-- Applicant Info -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ (app.user?.name || 'U').substring(0, 1).toUpperCase() }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 leading-snug">{{ app.user?.name || '-' }}</p>
                                            <p class="text-[11px] text-slate-400">{{ app.user?.email || '-' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Store Name & Category -->
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900 text-xs">{{ app.store_name }}</p>
                                    <span class="text-[10px] text-slate-500">{{ app.store_category?.name || 'Kategori' }}</span>
                                </td>

                                <!-- Campus Location & Booth -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-1 text-slate-700">
                                        <MapPin class="w-3 h-3 text-emerald-600 shrink-0" />
                                        <span class="font-medium truncate max-w-[130px]">
                                            {{ app.campus_location?.name || app.additional_data?.custom_location || 'Area Kampus' }}
                                        </span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">
                                        {{ app.seller_type === 'seller_student' ? 'Titik Temu: ' : 'Stand: ' }}{{ app.booth_number }}
                                    </span>
                                </td>

                                <!-- Seller Type Badge -->
                                <td class="py-3.5 px-4">
                                    <span
                                        v-if="app.seller_type === 'seller_student'"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 inline-flex items-center gap-1"
                                    >
                                        <GraduationCap class="w-3 h-3" />
                                        Toko Mahasiswa
                                    </span>
                                    <span
                                        v-else
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 inline-flex items-center gap-1"
                                    >
                                        <Store class="w-3 h-3" />
                                        Toko Kantin
                                    </span>
                                </td>

                                <!-- Submission Time -->
                                <td class="py-3.5 px-4 text-slate-500 text-[11px]">
                                    {{ formatDate(app.created_at) }}
                                </td>

                                <!-- Status Badge -->
                                <td class="py-3.5 px-4">
                                    <span
                                        :class="[
                                            'px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider inline-flex items-center gap-1',
                                            app.status === 'pending' ? 'bg-amber-100 text-amber-800' : '',
                                            app.status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '',
                                            app.status === 'rejected' ? 'bg-rose-100 text-rose-800' : '',
                                        ]"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full" :class="app.status === 'pending' ? 'bg-amber-500' : app.status === 'approved' ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                                        {{ app.status }}
                                    </span>
                                </td>

                                <!-- Action Buttons -->
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openDetail(app)"
                                            class="p-1.5 text-slate-600 hover:text-purple-700 hover:bg-purple-50 rounded-lg transition-colors"
                                            title="Tinjau Detail Pengajuan"
                                        >
                                            <Eye class="w-4 h-4" />
                                        </button>

                                        <button
                                            v-if="app.status === 'pending'"
                                            type="button"
                                            @click="approveApplication(app)"
                                            class="p-1.5 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition-colors font-bold text-xs"
                                            title="Setujui Toko"
                                        >
                                            <CheckCircle2 class="w-4 h-4" />
                                        </button>

                                        <button
                                            v-if="app.status === 'pending'"
                                            type="button"
                                            @click="openRejectModal(app)"
                                            class="p-1.5 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition-colors font-bold text-xs"
                                            title="Tolak Pengajuan"
                                        >
                                            <XCircle class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="applications.links && applications.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400">
                        Menampilkan {{ applications.from || 0 }} - {{ applications.to || 0 }} dari {{ applications.total }} pengajuan
                    </span>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in applications.links"
                            :key="i"
                            :href="link.url || '#'"
                            v-html="link.label"
                            :class="[
                                'px-3 py-1 rounded-xl text-xs font-semibold transition-colors',
                                link.active ? 'bg-purple-700 text-white font-bold' : 'text-slate-600 hover:bg-slate-100',
                                !link.url ? 'opacity-40 pointer-events-none' : ''
                            ]"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Modal -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showDetailModal && selectedApp"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
            >
                <div class="bg-white rounded-3xl max-w-xl w-full p-6 space-y-5 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">
                                <ShieldCheck class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900">Detail Pengajuan Toko #APP-{{ selectedApp.id }}</h3>
                                <span class="text-[10px] text-slate-400">Diajukan pada {{ formatDate(selectedApp.created_at) }}</span>
                            </div>
                        </div>
                        <button @click="showDetailModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Applicant & Store Profile Info -->
                    <div class="space-y-3 text-xs">
                        <div class="p-3.5 bg-slate-50 rounded-2xl space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-900">{{ selectedApp.store_name }}</span>
                                <span
                                    :class="[
                                        'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase',
                                        selectedApp.status === 'pending' ? 'bg-amber-100 text-amber-800' : selectedApp.status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'
                                    ]"
                                >
                                    {{ selectedApp.status }}
                                </span>
                            </div>
                            <p class="text-slate-600 leading-relaxed">{{ selectedApp.description }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Nama Pemohon:</span>
                                <span class="font-bold text-slate-800">{{ selectedApp.user?.name }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Email:</span>
                                <span class="font-bold text-slate-800">{{ selectedApp.user?.email }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">WhatsApp Toko:</span>
                                <span class="font-bold text-emerald-700">{{ selectedApp.whatsapp }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Lokasi & Stand:</span>
                                <span class="font-bold text-slate-800">
                                    {{ selectedApp.campus_location?.name || selectedApp.additional_data?.custom_location || 'Area Kampus' }} &bull; Stand/Titik Temu: {{ selectedApp.booth_number }}
                                </span>
                            </div>
                        </div>

                        <!-- Student Specific Details -->
                        <div v-if="selectedApp.seller_type === 'seller_student'" class="p-4 bg-purple-50/70 rounded-2xl border border-purple-100 space-y-2">
                            <span class="font-bold text-purple-900 flex items-center gap-1.5 text-xs">
                                <GraduationCap class="w-4 h-4" /> Data Verifikasi Mahasiswa
                            </span>
                            <div class="grid grid-cols-2 gap-2 pt-1 text-[11px]">
                                <div><span class="text-slate-400">NIM:</span> <span class="font-bold text-slate-800">{{ selectedApp.additional_data?.nim || selectedApp.user?.nim || '-' }}</span></div>
                                <div><span class="text-slate-400">Program Studi:</span> <span class="font-bold text-slate-800">{{ selectedApp.additional_data?.major || selectedApp.user?.major || '-' }}</span></div>
                                <div class="col-span-2"><span class="text-slate-400">Fakultas:</span> <span class="font-bold text-slate-800">{{ selectedApp.additional_data?.faculty || '-' }}</span></div>
                            </div>

                            <!-- KTM Image Preview if available -->
                            <div v-if="selectedApp.additional_data?.student_id_card" class="pt-2">
                                <span class="text-[10px] text-purple-800 font-bold block mb-1">Foto Kartu Tanda Mahasiswa (KTM):</span>
                                <div class="rounded-xl overflow-hidden border border-purple-200 bg-white p-2">
                                    <img
                                        :src="'/storage/' + selectedApp.additional_data.student_id_card"
                                        alt="KTM Mahasiswa"
                                        class="max-h-56 w-auto rounded-lg mx-auto object-contain"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Rejection reason if already rejected -->
                        <div v-if="selectedApp.rejection_reason" class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-900">
                            <span class="font-bold block text-[10px] uppercase text-rose-700">Alasan Penolakan:</span>
                            <p class="text-xs mt-0.5">{{ selectedApp.rejection_reason }}</p>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <button
                            type="button"
                            @click="showDetailModal = false"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50"
                        >
                            Tutup
                        </button>

                        <div v-if="selectedApp.status === 'pending'" class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="openRejectModal(selectedApp)"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-xs"
                            >
                                Tolak Pengajuan
                            </button>

                            <button
                                type="button"
                                @click="approveApplication(selectedApp)"
                                class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-xs flex items-center gap-1.5"
                            >
                                <CheckCircle2 class="w-3.5 h-3.5" />
                                <span>Setujui Toko</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </transition>

        <!-- Reject Reason Modal -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showRejectModal && rejectingApp"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
            >
                <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                                <XCircle class="w-4 h-4" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900">Tolak Pengajuan Toko</h3>
                                <p class="text-[10px] text-slate-500">{{ rejectingApp.store_name }}</p>
                            </div>
                        </div>
                        <button @click="showRejectModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700">
                            Alasan Penolakan / Catatan Perbaikan *
                        </label>
                        <textarea
                            v-model="rejectionReason"
                            rows="4"
                            placeholder="Contoh: Foto KTM kurang jelas / Nomor kontak tidak dapat dihubungi / Lokasi stand belum sesuai dengan peta kantin kampus..."
                            class="w-full rounded-2xl border-slate-300 text-xs p-3 focus:border-rose-500 focus:ring-rose-500"
                        ></textarea>
                        <p class="text-[10px] text-slate-400">
                            Catatan ini akan langsung tampil di halaman pemohon agar mereka dapat memperbaiki data dan mengajukan kembali.
                        </p>
                    </div>

                    <div class="pt-2 flex items-center gap-3">
                        <button
                            type="button"
                            @click="showRejectModal = false"
                            class="w-1/2 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50"
                        >
                            Batal
                        </button>

                        <button
                            type="button"
                            @click="submitReject"
                            class="w-1/2 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-xs"
                        >
                            Kirim Penolakan
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </AdminLayout>
</template>

