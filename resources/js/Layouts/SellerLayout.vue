<script setup>
import { computed, ref } from 'vue';
import { Link as InertiaLink, Head as InertiaHead, usePage as useInertiaPage, router as inertiaRouter } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    ClipboardList,
    Package,
    PlusCircle,
    Store as StoreIcon,
    Star,
    BarChart3,
    MessageSquare,
    ArrowLeft,
    Power,
    Clock,
    Menu,
    X,
    Bell
} from 'lucide-vue-next';
import FlashMessages from '@/Components/FlashMessages.vue';

const page = useInertiaPage();
const auth = computed(() => page.props.auth || {});
const user = computed(() => auth.value.user);
const store = computed(() => user.value?.store);

const sidebarOpen = ref(false);

const toggleStoreOpen = () => {
    inertiaRouter.post(route('seller.toggleStoreStatus'), {}, {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 flex flex-col md:flex-row text-slate-800 antialiased">
        <InertiaHead title="Dashboard Penjual - Smart Pre-Order" />

        <!-- Mobile Header Bar -->
        <div class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-2.5">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-slate-600 rounded-lg hover:bg-slate-100">
                    <Menu class="w-5 h-5" />
                </button>
                <div>
                    <h2 class="font-bold text-sm text-slate-900 leading-none truncate max-w-[180px]">{{ store?.name || 'Toko Saya' }}</h2>
                    <span class="text-[10px] text-emerald-700 font-medium">Panel Penjual</span>
                </div>
            </div>

            <InertiaLink :href="route('home')" class="text-xs text-slate-500 flex items-center gap-1 hover:text-emerald-700 font-medium">
                <ArrowLeft class="w-3.5 h-3.5" />
                Marketplace
            </InertiaLink>
        </div>

        <!-- Sidebar Navigation -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200/90 flex flex-col justify-between transition-transform duration-200 md:static md:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <div>
                <!-- Brand / Store Header -->
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <InertiaLink :href="route('seller.dashboard')" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-800 to-emerald-600 flex items-center justify-center text-white font-black shadow-md shadow-emerald-900/10">
                            {{ store?.name?.substring(0, 2).toUpperCase() || 'TK' }}
                        </div>
                        <div>
                            <h2 class="font-bold text-sm text-slate-900 leading-tight group-hover:text-emerald-800 transition-colors truncate max-w-[140px]">
                                {{ store?.name || 'Toko Saya' }}
                            </h2>
                            <span class="text-[10px] text-slate-400 font-medium">
                                {{ store?.type === 'canteen' ? 'Kios Kantin Kampus' : 'Wirausaha Mahasiswa' }}
                            </span>
                        </div>
                    </InertiaLink>
                    <button @click="sidebarOpen = false" class="md:hidden text-slate-400 p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Store Status Quick Bar in Sidebar -->
                <div class="px-5 py-3 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">Buka Toko:</span>
                    <button
                        @click="toggleStoreOpen"
                        :class="[
                            'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold text-[11px] transition-colors',
                            store?.is_open
                                ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                : 'bg-slate-200 text-slate-700 hover:bg-slate-300'
                        ]"
                    >
                        <Power class="w-3 h-3" />
                        {{ store?.is_open ? 'Buka' : 'Tutup' }}
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-3 space-y-1 text-xs">
                    <InertiaLink
                        :href="route('seller.dashboard')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.dashboard')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <LayoutDashboard class="w-4 h-4" />
                        Ringkasan Dashboard
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.orders.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.orders.*')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <ClipboardList class="w-4 h-4" />
                        Pesanan Masuk
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.products.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.products.index') || route().current('seller.products.edit')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <Package class="w-4 h-4" />
                        Daftar Produk PO
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.products.create')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.products.create')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <PlusCircle class="w-4 h-4" />
                        Tambah Produk Baru
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.store.edit')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.store.edit')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <StoreIcon class="w-4 h-4" />
                        Profil & Periode PO
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.reviews.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.reviews.*')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <Star class="w-4 h-4" />
                        Ulasan & Rating
                    </InertiaLink>

                    <InertiaLink
                        :href="route('seller.statistics')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('seller.statistics')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <BarChart3 class="w-4 h-4" />
                        Statistik & Keuangan
                    </InertiaLink>

                    <InertiaLink
                        :href="route('chat.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('chat.*')
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                        ]"
                    >
                        <MessageSquare class="w-4 h-4" />
                        Chat dengan Pembeli
                    </InertiaLink>
                </nav>
            </div>

            <!-- Bottom Return to Marketplace Link -->
            <div class="p-4 border-t border-slate-100">
                <InertiaLink
                    :href="route('home')"
                    class="flex items-center justify-center gap-2 w-full py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs transition-colors"
                >
                    <ArrowLeft class="w-4 h-4" />
                    Kembali ke Marketplace
                </InertiaLink>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Desktop Topbar -->
            <header class="hidden md:flex bg-white border-b border-slate-200/80 px-8 py-3.5 items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <span class="text-xs font-semibold text-slate-400">Toko:</span>
                    <h1 class="text-base font-extrabold text-slate-900 tracking-tight">{{ store?.name }}</h1>
                    <span
                        v-if="store?.is_open"
                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800"
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                        Toko Menerima Pesanan
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600"
                    >
                        Toko Tutup Sementara
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <InertiaLink
                        :href="route('marketplace.store', store?.slug || '')"
                        class="text-xs text-emerald-700 hover:text-emerald-800 font-semibold flex items-center gap-1.5 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200"
                    >
                        <StoreIcon class="w-3.5 h-3.5" />
                        Lihat Tampilan Toko Publik
                    </InertiaLink>

                    <InertiaLink
                        :href="route('home')"
                        class="text-xs text-slate-600 hover:text-slate-900 font-medium flex items-center gap-1"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Kembali ke Beranda
                    </InertiaLink>
                </div>
            </header>

            <!-- Page Body Slot -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <slot />
            </main>

            <FlashMessages />
        </div>
    </div>
</template>
