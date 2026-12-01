<script setup>
import { useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Layers,
    PlusCircle,
    Trash2,
    Tag,
    Store
} from 'lucide-vue-next';

const props = defineProps({
    productCategories: {
        type: Array,
        default: () => [],
    },
    storeCategories: {
        type: Array,
        default: () => [],
    },
});

const pCatForm = useForm({
    name: '',
    description: '',
});

const sCatForm = useForm({
    name: '',
    description: '',
});

const submitProductCat = () => {
    pCatForm.post(route('admin.categories.product.store'), {
        preserveScroll: true,
        onSuccess: () => pCatForm.reset(),
    });
};

const submitStoreCat = () => {
    sCatForm.post(route('admin.categories.store.store'), {
        preserveScroll: true,
        onSuccess: () => sCatForm.reset(),
    });
};

const deleteProductCat = (cat) => {
    if (confirm(`Hapus kategori produk "${cat.name}"?`)) {
        router.delete(route('admin.categories.product.destroy', cat.id), {
            preserveScroll: true,
        });
    }
};

const deleteStoreCat = (cat) => {
    if (confirm(`Hapus kategori toko "${cat.name}"?`)) {
        router.delete(route('admin.categories.store.destroy', cat.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-8">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <Layers class="w-6 h-6 text-purple-700" />
                    Manajemen Kategori Produk & Toko
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Atur pengelompokan menu makanan, minuman, dan klasifikasi jenis toko di kampus UIN SGD
                </p>
            </div>

            <!-- Two Column: Product Categories vs Store Categories -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                <!-- Left: Product Categories -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h2 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                            <Tag class="w-4 h-4 text-emerald-700" />
                            Kategori Menu & Produk ({{ productCategories.length }})
                        </h2>
                    </div>

                    <!-- Create Form -->
                    <form @submit.prevent="submitProductCat" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <span class="text-xs font-bold text-slate-800 block">Tambah Kategori Produk Baru</span>
                        <input
                            v-model="pCatForm.name"
                            type="text"
                            required
                            placeholder="Nama kategori (contoh: Minuman Dingin, Snack Gurih)"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-emerald-600 bg-white"
                        />
                        <button
                            type="submit"
                            :disabled="pCatForm.processing"
                            class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                        >
                            + Tambah Kategori
                        </button>
                    </form>

                    <!-- List -->
                    <div class="divide-y divide-slate-100">
                        <div
                            v-for="cat in productCategories"
                            :key="cat.id"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div>
                                <h4 class="font-bold text-slate-900">{{ cat.name }}</h4>
                                <span class="text-[10px] text-slate-400">{{ cat.products_count || 0 }} Menu Terdaftar</span>
                            </div>

                            <button
                                type="button"
                                @click="deleteProductCat(cat)"
                                class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg"
                                title="Hapus Kategori"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right: Store Categories -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h2 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                            <Store class="w-4 h-4 text-purple-700" />
                            Kategori Toko / Unit Usaha ({{ storeCategories.length }})
                        </h2>
                    </div>

                    <!-- Create Form -->
                    <form @submit.prevent="submitStoreCat" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <span class="text-xs font-bold text-slate-800 block">Tambah Kategori Toko Baru</span>
                        <input
                            v-model="sCatForm.name"
                            type="text"
                            required
                            placeholder="Nama kategori toko (contoh: Coffee Shop, Bakery, Kriya)"
                            class="w-full text-xs rounded-xl border border-slate-200 p-2.5 focus:outline-none focus:border-purple-600 bg-white"
                        />
                        <button
                            type="submit"
                            :disabled="sCatForm.processing"
                            class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors"
                        >
                            + Tambah Kategori Toko
                        </button>
                    </form>

                    <!-- List -->
                    <div class="divide-y divide-slate-100">
                        <div
                            v-for="cat in storeCategories"
                            :key="cat.id"
                            class="py-3 first:pt-0 flex items-center justify-between text-xs"
                        >
                            <div>
                                <h4 class="font-bold text-slate-900">{{ cat.name }}</h4>
                                <span class="text-[10px] text-slate-400">{{ cat.stores_count || 0 }} Toko Terdaftar</span>
                            </div>

                            <button
                                type="button"
                                @click="deleteStoreCat(cat)"
                                class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg"
                                title="Hapus Kategori Toko"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

