<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    BarChart3,
    TrendingUp,
    Store,
    Sparkles,
    DollarSign,
    Package,
    Award
} from 'lucide-vue-next';

const props = defineProps({
    salesVolume: {
        type: Array,
        default: () => [],
    },
    canteenVsStudent: {
        type: Object,
        default: () => ({}),
    },
    topSellingProducts: {
        type: Array,
        default: () => [],
    },
    topStoresByRevenue: {
        type: Array,
        default: () => [],
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price || 0);
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-8">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <BarChart3 class="w-6 h-6 text-purple-700" />
                    Laporan & Analitik Platform Kampus
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Komparasi performa antara Kantin Resmi UIN SGD dan Student Marketplace
                </p>
            </div>

            <!-- Marketplace Comparison Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Canteen Marketplace Card -->
                <div class="bg-gradient-to-br from-emerald-900 to-emerald-800 text-white p-6 rounded-3xl shadow-lg shadow-emerald-950/10 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-700 flex items-center justify-center font-bold text-white shadow-sm">
                                <Store class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-base text-white">Kantin Resmi UIN SGD</h3>
                                <span class="text-emerald-200 text-xs">Pujasera Kios Tetap</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-700/80 text-emerald-100">
                            {{ canteenVsStudent.canteen_orders || 0 }} Pesanan
                        </span>
                    </div>

                    <div class="pt-2">
                        <span class="text-xs text-emerald-200 block">Total Omset Selesai</span>
                        <span class="text-3xl font-black tracking-tight text-white block mt-0.5">
                            {{ formatPrice(canteenVsStudent.canteen_gmv) }}
                        </span>
                    </div>
                </div>

                <!-- Student Marketplace Card -->
                <div class="bg-gradient-to-br from-amber-700 to-amber-600 text-white p-6 rounded-3xl shadow-lg shadow-amber-950/10 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-2xl bg-amber-800 flex items-center justify-center font-bold text-white shadow-sm">
                                <Sparkles class="w-5 h-5 text-amber-200" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-base text-white">Student Marketplace</h3>
                                <span class="text-amber-200 text-xs">Inkubator Wirausaha Muda</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-800/80 text-amber-100">
                            {{ canteenVsStudent.student_orders || 0 }} Pesanan
                        </span>
                    </div>

                    <div class="pt-2">
                        <span class="text-xs text-amber-200 block">Total Omset Selesai</span>
                        <span class="text-3xl font-black tracking-tight text-white block mt-0.5">
                            {{ formatPrice(canteenVsStudent.student_gmv) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Two Columns: Top Stores & Best Selling Menu -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Stores by Revenue -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <Award class="w-4 h-4 text-emerald-700" />
                        Toko dengan Omset Terbesar
                    </h3>

                    <div v-if="topStoresByRevenue.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="(st, i) in topStoresByRevenue"
                            :key="st.id"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 text-center font-black text-slate-400 text-sm">#{{ i + 1 }}</span>
                                <div>
                                    <h4 class="font-bold text-slate-900">{{ st.name }}</h4>
                                    <span class="text-[10px] text-slate-400">
                                        {{ st.type === 'canteen' ? 'Kantin Kampus' : 'Wirausaha Mahasiswa' }}
                                    </span>
                                </div>
                            </div>

                            <span class="font-extrabold text-emerald-900">
                                {{ formatPrice(st.orders_sum_total_amount || 0) }}
                            </span>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Belum ada data omset toko.
                    </div>
                </div>

                <!-- Top Selling Products -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <Package class="w-4 h-4 text-emerald-700" />
                        Menu Paling Banyak Dipesan (Platform)
                    </h3>

                    <div v-if="topSellingProducts.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="(p, i) in topSellingProducts"
                            :key="p.id"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 text-center font-black text-slate-400 text-sm">#{{ i + 1 }}</span>
                                <div>
                                    <h4 class="font-bold text-slate-900">{{ p.name }}</h4>
                                    <span class="text-[10px] text-slate-400">{{ p.store?.name }}</span>
                                </div>
                            </div>

                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800">
                                {{ p.total_sold }} Terjual
                            </span>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Belum ada menu yang terjual.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

