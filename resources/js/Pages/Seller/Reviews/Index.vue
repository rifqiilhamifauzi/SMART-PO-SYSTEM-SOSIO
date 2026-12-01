<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    Star,
    MessageSquare,
    Send,
    User,
    CheckCircle2
} from 'lucide-vue-next';

const props = defineProps({
    reviews: {
        type: Object,
        required: true,
    },
    ratingAvg: {
        type: Number,
        default: 0,
    },
    ratingCount: {
        type: Number,
        default: 0,
    },
    breakdown: {
        type: Object,
        default: () => ({}),
    },
});

const replyingReviewId = ref(null);
const replyForm = useForm({
    seller_reply: '',
});

const openReply = (review) => {
    replyingReviewId.value = review.id;
    replyForm.seller_reply = review.seller_reply || '';
};

const sendReply = (review) => {
    replyForm.post(route('seller.reviews.reply', review.id), {
        preserveScroll: true,
        onSuccess: () => {
            replyingReviewId.value = null;
        },
    });
};
</script>

<template>
    <SellerLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <Star class="w-6 h-6 text-amber-500 fill-amber-500" />
                    Ulasan & Rating Pelanggan
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Umpan balik dari pembeli untuk evaluasi kualitas menu dan kepuasan pelayanan toko Anda
                </p>
            </div>

            <!-- Overview Rating Box -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <!-- Score Left -->
                <div class="md:col-span-4 text-center border-b md:border-b-0 md:border-r border-slate-100 pb-6 md:pb-0 md:pr-6 space-y-2">
                    <span class="text-5xl font-black text-slate-900 tracking-tight">
                        {{ Number(ratingAvg).toFixed(1) }}
                    </span>
                    <div>
                        <StarRating :rating="ratingAvg" size="lg" />
                    </div>
                    <span class="text-xs text-slate-400 block font-medium">
                        Total {{ ratingCount }} ulasan terverifikasi
                    </span>
                </div>

                <!-- Star Distribution Bars -->
                <div class="md:col-span-8 space-y-2">
                    <div v-for="star in [5, 4, 3, 2, 1]" :key="star" class="flex items-center gap-3 text-xs">
                        <span class="w-12 font-bold text-slate-700 flex items-center gap-1">
                            {{ star }} <Star class="w-3 h-3 text-amber-400 fill-amber-400" />
                        </span>
                        <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div
                                class="h-full bg-amber-400 rounded-full transition-all duration-500"
                                :style="{ width: `${ratingCount > 0 ? ((breakdown[star] || 0) / ratingCount) * 100 : 0}%` }"
                            ></div>
                        </div>
                        <span class="w-8 text-right font-medium text-slate-400">
                            {{ breakdown[star] || 0 }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Reviews List -->
            <div class="space-y-4">
                <div v-if="reviews.data.length > 0" class="space-y-4">
                    <div
                        v-for="review in reviews.data"
                        :key="review.id"
                        class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-3"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">
                                    {{ review.user?.name?.substring(0, 1) || 'U' }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900">{{ review.user?.name }}</h4>
                                    <span class="text-[10px] text-slate-400">
                                        {{ new Date(review.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                                        &bull; Pesanan #{{ review.order?.order_number }}
                                    </span>
                                </div>
                            </div>
                            <StarRating :rating="review.rating" />
                        </div>

                        <p class="text-xs text-slate-700 leading-relaxed pl-12">
                            {{ review.comment || 'Memberikan rating bintang tanpa ulasan teks.' }}
                        </p>

                        <!-- Seller Reply Display -->
                        <div v-if="review.seller_reply && replyingReviewId !== review.id" class="ml-12 p-3.5 bg-emerald-50 rounded-2xl border border-emerald-100 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-emerald-900 text-[11px]">Balasan Anda:</span>
                                <button
                                    type="button"
                                    @click="openReply(review)"
                                    class="text-[10px] text-emerald-700 hover:underline"
                                >
                                    Ubah Balasan
                                </button>
                            </div>
                            <p class="text-slate-600">{{ review.seller_reply }}</p>
                        </div>

                        <!-- Reply Form Toggle -->
                        <div v-else-if="replyingReviewId === review.id" class="ml-12 p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                            <label class="block text-xs font-bold text-slate-900">Tulis Tanggapan Anda untuk Pelanggan</label>
                            <textarea
                                v-model="replyForm.seller_reply"
                                rows="2"
                                placeholder="Terima kasih banyak kak! Kami akan terus meningkatkan kualitas menu..."
                                class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600"
                            ></textarea>
                            <div class="flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    @click="replyingReviewId = null"
                                    class="px-3 py-1.5 text-xs text-slate-500 hover:bg-slate-200 rounded-lg"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    @click="sendReply(review)"
                                    :disabled="replyForm.processing"
                                    class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg shadow-sm"
                                >
                                    Kirim Balasan
                                </button>
                            </div>
                        </div>

                        <div v-else class="pl-12 pt-1">
                            <button
                                type="button"
                                @click="openReply(review)"
                                class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline"
                            >
                                + Balas Ulasan Pelanggan
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else class="p-12 bg-white rounded-3xl border border-dashed border-slate-300 text-center text-xs text-slate-400">
                    Belum ada ulasan yang diterima toko Anda.
                </div>
            </div>
        </div>
    </SellerLayout>
</template>

