<script setup>
import { Link } from '@inertiajs/vue3';
import { MapPin, Clock, MessageSquare, CheckCircle, Package, Star } from 'lucide-vue-next';
import StarRating from './StarRating.vue';

const props = defineProps({
    store: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="group bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-xl hover:shadow-emerald-950/5 transition-all duration-300 p-3 sm:p-5 flex flex-col justify-between">
        <div>
            <!-- Header: Avatar/Logo & Badges -->
            <div class="flex items-start justify-between gap-2 sm:gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2 sm:block shrink-0">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-gradient-to-tr from-emerald-800 to-emerald-600 flex items-center justify-center text-white font-black text-sm sm:text-xl shadow-md shadow-emerald-900/10 shrink-0 overflow-hidden">
                            <img
                                v-if="store.logo"
                                :src="store.logo.startsWith('http') ? store.logo : `/storage/${store.logo}`"
                                :alt="store.name"
                                class="w-full h-full object-cover"
                            />
                            <span v-else>{{ store.name.substring(0, 2).toUpperCase() }}</span>
                        </div>

                        <!-- Mobile PO Status Pill -->
                        <div class="sm:hidden shrink-0">
                            <span
                                v-if="store.po_status === 'open' && store.is_open"
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap"
                            >
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Buka PO
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap"
                            >
                                Tutup PO
                            </span>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-1">
                            <span
                                v-if="store.type === 'canteen'"
                                class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-semibold bg-emerald-100 text-emerald-800 truncate"
                            >
                                Kios Kantin
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-semibold bg-amber-100 text-amber-800 truncate"
                            >
                                Mahasiswa
                            </span>

                            <span v-if="store.verification?.status === 'approved'" class="text-emerald-600 shrink-0" title="Terverifikasi Kampus">
                                <CheckCircle class="w-3 h-3 sm:w-3.5 sm:h-3.5 fill-emerald-100 text-emerald-600" />
                            </span>
                        </div>

                        <Link :href="route('marketplace.store', store.slug)" class="block mt-1">
                            <h3 class="font-bold text-slate-900 text-xs sm:text-base group-hover:text-emerald-800 transition-colors line-clamp-1">
                                {{ store.name }}
                            </h3>
                        </Link>
                    </div>
                </div>

                <!-- Desktop PO Status Badge -->
                <div class="hidden sm:block shrink-0">
                    <span
                        v-if="store.po_status === 'open' && store.is_open"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 ring-1 ring-emerald-500/20 whitespace-nowrap"
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Buka PO
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap"
                    >
                        Tutup PO
                    </span>
                </div>
            </div>

            <!-- Description -->
            <p class="text-[11px] sm:text-xs text-slate-600 mt-2 sm:mt-3 line-clamp-2 leading-snug sm:leading-relaxed">
                {{ store.description || 'Menyediakan aneka menu lezat siap dipesan secara Pre-Order.' }}
            </p>

            <!-- Meta details (Location, Batch, Prep time) -->
            <div class="mt-2.5 sm:mt-3.5 space-y-1 sm:space-y-1.5 bg-slate-50/80 rounded-lg sm:rounded-xl p-2 sm:p-3 border border-slate-100 text-[10px] sm:text-[11px] text-slate-600">
                <div v-if="store.campus_location || store.booth_number" class="flex items-center gap-1.5 sm:gap-2">
                    <MapPin class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-emerald-700 shrink-0" />
                    <span class="truncate">
                        {{ store.campus_location?.name || store.booth_number }}
                    </span>
                </div>
                <div v-if="store.po_batch_info" class="hidden sm:flex items-center gap-2 text-emerald-900 font-medium">
                    <Clock class="w-3.5 h-3.5 text-emerald-700 shrink-0" />
                    <span class="truncate">{{ store.po_batch_info }}</span>
                </div>
                <div class="flex items-center justify-between gap-1 pt-1 border-t border-slate-200/60 text-slate-500">
                    <span class="flex items-center gap-1 truncate">
                        <Package class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-slate-400 shrink-0" />
                        <span>{{ store.products_count || 0 }} Menu</span>
                    </span>
                    <span v-if="store.estimated_prep_time" class="truncate">
                        <span class="hidden sm:inline">Estimasi: </span>{{ store.estimated_prep_time }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="mt-2.5 sm:mt-4 pt-2.5 sm:pt-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2">
            <!-- Compact rating for 2-col mobile -->
            <div class="inline-flex sm:hidden items-center gap-1 text-[11px] font-bold text-slate-700 shrink-0">
                <Star class="w-3 h-3 text-amber-400 fill-amber-400" />
                <span>{{ Number(store.rating_avg || 0).toFixed(1) }}</span>
            </div>
            <!-- Full 5-star rating on larger screens -->
            <div class="hidden sm:block">
                <StarRating :rating="store.rating_avg || 0" :reviews-count="store.rating_count || 0" />
            </div>

            <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                <Link
                    :href="route('chat.start', store.id)"
                    class="p-1.5 sm:p-2 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg sm:rounded-xl transition-colors"
                    title="Chat Penjual"
                >
                    <MessageSquare class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                </Link>
                <Link
                    :href="route('marketplace.store', store.slug)"
                    class="inline-flex items-center justify-center px-2.5 sm:px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] sm:text-xs font-semibold rounded-lg sm:rounded-xl shadow-sm transition-colors whitespace-nowrap"
                >
                    <span class="sm:hidden">Buka</span>
                    <span class="hidden sm:inline">Pesan PO</span>
                </Link>
            </div>
        </div>
    </div>
</template>

