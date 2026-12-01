<script setup>
import { Link } from '@inertiajs/vue3';
import { Store as StoreIcon, Clock, UtensilsCrossed, Sparkles } from 'lucide-vue-next';
import StarRating from './StarRating.vue';

const props = defineProps({
    product: {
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
</script>

<template>
    <div class="group bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-xl hover:shadow-emerald-950/5 transition-all duration-300 flex flex-col overflow-hidden">
        <!-- Thumbnail / Image Area -->
        <Link :href="route('marketplace.product', [product.store.slug, product.slug])" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
            <img
                v-if="product.image"
                :src="product.image.startsWith('http') ? product.image : `/storage/${product.image}`"
                :alt="product.name"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                loading="lazy"
            />
            <div v-else class="w-full h-full bg-gradient-to-br from-emerald-50 via-slate-50 to-emerald-100/50 flex flex-col items-center justify-center text-emerald-800/40 p-4">
                <UtensilsCrossed class="w-12 h-12 stroke-1 group-hover:scale-110 transition-transform duration-300" />
                <span class="text-[11px] font-medium text-emerald-900/40 mt-1 uppercase tracking-wider">Smart Pre-Order</span>
            </div>

            <!-- Top Floating Badges -->
            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5 z-10">
                <span
                    v-if="product.store.type === 'canteen'"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-700 text-white shadow-sm shadow-emerald-900/20 backdrop-blur-md"
                >
                    <StoreIcon class="w-3 h-3" />
                    Kantin UIN
                </span>
                <span
                    v-else
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-600 text-white shadow-sm shadow-amber-900/20 backdrop-blur-md"
                >
                    <Sparkles class="w-3 h-3" />
                    Student Store
                </span>
            </div>

            <!-- Pre-order lead time badge -->
            <div class="absolute bottom-2.5 left-2.5 z-10">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-900/75 text-white backdrop-blur-md">
                    <Clock class="w-3 h-3 text-emerald-300" />
                    {{ product.po_lead_time || 'Pre-Order' }}
                </span>
            </div>
        </Link>

        <!-- Product Content -->
        <div class="p-4 flex-1 flex flex-col justify-between">
            <div>
                <!-- Store Link -->
                <div class="flex items-center gap-1.5 text-xs text-slate-500 hover:text-emerald-700 transition-colors">
                    <StoreIcon class="w-3.5 h-3.5 text-slate-400" />
                    <Link :href="route('marketplace.store', product.store.slug)" class="truncate font-medium hover:underline">
                        {{ product.store.name }}
                    </Link>
                </div>

                <!-- Product Title -->
                <Link :href="route('marketplace.product', [product.store.slug, product.slug])" class="block mt-1.5">
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-800 transition-colors line-clamp-2 leading-snug">
                        {{ product.name }}
                    </h3>
                </Link>

                <!-- Category -->
                <p v-if="product.category" class="text-[11px] text-slate-400 mt-1">
                    {{ product.category.name }}
                </p>
            </div>

            <!-- Price and Stats -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-normal block leading-none">Harga PO</span>
                    <span class="text-base font-extrabold text-emerald-800 tracking-tight">
                        {{ formatPrice(product.price) }}
                    </span>
                </div>

                <div class="text-right">
                    <StarRating :rating="product.rating_avg || 0" />
                    <span v-if="product.total_sold > 0" class="text-[10px] text-slate-400 block mt-0.5">
                        {{ product.total_sold }} Terjual
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

