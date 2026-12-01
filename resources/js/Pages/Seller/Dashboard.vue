<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import Badge from '@/Components/Badge.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    LayoutDashboard,
    DollarSign,
    ClipboardList,
    Clock,
    Package,
    Star,
    Power,
    CheckCircle2,
    ArrowRight,
    PlusCircle,
    Store,
    AlertCircle,
    Calendar,
    MessageSquare,
    Eye
} from 'lucide-vue-next';

const props = defineProps({
    store: {
        type: Object,
        required: true,
    },
    orders: {
        type: Array,
        default: () => [],
    },
    metrics: {
        type: Object,
        default: () => ({}),
    },
});

const showPoModal = ref(false);

const poForm = useForm({
    po_status: props.store.po_status || 'open',
    po_batch_info: props.store.po_batch_info || '',
    estimated_prep_time: props.store.estimated_prep_time || '30 - 45 Menit',
});

const savePoSettings = () => {
    poForm.post(route('seller.togglePoStatus'), {
        preserveScroll: true,
        onSuccess: () => {
            showPoModal.value = false;
        },
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};
</script>

<template>
    <SellerLayout>
        <div class="space-y-8">
            <!-- Top Alert: Pending Orders Need Confirmation -->
            <div
                v-if="metrics.pending_orders > 0"
                class="p-4 bg-amber-50 border border-amber-200 rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm"
            >
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                        <AlertCircle class="w-5 h-5 text-amber-600 animate-bounce" />
                    </div>
                    <div>
                        <h4 class="font-bold text-xs sm:text-sm text-amber-950">
                            Ada {{ metrics.pending_orders }} Pesanan Pre-Order Menunggu Konfirmasi Anda!
                        </h4>
                        <p class="text-xs text-amber-800/80 mt-0.5">
                            Segera konfirmasi pesanan agar pembeli mengetahui jadwal penyiapan menu.
                        </p>
                    </div>
                </div>

                <Link
                    :href="route('seller.orders.index', { status: 'pending' })"
                    class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl transition-colors shrink-0 shadow-sm"
                >
                    Lihat Pesanan Masuk &rarr;
                </Link>
            </div>

            <!-- Welcome & Quick PO Status Bar -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Dashboard Toko</span>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                        Selamat Datang, {{ store.name }}!
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Kelola penerimaan pesanan, jadwal batch pre-order, dan katalog produk Anda secara terpadu.
                    </p>
                </div>

                <!-- PO Settings Card -->
                <div class="flex flex-wrap items-center gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Status Pre-Order</span>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span
                                v-if="store.po_status === 'open'"
                                class="inline-flex items-center gap-1 text-xs font-bold text-emerald-800"
                            >
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Periode PO Dibuka
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1 text-xs font-bold text-slate-600"
                            >
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                Periode PO Ditutup
                            </span>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="showPoModal = true"
                        class="px-3.5 py-2 bg-white hover:bg-slate-100 text-slate-800 border border-slate-200 text-xs font-bold rounded-xl transition-colors shadow-sm ml-auto sm:ml-2"
                    >
                        Ubah Jadwal PO
                    </button>
                </div>
            </div>

            <!-- Metrics Cards Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Total Revenue -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total Omset</span>
                        <div class="p-2 bg-emerald-50 text-emerald-700 rounded-xl">
                            <DollarSign class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                        {{ formatPrice(metrics.total_revenue || 0) }}
                    </span>
                    <span class="text-[11px] text-emerald-700 font-semibold block">Dari pesanan yang telah selesai</span>
                </div>

                <!-- Card 2: Total Orders -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total Pesanan</span>
                        <div class="p-2 bg-blue-50 text-blue-700 rounded-xl">
                            <ClipboardList class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                        {{ metrics.total_orders || 0 }}
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">
                        {{ metrics.completed_orders || 0 }} selesai &bull; {{ metrics.pending_orders || 0 }} menunggu
                    </span>
                </div>

                <!-- Card 3: Processing Orders -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Sedang Diproses</span>
                        <div class="p-2 bg-indigo-50 text-indigo-700 rounded-xl">
                            <Clock class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-indigo-900 tracking-tight block">
                        {{ metrics.processing_orders || 0 }}
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">Harus disiapkan untuk diambil</span>
                </div>

                <!-- Card 4: Store Rating -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Rating Toko</span>
                        <div class="p-2 bg-amber-50 text-amber-600 rounded-xl">
                            <Star class="w-4 h-4" />
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                            {{ Number(metrics.rating_avg || 0).toFixed(1) }}
                        </span>
                        <StarRating :rating="metrics.rating_avg" />
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium block">
                        Berdasarkan {{ metrics.rating_count || 0 }} ulasan pembeli
                    </span>
                </div>
            </div>

            <!-- Quick Action Shortcut Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <Link
                    :href="route('seller.products.create')"
                    class="p-4 bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-md transition-all flex items-center gap-3.5 group"
                >
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <PlusCircle class="w-5 h-5 text-emerald-700" />
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-slate-900 group-hover:text-emerald-800">Tambah Menu PO Baru</h4>
                        <span class="text-[11px] text-slate-400">Atur harga, foto & stok porsi</span>
                    </div>
                </Link>

                <Link
                    :href="route('seller.store.edit')"
                    class="p-4 bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-md transition-all flex items-center gap-3.5 group"
                >
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <Store class="w-5 h-5 text-blue-700" />
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-slate-900 group-hover:text-emerald-800">Profil & Stand Kios</h4>
                        <span class="text-[11px] text-slate-400">Edit lokasi & jam buka</span>
                    </div>
                </Link>

                <Link
                    :href="route('chat.index')"
                    class="p-4 bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-md transition-all flex items-center gap-3.5 group"
                >
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <MessageSquare class="w-5 h-5 text-purple-700" />
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-slate-900 group-hover:text-emerald-800">Chat dengan Pembeli</h4>
                        <span class="text-[11px] text-slate-400">Balas pesan masuk pelanggan</span>
                    </div>
                </Link>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden space-y-4">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Pesanan Masuk Terbaru</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar pesanan pre-order yang baru masuk dari pelanggan</p>
                    </div>

                    <Link
                        :href="route('seller.orders.index')"
                        class="text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline flex items-center gap-1"
                    >
                        Lihat Semua Pesanan
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>

                <div v-if="orders.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">No. Pesanan</th>
                                <th class="py-3 px-6">Nama Pembeli</th>
                                <th class="py-3 px-6">Menu & Porsi</th>
                                <th class="py-3 px-6">Total</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                    {{ order.order_number }}
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    {{ order.user?.name || 'Pelanggan' }}
                                    <span class="block text-[10px] text-slate-400 font-normal">
                                        {{ order.fulfillment_type === 'pickup' ? 'Ambil di Tempat' : 'Delivery' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="space-y-0.5">
                                        <span v-for="item in order.items" :key="item.id" class="block">
                                            {{ item.quantity }}x {{ item.product_name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-emerald-900">
                                    {{ formatPrice(order.total_amount) }}
                                </td>
                                <td class="py-4 px-6">
                                    <Badge :status="order.status" />
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <Link
                                        :href="route('seller.orders.show', order.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors"
                                    >
                                        <Eye class="w-3.5 h-3.5" />
                                        Kelola
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-8 text-center text-xs text-slate-400">
                    Belum ada pesanan masuk saat ini.
                </div>
            </div>
        </div>

        <!-- PO Settings Modal -->
        <div
            v-if="showPoModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
        >
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-900">Pengaturan Periode Pre-Order</h3>
                    <button @click="showPoModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
                </div>

                <form @submit.prevent="savePoSettings" class="space-y-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Status Pembukaan PO</label>
                        <select
                            v-model="poForm.po_status"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                        >
                            <option value="open">Buka Pre-Order (Menerima Pesanan)</option>
                            <option value="closed">Tutup Pre-Order Sementara</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Informasi Jadwal Batch PO</label>
                        <input
                            v-model="poForm.po_batch_info"
                            type="text"
                            placeholder="Contoh: Batch 1: Siap jam 12.00 & Batch 2: Siap jam 16.00"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                        />
                        <span class="text-[10px] text-slate-400">Akan tampil di kartu toko dan halaman menu.</span>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Estimasi Waktu Penyiapan</label>
                        <input
                            v-model="poForm.estimated_prep_time"
                            type="text"
                            placeholder="Contoh: 30 - 45 Menit"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="showPoModal = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="poForm.processing"
                            class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm"
                        >
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </SellerLayout>
</template>

