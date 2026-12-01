<script setup>
import { Link } from '@inertiajs/vue3';
import { Store as StoreIcon, MapPin, Clock, MessageSquare, CheckCircle, Package } from 'lucide-vue-next';
import StarRating from './StarRating.vue';

const props = defineProps({
    store: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="group bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-xl hover:shadow-emerald-950/5 transition-all duration-300 p-5 flex flex-col justify-between">
        <div>
            <!-- Header: Avatar/Logo & Badges -->
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-emerald-800 to-emerald-600 flex items-center justify-center text-white font-black text-xl shadow-md shadow-emerald-900/10 shrink-0 overflow-hidden">
                        <img
                            v-if="store.logo"
                            :src="store.logo.startsWith('http') ? store.logo : `/storage/${store.logo}`"
                            :alt="store.name"
                            class="w-full h-full object-cover"
                        />
                        <span v-else>{{ store.name.substring(0, 2).toUpperCase() }}</span>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5">
                            <span
                                v-if="store.type === 'canteen'"
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800"
                            >
                                Kios Kantin UIN
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800"
                            >
                                Wirausaha Mahasiswa
                            </span>

                            <span v-if="store.verification?.status === 'approved'" class="text-emerald-600" title="Terverifikasi Kampus">
                                <CheckCircle class="w-3.5 h-3.5 fill-emerald-100 text-emerald-600" />
                            </span>
                        </div>

                        <Link :href="route('marketplace.store', store.slug)" class="block mt-1">
                            <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-800 transition-colors line-clamp-1">
                                {{ store.name }}
                            </h3>
                        </Link>
                    </div>
                </div>

                <!-- PO Status Badge -->
                <div>
                    <span
                        v-if="store.po_status === 'open' && store.is_open"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 ring-1 ring-emerald-500/20"
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Buka PO
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200"
                    >
                        Tutup PO
                    </span>
                </div>
            </div>

            <!-- Description -->
            <p class="text-xs text-slate-600 mt-3 line-clamp-2 leading-relaxed">
                {{ store.description || 'Menyediakan aneka menu lezat siap dipesan secara Pre-Order.' }}
            </p>

            <!-- Meta details (Location, Batch, Prep time) -->
            <div class="mt-3.5 space-y-1.5 bg-slate-50/80 rounded-xl p-3 border border-slate-100 text-[11px] text-slate-600">
                <div v-if="store.campus_location || store.booth_number" class="flex items-center gap-2">
                    <MapPin class="w-3.5 h-3.5 text-emerald-700 shrink-0" />
                    <span class="truncate">
                        {{ store.campus_location?.name || store.booth_number }}
                    </span>
                </div>
                <div v-if="store.po_batch_info" class="flex items-center gap-2 text-emerald-900 font-medium">
                    <Clock class="w-3.5 h-3.5 text-emerald-700 shrink-0" />
                    <span class="truncate">{{ store.po_batch_info }}</span>
                </div>
                <div class="flex items-center justify-between pt-1 border-t border-slate-200/60 text-slate-500">
                    <span class="flex items-center gap-1">
                        <Package class="w-3.5 h-3.5 text-slate-400" />
                        {{ store.products_count || 0 }} Menu PO
                    </span>
                    <span v-if="store.estimated_prep_time">
                        Estimasi: {{ store.estimated_prep_time }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
            <StarRating :rating="store.rating_avg || 0" :reviews-count="store.rating_count || 0" />

            <div class="flex items-center gap-2">
                <Link
                    :href="route('chat.start', store.id)"
                    class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-xl transition-colors"
                    title="Chat Penjual"
                >
                    <MessageSquare class="w-4 h-4" />
                </Link>
                <Link
                    :href="route('marketplace.store', store.slug)"
                    class="inline-flex items-center justify-center px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition-colors"
                >
                    Pesan PO
                </Link>
            </div>
        </div>
    </div>
</template>

