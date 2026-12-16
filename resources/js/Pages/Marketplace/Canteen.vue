<script setup>
import { ref, watch } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StoreCard from '@/Components/StoreCard.vue';
import { Store, MapPin, Search, Filter, UtensilsCrossed } from 'lucide-vue-next';

const props = defineProps({
    stores: {
        type: Object,
        required: true,
    },
    locations: {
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
const selectedLocation = ref(props.filters.location_id || '');
const selectedCategory = ref(props.filters.category_id || '');

const applyFilters = () => {
    router.get(
        route('marketplace.canteen'),
        {
            search: search.value || undefined,
            location_id: selectedLocation.value || undefined,
            category_id: selectedCategory.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const setLocation = (locId) => {
    selectedLocation.value = locId;
    applyFilters();
};

const resetFilters = () => {
    search.value = '';
    selectedLocation.value = '';
    selectedCategory.value = '';
    applyFilters();
};
</script>

<template>
    <AppLayout title="UIN Canteen Marketplace - Kios & Pujasera Kampus UIN SGD">
        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-emerald-900 to-emerald-800 text-white py-12 px-4 sm:px-6 lg:px-8 border-b border-emerald-700">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-700/80 text-emerald-200 text-xs font-semibold mb-2">
                        <Store class="w-3.5 h-3.5" />
                        Pusat Jajanan & Kantin Kampus
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-white">UIN Canteen Marketplace</h1>
                    <p class="text-xs sm:text-sm text-emerald-100/90 mt-1 max-w-xl">
                        Daftar kios resmi di lingkungan UIN Sunan Gunung Djati Bandung. Pesan menu favorit Anda dengan Pre-Order agar siap diambil tanpa mengantre.
                    </p>
                </div>

                <!-- Location count pill -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-xs flex items-center gap-3 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center font-bold text-white">
                        <MapPin class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="block font-bold text-white text-sm">{{ locations.length }} Area Kantin</span>
                        <span class="text-emerald-200 text-[11px]">Kampus 1 & Kampus 2 UIN SGD</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Location Filters Strip -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <button
                    @click="setLocation('')"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-bold transition-all shrink-0',
                        !selectedLocation
                            ? 'bg-emerald-700 text-white shadow-sm'
                            : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    Semua Area ({{ stores.total }})
                </button>

                <button
                    v-for="loc in locations"
                    :key="loc.id"
                    @click="setLocation(loc.id)"
                    :class="[
                        'px-4 py-2 rounded-2xl text-xs font-semibold transition-all shrink-0 flex items-center gap-1.5',
                        selectedLocation == loc.id
                            ? 'bg-emerald-700 text-white shadow-sm font-bold'
                            : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'
                    ]"
                >
                    <MapPin class="w-3.5 h-3.5 text-emerald-600" />
                    {{ loc.name }}
                    <span class="text-[10px] opacity-75 font-normal">({{ loc.stores_count }})</span>
                </button>
            </div>

            <!-- Search & Secondary Filter Bar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
                <div class="relative w-full md:w-96">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari kios kantin, ayam geprek, kopi..."
                        class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    />
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto">
                    <select
                        v-model="selectedCategory"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-2 px-3 focus:outline-none focus:border-emerald-600 w-full md:w-auto"
                    >
                        <option value="">Semua Kategori</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>

                    <button
                        @click="applyFilters"
                        class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs rounded-xl transition-colors shrink-0"
                    >
                        Cari Kios
                    </button>

                    <button
                        v-if="search || selectedLocation || selectedCategory"
                        @click="resetFilters"
                        class="text-xs text-rose-600 hover:underline shrink-0"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Stores Grid -->
            <div v-if="stores.data.length > 0" class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-5 lg:gap-6">
                <StoreCard
                    v-for="store in stores.data"
                    :key="store.id"
                    :store="store"
                />
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
                    <Store class="w-8 h-8" />
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada kios kantin yang ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Coba sesuaikan kata kunci pencarian atau pilih area kantin yang lain.
                </p>
                <button
                    @click="resetFilters"
                    class="mt-4 px-4 py-2 bg-emerald-700 text-white rounded-xl text-xs font-semibold hover:bg-emerald-800 transition-colors"
                >
                    Tampilkan Semua Kios
                </button>
            </div>
        </div>
    </AppLayout>
</template>

