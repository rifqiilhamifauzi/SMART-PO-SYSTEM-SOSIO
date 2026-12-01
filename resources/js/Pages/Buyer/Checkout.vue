<script setup>
import { reactive } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    ShoppingBag,
    Store,
    MapPin,
    Clock,
    Truck,
    CheckCircle2,
    ArrowRight,
    AlertCircle,
    User,
    Phone
} from 'lucide-vue-next';

const props = defineProps({
    groupedItems: {
        type: Array,
        required: true,
    },
    totalItems: {
        type: Number,
        required: true,
    },
    totalAmount: {
        type: Number,
        required: true,
    },
    user: {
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

// Initialize form array for each store
const ordersData = props.groupedItems.map(group => ({
    store_id: group.store.id,
    fulfillment_type: 'pickup',
    pickup_location: group.store.campus_location?.name || group.store.booth_number || 'Kios Kantin Kampus',
    delivery_address: '',
    buyer_notes: '',
    pickup_time: '',
}));

const form = useForm({
    orders: ordersData,
});

const submitCheckout = () => {
    form.post(route('checkout.store'));
};
</script>

<template>
    <AppLayout title="Checkout Pre-Order Multi-Toko - Smart PO">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Langkah Terakhir</span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                    Konfirmasi Checkout Pre-Order
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Atur metode pengambilan atau pengiriman untuk masing-masing toko secara mandiri.
                </p>
            </div>

            <form @submit.prevent="submitCheckout" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Store Orders Setup Forms -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Customer Information Card -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 space-y-3">
                        <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400">Data Pemesan</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div class="flex items-center gap-2.5">
                                <User class="w-4 h-4 text-emerald-700 shrink-0" />
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Nama Lengkap</span>
                                    <span class="font-bold text-slate-900">{{ user.name }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <Phone class="w-4 h-4 text-emerald-700 shrink-0" />
                                <div>
                                    <span class="text-slate-400 block text-[10px]">No. Telepon / WhatsApp</span>
                                    <span class="font-bold text-slate-900">{{ user.phone || '0812-xxxx-xxxx' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <MapPin class="w-4 h-4 text-emerald-700 shrink-0" />
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Identitas Mahasiswa</span>
                                    <span class="font-bold text-slate-900">{{ user.major || 'Civitas UIN SGD' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Individual Store Orders -->
                    <div
                        v-for="(group, idx) in groupedItems"
                        :key="group.store.id"
                        class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden"
                    >
                        <!-- Store Title Header -->
                        <div class="p-4 bg-emerald-950 text-white flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center font-bold text-xs text-white">
                                    {{ idx + 1 }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm text-white">{{ group.store.name }}</h3>
                                    <span class="text-[11px] text-emerald-200 block">
                                        {{ group.store.type === 'canteen' ? 'Kios Kantin Resmi UIN' : 'Wirausaha Mahasiswa' }}
                                    </span>
                                </div>
                            </div>
                            <span class="font-extrabold text-sm text-emerald-300">
                                {{ formatPrice(group.subtotal) }}
                            </span>
                        </div>

                        <!-- Items Review List -->
                        <div class="p-4 border-b border-slate-100 bg-slate-50/50 space-y-2">
                            <div
                                v-for="item in group.items"
                                :key="item.id"
                                class="flex items-center justify-between text-xs py-1"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-emerald-800">{{ item.quantity }}x</span>
                                    <span class="text-slate-800 font-medium">{{ item.product.name }}</span>
                                    <span v-if="item.notes" class="text-[11px] text-slate-400 italic">({{ item.notes }})</span>
                                </div>
                                <span class="font-semibold text-slate-700">{{ formatPrice(item.subtotal) }}</span>
                            </div>
                        </div>

                        <!-- Fulfillment Options Form for this Store -->
                        <div class="p-5 space-y-4">
                            <!-- Radio: Pickup vs Delivery -->
                            <div>
                                <label class="block text-xs font-bold text-slate-900 mb-2">Metode Pemenuhan Pesanan</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label
                                        :class="[
                                            'flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all',
                                            form.orders[idx].fulfillment_type === 'pickup'
                                                ? 'border-emerald-600 bg-emerald-50/50 ring-1 ring-emerald-600'
                                                : 'border-slate-200 hover:bg-slate-50'
                                        ]"
                                    >
                                        <input
                                            type="radio"
                                            v-model="form.orders[idx].fulfillment_type"
                                            value="pickup"
                                            class="text-emerald-700 focus:ring-emerald-600"
                                        />
                                        <div>
                                            <span class="block text-xs font-bold text-slate-900">Ambil Sendiri (Pickup)</span>
                                            <span class="text-[11px] text-slate-500">Ambil langsung di kios tanpa antre</span>
                                        </div>
                                    </label>

                                    <label
                                        :class="[
                                            'flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all',
                                            form.orders[idx].fulfillment_type === 'delivery'
                                                ? 'border-emerald-600 bg-emerald-50/50 ring-1 ring-emerald-600'
                                                : 'border-slate-200 hover:bg-slate-50'
                                        ]"
                                    >
                                        <input
                                            type="radio"
                                            v-model="form.orders[idx].fulfillment_type"
                                            value="delivery"
                                            class="text-emerald-700 focus:ring-emerald-600"
                                        />
                                        <div>
                                            <span class="block text-xs font-bold text-slate-900">Pengantaran (Delivery Kampus)</span>
                                            <span class="text-[11px] text-slate-500">Diantar ke gedung kuliah / ormawa</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Conditional Fields -->
                            <!-- If Pickup: Show Pickup Location -->
                            <div v-if="form.orders[idx].fulfillment_type === 'pickup'" class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 space-y-1">
                                <span class="text-[11px] font-bold text-slate-700 block">Lokasi Pengambilan:</span>
                                <div class="flex items-center gap-2 text-xs text-emerald-900 font-semibold">
                                    <MapPin class="w-4 h-4 text-emerald-700 shrink-0" />
                                    <span>{{ group.store.campus_location?.name || group.store.booth_number || 'Stand Utama Kampus' }}</span>
                                </div>
                            </div>

                            <!-- If Delivery: Address Input -->
                            <div v-if="form.orders[idx].fulfillment_type === 'delivery'" class="space-y-1">
                                <label class="block text-xs font-bold text-slate-900">Alamat & Gedung Pengantaran *</label>
                                <input
                                    v-model="form.orders[idx].delivery_address"
                                    type="text"
                                    required
                                    placeholder="Contoh: Gedung Fakultas Tarbiyah Lt. 3 Ruang 302 / Gazebo Kopma"
                                    class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                />
                            </div>

                            <!-- Desired Pickup Time -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-900">Rencana Jam Ambil / Jam Antar</label>
                                    <input
                                        v-model="form.orders[idx].pickup_time"
                                        type="datetime-local"
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2 focus:outline-none focus:border-emerald-600"
                                    />
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-900">Catatan Khusus Penjual (Opsional)</label>
                                    <input
                                        v-model="form.orders[idx].buyer_notes"
                                        type="text"
                                        placeholder="Pesan tambahan untuk kios ini..."
                                        class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2 focus:outline-none focus:border-emerald-600"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Summary & Submit Action -->
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5 sticky top-24">
                        <h3 class="font-black text-sm text-slate-900 pb-3 border-b border-slate-100">
                            Konfirmasi Pesanan
                        </h3>

                        <div class="space-y-3 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span>Jumlah Pesanan Toko</span>
                                <span class="font-bold text-slate-900">{{ groupedItems.length }} Pesanan Terpisah</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Total Item</span>
                                <span class="font-bold text-slate-900">{{ totalItems }} Porsi / Item</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Metode Pembayaran</span>
                                <span class="font-semibold text-emerald-800">Bayar di Tempat / Transfer Toko</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-baseline justify-between">
                            <span class="text-xs font-bold text-slate-900">Total Tagihan:</span>
                            <span class="text-2xl font-black text-emerald-800 tracking-tight">
                                {{ formatPrice(totalAmount) }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-emerald-50 rounded-2xl text-[11px] text-emerald-950 space-y-1 leading-relaxed">
                            <span class="font-bold block">Status Pesanan Langsung Terkirim:</span>
                            <p class="text-slate-600">
                                Setelah Anda menekan tombol di bawah, setiap penjual akan menerima notifikasi otomatis dan Anda dapat langsung memantau status atau menghubungi penjual lewat chat.
                            </p>
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-xl shadow-emerald-900/10 transition-all hover:scale-[1.02] disabled:opacity-50"
                        >
                            <span>{{ form.processing ? 'Memproses Pesanan...' : 'Kirim Pesanan Pre-Order' }}</span>
                            <ArrowRight class="w-4 h-4" />
                        </button>

                        <Link
                            :href="route('cart.index')"
                            class="block text-center text-xs font-semibold text-slate-500 hover:text-emerald-800 transition-colors"
                        >
                            &larr; Kembali ke Keranjang
                        </Link>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

