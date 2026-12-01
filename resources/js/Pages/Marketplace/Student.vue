<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StoreCard from '@/Components/StoreCard.vue';
import { Sparkles, Search, PlusCircle, Award, CheckCircle } from 'lucide-vue-next';

const props = defineProps({
    stores: {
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
        route('marketplace.student'),
        {
            search: search.value || undefined,
            category_id: selectedCategory.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const resetFilters = () => {
    search.value = '';
    selectedCategory.value = '';
    applyFilters();
};
</script>

<template>
    <AppLayout title="Student Marketplace - Wirausaha Mahasiswa UIN Sunan Gunung Djati">
        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-amber-700 via-amber-600 to-emerald-800 text-white py-12 px-4 sm:px-6 lg:px-8 border-b border-amber-600">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-white text-xs font-semibold mb-2 backdrop-blur-md">
                        <Sparkles class="w-3.5 h-3.5 text-amber-200" />
                        Inkubator Bisnis & Kreatif Mahasiswa
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-white">Student Marketplace</h1>
                    <p class="text-xs sm:text-sm text-amber-100/90 mt-1 max-w-xl">
                        Katalog usaha mandiri rekan-rekan mahasiswa UIN SGD: Kuliner artisan, dessert box, bakery rumahan, kriya kreatif, hingga merchandise kampus terverifikasi.
                    </p>
                </div>

                <!-- Open Store CTA -->
                <div class="shrink-0">
                    <Link
                        :href="route('store.register')"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-white text-amber-900 hover:bg-amber-50 font-bold text-xs sm:text-sm rounded-2xl shadow-xl transition-transform hover:scale-105"
                    >
                        <PlusCircle class="w-4 h-4 text-amber-700" />
                        Buka Toko Mahasiswa
                    </Link>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Search & Filters -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
                <div class="relative w-full md:w-96">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari toko mahasiswa, dessert box, rice bowl..."
                        class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600"
                    />
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto">
                    <select
                        v-model="selectedCategory"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-2 px-3 focus:outline-none focus:border-amber-600 w-full md:w-auto"
                    >
                        <option value="">Semua Kategori Usaha</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>

                    <button
                        @click="applyFilters"
                        class="px-4 py-2 bg-amber-700 hover:bg-amber-800 text-white font-semibold text-xs rounded-xl transition-colors shrink-0"
                    >
                        Filter
                    </button>

                    <button
                        v-if="search || selectedCategory"
                        @click="resetFilters"
                        class="text-xs text-rose-600 hover:underline shrink-0"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Stores Grid -->
            <div v-if="stores.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <StoreCard
                    v-for="store in stores.data"
                    :key="store.id"
                    :store="store"
                />
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center mx-auto mb-4">
                    <Sparkles class="w-8 h-8" />
                </div>
                <h3 class="text-base font-bold text-slate-800">Belum ada toko mahasiswa yang sesuai</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Punya ide produk kreatif atau bisnis kuliner? Jadilah pelopor wirausaha mahasiswa berikutnya!
                </p>
                <div class="mt-4 flex items-center justify-center gap-3">
                    <button
                        @click="resetFilters"
                        class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-200 transition-colors"
                    >
                        Lihat Semua Toko
                    </button>
                    <Link
                        :href="route('store.register')"
                        class="px-4 py-2 bg-amber-700 text-white rounded-xl text-xs font-semibold hover:bg-amber-800 transition-colors"
                    >
                        Daftar Toko Sekarang
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

