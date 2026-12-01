<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import {
    Package,
    ArrowLeft,
    Upload
} from 'lucide-vue-next';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    name: props.product.name,
    product_category_id: props.product.product_category_id,
    description: props.product.description,
    price: props.product.price,
    stock: props.product.stock,
    is_unlimited_stock: Boolean(props.product.is_unlimited_stock),
    is_available: Boolean(props.product.is_available),
    is_preorder: Boolean(props.product.is_preorder),
    min_order: props.product.min_order,
    max_order: props.product.max_order || '',
    po_lead_time: props.product.po_lead_time || '',
    image: null,
});

const submitUpdate = () => {
    form.post(route('seller.products.update', props.product.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <SellerLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div>
                    <Link
                        :href="route('seller.products.index')"
                        class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 mb-1.5"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Kembali ke Daftar Produk
                    </Link>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                        Edit Menu Pre-Order: {{ product.name }}
                    </h1>
                </div>
            </div>

            <!-- Form Card -->
            <form @submit.prevent="submitUpdate" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Nama Menu / Produk *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                        />
                        <span v-if="form.errors.name" class="text-xs text-rose-600">{{ form.errors.name }}</span>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Kategori Menu *</label>
                        <select
                            v-model="form.product_category_id"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        >
                            <option value="">Pilih Kategori</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Harga Pre-Order (Rp) *</label>
                        <input
                            v-model="form.price"
                            type="number"
                            required
                            min="100"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Waktu Lead Time Penyiapan</label>
                        <input
                            v-model="form.po_lead_time"
                            type="text"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Minimal Pemesanan</label>
                        <input
                            v-model="form.min_order"
                            type="number"
                            min="1"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <!-- Stock Section -->
                    <div class="sm:col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">
                        <div class="flex items-center gap-2">
                            <input
                                id="unlimited"
                                type="checkbox"
                                v-model="form.is_unlimited_stock"
                                class="rounded text-emerald-700 focus:ring-emerald-600"
                            />
                            <label for="unlimited" class="text-xs font-bold text-slate-800">
                                Kuota Pre-Order Tanpa Batas (Unlimited)
                            </label>
                        </div>

                        <div v-if="!form.is_unlimited_stock" class="space-y-1 max-w-xs">
                            <label class="block text-xs font-bold text-slate-900">Jumlah Kuota / Porsi Tersedia</label>
                            <input
                                v-model="form.stock"
                                type="number"
                                min="0"
                                class="w-full text-xs rounded-xl border border-slate-200 bg-white p-2.5 focus:outline-none focus:border-emerald-600"
                            />
                        </div>
                    </div>

                    <div class="sm:col-span-2 space-y-2">
                        <label class="block text-xs font-bold text-slate-900">Foto Menu (Biarkan kosong jika tidak ingin mengganti)</label>
                        <div v-if="product.image" class="w-20 h-20 rounded-xl bg-slate-100 overflow-hidden border border-slate-200">
                            <img :src="product.image.startsWith('http') ? product.image : `/storage/${product.image}`" class="w-full h-full object-cover" />
                        </div>
                        <input
                            type="file"
                            @change="form.image = $event.target.files[0]"
                            accept="image/*"
                            class="w-full text-xs file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-800 text-slate-500 cursor-pointer border border-slate-200 rounded-xl p-2"
                        />
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Deskripsi Lengkap Menu *</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        ></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <Link :href="route('seller.products.index')" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Batal
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Perbarui Produk' }}
                    </button>
                </div>
            </form>
        </div>
    </SellerLayout>
</template>

