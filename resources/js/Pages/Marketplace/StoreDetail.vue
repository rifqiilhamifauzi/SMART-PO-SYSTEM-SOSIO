<script setup>
import { ref, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    Store,
    MapPin,
    Clock,
    Phone,
    MessageSquare,
    CheckCircle,
    Utensils,
    Star,
    Share2,
    Calendar,
    Sparkles
} from 'lucide-vue-next';

const props = defineProps({
    store: {
        type: Object,
        required: true,
    },
    products: {
        type: Array,
        default: () => [],
    },
    reviews: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const activeTab = ref('products'); // 'products' or 'reviews'
const selectedCategory = ref('');

const filteredProducts = computed(() => {
    if (!selectedCategory.value) {
        return props.products;
    }
    return props.products.filter(p => p.product_category_id === selectedCategory.value);
});
</script>

<template>
    <AppLayout :title="`${store.name} - Pre-Order Menu & Profil Toko`">
        <!-- Store Banner / Header -->
        <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-slate-900 text-white pt-10 pb-16 px-4 sm:px-6 lg:px-8 border-b border-emerald-800">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <!-- Store Info Left -->
                <div class="flex items-start sm:items-center gap-5">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-3xl bg-emerald-700 border-2 border-emerald-500/50 flex items-center justify-center font-black text-3xl text-white shadow-2xl shrink-0 overflow-hidden">
                        <img
                            v-if="store.logo"
                            :src="store.logo.startsWith('http') ? store.logo : `/storage/${store.logo}`"
                            :alt="store.name"
                            class="w-full h-full object-cover"
                        />
                        <span v-else>{{ store.name.substring(0, 2).toUpperCase() }}</span>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                v-if="store.type === 'canteen'"
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-600 text-white"
                            >
                                <Store class="w-3 h-3" />
                                Kios Kantin Kampus UIN
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500 text-white"
                            >
                                <Sparkles class="w-3 h-3" />
                                Wirausaha Mahasiswa
                            </span>

                            <span
                                v-if="store.is_open && store.po_status === 'open'"
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/30 text-emerald-200 border border-emerald-400/40"
                            >
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Buka Pre-Order
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-700 text-slate-300"
                            >
                                Tutup Pre-Order
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ store.name }}</h1>

                        <div class="flex flex-wrap items-center gap-4 text-xs text-emerald-200/90 pt-1">
                            <span v-if="store.campus_location || store.booth_number" class="flex items-center gap-1.5">
                                <MapPin class="w-3.5 h-3.5 text-emerald-400" />
                                {{ store.campus_location?.name || store.booth_number }}
                            </span>
                            <span v-if="store.phone" class="flex items-center gap-1.5">
                                <Phone class="w-3.5 h-3.5 text-emerald-400" />
                                {{ store.phone }}
                            </span>
                            <span class="flex items-center gap-1">
                                <StarRating :rating="store.rating_avg" :reviews-count="store.rating_count" />
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Chat Action Button -->
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <Link
                        :href="route('chat.start', store.id)"
                        class="flex-1 md:flex-initial inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-emerald-950 font-bold text-xs sm:text-sm shadow-xl hover:bg-emerald-50 transition-all hover:scale-105"
                    >
                        <MessageSquare class="w-4 h-4 text-emerald-700" />
                        Chat Langsung Penjual
                    </Link>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
            <!-- PO Batch & Status Alert Card -->
            <div class="bg-white rounded-3xl p-5 shadow-lg border border-slate-200/80 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0">
                        <Clock class="w-5 h-5 text-emerald-700" />
                    </div>
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 block uppercase tracking-wider">Jadwal Pre-Order</span>
                        <p class="text-xs font-semibold text-slate-800 mt-0.5">
                            {{ store.po_batch_info || 'Menerima pesanan pre-order harian' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-slate-100 md:pl-4 pt-3 md:pt-0">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0">
                        <Calendar class="w-5 h-5 text-emerald-700" />
                    </div>
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 block uppercase tracking-wider">Estimasi Waktu Siap</span>
                        <p class="text-xs font-semibold text-slate-800 mt-0.5">
                            {{ store.estimated_prep_time || '30 - 60 Menit' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-slate-100 md:pl-4 pt-3 md:pt-0">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shrink-0">
                        <Utensils class="w-5 h-5 text-emerald-700" />
                    </div>
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 block uppercase tracking-wider">Metode Pengambilan</span>
                        <p class="text-xs font-semibold text-slate-800 mt-0.5">
                            Ambil Mandiri di Kios & Delivery Kampus
                        </p>
                    </div>
                </div>
            </div>

            <!-- Store Description -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mt-6">
                <h3 class="text-sm font-bold text-slate-900 mb-2">Tentang Toko</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ store.description || 'Kios kantin dan wirausaha mahasiswa yang menyajikan menu berkualitas dengan sistem Pre-Order.' }}
                </p>
            </div>

            <!-- Tab Navigation: Products vs Reviews -->
            <div class="mt-8 border-b border-slate-200 flex items-center gap-6">
                <button
                    @click="activeTab = 'products'"
                    :class="[
                        'pb-3 text-sm font-bold transition-all relative flex items-center gap-2',
                        activeTab === 'products'
                            ? 'text-emerald-800 border-b-2 border-emerald-700'
                            : 'text-slate-500 hover:text-slate-800'
                    ]"
                >
                    <Utensils class="w-4 h-4" />
                    Katalog Menu Pre-Order ({{ products.length }})
                </button>

                <button
                    @click="activeTab = 'reviews'"
                    :class="[
                        'pb-3 text-sm font-bold transition-all relative flex items-center gap-2',
                        activeTab === 'reviews'
                            ? 'text-emerald-800 border-b-2 border-emerald-700'
                            : 'text-slate-500 hover:text-slate-800'
                    ]"
                >
                    <Star class="w-4 h-4 text-amber-500" />
                    Ulasan & Rating ({{ reviews.length }})
                </button>
            </div>

            <!-- Tab 1: Products List -->
            <div v-if="activeTab === 'products'" class="py-6 space-y-6">
                <!-- Category filters -->
                <div v-if="categories.length > 0" class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                    <button
                        @click="selectedCategory = ''"
                        :class="[
                            'px-4 py-1.5 rounded-full text-xs font-semibold transition-all shrink-0',
                            !selectedCategory
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'
                        ]"
                    >
                        Semua Kategori ({{ products.length }})
                    </button>
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        @click="selectedCategory = cat.id"
                        :class="[
                            'px-4 py-1.5 rounded-full text-xs font-semibold transition-all shrink-0',
                            selectedCategory === cat.id
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'
                        ]"
                    >
                        {{ cat.name }}
                    </button>
                </div>

                <!-- Products Grid -->
                <div v-if="filteredProducts.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                    <ProductCard
                        v-for="product in filteredProducts"
                        :key="product.id"
                        :product="{ ...product, store }"
                    />
                </div>

                <div v-else class="text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                    <p class="text-xs text-slate-500">Belum ada produk untuk kategori yang dipilih.</p>
                </div>
            </div>

            <!-- Tab 2: Reviews List -->
            <div v-else-if="activeTab === 'reviews'" class="py-6 space-y-4">
                <div v-if="reviews.length > 0" class="space-y-4">
                    <div
                        v-for="review in reviews"
                        :key="review.id"
                        class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-3"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">
                                    {{ review.user?.name?.substring(0, 1).toUpperCase() || 'U' }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900">{{ review.user?.name || 'Pembeli' }}</h4>
                                    <span class="text-[10px] text-slate-400">Pembeli Terverifikasi &bull; {{ new Date(review.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}</span>
                                </div>
                            </div>
                            <StarRating :rating="review.rating" />
                        </div>

                        <p class="text-xs text-slate-700 leading-relaxed pl-12">
                            {{ review.comment || 'Memberikan rating bintang tanpa komentar tertulis.' }}
                        </p>

                        <!-- Seller Reply -->
                        <div v-if="review.seller_reply" class="ml-12 p-3 bg-emerald-50/70 border border-emerald-100 rounded-2xl text-xs space-y-1">
                            <span class="font-bold text-emerald-900 block text-[11px]">Respon dari {{ store.name }}:</span>
                            <p class="text-slate-600">{{ review.seller_reply }}</p>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                    <Star class="w-8 h-8 text-amber-400 mx-auto mb-2" />
                    <h4 class="text-sm font-bold text-slate-800">Belum ada ulasan</h4>
                    <p class="text-xs text-slate-500 mt-1">Jadilah pelanggan pertama yang memesan dan memberikan ulasan!</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

