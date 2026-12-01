<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Package,
    Search,
    Trash2,
    Power,
    Store,
    UtensilsCrossed
} from 'lucide-vue-next';

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
    stores: {
        type: Array,
        default: () => [],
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
const storeId = ref(props.filters.store_id || '');
const categoryId = ref(props.filters.category_id || '');

const applyFilters = () => {
    router.get(
        route('admin.products.index'),
        {
            search: search.value || undefined,
            store_id: storeId.value || undefined,
            category_id: categoryId.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const toggleAvailability = (product) => {
    router.post(route('admin.products.toggle', product.id), {}, {
        preserveScroll: true,
    });
};

const deleteProduct = (product) => {
    if (confirm(`Hapus produk "${product.name}" secara permanen?`)) {
        router.delete(route('admin.products.destroy', product.id), {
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
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <Package class="w-6 h-6 text-purple-700" />
                    Pengawasan Produk & Menu Platform
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Moderasi dan pemantauan kepatuhan seluruh katalog menu pre-order yang dipublikasikan di kampus
                </p>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nama menu..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600"
                    />
                </div>

                <select
                    v-model="storeId"
                    @change="applyFilters"
                    class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                >
                    <option value="">Semua Toko</option>
                    <option v-for="s in stores" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>

                <select
                    v-model="categoryId"
                    @change="applyFilters"
                    class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                >
                    <option value="">Semua Kategori</option>
                    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="products.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">Produk</th>
                                <th class="py-3 px-6">Toko Pemilik</th>
                                <th class="py-3 px-6">Harga PO</th>
                                <th class="py-3 px-6">Terjual</th>
                                <th class="py-3 px-6">Status Tayang</th>
                                <th class="py-3 px-6 text-right">Moderasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="p in products.data" :key="p.id" class="hover:bg-slate-50/80">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    {{ p.name }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ p.category?.name }}</span>
                                </td>

                                <td class="py-4 px-6 font-bold text-emerald-800">
                                    {{ p.store?.name }}
                                </td>

                                <td class="py-4 px-6 font-extrabold text-slate-900">
                                    {{ formatPrice(p.price) }}
                                </td>

                                <td class="py-4 px-6 font-semibold">
                                    {{ p.total_sold }} Porsi
                                </td>

                                <td class="py-4 px-6">
                                    <button
                                        type="button"
                                        @click="toggleAvailability(p)"
                                        :class="[
                                            'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition-colors',
                                            p.is_available
                                                ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                                : 'bg-slate-200 text-slate-700 hover:bg-slate-300'
                                        ]"
                                    >
                                        <Power class="w-3 h-3" />
                                        {{ p.is_available ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <button
                                        type="button"
                                        @click="deleteProduct(p)"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-flex"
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
                    Tidak ada produk ditemukan.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

