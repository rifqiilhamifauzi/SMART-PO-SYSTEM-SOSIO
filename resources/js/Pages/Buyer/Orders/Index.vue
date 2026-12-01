<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import {
    ClipboardList,
    Store,
    Calendar,
    ArrowRight,
    MessageSquare,
    CheckCircle2,
    XCircle,
    Star,
    MapPin,
    Clock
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

const formatEstimatedTime = (order) => {
    if (order.estimated_ready_formatted) return order.estimated_ready_formatted;
    if (!order.estimated_ready_at) return '-';
    const timeStr = String(order.estimated_ready_at);
    if (timeStr.includes('T')) {
        const timePart = timeStr.split('T')[1].substring(0, 5);
        return timePart.replace(':', '.') + ' WIB';
    }
    if (timeStr.includes(' ')) {
        const timePart = timeStr.split(' ')[1].substring(0, 5);
        return timePart.replace(':', '.') + ' WIB';
    }
    return new Date(order.estimated_ready_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
};

const cancelOrder = (order) => {
    const reason = prompt('Masukkan alasan pembatalan pesanan:');
    if (reason !== null) {
        router.post(route('orders.cancel', order.id), { reason }, {
            preserveScroll: true,
        });
    }
};

const completeOrder = (order) => {
    if (confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')) {
        router.post(route('orders.complete', order.id), {}, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AppLayout title="Riwayat Pesanan Pre-Order Saya - Smart PO">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <ClipboardList class="w-6 h-6 text-emerald-700" />
                    Riwayat Pesanan Pre-Order
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Pantau tahapan proses pesanan dari persiapan, siap diambil, hingga selesai
                </p>
            </div>

            <!-- Status Tabs Navigation -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-slate-200">
                <Link
                    :href="route('orders.index', { status: 'all' })"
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
                    :href="route('orders.index', { status: 'pending' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'pending'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Menunggu Konfirmasi ({{ counts.pending || 0 }})
                </Link>

                <Link
                    :href="route('orders.index', { status: 'in_progress' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'in_progress'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Sedang Diproses ({{ counts.in_progress || 0 }})
                </Link>

                <Link
                    :href="route('orders.index', { status: 'completed' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'completed'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Selesai ({{ counts.completed || 0 }})
                </Link>

                <Link
                    :href="route('orders.index', { status: 'cancelled' })"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0',
                        currentStatus === 'cancelled'
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Dibatalkan ({{ counts.cancelled || 0 }})
                </Link>
            </div>

            <!-- Orders List -->
            <div v-if="orders.data.length > 0" class="space-y-4">
                <div
                    v-for="order in orders.data"
                    :key="order.id"
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 space-y-4 hover:border-emerald-300 transition-colors"
                >
                    <!-- Order Top Row: Store, Order Number, Badge -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                {{ order.store.name.substring(0, 1) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-sm text-slate-900">{{ order.store.name }}</h3>
                                    <span class="text-[11px] font-mono font-semibold text-slate-400">#{{ order.order_number }}</span>
                                </div>
                                <span class="text-[11px] text-slate-400 block mt-0.5">
                                    {{ new Date(order.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}
                                </span>
                            </div>
                        </div>

                        <Badge :status="order.status" />
                    </div>

                    <!-- Items Summary -->
                    <div class="space-y-2 text-xs">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex items-center justify-between text-slate-700"
                        >
                            <span class="flex items-center gap-1.5">
                                <span class="font-bold text-emerald-800">{{ item.quantity }}x</span>
                                {{ item.product_name }}
                                <span v-if="item.notes" class="text-slate-400 text-[11px]">({{ item.notes }})</span>
                            </span>
                            <span class="font-semibold">{{ formatPrice(item.subtotal) }}</span>
                        </div>
                    </div>

                    <!-- Meta information (Fulfillment & Ready time) -->
                    <div class="p-3 bg-slate-50/80 rounded-2xl text-[11px] text-slate-600 flex flex-wrap items-center justify-between gap-2 border border-slate-100">
                        <div class="flex items-center gap-2">
                            <MapPin class="w-3.5 h-3.5 text-emerald-700 shrink-0" />
                            <span>{{ order.fulfillment_type === 'pickup' ? `Ambil di: ${order.pickup_location}` : `Kirim ke: ${order.delivery_address}` }}</span>
                        </div>

                        <div v-if="order.estimated_ready_at" class="flex items-center gap-1.5 text-emerald-800 font-semibold">
                            <Clock class="w-3.5 h-3.5 text-emerald-600" />
                            <span>Estimasi Siap: {{ formatEstimatedTime(order) }}</span>
                        </div>
                    </div>

                    <!-- Bottom Action Controls -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <div class="flex items-baseline gap-2">
                            <span class="text-xs text-slate-400">Total Pembayaran:</span>
                            <span class="text-base font-black text-emerald-900">{{ formatPrice(order.total_amount) }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Cancel Button (if pending) -->
                            <button
                                v-if="order.status === 'pending'"
                                type="button"
                                @click="cancelOrder(order)"
                                class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold transition-colors"
                            >
                                Batalkan Pesanan
                            </button>

                            <!-- Confirm Received (if ready or shipped) -->
                            <button
                                v-if="order.status === 'ready_for_pickup' || order.status === 'shipped'"
                                type="button"
                                @click="completeOrder(order)"
                                class="px-3.5 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-colors"
                            >
                                Sudah Diterima
                            </button>

                            <!-- Chat with store seller -->
                            <Link
                                :href="route('chat.start', order.store_id)"
                                class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-xl transition-colors border border-slate-200"
                                title="Chat Penjual"
                            >
                                <MessageSquare class="w-4 h-4" />
                            </Link>

                            <!-- View Order Detail -->
                            <Link
                                :href="route('orders.show', order.id)"
                                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors"
                            >
                                Detail Pesanan
                                <ArrowRight class="w-3.5 h-3.5" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
                    <ClipboardList class="w-8 h-8" />
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada pesanan ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Anda belum memiliki pesanan dengan filter status ini.
                </p>
                <Link
                    :href="route('marketplace.products')"
                    class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 text-white rounded-xl text-xs font-bold hover:bg-emerald-800 transition-colors"
                >
                    Mulai Belanja Pre-Order
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="orders.links && orders.links.length > 3" class="flex items-center justify-center gap-1.5 pt-6">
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
    </AppLayout>
</template>

