<script setup>
import { ref } from 'vue';
import { useForm, Link, Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Sparkles,
    Store,
    ShieldCheck,
    Upload,
    ArrowRight,
    MapPin,
    AlertCircle,
    UtensilsCrossed,
    GraduationCap,
    Clock,
    Phone,
    FileText,
    Image as ImageIcon
} from 'lucide-vue-next';

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    locations: {
        type: Array,
        default: () => [],
    },
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: '',
    type: 'student', // 'student' (Mahasiswa) or 'canteen' (Kantin UIN)
    store_category_id: '',
    campus_location_id: '',
    description: '',
    phone: props.user.phone || '',
    whatsapp_number: props.user.phone || '',
    booth_number: '',
    estimated_prep_time: '1 Hari Sebelum (H-1)',
    student_id_number: props.user.nim || '',
    notes: '',
    student_id_card: null,
    logo: null,
});

const ktmPreview = ref(null);
const logoPreview = ref(null);

const handleKtmUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.student_id_card = file;
        ktmPreview.value = URL.createObjectURL(file);
    }
};

const handleLogoUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const submitRegister = () => {
    form.post(route('store.register.post'), {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Pendaftaran Toko Baru - Smart Pre-Order UIN SGD" />

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
            <!-- Header -->
            <div class="text-center space-y-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                    <Sparkles class="w-3.5 h-3.5 text-emerald-700" />
                    Pusat Inkubator & Marketplace Kampus UIN SGD
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Pendaftaran Toko Pre-Order Baru
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed">
                    Daftarkan usaha Anda untuk mulai menerima pesanan Pre-Order (PO) dari ribuan mahasiswa dan dosen di lingkungan UIN Sunan Gunung Djati Bandung.
                </p>
            </div>

            <!-- Verification Process Banner -->
            <div class="rounded-2xl bg-gradient-to-r from-emerald-900 to-emerald-950 text-white p-5 shadow-sm">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-800 flex items-center justify-center shrink-0 text-white">
                        <ShieldCheck class="w-5 h-5 text-emerald-300" />
                    </div>
                    <div class="text-xs space-y-1">
                        <h4 class="font-bold text-emerald-100 text-sm">Alur Verifikasi Toko oleh Admin Utama</h4>
                        <p class="text-emerald-200/90 leading-relaxed text-[11px]">
                            Setiap pendaftaran toko baru akan diverifikasi oleh Administrator Kampus (Pusat Pengembangan Bisnis UIN SGD). Setelah disetujui, toko Anda akan berstatus <strong>Aktif</strong> dan Anda dapat langsung mengunggah produk serta menerima pesanan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <form @submit.prevent="submitRegister" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                <!-- Step 1: Store Category Selection -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-900">
                        1. Pilih Kategori Toko / Marketplace *
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Option: Student Marketplace -->
                        <div
                            @click="form.type = 'student'"
                            :class="[
                                'p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between group',
                                form.type === 'student'
                                    ? 'border-emerald-700 bg-emerald-50/60 ring-2 ring-emerald-700/20 shadow-xs'
                                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'
                            ]"
                        >
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
                                        <GraduationCap class="w-5 h-5" />
                                    </div>
                                    <span
                                        :class="[
                                            'w-4 h-4 rounded-full border-2 flex items-center justify-center',
                                            form.type === 'student' ? 'border-emerald-700 bg-emerald-700' : 'border-slate-300'
                                        ]"
                                    >
                                        <span v-if="form.type === 'student'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                </div>
                                <h3 class="font-bold text-xs text-slate-900">Wirausaha Mahasiswa</h3>
                                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                    Untuk mahasiswa UIN SGD yang memiliki usaha kuliner mandiri, snack box, minuman kemasan, atau produk kreatif.
                                </p>
                            </div>
                            <span class="inline-block mt-3 text-[10px] font-bold text-amber-800 bg-amber-100/70 px-2 py-0.5 rounded-md self-start">
                                Student Marketplace
                            </span>
                        </div>

                        <!-- Option: Canteen Store -->
                        <div
                            @click="form.type = 'canteen'"
                            :class="[
                                'p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between group',
                                form.type === 'canteen'
                                    ? 'border-emerald-700 bg-emerald-50/60 ring-2 ring-emerald-700/20 shadow-xs'
                                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'
                            ]"
                        >
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                                        <UtensilsCrossed class="w-5 h-5" />
                                    </div>
                                    <span
                                        :class="[
                                            'w-4 h-4 rounded-full border-2 flex items-center justify-center',
                                            form.type === 'canteen' ? 'border-emerald-700 bg-emerald-700' : 'border-slate-300'
                                        ]"
                                    >
                                        <span v-if="form.type === 'canteen'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                </div>
                                <h3 class="font-bold text-xs text-slate-900">Kantin Resmi UIN SGD</h3>
                                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                    Untuk pengelola kios tetap yang beroperasi di area pujasera kantin gedung kampus UIN Bandung.
                                </p>
                            </div>
                            <span class="inline-block mt-3 text-[10px] font-bold text-emerald-800 bg-emerald-100/70 px-2 py-0.5 rounded-md self-start">
                                UIN Canteen Marketplace
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Store Information -->
                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-900">
                        2. Informasi Identitas Toko
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Store Name -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Nama Toko / Kios *</label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="Contoh: Rifqi Food / Kedai Kampus / Sweet Corner"
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                            />
                            <span v-if="form.errors.name" class="text-xs text-rose-600">{{ form.errors.name }}</span>
                        </div>

                        <!-- Store Category (Food/Drink/Snack) -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Kategori Menu / Produk *</label>
                            <select
                                v-model="form.store_category_id"
                                required
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            >
                                <option value="">-- Pilih Kategori Menu --</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                    {{ cat.name }}
                                </option>
                            </select>
                            <span v-if="form.errors.store_category_id" class="text-xs text-rose-600">{{ form.errors.store_category_id }}</span>
                        </div>

                        <!-- Campus Location -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Lokasi Gedung Kampus *
                            </label>
                            <select
                                v-model="form.campus_location_id"
                                required
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            >
                                <option value="">-- Pilih Area / Gedung Kampus --</option>
                                <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                                    {{ loc.name }} ({{ loc.building_name }})
                                </option>
                            </select>
                            <span v-if="form.errors.campus_location_id" class="text-xs text-rose-600">{{ form.errors.campus_location_id }}</span>
                        </div>

                        <!-- Stand Number / Pickup Point -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor Stand / Booth / Titik Pengambilan *
                            </label>
                            <input
                                v-model="form.booth_number"
                                type="text"
                                required
                                placeholder="Contoh: Kios No. 04 / Stand Depan GSG / Lobi Saintek"
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            />
                        </div>

                        <!-- Prep Time -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Estimasi Waktu Penyiapan PO *</label>
                            <input
                                v-model="form.estimated_prep_time"
                                type="text"
                                required
                                placeholder="Contoh: 30 Menit / PO H-1 Siap Jam 12.00"
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            />
                        </div>

                        <!-- Phone -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Nomor Telepon Toko *</label>
                            <input
                                v-model="form.phone"
                                type="text"
                                required
                                placeholder="081234567890"
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            />
                        </div>

                        <!-- WhatsApp -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Nomor WhatsApp Pelanggan *</label>
                            <input
                                v-model="form.whatsapp_number"
                                type="text"
                                required
                                placeholder="081234567890"
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            />
                        </div>

                        <!-- Description -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Deskripsi Singkat Toko & Menu Unggulan *</label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                required
                                placeholder="Jelaskan jenis makanan/minuman yang dijual, keunggulan menu, dan komitmen penyiapan pre-order Anda..."
                                class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-emerald-600"
                            ></textarea>
                            <span v-if="form.errors.description" class="text-xs text-rose-600">{{ form.errors.description }}</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Verification Documents -->
                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-900">
                        3. Dokumen & Legalitas Verifikasi Admin
                    </label>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Student NIM or Canteen Permit -->
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    {{ form.type === 'student' ? 'Nomor Induk Mahasiswa (NIM) *' : 'Nomor Identitas / Izin Kios *' }}
                                </label>
                                <input
                                    v-model="form.student_id_number"
                                    type="text"
                                    required
                                    :placeholder="form.type === 'student' ? 'Contoh: 1217050001' : 'Contoh: KIOS-GSG-04 / KTP Pengelola'"
                                    class="w-full text-xs rounded-xl border border-slate-200 bg-white p-3 focus:outline-none focus:border-emerald-600"
                                />
                            </div>

                            <!-- Upload Document (KTM / Izin) -->
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    {{ form.type === 'student' ? 'Upload Foto Kartu Mahasiswa (KTM) *' : 'Upload Foto Kios / Surat Izin' }}
                                </label>
                                <input
                                    type="file"
                                    @change="handleKtmUpload"
                                    accept="image/*"
                                    class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 text-slate-500 cursor-pointer"
                                />
                                <span v-if="ktmPreview" class="text-[10px] text-emerald-700 font-semibold block mt-1">✓ Berkas terpilih</span>
                            </div>
                        </div>

                        <!-- Upload Store Logo / Banner -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Logo / Foto Profil Toko (Opsional)</label>
                            <input
                                type="file"
                                @change="handleLogoUpload"
                                accept="image/*"
                                class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 text-slate-500 cursor-pointer"
                            />
                        </div>

                        <!-- Additional Notes -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Catatan Tambahan untuk Admin (Opsional)</label>
                            <input
                                v-model="form.notes"
                                type="text"
                                placeholder="Informasi tambahan untuk mempercepat proses peninjauan..."
                                class="w-full text-xs rounded-xl border border-slate-200 bg-white p-2.5 focus:outline-none focus:border-emerald-600"
                            />
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <Link :href="route('dashboard')" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Batal
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-emerald-800 hover:bg-emerald-700 active:bg-emerald-900 text-white font-bold text-xs shadow-md transition-all hover:scale-102 disabled:opacity-50"
                    >
                        <span>{{ form.processing ? 'Mengirim Pendaftaran...' : 'Ajukan Pendaftaran Toko' }}</span>
                        <ArrowRight class="w-4 h-4" />
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
