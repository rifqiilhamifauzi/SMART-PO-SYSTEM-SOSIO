<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    ClipboardList,
    Store,
    Calendar,
    ArrowLeft,
    MessageSquare,
    Clock,
    MapPin,
    AlertCircle,
    CheckCircle2,
    XCircle,
    Send,
    Star,
    Truck
} from 'lucide-vue-next';

const props = defineProps({
    order: {
        type: Object,
        required: true,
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

// Review form for completed orders
const reviewForm = useForm({
    rating: 5,
    comment: '',
});

const submitReview = () => {
    reviewForm.post(route('orders.review', props.order.id), {
        preserveScroll: true,
    });
};

const cancelOrder = () => {
    const reason = prompt('Masukkan alasan pembatalan pesanan:');
    if (reason !== null) {
        router.post(route('orders.cancel', props.order.id), { reason });
    }
};

const completeOrder = () => {
    if (confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')) {
        router.post(route('orders.complete', props.order.id));
    }
};
</script>

<template>
    <AppLayout :title="`Pesanan #${order.order_number} - Smart PO`">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Back & Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <Link
                        :href="route('orders.index')"
                        class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 mb-2"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Kembali ke Riwayat Pesanan
                    </Link>
                    <div class="flex items-center gap-3">
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                            Pesanan #{{ order.order_number }}
                        </h1>
                        <Badge :status="order.status" />
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Link
                        :href="route('chat.start', order.store_id)"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 rounded-xl text-xs font-bold border border-emerald-200 transition-colors"
                    >
                        <MessageSquare class="w-4 h-4 text-emerald-700" />
                        Chat Penjual
                    </Link>

                    <button
                        v-if="order.status === 'pending'"
                        type="button"
                        @click="cancelOrder"
                        class="px-4 py-2 border border-rose-200 text-rose-700 hover:bg-rose-50 rounded-xl text-xs font-bold transition-colors"
                    >
                        Batalkan Pesanan
                    </button>

                    <button
                        v-if="order.status === 'ready_for_pickup' || order.status === 'shipped'"
                        type="button"
                        @click="completeOrder"
                        class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-sm transition-colors"
                    >
                        Konfirmasi Diterima
                    </button>
                </div>
            </div>

            <!-- Status Timeline Progress Stepper -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Progres Status Pre-Order
                </h3>

                <div class="space-y-4">
                    <div
                        v-for="(hist, idx) in order.status_histories"
                        :key="hist.id"
                        class="flex items-start gap-3.5 relative"
                    >
                        <!-- Timeline Dot and Line -->
                        <div class="flex flex-col items-center">
                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 border-2 border-emerald-600">
                                <CheckCircle2 class="w-4 h-4 text-emerald-700" />
                            </div>
                            <div v-if="idx < order.status_histories.length - 1" class="w-0.5 h-10 bg-emerald-200 my-1"></div>
                        </div>

                        <!-- Content -->
                        <div class="pt-0.5 flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-bold text-slate-900 capitalize">{{ hist.status.replace(/_/g, ' ') }}</h4>
                                <span class="text-[10px] text-slate-400">
                                    {{ new Date(hist.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-0.5">{{ hist.notes || 'Status diperbarui' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Store & Fulfillment Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Store Info -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Toko</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-bold flex items-center justify-center text-sm">
                            {{ order.store.name.substring(0, 1) }}
                        </div>
                        <div>
                            <Link :href="route('marketplace.store', order.store.slug)" class="font-bold text-xs sm:text-sm text-slate-900 hover:text-emerald-800">
                                {{ order.store.name }}
                            </Link>
                            <span class="text-[11px] text-slate-400 block">
                                {{ order.store.campus_location?.name || order.store.booth_number || 'Stand Kampus' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Fulfillment Info -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Metode Pengambilan</h3>
                    <div class="text-xs space-y-1.5">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-900 capitalize">{{ order.fulfillment_type }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-600">
                                {{ order.fulfillment_type === 'pickup' ? order.pickup_location : order.delivery_address }}
                            </span>
                        </div>
                        <div v-if="order.estimated_ready_at" class="flex items-center gap-1.5 text-emerald-800 font-semibold pt-1">
                            <Clock class="w-3.5 h-3.5" />
                            <span>Estimasi Siap: {{ formatEstimatedTime(order) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-900">Rincian Menu yang Dipesan</h3>
                </div>

                <div class="p-5 divide-y divide-slate-100 space-y-3">
                    <div
                        v-for="item in order.items"
                        :key="item.id"
                        class="pt-3 first:pt-0 flex items-center justify-between text-xs"
                    >
                        <div>
                            <span class="font-bold text-slate-900">{{ item.quantity }}x {{ item.product_name }}</span>
                            <p v-if="item.notes" class="text-[11px] text-slate-400 italic mt-0.5">Catatan: {{ item.notes }}</p>
                        </div>
                        <span class="font-black text-slate-900">{{ formatPrice(item.subtotal) }}</span>
                    </div>

                    <div class="pt-4 flex items-baseline justify-between text-sm">
                        <span class="font-bold text-slate-900">Total Pembayaran:</span>
                        <span class="text-xl font-black text-emerald-800">{{ formatPrice(order.total_amount) }}</span>
                    </div>
                </div>
            </div>

            <!-- Review Section (if completed) -->
            <div v-if="order.status === 'completed'" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <Star class="w-4 h-4 text-amber-500" />
                    Penilaian & Ulasan Pesanan
                </h3>

                <!-- If already reviewed -->
                <div v-if="order.review" class="p-4 bg-slate-50 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800">Ulasan Anda</span>
                        <StarRating :rating="order.review.rating" />
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ order.review.comment }}</p>

                    <!-- Seller Reply -->
                    <div v-if="order.review.seller_reply" class="mt-2 p-3 bg-emerald-50 rounded-xl text-xs space-y-1">
                        <span class="font-bold text-emerald-900 text-[11px]">Tanggapan Penjual:</span>
                        <p class="text-slate-600">{{ order.review.seller_reply }}</p>
                    </div>
                </div>

                <!-- If not reviewed yet: Review Form -->
                <form v-else @submit.prevent="submitReview" class="space-y-4">
                    <p class="text-xs text-slate-500">
                        Bagikan pengalaman Anda mengenai kualitas makanan dan ketepatan waktu penyiapan pre-order untuk membantu pembeli lain.
                    </p>

                    <div>
                        <label class="block text-xs font-bold text-slate-900 mb-1.5">Rating Bintang</label>
                        <StarRating v-model="reviewForm.rating" :interactive="true" size="lg" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-900 mb-1.5">Ulasan / Komentar</label>
                        <textarea
                            v-model="reviewForm.comment"
                            rows="3"
                            placeholder="Ayamnya renyah, porsi pas, siap tepat waktu..."
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        :disabled="reviewForm.processing"
                        class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-sm transition-colors"
                    >
                        {{ reviewForm.processing ? 'Mengirim...' : 'Kirim Ulasan' }}
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

