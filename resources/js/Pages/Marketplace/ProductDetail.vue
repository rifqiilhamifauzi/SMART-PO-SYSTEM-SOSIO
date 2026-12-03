<script setup>
import { ref, computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StarRating from '@/Components/StarRating.vue';
import ProductCard from '@/Components/ProductCard.vue';
import {
    Store,
    Clock,
    ShoppingBag,
    MessageSquare,
    CheckCircle,
    ChevronLeft,
    Plus,
    Minus,
    AlertCircle,
    Sparkles,
    Share2,
    UtensilsCrossed
} from 'lucide-vue-next';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    store: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
    },
    reviews: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const form = useForm({
    product_id: props.product.id,
    quantity: props.product.min_order || 1,
    notes: '',
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};

const incrementQty = () => {
    if (!props.product.is_unlimited_stock && form.quantity >= props.product.stock) {
        return;
    }
    if (props.product.max_order && form.quantity >= props.product.max_order) {
        return;
    }
    form.quantity++;
};

const decrementQty = () => {
    if (form.quantity > (props.product.min_order || 1)) {
        form.quantity--;
    }
};

const addToCart = () => {
    if (!user.value) {
        window.location.href = route('login');
        return;
    }

    form.post(route('cart.add'), {
        preserveScroll: true,
        onSuccess: () => {
            // Added to cart smoothly
        },
    });
};
</script>

<template>
    <AppLayout :title="`${product.name} - Pre-Order ${store.name}`">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            <!-- Breadcrumb Navigation -->
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <Link :href="route('home')" class="hover:text-emerald-700">Beranda</Link>
                <span>/</span>
                <Link
                    :href="store.type === 'canteen' ? route('marketplace.canteen') : route('marketplace.student')"
                    class="hover:text-emerald-700"
                >
                    {{ store.type === 'canteen' ? 'Kantin UIN SGD' : 'Student Marketplace' }}
                </Link>
                <span>/</span>
                <Link :href="route('marketplace.store', store.slug)" class="hover:text-emerald-700">
                    {{ store.name }}
                </Link>
                <span>/</span>
                <span class="text-slate-800 font-semibold truncate">{{ product.name }}</span>
            </div>

            <!-- Product Showcase Grid -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                <!-- Left: Product Image Showcase -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="aspect-square rounded-3xl bg-slate-100 overflow-hidden relative border border-slate-100 shadow-inner">
                        <img
                            v-if="product.image"
                            :src="product.image.startsWith('http') ? product.image : `/storage/${product.image}`"
                            :alt="product.name"
                            class="w-full h-full object-cover"
                        />
                        <div v-else class="w-full h-full bg-gradient-to-tr from-emerald-50 via-slate-50 to-emerald-100 flex flex-col items-center justify-center text-emerald-800/40 p-6">
                            <UtensilsCrossed class="w-20 h-20 stroke-1" />
                            <span class="text-xs font-semibold text-emerald-900/40 mt-2 uppercase tracking-wider">Smart Pre-Order Menu</span>
                        </div>

                        <!-- Top Floating Type Badge -->
                        <div class="absolute top-4 left-4 z-10">
                            <span
                                v-if="store.type === 'canteen'"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-700 text-white shadow-md shadow-emerald-950/20"
                            >
                                <Store class="w-3.5 h-3.5" />
                                Kantin UIN SGD
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-600 text-white shadow-md shadow-amber-950/20"
                            >
                                <Sparkles class="w-3.5 h-3.5" />
                                Wirausaha Mahasiswa
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Product Purchasing & Pre-Order Details -->
                <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <!-- Store Tag & Rating -->
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <Link
                                :href="route('marketplace.store', store.slug)"
                                class="flex items-center gap-2 group"
                            >
                                <div class="w-8 h-8 rounded-full bg-emerald-700 text-white font-bold text-xs flex items-center justify-center">
                                    {{ store.name.substring(0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 group-hover:text-emerald-800 transition-colors">
                                        {{ store.name }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 block leading-none">
                                        {{ store.campus_location?.name || store.booth_number || 'Stand Kampus' }}
                                    </span>
                                </div>
                            </Link>

                            <div class="flex items-center gap-2">
                                <StarRating :rating="product.rating_avg || store.rating_avg || 0" />
                                <span class="text-xs text-slate-400 font-medium">&bull; {{ product.total_sold }} Terjual</span>
                            </div>
                        </div>

                        <!-- Title & Category -->
                        <div>
                            <span v-if="product.category" class="text-xs font-bold text-emerald-700 uppercase tracking-wider">
                                {{ product.category.name }}
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                                {{ product.name }}
                            </h1>
                        </div>

                        <!-- Price & Stock Badge -->
                        <div class="flex items-baseline gap-4">
                            <span class="text-3xl font-black text-emerald-800 tracking-tight">
                                {{ formatPrice(product.price) }}
                            </span>

                            <span
                                v-if="product.is_unlimited_stock"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200"
                            >
                                <CheckCircle class="w-3.5 h-3.5" />
                                Stok Pre-Order Selalu Siap
                            </span>
                            <span
                                v-else-if="product.stock > 0"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200"
                            >
                                <CheckCircle class="w-3.5 h-3.5" />
                                Kuota PO Tersisa: {{ product.stock }} porsi
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1 text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full border border-rose-200"
                            >
                                <AlertCircle class="w-3.5 h-3.5" />
                                Kuota PO Habis
                            </span>
                        </div>

                        <!-- PO Schedule Highlight Pill -->
                        <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-2xl space-y-2 text-xs">
                            <div class="flex items-center gap-2 text-emerald-950 font-bold">
                                <Clock class="w-4 h-4 text-emerald-700" />
                                <span>Informasi Pre-Order: {{ product.po_lead_time || 'Pre-Order Terjadwal' }}</span>
                            </div>
                            <p class="text-slate-600 text-[11px] leading-relaxed">
                                Toko ini menerapkan jadwal batch PO: <span class="font-medium text-emerald-900">{{ store.po_batch_info || 'Siap diambil saat jam istirahat kuliah' }}</span>. Estimasi waktu siap pesanan sekitar {{ store.estimated_prep_time || '30 menit' }}.
                            </p>
                        </div>

                        <!-- Description -->
                        <div class="space-y-1.5 pt-2">
                            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Deskripsi Menu</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                {{ product.description || 'Tidak ada deskripsi detail.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Order Form Actions -->
                    <div class="pt-6 border-t border-slate-100 space-y-4">
                        <!-- Quantity and Notes inputs -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            <!-- Qty Selector -->
                            <div class="sm:col-span-5 flex items-center justify-between border border-slate-200 rounded-2xl p-1 bg-slate-50">
                                <button
                                    type="button"
                                    @click="decrementQty"
                                    :disabled="form.quantity <= (product.min_order || 1)"
                                    class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-700 disabled:opacity-40 hover:bg-slate-100 transition-colors"
                                >
                                    <Minus class="w-4 h-4" />
                                </button>
                                <span class="font-bold text-sm text-slate-900">{{ form.quantity }} Item</span>
                                <button
                                    type="button"
                                    @click="incrementQty"
                                    :disabled="!product.is_unlimited_stock && form.quantity >= product.stock"
                                    class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-700 disabled:opacity-40 hover:bg-slate-100 transition-colors"
                                >
                                    <Plus class="w-4 h-4" />
                                </button>
                            </div>

                            <!-- Total Subtotal Preview -->
                            <div class="sm:col-span-7 flex items-center justify-end text-right">
                                <div>
                                    <span class="text-[10px] text-slate-400 font-medium block">Subtotal Pesanan:</span>
                                    <span class="text-lg font-black text-emerald-800">
                                        {{ formatPrice(product.price * form.quantity) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Buyer Special Notes Input -->
                        <div>
                            <input
                                v-model="form.notes"
                                type="text"
                                placeholder="Catatan pesanan (contoh: Level pedas 5, es sedikit, jangan pakai seledri...)"
                                class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                            />
                        </div>

                        <!-- Buttons Row -->
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="addToCart"
                                :disabled="form.processing || (!product.is_unlimited_stock && product.stock <= 0)"
                                class="flex-1 inline-flex items-center justify-center gap-2.5 py-3.5 px-6 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-xl shadow-emerald-900/10 transition-all hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <ShoppingBag class="w-4 h-4" />
                                <span>{{ form.processing ? 'Menambahkan...' : 'Tambah ke Keranjang Pre-Order' }}</span>
                            </button>

                            <Link
                                :href="route('chat.start', store.id)"
                                class="p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 transition-colors shadow-sm"
                                title="Chat Penjual"
                            >
                                <MessageSquare class="w-5 h-5" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Reviews Section -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Ulasan & Penilaian Pelanggan</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Penilaian dari pembeli yang telah menyelesaikan pesanan</p>
                    </div>
                    <StarRating :rating="product.rating_avg || 0" :reviews-count="reviews.length" size="md" />
                </div>

                <div v-if="reviews.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="review in reviews"
                        :key="review.id"
                        class="p-4 rounded-2xl bg-slate-50/80 border border-slate-100 space-y-2"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">
                                    {{ review.user?.name?.substring(0, 1).toUpperCase() }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800">{{ review.user?.name }}</h4>
                                    <span class="text-[10px] text-slate-400">Pembeli Terverifikasi</span>
                                </div>
                            </div>
                            <StarRating :rating="review.rating" />
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed pl-10">
                            {{ review.comment || 'Memberikan rating bintang tanpa ulasan teks.' }}
                        </p>
                    </div>
                </div>

                <div v-else class="text-center py-8 text-xs text-slate-400">
                    Belum ada ulasan untuk menu ini. Jadilah yang pertama menikmati dan memberikan penilaian!
                </div>
            </div>

            <!-- Related Products Section -->
            <div v-if="relatedProducts.length > 0" class="space-y-4">
                <h3 class="text-lg font-extrabold text-slate-900">Menu Lainnya dari {{ store.name }}</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                    <ProductCard
                        v-for="rel in relatedProducts"
                        :key="rel.id"
                        :product="{ ...rel, store }"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

