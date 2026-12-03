<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import StoreCard from '@/Components/StoreCard.vue';
import {
    Search,
    ArrowRight,
    MapPin,
    ChevronDown,
    ChevronRight,
    UtensilsCrossed,
    Star
} from 'lucide-vue-next';

const props = defineProps({
    canteenStores: {
        type: Array,
        default: () => [],
    },
    studentStores: {
        type: Array,
        default: () => [],
    },
    featuredProducts: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
    locations: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({}),
    },
});

const heroSearch = ref('');
const categoryDropdownOpen = ref(false);
const categoryDropdownRef = ref(null);

const heroProducts = computed(() => props.featuredProducts.slice(0, 2));

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};

const submitHeroSearch = () => {
    router.get(route('marketplace.products'), {
        search: heroSearch.value.trim() || undefined,
    });
};

const handleClickOutside = (event) => {
    if (categoryDropdownRef.value && !categoryDropdownRef.value.contains(event.target)) {
        categoryDropdownOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <AppLayout title="Smart Pre-Ordering System - Marketplace Kampus UIN SGD Bandung">
        <!-- Unified Above-the-Fold Hero & Categories Section -->
        <section class="relative overflow-hidden bg-gradient-to-b from-[#F2FAF6] via-[#F8FAFC] to-white border-b border-slate-200/70 py-5 sm:py-7 lg:py-8 lg:min-h-[min(calc(100dvh-4rem),840px)] lg:flex lg:flex-col lg:justify-center">
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-7 lg:space-y-8">
                <!-- Top Marketplace Search Bar -->
                <form
                    @submit.prevent="submitHeroSearch"
                    class="max-w-3xl mx-auto bg-white rounded-xl sm:rounded-2xl p-1 sm:p-1.5 border border-slate-200/90 shadow-xs sm:shadow-sm focus-within:border-[#145C47] focus-within:ring-2 focus-within:ring-[#145C47]/15 flex items-center gap-1.5 sm:gap-2 transition-all"
                >
                    <div class="relative flex-1 flex items-center min-w-0">
                        <Search class="w-4 h-4 text-slate-400 ml-3 shrink-0" />
                        <input
                            v-model="heroSearch"
                            type="text"
                            placeholder="Cari menu, kopi, atau toko..."
                            class="w-full border-0 bg-transparent text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:ring-0 py-2 sm:py-2.5 px-2.5"
                        />
                    </div>
                    <button
                        type="submit"
                        class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl bg-[#145C47] hover:bg-[#0F4736] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0 active:scale-[0.98]"
                    >
                        <span class="sm:hidden">Cari</span>
                        <span class="hidden sm:inline">Cari Menu</span>
                    </button>
                </form>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-stretch">
                    <!-- Left: Marketplace Intro + Two Channel Cards -->
                    <div class="lg:col-span-6 flex flex-col justify-between gap-4 sm:gap-6">
                        <div class="space-y-3 sm:space-y-4">
                            <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full bg-white border border-slate-200/80 shadow-2xs text-[10px] sm:text-[11px] font-semibold text-slate-700">
                                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-[#145C47] shrink-0"></span>
                                <span>Pre-Order Kantin &amp; Produk Mahasiswa UIN SGD</span>
                            </div>

                            <h1 class="text-[26px] sm:text-4xl lg:text-[42px] xl:text-[44px] font-extrabold text-slate-900 tracking-tight leading-[1.14] text-balance">
                                Pesan Makanan &amp; Produk Kampus
                                <span class="text-[#145C47]">Lebih Cepat Tanpa Antre.</span>
                            </h1>
                        </div>

                        <!-- Two Clean Marketplace Channel Cards (Aligned Bottom-Left on Desktop, 2-col on Mobile) -->
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                            <Link
                                :href="route('marketplace.canteen')"
                                class="group bg-white hover:bg-emerald-50/40 rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-4.5 border border-slate-200/80 hover:border-emerald-300 shadow-xs transition-all flex items-center justify-between gap-2 sm:gap-3"
                            >
                                <div class="min-w-0">
                                    <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-[#145C47] block">
                                        {{ stats.canteen_stores || 0 }} Kios Kantin
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5 group-hover:text-[#145C47] transition-colors truncate">
                                        Kantin UIN
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 truncate">
                                        Merah, Kampus 1 &amp; 2
                                    </p>
                                </div>
                                <div class="w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-emerald-50 text-[#145C47] flex items-center justify-center shrink-0 group-hover:bg-[#145C47] group-hover:text-white transition-colors">
                                    <ChevronRight class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                </div>
                            </Link>

                            <Link
                                :href="route('marketplace.student')"
                                class="group bg-white hover:bg-amber-50/40 rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-4.5 border border-slate-200/80 hover:border-amber-300 shadow-xs transition-all flex items-center justify-between gap-2 sm:gap-3"
                            >
                                <div class="min-w-0">
                                    <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-600 block">
                                        {{ stats.student_stores || 0 }} Toko Mhs
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5 group-hover:text-amber-700 transition-colors truncate">
                                        Student Market
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 truncate">
                                        Kuliner &amp; produk kreatif
                                    </p>
                                </div>
                                <div class="w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                                    <ChevronRight class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                </div>
                            </Link>
                        </div>
                    </div>

                    <!-- Right: Visual Food & Goods Showcase -->
                    <div class="lg:col-span-6 flex">
                        <div v-if="heroProducts.length > 0" class="grid grid-cols-2 gap-2.5 sm:gap-3.5 w-full">
                            <Link
                                v-for="item in heroProducts"
                                :key="item.id"
                                :href="route('marketplace.product', [item.store.slug, item.slug])"
                                class="group bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-xs hover:shadow-md transition-all overflow-hidden flex flex-col h-full"
                            >
                                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden shrink-0">
                                    <img
                                        v-if="item.image"
                                        :src="item.image.startsWith('http') ? item.image : `/storage/${item.image}`"
                                        :alt="item.name"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    />
                                    <div v-else class="w-full h-full bg-emerald-50 flex items-center justify-center text-emerald-700/40">
                                        <UtensilsCrossed class="w-7 h-7 sm:w-8 sm:h-8" />
                                    </div>
                                    <span class="absolute top-1.5 left-1.5 sm:top-2.5 sm:left-2.5 px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-semibold bg-white/95 text-slate-800 shadow-xs backdrop-blur-xs">
                                        {{ item.store.type === 'canteen' ? 'Kantin UIN' : 'Student Store' }}
                                    </span>
                                </div>
                                <div class="p-2.5 sm:p-3.5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 truncate">{{ item.store.name }}</p>
                                        <h3 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-[#145C47] transition-colors line-clamp-1 mt-0.5">
                                            {{ item.name }}
                                        </h3>
                                    </div>
                                    <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-base font-extrabold text-[#145C47] tabular-nums">
                                            {{ formatPrice(item.price) }}
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-slate-600">
                                            <Star class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-amber-400 fill-amber-400" />
                                            {{ Number(item.rating_avg || 0).toFixed(1) }}
                                        </span>
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Categories Strip (Integrated cleanly inside initial viewport) -->
                <div class="bg-white rounded-2xl p-2.5 sm:p-3 shadow-xs border border-slate-200/80">
                    <!-- Desktop & Tablet: Clean & Simple Category Pills (No Icons) -->
                    <div class="hidden md:flex flex-wrap items-center justify-center gap-2">
                        <Link
                            :href="route('marketplace.products')"
                            class="px-4 py-2 rounded-xl bg-[#145C47] text-white text-xs font-semibold hover:bg-[#0F4736] transition-colors"
                        >
                            Semua Menu
                        </Link>
                        <Link
                            v-for="cat in categories"
                            :key="cat.id"
                            :href="route('marketplace.products', { category_id: cat.id })"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-50/90 hover:bg-emerald-50 border border-slate-200/80 hover:border-emerald-300 text-xs transition-all group"
                        >
                            <span class="font-semibold text-slate-700 group-hover:text-emerald-900">{{ cat.name }}</span>
                            <span class="text-[11px] font-medium text-slate-400 group-hover:text-emerald-700 tabular-nums">
                                {{ cat.products_count || 0 }}
                            </span>
                        </Link>
                    </div>

                    <!-- Mobile: Simple, Clean & Modern Custom Dropdown -->
                    <div ref="categoryDropdownRef" class="md:hidden relative">
                        <button
                            type="button"
                            @click="categoryDropdownOpen = !categoryDropdownOpen"
                            :aria-expanded="categoryDropdownOpen"
                            class="w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100/80 border border-slate-200/80 text-left transition-all focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-500"
                        >
                            <div class="min-w-0">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400 leading-none mb-1">
                                    Kategori Produk
                                </span>
                                <span class="block text-xs font-bold text-slate-800 truncate">
                                    Pilih Kategori Menu
                                </span>
                            </div>
                            <ChevronDown
                                class="w-4 h-4 text-slate-500 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180 text-emerald-700': categoryDropdownOpen }"
                            />
                        </button>

                        <Transition
                            enter-active-class="transition duration-150 ease-out"
                            enter-from-class="opacity-0 -translate-y-1.5 scale-[0.98]"
                            enter-to-class="opacity-100 translate-y-0 scale-100"
                            leave-active-class="transition duration-100 ease-in"
                            leave-from-class="opacity-100 translate-y-0 scale-100"
                            leave-to-class="opacity-0 -translate-y-1.5 scale-[0.98]"
                        >
                            <div
                                v-if="categoryDropdownOpen"
                                class="mt-2 rounded-2xl bg-white border border-slate-200/90 shadow-lg shadow-slate-900/5 overflow-hidden divide-y divide-slate-100"
                            >
                                <Link
                                    :href="route('marketplace.products')"
                                    @click="categoryDropdownOpen = false"
                                    class="flex items-center justify-between px-4 py-3 text-xs font-bold text-emerald-800 bg-emerald-50/50 hover:bg-emerald-50 transition-colors"
                                >
                                    <span>Semua Kategori Menu</span>
                                    <span class="text-[11px] font-semibold text-emerald-700">Lihat Semua</span>
                                </Link>
                                <Link
                                    v-for="cat in categories"
                                    :key="cat.id"
                                    :href="route('marketplace.products', { category_id: cat.id })"
                                    @click="categoryDropdownOpen = false"
                                    class="flex items-center justify-between px-4 py-3 text-xs hover:bg-emerald-50/60 active:bg-emerald-50 transition-colors"
                                >
                                    <span class="font-semibold text-slate-700">{{ cat.name }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[11px] font-medium text-slate-500 tabular-nums">
                                        {{ cat.products_count || 0 }} Menu
                                    </span>
                                </Link>
                            </div>
                        </Transition>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Featured Pre-Order Menu -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 sm:gap-4 mb-5 sm:mb-8">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#145C47]">Pilihan Hari Ini</span>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                        Menu Pre-Order Terpopuler Kampus
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Menu makanan, minuman, dan produk yang siap dipesan sekarang</p>
                </div>

                <Link
                    :href="route('marketplace.products')"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#145C47] hover:text-emerald-800 hover:underline self-start sm:self-auto"
                >
                    Lihat Semua Menu PO
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>

            <!-- Product Grid (2 columns on mobile, 3-4 on desktop) -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                <ProductCard
                    v-for="product in featuredProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </section>

        <!-- Section: UIN Canteen Stores Highlight -->
        <section class="bg-slate-50/80 border-y border-slate-200/70 py-8 sm:py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 sm:gap-4 mb-4 sm:mb-6">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#145C47]">Kios Resmi Kampus</span>
                        <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                            Kantin UIN Sunan Gunung Djati
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Pesan dari area Kantin Merah, Kantin Kampus 1, dan Kantin Kampus 2</p>
                    </div>

                    <Link
                        :href="route('marketplace.canteen')"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-[#145C47] hover:text-emerald-800 hover:underline self-start sm:self-auto"
                    >
                        Jelajahi Semua Kantin
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>

                <!-- Quick Location Pills -->
                <div v-if="locations.length > 0" class="flex flex-wrap items-center gap-2 mb-5 sm:mb-6">
                    <Link
                        v-for="loc in locations"
                        :key="loc.id"
                        :href="route('marketplace.canteen', { location_id: loc.id })"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200/80 hover:border-emerald-300 text-xs font-medium text-slate-700 hover:text-[#145C47] transition-colors"
                    >
                        <MapPin class="w-3 h-3 text-[#145C47]" />
                        <span>{{ loc.name }}</span>
                        <span class="text-[10px] text-slate-400 tabular-nums">({{ loc.stores_count || 0 }})</span>
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
                    <StoreCard
                        v-for="store in canteenStores"
                        :key="store.id"
                        :store="store"
                    />
                </div>
            </div>
        </section>

        <!-- Section: Student Marketplace Highlight -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 sm:gap-4 mb-5 sm:mb-8">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Wirausaha Mahasiswa</span>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                        Student Marketplace
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Aneka makanan rumahan, snack, dan produk kreatif karya mahasiswa terverifikasi KTM</p>
                </div>

                <Link
                    :href="route('marketplace.student')"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#145C47] hover:text-emerald-800 hover:underline self-start sm:self-auto"
                >
                    Lihat Semua Toko Mahasiswa
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
                <StoreCard
                    v-for="store in studentStores"
                    :key="store.id"
                    :store="store"
                />
            </div>
        </section>

        <!-- Section: Simple 3-Step Pre-Order Flow -->
        <section class="bg-slate-50/80 border-t border-slate-200/70 py-8 sm:py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-xl mb-5 sm:mb-8">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#145C47]">Alur Pre-Order</span>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                        Tiga Langkah Pesan Tanpa Antre
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-5">
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-1.5 sm:space-y-2">
                        <span class="text-xs font-extrabold text-[#145C47] tabular-nums">01</span>
                        <h3 class="font-bold text-sm text-slate-900">Pilih Menu &amp; Checkout</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Cari menu kantin atau toko mahasiswa, tentukan jumlah dan catatan khusus, lalu kirim pesanan sebelum jam istirahat.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-1.5 sm:space-y-2">
                        <span class="text-xs font-extrabold text-[#145C47] tabular-nums">02</span>
                        <h3 class="font-bold text-sm text-slate-900">Pantau Estimasi Jam Siap</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Penjual mengonfirmasi pesanan dan mengatur estimasi jam siap (WIB). Anda juga bisa chat langsung dengan penjual.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-1.5 sm:space-y-2">
                        <span class="text-xs font-extrabold text-[#145C47] tabular-nums">03</span>
                        <h3 class="font-bold text-sm text-slate-900">Ambil atau Terima Pesanan</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Datang ke kios atau titik antar saat status siap diambil tanpa perlu mengantre lama di kasir.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Banner: Open Store -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <div class="rounded-3xl bg-[#145C47] p-6 sm:p-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">
                        Buka Toko di Smart PO
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Punya Kios Kantin atau Usaha Kuliner Mahasiswa?
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                        Kelola sesi Pre-Order, stok harian, dan pesanan masuk lebih rapi untuk menjangkau civitas akademika UIN SGD Bandung.
                    </p>
                </div>

                <div class="shrink-0">
                    <Link
                        :href="route('open-store.create')"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-white text-[#145C47] hover:bg-emerald-50 font-bold text-xs sm:text-sm rounded-xl shadow-sm transition-colors"
                    >
                        <span>Ajukan Buka Toko</span>
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
