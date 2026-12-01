<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import StoreCard from '@/Components/StoreCard.vue';
import {
    Store,
    Sparkles,
    Clock,
    ShieldCheck,
    MessageSquare,
    ShoppingBag,
    ArrowRight,
    MapPin,
    CheckCircle2,
    Utensils,
    Coffee,
    ChevronRight,
    Award
} from 'lucide-vue-next';

defineProps({
    canteenStores: {
        type: Array,
        default: () => [],
    },
    studentStores: {
        type: Array,
        default: () => [],
    },
    featuredProducts: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
    locations: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({}),
    },
});
</script>

<template>
    <AppLayout title="Smart Pre-Ordering System - Marketplace Kampus UIN SGD Bandung">
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-b from-emerald-950 via-emerald-900 to-emerald-800 text-white pt-12 pb-24 md:py-24">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#2E8B68_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-emerald-300/10 blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Left: Hero Headline & CTA -->
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-600/50 text-emerald-200 text-xs font-semibold backdrop-blur-md">
                            <Award class="w-3.5 h-3.5 text-emerald-300" />
                            <span>Pusat Inovasi & Wirausaha Kampus UIN Sunan Gunung Djati Bandung</span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                            Pesan Makanan & Belanja Kampus
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-200 via-teal-100 to-emerald-400">
                                Lebih Cepat Tanpa Antre
                            </span>
                        </h1>

                        <p class="text-sm sm:text-base text-emerald-100/90 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Smart Pre-Ordering System mempermudah civitas akademika UIN SGD memesan menu kantin favorit serta mendukung kemandirian produk bisnis mahasiswa melalui sistem Pre-Order terjadwal.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                            <Link
                                :href="route('marketplace.canteen')"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-white text-emerald-900 font-bold text-sm shadow-xl shadow-emerald-950/20 hover:bg-emerald-50 hover:scale-105 transition-all duration-200"
                            >
                                <Store class="w-4 h-4 text-emerald-700" />
                                Pesan di Kantin UIN
                            </Link>

                            <Link
                                :href="route('marketplace.student')"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-700/80 hover:bg-emerald-700 text-white font-bold text-sm border border-emerald-500/50 backdrop-blur-md hover:scale-105 transition-all duration-200"
                            >
                                <Sparkles class="w-4 h-4 text-amber-300" />
                                Student Marketplace
                            </Link>
                        </div>

                        <!-- Mini Highlights Ticker -->
                        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-emerald-700/50 text-left">
                            <div>
                                <span class="block text-2xl font-black text-white">{{ stats.total_stores || 6 }}+</span>
                                <span class="text-xs text-emerald-200/80">Kios & Toko Aktif</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-black text-white">{{ stats.total_products || 20 }}+</span>
                                <span class="text-xs text-emerald-200/80">Pilihan Menu PO</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-black text-white">100%</span>
                                <span class="text-xs text-emerald-200/80">Terverifikasi Kampus</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Two Marketplace Gateway Cards -->
                    <div class="lg:col-span-5 space-y-4">
                        <!-- Card 1: UIN Canteen Marketplace -->
                        <Link
                            :href="route('marketplace.canteen')"
                            class="group block p-6 rounded-3xl bg-white/10 hover:bg-white/15 border border-white/20 backdrop-blur-md transition-all duration-300 hover:shadow-2xl hover:border-emerald-300/60"
                        >
                            <div class="flex items-start justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-600 flex items-center justify-center text-white shadow-lg shadow-emerald-950/30 group-hover:scale-110 transition-transform">
                                    <Store class="w-6 h-6 text-white" />
                                </div>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                                    Pujasera Kampus
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-white mt-4 flex items-center gap-2 group-hover:text-emerald-200 transition-colors">
                                UIN Canteen Marketplace
                                <ChevronRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                            </h3>
                            <p class="text-xs text-emerald-100/80 mt-1.5 leading-relaxed">
                                Pesan menu sarapan dan makan siang dari kios GSG, Rektorat, Saintek, dan SC. Makanan siap diambil begitu jam istirahat dimulai.
                            </p>
                            <div class="mt-4 flex items-center gap-3 text-xs text-emerald-300 font-semibold">
                                <span>Kedai Kampus</span> &bull; <span>Kopi Sudut</span> &bull; <span>Bu Euis</span>
                            </div>
                        </Link>

                        <!-- Card 2: Student Marketplace -->
                        <Link
                            :href="route('marketplace.student')"
                            class="group block p-6 rounded-3xl bg-white/10 hover:bg-white/15 border border-white/20 backdrop-blur-md transition-all duration-300 hover:shadow-2xl hover:border-amber-300/60"
                        >
                            <div class="flex items-start justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-white shadow-lg shadow-amber-950/30 group-hover:scale-110 transition-transform">
                                    <Sparkles class="w-6 h-6 text-white" />
                                </div>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/20 text-amber-200 border border-amber-300/30">
                                    Karya Mahasiswa
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-white mt-4 flex items-center gap-2 group-hover:text-amber-200 transition-colors">
                                Student Marketplace
                                <ChevronRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                            </h3>
                            <p class="text-xs text-emerald-100/80 mt-1.5 leading-relaxed">
                                Platform wirausaha kreatif mahasiswa UIN SGD: Rice bowl higienis, aneka bakery & dessert box, merchandise prodi, hingga kriya kampus.
                            </p>
                            <div class="mt-4 flex items-center gap-3 text-xs text-amber-300 font-semibold">
                                <span>Rifqi Food</span> &bull; <span>Sweet Corner</span> &bull; <span>Kreasi Mahasiswa</span>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Strip -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
            <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-900/5 border border-slate-200/80 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                <Link
                    v-for="cat in categories"
                    :key="cat.id"
                    :href="route('marketplace.products', { category_id: cat.id })"
                    class="flex items-center gap-3 p-3 rounded-2xl hover:bg-emerald-50/70 border border-transparent hover:border-emerald-200 transition-all group"
                >
                    <div class="w-10 h-10 rounded-xl bg-emerald-100/70 text-emerald-800 flex items-center justify-center shrink-0 group-hover:bg-emerald-700 group-hover:text-white transition-colors">
                        <Utensils class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-xs font-bold text-slate-800 group-hover:text-emerald-800 truncate">{{ cat.name }}</h4>
                        <span class="text-[11px] text-slate-400 block">{{ cat.products_count || 0 }} Menu</span>
                    </div>
                </Link>
            </div>
        </section>

        <!-- Section: Featured Pre-Order Menu -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Paling Diminati</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                        Menu Pre-Order Terpopuler Kampus
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Pilihan menu favorit mahasiswa dan dosen yang selalu dipesan setiap hari</p>
                </div>

                <Link
                    :href="route('marketplace.products')"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline"
                >
                    Lihat Semua Menu PO
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <ProductCard
                    v-for="product in featuredProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </section>

        <!-- Section: UIN Canteen Stores Highlight -->
        <section class="bg-emerald-50/50 border-y border-emerald-100/80 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
                            <Store class="w-3.5 h-3.5" />
                            Kios Resmi Kampus
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                            Pujasera Kantin UIN Sunan Gunung Djati
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Kantin Gedung GSG, Belakang Rektorat, Fakultas Saintek, dan Student Center</p>
                    </div>

                    <Link
                        :href="route('marketplace.canteen')"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline"
                    >
                        Jelajahi Semua Kantin
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <StoreCard
                        v-for="store in canteenStores"
                        :key="store.id"
                        :store="store"
                    />
                </div>
            </div>
        </section>

        <!-- Section: Student Marketplace Highlight -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 mb-2">
                        <Sparkles class="w-3.5 h-3.5" />
                        Inkubator Wirausaha Muda
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                        Student Marketplace & Entrepreneurship
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Dukung usaha mandiri rekan mahasiswa dari berbagai fakultas dan prodi</p>
                </div>

                <Link
                    :href="route('marketplace.student')"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline"
                >
                    Lihat Semua Toko Mahasiswa
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <StoreCard
                    v-for="store in studentStores"
                    :key="store.id"
                    :store="store"
                />
            </div>
        </section>

        <!-- Section: System Advantages / How Pre-Ordering Works -->
        <section class="bg-white border-t border-slate-200/80 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kenapa Menggunakan Smart PO?</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">
                        Kemudahan Pemesanan di Lingkungan Kampus
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">
                        Dirancang khusus untuk memecahkan masalah antrean jam makan siang dan memfasilitasi wirausaha mahasiswa.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                            <Clock class="w-6 h-6 text-emerald-700" />
                        </div>
                        <h3 class="font-bold text-sm text-slate-900">Bebas Antrean Padat</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pesan dari ruang kelas atau kosan. Makanan siap diambil saat istirahat tanpa membuang waktu mengantre di kasir.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                            <ShoppingBag class="w-6 h-6 text-emerald-700" />
                        </div>
                        <h3 class="font-bold text-sm text-slate-900">Multi-Toko Terpisah</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Beli dari kantin dan toko mahasiswa sekaligus. Sistem otomatis memecah pesanan per kios agar pencatatan tetap akurat.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                            <MessageSquare class="w-6 h-6 text-emerald-700" />
                        </div>
                        <h3 class="font-bold text-sm text-slate-900">Chat Langsung Real-time</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Hubungi pemilik kios kantin atau penjual mahasiswa langsung dalam aplikasi untuk request catatan khusus atau konfirmasi.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                            <ShieldCheck class="w-6 h-6 text-emerald-700" />
                        </div>
                        <h3 class="font-bold text-sm text-slate-900">Toko Terverifikasi Sah</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Setiap toko mahasiswa melalui verifikasi kartu identitas dan disetujui administrator inkubator bisnis kampus.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Banner: Open Store for Students -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-900 p-8 sm:p-12 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

                <div class="max-w-2xl space-y-4 relative z-10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700/80 text-emerald-200 border border-emerald-500/40">
                        <Sparkles class="w-3.5 h-3.5 text-amber-300" />
                        Program Kewirausahaan Mahasiswa UIN Bandung
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Punya Produk Kuliner atau Kriya? Buka Toko Mahasiswa Anda Sekarang!
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                        Dapatkan pasar ribuan mahasiswa, dosen, dan staf UIN SGD Bandung. Kelola kuota Pre-Order, stok harian, dan terima pesanan secara terorganisir.
                    </p>
                    <div class="pt-2">
                        <Link
                            :href="route('store.register')"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white text-emerald-900 hover:bg-emerald-50 font-bold text-xs sm:text-sm rounded-2xl shadow-lg transition-transform hover:scale-105"
                        >
                            Daftarkan Toko Mahasiswa Gratis
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

