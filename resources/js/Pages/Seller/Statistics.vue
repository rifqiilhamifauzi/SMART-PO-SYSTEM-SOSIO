<script setup>
import SellerLayout from '@/Layouts/SellerLayout.vue';
import {
    BarChart3,
    TrendingUp,
    Package,
    CheckCircle2,
    DollarSign,
    UtensilsCrossed
} from 'lucide-vue-next';

const props = defineProps({
    topProducts: {
        type: Array,
        default: () => [],
    },
    recentRevenue: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({}),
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
    <SellerLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <BarChart3 class="w-6 h-6 text-emerald-700" />
                    Statistik & Laporan Penjualan
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Analisis performa penjualan, volume pre-order, dan menu paling laris di toko Anda
                </p>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total Omset Selesai</span>
                        <div class="p-2 bg-emerald-50 text-emerald-700 rounded-xl">
                            <DollarSign class="w-5 h-5" />
                        </div>
                    </div>
                    <span class="text-2xl font-black text-slate-900 tracking-tight block">
                        {{ formatPrice(stats.total_sales_value || 0) }}
                    </span>
                    <span class="text-[11px] text-emerald-700 font-semibold block">Akumulasi pendapatan bersih</span>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Total Porsi Terjual</span>
                        <div class="p-2 bg-blue-50 text-blue-700 rounded-xl">
                            <Package class="w-5 h-5" />
                        </div>
                    </div>
                    <span class="text-2xl font-black text-slate-900 tracking-tight block">
                        {{ stats.total_items_sold || 0 }} Porsi
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">Menu yang telah diterima pelanggan</span>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">Tingkat Penyelesaian (Fulfillment)</span>
                        <div class="p-2 bg-purple-50 text-purple-700 rounded-xl">
                            <CheckCircle2 class="w-5 h-5" />
                        </div>
                    </div>
                    <span class="text-2xl font-black text-slate-900 tracking-tight block">
                        {{ stats.completion_rate || 0 }}%
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block">Pesanan selesai tanpa pembatalan</span>
                </div>
            </div>

            <!-- Two Columns: Best Sellers & Daily Sales Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top 5 Best Sellers -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <TrendingUp class="w-4 h-4 text-emerald-700" />
                        Menu Paling Laris (Top 5)
                    </h3>

                    <div v-if="topProducts.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="(prod, i) in topProducts"
                            :key="prod.id"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 text-center font-black text-slate-400 text-sm">#{{ i + 1 }}</span>
                                <div>
                                    <h4 class="font-bold text-slate-900">{{ prod.name }}</h4>
                                    <span class="text-emerald-800 font-semibold">{{ formatPrice(prod.price) }}</span>
                                </div>
                            </div>

                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800">
                                {{ prod.total_sold }} Terjual
                            </span>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Belum ada data penjualan menu.
                    </div>
                </div>

                <!-- Daily Revenue Breakdown -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <BarChart3 class="w-4 h-4 text-emerald-700" />
                        Aktivitas Penjualan Harian
                    </h3>

                    <div v-if="recentRevenue.length > 0" class="divide-y divide-slate-100">
                        <div
                            v-for="rec in recentRevenue"
                            :key="rec.date"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div>
                                <span class="font-bold text-slate-800">
                                    {{ new Date(rec.date).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short' }) }}
                                </span>
                                <span class="text-slate-400 block text-[11px]">{{ rec.count }} pesanan selesai</span>
                            </div>

                            <span class="font-black text-emerald-900 text-sm">
                                {{ formatPrice(rec.total) }}
                            </span>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-xs text-slate-400">
                        Belum ada transaksi harian tercatat.
                    </div>
                </div>
            </div>
        </div>
    </SellerLayout>
</template>

