<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    ShoppingBag,
    Store,
    Trash2,
    Plus,
    Minus,
    ArrowRight,
    UtensilsCrossed,
    Clock,
    AlertCircle,
    ArrowLeft
} from 'lucide-vue-next';

const props = defineProps({
    groupedItems: {
        type: Array,
        default: () => [],
    },
    totalItems: {
        type: Number,
        default: 0,
    },
    totalAmount: {
        type: Number,
        default: 0,
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};

const updateQty = (item, newQty) => {
    if (newQty < 1) return;
    router.put(route('cart.update', item.id), {
        quantity: newQty,
        notes: item.notes,
    }, { preserveScroll: true });
};

const removeItem = (item) => {
    router.delete(route('cart.remove', item.id), {
        preserveScroll: true,
    });
};

const clearCart = () => {
    if (confirm('Apakah Anda yakin ingin mengosongkan seluruh keranjang belanja?')) {
        router.delete(route('cart.clear'), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AppLayout title="Keranjang Belanja Pre-Order - Smart PO">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header Title -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <ShoppingBag class="w-6 h-6 text-emerald-700" />
                        Keranjang Belanja Pre-Order
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Pesanan dikelompokkan secara otomatis berdasarkan toko kios/mahasiswa untuk kemudahan penyiapan
                    </p>
                </div>

                <button
                    v-if="totalItems > 0"
                    @click="clearCart"
                    class="text-xs text-rose-600 hover:text-rose-700 hover:underline flex items-center gap-1 font-semibold"
                >
                    <Trash2 class="w-3.5 h-3.5" />
                    Kosongkan Keranjang
                </button>
            </div>

            <!-- Cart Content -->
            <div v-if="groupedItems.length > 0" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: List of Stores & Items -->
                <div class="lg:col-span-8 space-y-6">
                    <div
                        v-for="group in groupedItems"
                        :key="group.store.id"
                        class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden"
                    >
                        <!-- Store Header -->
                        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-700 text-white font-bold text-xs flex items-center justify-center">
                                    {{ group.store.name.substring(0, 1) }}
                                </div>
                                <div>
                                    <Link :href="route('marketplace.store', group.store.slug)" class="font-bold text-xs sm:text-sm text-slate-900 hover:text-emerald-800 transition-colors">
                                        {{ group.store.name }}
                                    </Link>
                                    <span class="text-[10px] text-slate-400 block">
                                        {{ group.store.campus_location?.name || group.store.booth_number || 'Stand Kampus' }}
                                    </span>
                                </div>
                            </div>

                            <span
                                v-if="group.store.po_status === 'open'"
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800"
                            >
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                PO Dibuka
                            </span>
                        </div>

                        <!-- Items in this Store -->
                        <div class="divide-y divide-slate-100 p-4 space-y-4">
                            <div
                                v-for="item in group.items"
                                :key="item.id"
                                class="pt-4 first:pt-0 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
                            >
                                <!-- Thumbnail & Info -->
                                <div class="flex items-center gap-3.5">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-100">
                                        <img
                                            v-if="item.product.image"
                                            :src="item.product.image.startsWith('http') ? item.product.image : `/storage/${item.product.image}`"
                                            :alt="item.product.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <div v-else class="w-full h-full flex items-center justify-center text-slate-300">
                                            <UtensilsCrossed class="w-6 h-6" />
                                        </div>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-xs sm:text-sm text-slate-900">{{ item.product.name }}</h4>
                                        <span class="text-xs font-semibold text-emerald-800 block mt-0.5">
                                            {{ formatPrice(item.product.price) }}
                                        </span>
                                        <p v-if="item.notes" class="text-[11px] text-slate-500 italic mt-0.5">
                                            Catatan: "{{ item.notes }}"
                                        </p>
                                    </div>
                                </div>

                                <!-- Quantity Controls & Actions -->
                                <div class="flex items-center justify-between sm:justify-end gap-5 w-full sm:w-auto">
                                    <div class="flex items-center border border-slate-200 rounded-xl bg-slate-50 p-0.5">
                                        <button
                                            type="button"
                                            @click="updateQty(item, item.quantity - 1)"
                                            :disabled="item.quantity <= 1"
                                            class="w-7 h-7 rounded-lg bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100 disabled:opacity-40"
                                        >
                                            <Minus class="w-3.5 h-3.5" />
                                        </button>
                                        <span class="px-3 text-xs font-bold text-slate-900">{{ item.quantity }}</span>
                                        <button
                                            type="button"
                                            @click="updateQty(item, item.quantity + 1)"
                                            :disabled="!item.product.is_unlimited_stock && item.quantity >= item.product.stock"
                                            class="w-7 h-7 rounded-lg bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100 disabled:opacity-40"
                                        >
                                            <Plus class="w-3.5 h-3.5" />
                                        </button>
                                    </div>

                                    <div class="text-right min-w-[90px]">
                                        <span class="text-xs font-black text-slate-900 block">
                                            {{ formatPrice(item.subtotal) }}
                                        </span>
                                    </div>

                                    <button
                                        type="button"
                                        @click="removeItem(item)"
                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                        title="Hapus menu ini"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Store Subtotal Bar -->
                        <div class="p-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Subtotal untuk {{ group.store.name }}:</span>
                            <span class="font-extrabold text-emerald-900 text-sm">{{ formatPrice(group.subtotal) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary & Checkout CTA -->
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5 sticky top-24">
                        <h3 class="font-black text-sm text-slate-900 pb-3 border-b border-slate-100">
                            Ringkasan Pembayaran
                        </h3>

                        <div class="space-y-2.5 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span>Total Item</span>
                                <span class="font-bold text-slate-900">{{ totalItems }} porsi/item</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Jumlah Toko</span>
                                <span class="font-bold text-slate-900">{{ groupedItems.length }} Toko Berbeda</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Biaya Layanan Kampus</span>
                                <span class="font-bold text-emerald-700">GRATIS</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-baseline justify-between">
                            <span class="text-xs font-bold text-slate-900">Total Belanja:</span>
                            <span class="text-2xl font-black text-emerald-800 tracking-tight">
                                {{ formatPrice(totalAmount) }}
                            </span>
                        </div>

                        <div class="p-3 bg-emerald-50/70 border border-emerald-100 rounded-2xl text-[11px] text-emerald-900 space-y-1">
                            <span class="font-bold block">Info Sistem Pre-Order Multi-Toko:</span>
                            <p class="text-slate-600 leading-relaxed">
                                Karena keranjang Anda berisi produk dari beberapa toko, pada tahap checkout sistem akan otomatis memecah pesanan terpisah untuk masing-masing penjual.
                            </p>
                        </div>

                        <Link
                            :href="route('checkout.index')"
                            class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-xl shadow-emerald-900/10 transition-all hover:scale-[1.02]"
                        >
                            <span>Lanjut ke Checkout Pre-Order</span>
                            <ArrowRight class="w-4 h-4" />
                        </Link>

                        <Link
                            :href="route('marketplace.products')"
                            class="block text-center text-xs font-semibold text-slate-500 hover:text-emerald-800 transition-colors"
                        >
                            &larr; Tambah Menu Lainnya
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Empty Cart State -->
            <div v-else class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
                    <ShoppingBag class="w-8 h-8" />
                </div>
                <h3 class="text-lg font-bold text-slate-800">Keranjang Pre-Order Anda Masih Kosong</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Pilih menu makanan kantin atau produk wirausaha mahasiswa favorit Anda dan jadwalkan pengambilannya.
                </p>

                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        :href="route('marketplace.canteen')"
                        class="px-5 py-2.5 bg-emerald-700 text-white rounded-xl text-xs font-bold hover:bg-emerald-800 shadow-sm transition-colors"
                    >
                        Pesan di Kantin UIN
                    </Link>
                    <Link
                        :href="route('marketplace.student')"
                        class="px-5 py-2.5 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-700 shadow-sm transition-colors"
                    >
                        Beli di Student Marketplace
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

