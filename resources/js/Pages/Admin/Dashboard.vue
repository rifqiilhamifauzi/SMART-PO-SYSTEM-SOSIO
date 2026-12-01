<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Badge from '@/Components/Badge.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    LayoutDashboard,
    Users,
    Store,
    ShieldCheck,
    ClipboardList,
    DollarSign,
    Package,
    ArrowRight,
    CheckCircle2,
    Clock,
    AlertCircle
} from 'lucide-vue-next';

const props = defineProps({
    metrics: {
        type: Object,
        default: () => ({}),
    },
    pendingVerifications: {
        type: Array,
        default: () => [],
    },
    recentOrders: {
        type: Array,
        default: () => [],
    },
    topStores: {
        type: Array,
        default: () => [],
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-8">
            <!-- Title -->
            <div class="pb-4 border-b border-slate-200">
                <span class="text-xs font-bold text-purple-700 uppercase tracking-wider">Pusat Kendali Sistem</span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                    Dashboard Administrator Smart Pre-Ordering System
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Monitoring operasional dua marketplace: Pujasera Kantin Kampus & Inkubator Wirausaha Mahasiswa UIN SGD
                </p>
            </div>

            <!-- Pending Verifications Alert -->
            <div
                v-if="metrics.pending_verifications > 0"
                class="p-4 bg-purple-50 border border-purple-200 rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm"
            >
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-800 flex items-center justify-center shrink-0">
                        <ShieldCheck class="w-5 h-5 text-purple-700" />
                    </div>
                    <div>
                        <h4 class="font-bold text-xs sm:text-sm text-purple-950">
                            Ada {{ metrics.pending_verifications }} Pendaftaran Toko Mahasiswa Menunggu Verifikasi
                        </h4>
                        <p class="text-xs text-purple-800/80 mt-0.5">
                            Periksa kartu identitas mahasiswa dan legalitas unit bisnis sebelum mengaktifkan toko.
                        </p>
                    </div>
                </div>

                <Link
                    :href="route('admin.verifications.index')"
                    class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition-colors shrink-0 shadow-sm"
                >
                    Buka Antrean Verifikasi &rarr;
                </Link>
            </div>

            <!-- Platform Metrics Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- GMV -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total GMV Transaksi</span>
                        <div class="p-2 bg-emerald-50 text-emerald-700 rounded-xl">
                            <DollarSign class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                        {{ formatPrice(metrics.total_gmv || 0) }}
                    </span>
                    <span class="text-[11px] text-emerald-700 font-semibold block">Total volume pesanan selesai</span>
                </div>

                <!-- Total Orders -->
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
                    <span class="text-[11px] text-slate-500 font-medium block">Pre-Order masuk platform</span>
                </div>

                <!-- Stores -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total Toko Aktif</span>
                        <div class="p-2 bg-amber-50 text-amber-700 rounded-xl">
                            <Store class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                        {{ metrics.total_stores || 0 }}
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">
                        {{ metrics.canteen_stores || 0 }} Kantin &bull; {{ metrics.student_stores || 0 }} Mahasiswa
                    </span>
                </div>

                <!-- Users -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Pengguna Terdaftar</span>
                        <div class="p-2 bg-purple-50 text-purple-700 rounded-xl">
                            <Users class="w-4 h-4" />
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                        {{ metrics.total_users || 0 }}
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">
                        {{ metrics.total_students || 0 }} Pembeli &bull; {{ metrics.total_sellers || 0 }} Penjual
                    </span>
                </div>
            </div>

            <!-- Two Sections: Pending Verifications Queue & Recent Orders -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Pending Verifications -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                            <ShieldCheck class="w-4 h-4 text-purple-700" />
                            Antrean Verifikasi Toko
                        </h3>
                        <Link :href="route('admin.verifications.index')" class="text-xs font-bold text-purple-700 hover:underline">
                            Lihat Semua &rarr;
                        </Link>
                    </div>

                    <div v-if="pendingVerifications.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="verif in pendingVerifications"
                            :key="verif.id"
                            class="py-3.5 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div>
                                <h4 class="font-bold text-slate-900">{{ verif.store?.name }}</h4>
                                <span class="text-slate-500 text-[11px]">
                                    Oleh: {{ verif.store?.user?.name }} (NIM: {{ verif.student_id_number || '-' }})
                                </span>
                            </div>

                            <Link
                                :href="route('admin.verifications.index')"
                                class="px-3 py-1 bg-purple-50 hover:bg-purple-100 text-purple-800 font-bold rounded-lg text-xs transition-colors"
                            >
                                Periksa
                            </Link>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Tidak ada toko yang sedang menunggu verifikasi saat ini.
                    </div>
                </div>

                <!-- Top Stores -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                            <Store class="w-4 h-4 text-emerald-700" />
                            Toko Terpopuler Kampus
                        </h3>
                        <Link :href="route('admin.stores.index')" class="text-xs font-bold text-emerald-700 hover:underline">
                            Lihat Semua &rarr;
                        </Link>
                    </div>

                    <div v-if="topStores.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="store in topStores"
                            :key="store.id"
                            class="py-3.5 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div>
                                <h4 class="font-bold text-slate-900">{{ store.name }}</h4>
                                <span class="text-slate-400 text-[11px]">
                                    {{ store.type === 'canteen' ? 'Kantin Resmi UIN' : 'Wirausaha Mahasiswa' }}
                                    &bull; {{ store.campus_location?.name || store.booth_number || 'Stand Kampus' }}
                                </span>
                            </div>

                            <StarRating :rating="store.rating_avg" :reviews-count="store.rating_count" />
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Belum ada toko yang terdaftar.
                    </div>
                </div>
            </div>

            <!-- Recent Orders Across Platform -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Transaksi Terbaru Platform</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Monitoring transaksi pre-order di seluruh kios dan toko mahasiswa</p>
                    </div>

                    <Link :href="route('admin.orders.index')" class="text-xs font-bold text-purple-700 hover:underline">
                        Lihat Seluruh Pesanan &rarr;
                    </Link>
                </div>

                <div v-if="recentOrders.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">No. Pesanan</th>
                                <th class="py-3 px-6">Toko</th>
                                <th class="py-3 px-6">Pembeli</th>
                                <th class="py-3 px-6">Total Tagihan</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="order in recentOrders" :key="order.id" class="hover:bg-slate-50/80">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                    {{ order.order_number }}
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-800">
                                    {{ order.store?.name }}
                                </td>
                                <td class="py-4 px-6">
                                    {{ order.user?.name }}
                                </td>
                                <td class="py-4 px-6 font-extrabold text-emerald-900">
                                    {{ formatPrice(order.total_amount) }}
                                </td>
                                <td class="py-4 px-6">
                                    <Badge :status="order.status" />
                                </td>
                                <td class="py-4 px-6 text-slate-400 text-[11px]">
                                    {{ new Date(order.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }} WIB
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-8 text-center text-xs text-slate-400">
                    Belum ada transaksi pesanan di platform.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

