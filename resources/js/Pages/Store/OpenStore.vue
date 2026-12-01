<script setup>
import { ref, computed } from 'vue';
import { useForm, Link, Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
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
    Image as ImageIcon,
    Building2,
    CheckCircle2,
    HelpCircle,
    X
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
    previousApplication: {
        type: Object,
        default: null,
    },
});

// Prefill form values from previous application if available
const prev = props.previousApplication || {};
const prevAdd = prev.additional_data || {};

const form = useForm({
    seller_type: prev.seller_type || 'seller_student', // 'seller_store' (Kantin) or 'seller_student' (Mahasiswa)
    store_name: prev.store_name || '',
    store_category_id: prev.store_category_id || (props.categories[0]?.id || ''),
    campus_location_id: prev.campus_location_id || (props.locations[0]?.id || ''),
    custom_location: prevAdd.custom_location || '',
    booth_number: prev.booth_number || '',
    description: prev.description || '',
    whatsapp: prev.whatsapp || props.user.phone || '',
    phone: prev.phone || props.user.phone || '',
    prep_time: prevAdd.prep_time || '1 Hari Sebelum (H-1)',
    logo: null,
    // Student specific
    student_name: prevAdd.student_name || props.user.name || '',
    nim: prevAdd.nim || props.user.nim || '',
    major: prevAdd.major || props.user.major || '',
    faculty: prevAdd.faculty || '',
    student_id_card: null,
});

const logoPreview = ref(null);
const ktmPreview = ref(null);
const showConfirmModal = ref(false);

const selectedLocationName = computed(() => {
    const loc = props.locations.find(l => l.id === form.campus_location_id);
    return loc ? loc.name : '-';
});

const selectedCategoryName = computed(() => {
    const cat = props.categories.find(c => c.id === form.store_category_id);
    return cat ? cat.name : '-';
});

const handleLogoUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const handleKtmUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.student_id_card = file;
        ktmPreview.value = URL.createObjectURL(file);
    }
};

const isWhatsAppValid = computed(() => {
    if (!form.whatsapp) return false;
    return /^(\+62|62|0)8[1-9][0-9]{6,12}$/.test(form.whatsapp.trim());
});

const openConfirmModal = () => {
    // Basic client validation check before opening modal
    if (!form.store_name || !form.store_category_id || !form.description || !form.whatsapp || !form.booth_number) {
        alert('Mohon lengkapi seluruh kolom formulir bertanda bintang (*) sebelum melanjutkan.');
        return;
    }
    if (form.seller_type === 'seller_store' && !form.campus_location_id) {
        alert('Mohon pilih area lokasi kantin kampus (Kantin Merah, Kantin Kampus 1, atau Kantin Kampus 2).');
        return;
    }
    if (form.seller_type === 'seller_student' && !form.custom_location) {
        alert('Mohon isi area / lokasi kampus untuk toko mahasiswa.');
        return;
    }
    if (form.seller_type === 'seller_student' && (!form.nim || !form.major || !form.faculty)) {
        alert('Mohon lengkapi data mahasiswa (NIM, Program Studi, Fakultas) untuk pendaftaran Toko Mahasiswa.');
        return;
    }
    showConfirmModal.value = true;
};

const submitApplication = () => {
    form.post(route('open-store.store'), {
        forceFormData: true,
        onSuccess: () => {
            showConfirmModal.value = false;
        },
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Buka Toko Baru - Smart Pre-Order UIN SGD" />

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl shadow-emerald-950/20 relative overflow-hidden">
                <div class="relative z-10 space-y-2 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                        <Store class="w-3.5 h-3.5" />
                        Pendaftaran Toko & Seller Baru
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Ajukan Pembukaan Toko Pre-Order
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed">
                        Mulai berwirausaha atau daftarkan kios kantin Anda di lingkungan UIN Sunan Gunung Djati Bandung. Formulir ini akan diverifikasi oleh Super Admin sebelum toko Anda resmi beroperasi.
                    </p>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-emerald-600/10 rounded-full blur-2xl pointer-events-none"></div>
            </div>

            <!-- Previous Rejection Alert (If Re-applying) -->
            <div
                v-if="previousApplication && previousApplication.status === 'rejected'"
                class="p-5 bg-rose-50 border-2 border-rose-200 rounded-3xl space-y-2"
            >
                <div class="flex items-center gap-2 text-rose-900 font-bold text-sm">
                    <AlertCircle class="w-5 h-5 text-rose-600 shrink-0" />
                    <span>Catatan Perbaikan dari Super Admin:</span>
                </div>
                <p class="text-xs text-rose-800 leading-relaxed bg-white p-3.5 rounded-2xl border border-rose-200">
                    "{{ previousApplication.rejection_reason || 'Mohon perbaiki data dan kelengkapan identitas toko.' }}"
                </p>
                <p class="text-[11px] text-rose-700">
                    Silakan perbaiki kolom yang belum sesuai pada formulir di bawah, lalu kirim ulang pengajuan Anda.
                </p>
            </div>

            <!-- Main Form Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-8">
                <!-- Step 1: Select Store Category -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center">1</span>
                        <h2 class="text-base font-bold text-slate-900">Pilih Kategori Toko yang Diajukan</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Option A: Toko Mahasiswa -->
                        <div
                            @click="form.seller_type = 'seller_student'"
                            :class="[
                                'p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between relative',
                                form.seller_type === 'seller_student'
                                    ? 'border-purple-600 bg-purple-50/50 shadow-md ring-2 ring-purple-600/20'
                                    : 'border-slate-200 hover:border-slate-300 bg-white'
                            ]"
                        >
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                                        <GraduationCap class="w-5 h-5" />
                                    </div>
                                    <span
                                        v-if="form.seller_type === 'seller_student'"
                                        class="px-2 py-0.5 rounded-full bg-purple-600 text-white text-[10px] font-bold"
                                    >
                                        Dipilih
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900">Toko Wirausaha Mahasiswa</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Diperuntukkan bagi mahasiswa aktif UIN SGD yang memiliki usaha kuliner, snack, merchandise, atau produk kreatif kampus.
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-purple-100 flex items-center gap-1.5 text-[11px] text-purple-700 font-semibold">
                                <ShieldCheck class="w-3.5 h-3.5" />
                                <span>Verifikasi: NIM, Fakultas, & Kartu Tanda Mahasiswa (KTM)</span>
                            </div>
                        </div>

                        <!-- Option B: Toko Umum / Kantin -->
                        <div
                            @click="form.seller_type = 'seller_store'"
                            :class="[
                                'p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between relative',
                                form.seller_type === 'seller_store'
                                    ? 'border-emerald-600 bg-emerald-50/50 shadow-md ring-2 ring-emerald-600/20'
                                    : 'border-slate-200 hover:border-slate-300 bg-white'
                            ]"
                        >
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <UtensilsCrossed class="w-5 h-5" />
                                    </div>
                                    <span
                                        v-if="form.seller_type === 'seller_store'"
                                        class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold"
                                    >
                                        Dipilih
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900">Toko Umum / Kios Kantin UIN</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Diperuntukkan bagi pengelola kios resmi kantin kampus di lingkungan UIN SGD Bandung (Kantin Tarbiyah, Sains, Kopma, dll).
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center gap-1.5 text-[11px] text-emerald-800 font-semibold">
                                <ShieldCheck class="w-3.5 h-3.5" />
                                <span>Verifikasi: Pengelola Kios Resmi Lingkungan Kampus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Store Information -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center">2</span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Profil Toko</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Store Name -->
                        <div class="md:col-span-2">
                            <InputLabel for="store_name" value="Nama Toko *" class="text-xs font-bold text-slate-700" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <Store class="w-4 h-4" />
                                </div>
                                <TextInput
                                    id="store_name"
                                    type="text"
                                    v-model="form.store_name"
                                    placeholder="Contoh: Kopi Sudut Kampus, Risoles Mayo Mahasiswa"
                                    class="pl-9 w-full text-xs rounded-xl"
                                    required
                                />
                            </div>
                            <InputError class="mt-1" :message="form.errors.store_name" />
                        </div>

                        <!-- Store Category -->
                        <div>
                            <InputLabel for="store_category_id" value="Kategori Produk *" class="text-xs font-bold text-slate-700" />
                            <select
                                id="store_category_id"
                                v-model="form.store_category_id"
                                class="mt-1 block w-full rounded-xl border-slate-300 text-xs shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                                required
                            >
                                <option value="" disabled>Pilih Kategori Produk</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                    {{ cat.name }}
                                </option>
                            </select>
                            <InputError class="mt-1" :message="form.errors.store_category_id" />
                        </div>

                        <!-- Campus Location: Dynamic based on Category (Dropdown for Canteen, Text input for Student) -->
                        <div>
                            <!-- Case A: Toko Umum / Kios Kantin (Menggunakan Dropdown Kantin Merah, Kantin Kampus 1, Kantin Kampus 2) -->
                            <div v-if="form.seller_type === 'seller_store'">
                                <InputLabel for="campus_location_id" value="Area / Lokasi Kantin *" class="text-xs font-bold text-slate-700" />
                                <div class="relative mt-1">
                                    <select
                                        id="campus_location_id"
                                        v-model="form.campus_location_id"
                                        class="block w-full rounded-xl border-slate-300 text-xs shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                                        required
                                    >
                                        <option value="" disabled>Pilih Lokasi Kantin</option>
                                        <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                                            {{ loc.name }}
                                        </option>
                                    </select>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">
                                    Pilih area kantin resmi: Kantin Merah, Kantin Kampus 1, atau Kantin Kampus 2.
                                </p>
                                <InputError class="mt-1" :message="form.errors.campus_location_id" />
                            </div>

                            <!-- Case B: Toko Wirausaha Mahasiswa (TIDAK MENGGUNAKAN DROPDOWN - Input Teks Bebas) -->
                            <div v-else>
                                <InputLabel for="custom_location" value="Area / Lokasi Kampus *" class="text-xs font-bold text-slate-700" />
                                <div class="relative mt-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                        <MapPin class="w-4 h-4" />
                                    </div>
                                    <TextInput
                                        id="custom_location"
                                        type="text"
                                        v-model="form.custom_location"
                                        placeholder="Contoh: Seluruh Kampus 1 & 2, Gedung FST, Fakultas Tarbiyah"
                                        class="pl-9 w-full text-xs rounded-xl"
                                        required
                                    />
                                </div>
                                <p class="text-[10px] text-purple-700 font-medium mt-1">
                                    💡 Toko mahasiswa dapat melayani pesanan antar gedung atau area kampus manapun.
                                </p>
                                <InputError class="mt-1" :message="form.errors.custom_location" />
                            </div>
                        </div>

                        <!-- Booth Number / Pickup Point -->
                        <div>
                            <InputLabel
                                for="booth_number"
                                :value="form.seller_type === 'seller_store' ? 'Nomor Kios / Stand Kantin *' : 'Titik Temu Pengambilan PO (COD / Stand) *'"
                                class="text-xs font-bold text-slate-700"
                            />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <MapPin class="w-4 h-4" />
                                </div>
                                <TextInput
                                    id="booth_number"
                                    type="text"
                                    v-model="form.booth_number"
                                    :placeholder="form.seller_type === 'seller_store' ? 'Contoh: Kios No. 04, Stand Minuman B-02' : 'Contoh: Lobi FST Lt. 1, Gazebo Tarbiyah, atau Depan Kelas'"
                                    class="pl-9 w-full text-xs rounded-xl"
                                    required
                                />
                            </div>
                            <InputError class="mt-1" :message="form.errors.booth_number" />
                        </div>

                        <!-- Prep Time -->
                        <div>
                            <InputLabel for="prep_time" value="Estimasi Waktu Penyiapan Menu PO *" class="text-xs font-bold text-slate-700" />
                            <select
                                id="prep_time"
                                v-model="form.prep_time"
                                class="mt-1 block w-full rounded-xl border-slate-300 text-xs shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                            >
                                <option value="15-30 Menit">15 - 30 Menit (Langsung Siap)</option>
                                <option value="30-60 Menit">30 - 60 Menit</option>
                                <option value="1 Hari Sebelum (H-1)">1 Hari Sebelum (H-1 Pre-Order)</option>
                                <option value="2 Hari Sebelum (H-2)">2 Hari Sebelum (H-2)</option>
                                <option value="Jadwal Mingguan / Batch">Jadwal Mingguan / Batch Khusus</option>
                            </select>
                        </div>

                        <!-- WhatsApp Number -->
                        <div class="md:col-span-2">
                            <div class="flex items-center justify-between">
                                <InputLabel for="whatsapp" value="Nomor WhatsApp Toko *" class="text-xs font-bold text-slate-700" />
                                <span
                                    v-if="form.whatsapp"
                                    :class="[
                                        'text-[10px] font-bold px-2 py-0.5 rounded-full',
                                        isWhatsAppValid ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'
                                    ]"
                                >
                                    {{ isWhatsAppValid ? '✓ Format Sesuai' : 'Format contoh: 08123456789' }}
                                </span>
                            </div>
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <Phone class="w-4 h-4" />
                                </div>
                                <TextInput
                                    id="whatsapp"
                                    type="text"
                                    v-model="form.whatsapp"
                                    placeholder="08123456789 atau 628123456789"
                                    class="pl-9 w-full text-xs rounded-xl"
                                    required
                                />
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">
                                Nomor WhatsApp aktif ini akan digunakan pembeli untuk konfirmasi pesanan PO secara langsung.
                            </p>
                            <InputError class="mt-1" :message="form.errors.whatsapp" />
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Deskripsi Toko & Menu Unggulan *" class="text-xs font-bold text-slate-700" />
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                placeholder="Jelaskan menu apa saja yang Anda sediakan, keunggulan, jadwal PO buka/tutup, dan ketentuan pengambilan..."
                                class="mt-1 block w-full rounded-2xl border-slate-300 text-xs shadow-xs focus:border-emerald-500 focus:ring-emerald-500 p-3"
                                required
                            ></textarea>
                            <InputError class="mt-1" :message="form.errors.description" />
                        </div>

                        <!-- Store Logo Upload -->
                        <div class="md:col-span-2">
                            <InputLabel value="Logo atau Foto Profil Toko (Opsional)" class="text-xs font-bold text-slate-700" />
                            <div class="mt-1 flex items-center gap-4 p-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50/50">
                                <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                    <img v-if="logoPreview" :src="logoPreview" class="w-full h-full object-cover" />
                                    <ImageIcon v-else class="w-6 h-6 text-slate-300" />
                                </div>
                                <div class="space-y-1">
                                    <label class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition-colors shadow-xs">
                                        <Upload class="w-3.5 h-3.5" />
                                        <span>Unggah Logo Toko</span>
                                        <input type="file" @change="handleLogoUpload" accept="image/*" class="hidden" />
                                    </label>
                                    <p class="text-[10px] text-slate-400">Format JPG, PNG, WEBP. Maks 2MB.</p>
                                </div>
                            </div>
                            <InputError class="mt-1" :message="form.errors.logo" />
                        </div>
                    </div>
                </div>

                <!-- Step 3: Student Identity (Only for Toko Mahasiswa) -->
                <div v-if="form.seller_type === 'seller_student'" class="space-y-4 p-5 bg-purple-50/50 rounded-2xl border border-purple-100">
                    <div class="flex items-center gap-2 pb-2 border-b border-purple-200/60">
                        <span class="w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs flex items-center justify-center">3</span>
                        <h2 class="text-base font-bold text-purple-950">Data Identitas Mahasiswa UIN SGD</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Student Name -->
                        <div>
                            <InputLabel for="student_name" value="Nama Lengkap Mahasiswa *" class="text-xs font-bold text-slate-700" />
                            <TextInput
                                id="student_name"
                                type="text"
                                v-model="form.student_name"
                                placeholder="Sesuai Kartu Tanda Mahasiswa"
                                class="mt-1 w-full text-xs rounded-xl"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.student_name" />
                        </div>

                        <!-- NIM -->
                        <div>
                            <InputLabel for="nim" value="Nomor Induk Mahasiswa (NIM) *" class="text-xs font-bold text-slate-700" />
                            <TextInput
                                id="nim"
                                type="text"
                                v-model="form.nim"
                                placeholder="Contoh: 1217050000"
                                class="mt-1 w-full text-xs rounded-xl"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.nim" />
                        </div>

                        <!-- Program Studi -->
                        <div>
                            <InputLabel for="major" value="Program Studi / Jurusan *" class="text-xs font-bold text-slate-700" />
                            <TextInput
                                id="major"
                                type="text"
                                v-model="form.major"
                                placeholder="Contoh: Teknik Informatika"
                                class="mt-1 w-full text-xs rounded-xl"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.major" />
                        </div>

                        <!-- Fakultas -->
                        <div>
                            <InputLabel for="faculty" value="Fakultas *" class="text-xs font-bold text-slate-700" />
                            <TextInput
                                id="faculty"
                                type="text"
                                v-model="form.faculty"
                                placeholder="Contoh: Sains dan Teknologi"
                                class="mt-1 w-full text-xs rounded-xl"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.faculty" />
                        </div>

                        <!-- KTM Upload -->
                        <div class="md:col-span-2">
                            <InputLabel value="Foto Kartu Tanda Mahasiswa (KTM) *" class="text-xs font-bold text-slate-700" />
                            <div class="mt-1 flex items-center gap-4 p-4 rounded-2xl border border-dashed border-purple-200 bg-white">
                                <div class="w-20 h-14 rounded-xl bg-purple-50 border border-purple-100 flex items-center justify-center overflow-hidden shrink-0">
                                    <img v-if="ktmPreview" :src="ktmPreview" class="w-full h-full object-cover" />
                                    <GraduationCap v-else class="w-6 h-6 text-purple-300" />
                                </div>
                                <div class="space-y-1">
                                    <label class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-600 text-white text-xs font-bold hover:bg-purple-700 transition-colors shadow-xs">
                                        <Upload class="w-3.5 h-3.5" />
                                        <span>Unggah Foto KTM</span>
                                        <input type="file" @change="handleKtmUpload" accept="image/*" class="hidden" />
                                    </label>
                                    <p class="text-[10px] text-slate-400">Pastikan nama dan NIM terlihat jelas untuk verifikasi Super Admin.</p>
                                </div>
                            </div>
                            <InputError class="mt-1" :message="form.errors.student_id_card" />
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <Link
                        :href="route('home')"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors"
                    >
                        Batal
                    </Link>

                    <button
                        type="button"
                        @click="openConfirmModal"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-emerald-800 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-950/10 hover:shadow-lg transition-all"
                    >
                        <span>Tinjau & Kirim Pengajuan</span>
                        <ArrowRight class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Confirmation Preview Modal -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showConfirmModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
            >
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                                <Store class="w-4 h-4" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900">Konfirmasi Pengajuan Toko</h3>
                                <p class="text-[10px] text-slate-500">Periksa kembali data Anda sebelum diteruskan ke Super Admin</p>
                            </div>
                        </div>
                        <button @click="showConfirmModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="space-y-3 text-xs bg-slate-50 p-4 rounded-2xl border border-slate-200/80">
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">Jenis Toko:</span>
                            <span class="font-bold text-slate-900">
                                {{ form.seller_type === 'seller_store' ? 'Toko Umum (Kantin UIN SGD)' : 'Toko Wirausaha Mahasiswa' }}
                            </span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">Kategori Produk:</span>
                            <span class="font-bold text-slate-900">{{ selectedCategoryName }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">Nama Toko:</span>
                            <span class="font-bold text-slate-900">{{ form.store_name }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">Area / Lokasi:</span>
                            <span class="font-bold text-slate-900">
                                {{ form.seller_type === 'seller_store' ? selectedLocationName : form.custom_location }}
                            </span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">{{ form.seller_type === 'seller_store' ? 'Stand Kantin:' : 'Titik Temu PO:' }}</span>
                            <span class="font-bold text-slate-900">{{ form.booth_number }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">WhatsApp Toko:</span>
                            <span class="font-bold text-emerald-800">{{ form.whatsapp }}</span>
                        </div>
                        <div v-if="form.seller_type === 'seller_student'" class="flex justify-between py-1 border-b border-slate-200/60">
                            <span class="text-slate-500">Identitas Mahasiswa:</span>
                            <span class="font-bold text-purple-900">{{ form.nim }} &bull; {{ form.major }}</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Dengan mengirimkan pengajuan ini, status toko Anda akan menjadi <span class="font-bold text-amber-600">Pending</span> dan diverifikasi oleh Super Admin. Anda tetap dapat menggunakan akun untuk berbelanja selama menunggu persetujuan.
                    </p>

                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="button"
                            @click="showConfirmModal = false"
                            class="w-1/2 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition-colors"
                        >
                            Ubah Data
                        </button>

                        <button
                            type="button"
                            @click="submitApplication"
                            :disabled="form.processing"
                            class="w-1/2 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-1.5 disabled:opacity-50"
                        >
                            <span v-if="form.processing">Mengirim...</span>
                            <span v-else>Kirim Pengajuan</span>
                            <ArrowRight v-if="!form.processing" class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </AppLayout>
</template>

