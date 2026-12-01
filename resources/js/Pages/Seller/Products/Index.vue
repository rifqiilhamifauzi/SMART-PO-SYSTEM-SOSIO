<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import {
    Package,
    PlusCircle,
    Search,
    Edit,
    Trash2,
    Eye,
    Power,
    CheckCircle2,
    UtensilsCrossed
} from 'lucide-vue-next';

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category_id || '');

const applyFilters = () => {
    router.get(
        route('seller.products.index'),
        {
            search: search.value || undefined,
            category_id: selectedCategory.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const toggleAvailability = (product) => {
    router.post(route('seller.products.toggle', product.id), {}, {
        preserveScroll: true,
    });
};

const deleteProduct = (product) => {
    if (confirm(`Apakah Anda yakin ingin menghapus produk "${product.name}"?`)) {
        router.delete(route('seller.products.destroy', product.id), {
            preserveScroll: true,
        });
    }
};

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
                        <Package class="w-6 h-6 text-emerald-700" />
                        Daftar Menu & Produk Pre-Order
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Kelola ketersediaan porsi, harga, dan waktu penyiapan produk toko Anda
                    </p>
                </div>

                <Link
                    :href="route('seller.products.create')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition-all hover:scale-105 shrink-0"
                >
                    <PlusCircle class="w-4 h-4" />
                    Tambah Menu PO Baru
                </Link>
            </div>

            <!-- Filter Strip -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="relative w-full sm:w-80">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nama menu..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-600"
                    />
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <select
                        v-model="selectedCategory"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-emerald-600 w-full sm:w-auto"
                    >
                        <option value="">Semua Kategori</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>

                    <button
                        @click="applyFilters"
                        class="px-4 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition-colors shrink-0"
                    >
                        Filter
                    </button>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="products.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">Produk</th>
                                <th class="py-3 px-6">Kategori</th>
                                <th class="py-3 px-6">Harga PO</th>
                                <th class="py-3 px-6">Stok / Kuota</th>
                                <th class="py-3 px-6">Lead Time</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-100">
                                            <img
                                                v-if="product.image"
                                                :src="product.image.startsWith('http') ? product.image : `/storage/${product.image}`"
                                                :alt="product.name"
                                                class="w-full h-full object-cover"
                                            />
                                            <div v-else class="w-full h-full flex items-center justify-center text-slate-300">
                                                <UtensilsCrossed class="w-5 h-5" />
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-xs">{{ product.name }}</h4>
                                            <span class="text-[10px] text-slate-400 block">{{ product.total_sold }} Terjual</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-6 text-slate-500">
                                    {{ product.category?.name || '-' }}
                                </td>

                                <td class="py-4 px-6 font-extrabold text-emerald-900">
                                    {{ formatPrice(product.price) }}
                                </td>

                                <td class="py-4 px-6">
                                    <span v-if="product.is_unlimited_stock" class="text-xs text-emerald-700 font-semibold">
                                        Tanpa Batas
                                    </span>
                                    <span v-else-if="product.stock > 0" class="text-xs font-bold text-slate-900">
                                        {{ product.stock }} Porsi
                                    </span>
                                    <span v-else class="text-xs font-bold text-rose-600">
                                        Habis
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-slate-500">
                                    {{ product.po_lead_time || 'Pre-Order' }}
                                </td>

                                <td class="py-4 px-6">
                                    <button
                                        type="button"
                                        @click="toggleAvailability(product)"
                                        :class="[
                                            'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition-colors',
                                            product.is_available
                                                ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                                : 'bg-slate-200 text-slate-700 hover:bg-slate-300'
                                        ]"
                                    >
                                        <Power class="w-3 h-3" />
                                        {{ product.is_available ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>

                                <td class="py-4 px-6 text-right space-x-1.5">
                                    <Link
                                        :href="route('seller.products.edit', product.id)"
                                        class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-slate-100 rounded-lg inline-flex"
                                        title="Edit Produk"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        @click="deleteProduct(product)"
                                        class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-flex"
                                        title="Hapus Produk"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-12 text-center text-xs text-slate-400">
                    Belum ada menu produk pre-order yang ditambahkan.
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="products.links && products.links.length > 3" class="flex items-center justify-center gap-1.5 pt-4">
                <template v-for="(link, i) in products.links" :key="i">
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

