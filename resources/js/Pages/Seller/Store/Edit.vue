<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import SellerLayout from '@/Layouts/SellerLayout.vue';
import {
    Store,
    Save,
    Upload,
    Clock,
    MapPin
} from 'lucide-vue-next';

const props = defineProps({
    store: {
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
});

const form = useForm({
    name: props.store.name,
    description: props.store.description || '',
    phone: props.store.phone || '',
    whatsapp_number: props.store.whatsapp_number || '',
    booth_number: props.store.booth_number || '',
    campus_location_id: props.store.campus_location_id || '',
    estimated_prep_time: props.store.estimated_prep_time || '30 - 45 Menit',
    po_batch_info: props.store.po_batch_info || '',
    logo: null,
    banner: null,
});

const submitUpdate = () => {
    form.post(route('seller.store.update'), {
        forceFormData: true,
    });
};
</script>

<template>
    <SellerLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <Store class="w-6 h-6 text-emerald-700" />
                    Profil Toko & Pengaturan Pre-Order
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Sesuaikan informasi stan, kontak WhatsApp pemesanan, dan jadwal penyiapan menu
                </p>
            </div>

            <!-- Form Card -->
            <form @submit.prevent="submitUpdate" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Nama Toko *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                        />
                        <span v-if="form.errors.name" class="text-xs text-rose-600">{{ form.errors.name }}</span>
                    </div>

                    <div v-if="store.type === 'canteen'" class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Lokasi Pujasera Kantin</label>
                        <select
                            v-model="form.campus_location_id"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        >
                            <option value="">Pilih Lokasi</option>
                            <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                                {{ loc.name }} ({{ loc.building_name }})
                            </option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Nomor Stand / Meja / Kios</label>
                        <input
                            v-model="form.booth_number"
                            type="text"
                            placeholder="Contoh: Kios No. 04 / Stand Depan Gazebo"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">No. Telepon</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">No. WhatsApp Pesanan</label>
                        <input
                            v-model="form.whatsapp_number"
                            type="text"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Estimasi Waktu Penyiapan</label>
                        <input
                            v-model="form.estimated_prep_time"
                            type="text"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Informasi Jadwal Batch PO</label>
                        <input
                            v-model="form.po_batch_info"
                            type="text"
                            placeholder="Contoh: Batch Siang Ambil Jam 12.00"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        />
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Logo / Foto Profil Toko</label>
                        <input
                            type="file"
                            @change="form.logo = $event.target.files[0]"
                            accept="image/*"
                            class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-800 text-slate-500 cursor-pointer border border-slate-200 rounded-xl p-2"
                        />
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-900">Deskripsi Toko *</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            required
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                        ></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition-colors disabled:opacity-50"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </SellerLayout>
</template>

