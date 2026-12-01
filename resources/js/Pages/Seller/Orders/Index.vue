<script setup>
import { Link, router } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import Badge from '@/Components/Badge.vue';
import {
    ClipboardList,
    Clock,
    User,
    Eye,
    MapPin,
    ArrowRight
} from 'lucide-vue-next';

const props = defineProps({
    orders: {
        type: Object,
        required: true,
    },
    counts: {
        type: Object,
        default: () => ({}),
    },
    currentStatus: {
        type: String,
        default: 'all',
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
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <ClipboardList class="w-6 h-6 text-emerald-700" />
                        Pesanan Masuk Toko
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Pantau pesanan baru, konfirmasi penyiapan menu, dan perbarui status pesanan pelanggan
                    </p>
                </div>
            </div>

            <!-- Status Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-slate-200">
                <Link
                    :href="route('seller.orders.index', { status: 'all' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-bold transition-all shrink-0',
                        currentStatus === 'all'
                            ? 'bg-emerald-700 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Semua ({{ counts.all || 0 }})
                </Link>

                <Link
                    :href="route('seller.orders.index', { status: 'pending' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'pending'
                            ? 'bg-amber-600 text-white shadow-sm font-bold'
                            : 'bg-white text-amber-800 hover:bg-amber-50 border border-amber-200'
                    ]"
                >
                    Menunggu Konfirmasi ({{ counts.pending || 0 }})
                </Link>

                <Link
                    :href="route('seller.orders.index', { status: 'confirmed' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'confirmed'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Dikonfirmasi ({{ counts.confirmed || 0 }})
                </Link>

                <Link
                    :href="route('seller.orders.index', { status: 'processing' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'processing'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Sedang Diproses ({{ counts.processing || 0 }})
                </Link>

                <Link
                    :href="route('seller.orders.index', { status: 'ready_for_pickup' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'ready_for_pickup'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Siap Diambil ({{ counts.ready_for_pickup || 0 }})
                </Link>

                <Link
                    :href="route('seller.orders.index', { status: 'completed' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'completed'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Selesai ({{ counts.completed || 0 }})
                </Link>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="orders.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">No. Pesanan</th>
                                <th class="py-3 px-6">Pembeli</th>
                                <th class="py-3 px-6">Menu & Porsi</th>
                                <th class="py-3 px-6">Total Tagihan</th>
                                <th class="py-3 px-6">Fulfillment</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6 text-right">Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="order in orders.data" :key="order.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                    {{ order.order_number }}
                                    <span class="block text-[10px] text-slate-400 font-normal">
                                        {{ new Date(order.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }} WIB
                                    </span>
                                </td>

                                <td class="py-4 px-6 font-bold text-slate-900">
                                    {{ order.user?.name }}
                                    <span class="block text-[10px] text-slate-400 font-normal">
                                        {{ order.user?.phone || 'WA / Telp' }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    <div class="space-y-0.5">
                                        <span v-for="item in order.items" :key="item.id" class="block">
                                            {{ item.quantity }}x {{ item.product_name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="py-4 px-6 font-black text-emerald-900">
                                    {{ formatPrice(order.total_amount) }}
                                </td>

                                <td class="py-4 px-6">
                                    <span class="capitalize font-semibold text-slate-700 block">
                                        {{ order.fulfillment_type === 'pickup' ? 'Ambil di Tempat' : 'Delivery' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 truncate max-w-[150px] block">
                                        {{ order.fulfillment_type === 'pickup' ? order.pickup_location : order.delivery_address }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    <Badge :status="order.status" />
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <Link
                                        :href="route('seller.orders.show', order.id)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition-colors shadow-sm"
                                    >
                                        <Eye class="w-3.5 h-3.5" />
                                        Update
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-12 text-center text-xs text-slate-400">
                    Tidak ada pesanan masuk dengan status ini.
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="orders.links && orders.links.length > 3" class="flex items-center justify-center gap-1.5 pt-4">
                <template v-for="(link, i) in orders.links" :key="i">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors',
                            link.active
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'
                        ]"
                    />
                    <span
                        v-else
                        v-html="link.label"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-300 cursor-not-allowed"
                    />
                </template>
            </div>
        </div>
    </SellerLayout>
</template>

