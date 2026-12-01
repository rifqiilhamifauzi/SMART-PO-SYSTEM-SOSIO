<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    CheckCircle2,
    Store,
    ArrowRight,
    MessageSquare,
    ClipboardList,
    Clock,
    MapPin
} from 'lucide-vue-next';

const props = defineProps({
    orders: {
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
    <AppLayout title="Pesanan Berhasil Dibuat - Smart Pre-Order">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 space-y-8 text-center sm:text-left">
            <!-- Celebration Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto shadow-inner">
                    <CheckCircle2 class="w-9 h-9" />
                </div>

                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Berhasil Diteruskan</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Pesanan Pre-Order Berhasil Dibuat!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                        Pesanan Anda telah masuk ke dashboard masing-masing penjual untuk dikonfirmasi dan disiapkan sesuai jadwal.
                    </p>
                </div>

                <!-- Action Links Row -->
                <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        :href="route('orders.index')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-900/10 transition-colors"
                    >
                        <ClipboardList class="w-4 h-4" />
                        Pantau Status Pesanan Saya
                    </Link>

                    <Link
                        :href="route('chat.index')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors"
                    >
                        <MessageSquare class="w-4 h-4 text-emerald-700" />
                        Buka Percakapan Chat
                    </Link>
                </div>
            </div>

            <!-- List of Created Orders -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Rincian Nomor Pesanan</h3>

                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 space-y-4"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <Store class="w-4 h-4 text-emerald-700 shrink-0" />
                            <div>
                                <h4 class="font-bold text-xs text-slate-900">{{ order.store.name }}</h4>
                                <span class="text-[10px] text-slate-400 font-mono">No. {{ order.order_number }}</span>
                            </div>
                        </div>

                        <span class="text-xs font-extrabold text-emerald-800">
                            {{ formatPrice(order.total_amount) }}
                        </span>
                    </div>

                    <!-- Items Preview -->
                    <div class="space-y-1.5 text-xs">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex items-center justify-between text-slate-700"
                        >
                            <span>{{ item.quantity }}x {{ item.product_name }}</span>
                            <span class="font-semibold">{{ formatPrice(item.subtotal) }}</span>
                        </div>
                    </div>

                    <!-- Fulfillment Method -->
                    <div class="p-3 bg-slate-50 rounded-2xl text-[11px] text-slate-600 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <MapPin class="w-3.5 h-3.5 text-emerald-700" />
                            {{ order.fulfillment_type === 'pickup' ? `Ambil di: ${order.pickup_location}` : `Kirim ke: ${order.delivery_address}` }}
                        </span>

                        <Link
                            :href="route('orders.show', order.id)"
                            class="text-emerald-700 hover:text-emerald-900 font-bold hover:underline"
                        >
                            Detail Pesanan &rarr;
                        </Link>
                    </div>
                </div>
            </div>

            <div class="text-center pt-4">
                <Link :href="route('home')" class="text-xs font-semibold text-slate-500 hover:text-emerald-800">
                    &larr; Kembali ke Beranda Utama
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

