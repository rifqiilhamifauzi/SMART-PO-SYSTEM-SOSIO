<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import { Search, Filter, UtensilsCrossed, Sparkles, Store, ArrowUpDown } from 'lucide-vue-next';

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
const selectedType = ref(props.filters.type || '');
const selectedCategory = ref(props.filters.category_id || '');
const selectedSort = ref(props.filters.sort || 'popular');

const applyFilters = () => {
    router.get(
        route('marketplace.products'),
        {
            search: search.value || undefined,
            type: selectedType.value || undefined,
            category_id: selectedCategory.value || undefined,
            sort: selectedSort.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const setType = (type) => {
    selectedType.value = type;
    applyFilters();
};

const resetFilters = () => {
    search.value = '';
    selectedType.value = '';
    selectedCategory.value = '';
    selectedSort.value = 'popular';
    applyFilters();
};
</script>

<template>
    <AppLayout title="Katalog Menu & Produk Pre-Order Kampus UIN SGD">
        <!-- Top Title Bar -->
        <div class="bg-gradient-to-r from-emerald-900 to-slate-900 text-white py-10 px-4 sm:px-6 lg:px-8 border-b border-emerald-800">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">Katalog Menu & Produk Pre-Order</h1>
                    <p class="text-xs sm:text-sm text-emerald-100/80 mt-1">
                        Cari makanan, minuman, cemilan, dan produk kreasi mahasiswa se-lingkungan UIN Sunan Gunung Djati Bandung.
                    </p>
                </div>

                <!-- Type Selector Pills -->
                <div class="flex items-center gap-1.5 bg-white/10 p-1.5 rounded-2xl backdrop-blur-md border border-white/20 self-start md:self-auto">
                    <button
                        @click="setType('')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all',
                            !selectedType ? 'bg-white text-emerald-950 shadow-sm' : 'text-emerald-100 hover:text-white'
                        ]"
                    >
                        Semua Menu
                    </button>
                    <button
                        @click="setType('canteen')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1',
                            selectedType === 'canteen' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100 hover:text-white'
                        ]"
                    >
                        <Store class="w-3.5 h-3.5" />
                        Kantin UIN
                    </button>
                    <button
                        @click="setType('student')"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1',
                            selectedType === 'student' ? 'bg-amber-500 text-white shadow-sm' : 'text-emerald-100 hover:text-white'
                        ]"
                    >
                        <Sparkles class="w-3.5 h-3.5" />
                        Mahasiswa
                    </button>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Filter & Search Controls -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                <!-- Search Field -->
                <div class="relative lg:col-span-5">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nasi geprek, es kopi, cookies..."
                        class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    />
                </div>

                <!-- Category Dropdown -->
                <div class="lg:col-span-3">
                    <select
                        v-model="selectedCategory"
                        @change="applyFilters"
                        class="w-full text-xs rounded-xl border border-slate-200 py-2 px-3 focus:outline-none focus:border-emerald-600"
                    >
                        <option value="">Semua Kategori Produk</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>
                </div>

                <!-- Sort Dropdown -->
                <div class="lg:col-span-3">
                    <select
                        v-model="selectedSort"
                        @change="applyFilters"
                        class="w-full text-xs rounded-xl border border-slate-200 py-2 px-3 focus:outline-none focus:border-emerald-600"
                    >
                        <option value="popular">Paling Diminati (Terlaris)</option>
                        <option value="price_asc">Harga: Termurah ke Tertinggi</option>
                        <option value="price_desc">Harga: Tertinggi ke Termurah</option>
                        <option value="rating">Rating Tertinggi</option>
                    </select>
                </div>

                <!-- Filter Actions -->
                <div class="lg:col-span-1 flex items-center justify-end gap-2">
                    <button
                        @click="applyFilters"
                        class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition-colors"
                    >
                        Cari
                    </button>
                </div>
            </div>

            <!-- Products Grid -->
            <div v-if="products.data.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                <ProductCard
                    v-for="product in products.data"
                    :key="product.id"
                    :product="product"
                />
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
                    <UtensilsCrossed class="w-8 h-8" />
                </div>
                <h3 class="text-base font-bold text-slate-800">Menu tidak ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Coba sesuaikan kata kunci pencarian atau ganti kategori.
                </p>
                <button
                    @click="resetFilters"
                    class="mt-4 px-4 py-2 bg-emerald-700 text-white rounded-xl text-xs font-semibold hover:bg-emerald-800 transition-colors"
                >
                    Reset Filter
                </button>
            </div>

            <!-- Pagination -->
            <div v-if="products.links && products.links.length > 3" class="flex items-center justify-center gap-1.5 pt-8">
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
    </AppLayout>
</template>

