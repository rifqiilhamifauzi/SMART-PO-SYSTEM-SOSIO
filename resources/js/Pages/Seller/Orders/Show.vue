<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import Badge from '@/Components/Badge.vue';
import {
    ClipboardList,
    User,
    Phone,
    MapPin,
    Clock,
    ArrowLeft,
    CheckCircle2,
    MessageSquare,
    AlertCircle,
    Send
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

const form = useForm({
    status: props.order.status,
    notes: '',
    rejection_reason: '',
    estimated_ready_at: props.order.estimated_ready_input || (props.order.estimated_ready_at ? props.order.estimated_ready_at.substring(0, 16) : ''),
});

const submitStatus = (newStatus) => {
    form.status = newStatus;
    if (newStatus === 'rejected') {
        const reason = prompt('Masukkan alasan penolakan pesanan (stok akan dikembalikan):');
        if (!reason) return;
        form.rejection_reason = reason;
    }

    form.post(route('seller.orders.updateStatus', props.order.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <SellerLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <Link
                        :href="route('seller.orders.index')"
                        class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 mb-1.5"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Kembali ke Pesanan Masuk
                    </Link>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                            Kelola Pesanan #{{ order.order_number }}
                        </h1>
                        <Badge :status="order.status" />
                    </div>
                </div>

                <!-- Chat Action -->
                <div class="flex items-center gap-2">
                    <Link
                        :href="route('chat.index')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl border border-emerald-200 transition-colors"
                    >
                        <MessageSquare class="w-4 h-4 text-emerald-700" />
                        Chat Pembeli
                    </Link>
                </div>
            </div>

            <!-- Quick Action Status Transition Bar -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Aksi Perubahan Status Pesanan
                </h3>

                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Confirm -->
                    <button
                        v-if="order.status === 'pending'"
                        type="button"
                        @click="submitStatus('confirmed')"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                    >
                        Konfirmasi Pesanan
                    </button>

                    <!-- Process -->
                    <button
                        v-if="order.status === 'confirmed'"
                        type="button"
                        @click="submitStatus('processing')"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                    >
                        Mulai Proses / Masak
                    </button>

                    <!-- Ready for Pickup -->
                    <button
                        v-if="order.status === 'processing'"
                        type="button"
                        @click="submitStatus('ready_for_pickup')"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                    >
                        Tandai Siap Diambil
                    </button>

                    <!-- Shipped -->
                    <button
                        v-if="order.status === 'processing' && order.fulfillment_type === 'delivery'"
                        type="button"
                        @click="submitStatus('shipped')"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                    >
                        Dalam Pengiriman
                    </button>

                    <!-- Complete -->
                    <button
                        v-if="order.status === 'ready_for_pickup' || order.status === 'shipped'"
                        type="button"
                        @click="submitStatus('completed')"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-green-700 hover:bg-green-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                    >
                        Selesaikan Pesanan
                    </button>

                    <!-- Reject -->
                    <button
                        v-if="order.status === 'pending'"
                        type="button"
                        @click="submitStatus('rejected')"
                        :disabled="form.processing"
                        class="px-4 py-2 border border-rose-200 text-rose-700 hover:bg-rose-50 font-bold text-xs rounded-xl transition-colors"
                    >
                        Tolak Pesanan
                    </button>
                </div>

                <!-- Update Note & Estimated Ready Time Form -->
                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Estimasi Jam Siap Diambil</label>
                        <input
                            v-model="form.estimated_ready_at"
                            type="datetime-local"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Catatan Penjual untuk Pelanggan</label>
                        <input
                            v-model="form.notes"
                            type="text"
                            placeholder="Contoh: Pesanan Anda sedang disiapkan..."
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                        />
                    </div>
                </div>
            </div>

            <!-- Customer & Fulfillment Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Pemesan</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center gap-2.5">
                            <User class="w-4 h-4 text-emerald-700 shrink-0" />
                            <span class="font-bold text-slate-900 text-sm">{{ order.user?.name }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <Phone class="w-4 h-4 text-emerald-700 shrink-0" />
                            <span class="text-slate-700">{{ order.user?.phone || 'Tidak tercantum' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-slate-400">Jurusan/Fakultas:</span>
                            <span class="font-medium text-slate-800">{{ order.user?.major || '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Fulfillment Info -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Metode Penyerahan</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900 capitalize">{{ order.fulfillment_type === 'pickup' ? 'Ambil Sendiri di Kios' : 'Pengantaran (Delivery)' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-600">
                            <MapPin class="w-4 h-4 text-emerald-700 shrink-0" />
                            <span>{{ order.fulfillment_type === 'pickup' ? order.pickup_location : order.delivery_address }}</span>
                        </div>
                        <div v-if="order.buyer_notes" class="p-2.5 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-[11px]">
                            <span class="font-bold block">Catatan Pembeli:</span>
                            {{ order.buyer_notes }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ordered Items List -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-900">Menu yang Harus Disiapkan</h3>
                    <span class="text-xs font-bold text-emerald-800">{{ order.items.length }} Macam Menu</span>
                </div>

                <div class="p-6 divide-y divide-slate-100 space-y-4">
                    <div
                        v-for="item in order.items"
                        :key="item.id"
                        class="pt-3 first:pt-0 flex items-center justify-between text-xs"
                    >
                        <div>
                            <span class="font-extrabold text-sm text-slate-900">{{ item.quantity }}x {{ item.product_name }}</span>
                            <p v-if="item.notes" class="text-xs text-slate-500 italic mt-0.5">Request: {{ item.notes }}</p>
                        </div>
                        <span class="font-black text-slate-900 text-sm">{{ formatPrice(item.subtotal) }}</span>
                    </div>

                    <div class="pt-4 flex items-baseline justify-between text-base">
                        <span class="font-bold text-slate-900">Total Pembayaran:</span>
                        <span class="text-2xl font-black text-emerald-800">{{ formatPrice(order.total_amount) }}</span>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Riwayat Status Pesanan</h3>
                <div class="space-y-3">
                    <div
                        v-for="hist in order.status_histories"
                        :key="hist.id"
                        class="flex items-start gap-3 text-xs"
                    >
                        <CheckCircle2 class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                        <div class="flex-1">
                            <span class="font-bold text-slate-900 capitalize">{{ hist.status.replace(/_/g, ' ') }}</span>
                            <span class="text-slate-400 text-[10px] ml-2">
                                {{ new Date(hist.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
                            </span>
                            <p class="text-slate-600 text-[11px] mt-0.5">{{ hist.notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SellerLayout>
</template>

