<script setup>
import { computed, ref } from 'vue';
import { Link, Head, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    ShieldCheck,
    Store,
    Users,
    Layers,
    Package,
    ClipboardList,
    BarChart3,
    ArrowLeft,
    Menu,
    X,
    ShieldAlert
} from 'lucide-vue-next';
import FlashMessages from '@/Components/FlashMessages.vue';

const page = usePage();
const auth = computed(() => page.props.auth || {});
const user = computed(() => auth.value.user);
const sidebarOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-slate-100/70 flex flex-col md:flex-row text-slate-800 antialiased">
        <Head title="Panel Administrator - Smart Pre-Order" />

        <!-- Mobile Header -->
        <div class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-2.5">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-slate-600 rounded-lg hover:bg-slate-100">
                    <Menu class="w-5 h-5" />
                </button>
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-purple-700 flex items-center justify-center text-white">
                        <ShieldAlert class="w-4 h-4" />
                    </div>
                    <span class="font-bold text-sm text-slate-900">Admin Panel</span>
                </div>
            </div>
            <Link :href="route('home')" class="text-xs text-slate-500 font-medium">Marketplace</Link>
        </div>

        <!-- Sidebar Navigation -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-300 flex flex-col justify-between transition-transform duration-200 md:static md:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <div>
                <!-- Brand / Admin Header -->
                <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-purple-600 flex items-center justify-center text-white font-bold shadow-lg shadow-purple-900/30">
                            <ShieldAlert class="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="font-extrabold text-sm text-white tracking-tight">Admin Portal</h2>
                            <span class="text-[10px] text-purple-300 font-semibold uppercase tracking-wider block">UIN SGD Bandung</span>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="md:hidden text-slate-400 p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Navigation List -->
                <nav class="p-3 space-y-1 text-xs">
                    <Link
                        :href="route('admin.dashboard')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.dashboard')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <LayoutDashboard class="w-4 h-4" />
                        Dashboard Ringkasan
                    </Link>

                    <Link
                        :href="route('admin.seller-applications.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.seller-applications.*') || route().current('admin.verifications.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <ShieldCheck class="w-4 h-4" />
                        Pengajuan & Verifikasi Toko
                    </Link>

                    <Link
                        :href="route('admin.stores.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.stores.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <Store class="w-4 h-4" />
                        Manajemen Toko
                    </Link>

                    <Link
                        :href="route('admin.users.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.users.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <Users class="w-4 h-4" />
                        Manajemen Pengguna
                    </Link>

                    <Link
                        :href="route('admin.categories.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.categories.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <Layers class="w-4 h-4" />
                        Kategori Produk & Toko
                    </Link>

                    <Link
                        :href="route('admin.products.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.products.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <Package class="w-4 h-4" />
                        Pengawasan Produk
                    </Link>

                    <Link
                        :href="route('admin.orders.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.orders.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <ClipboardList class="w-4 h-4" />
                        Pengawasan Pesanan
                    </Link>

                    <Link
                        :href="route('admin.reports.index')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors',
                            route().current('admin.reports.*')
                                ? 'bg-purple-600 text-white shadow-sm'
                                : 'hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <BarChart3 class="w-4 h-4" />
                        Laporan & Analitik
                    </Link>
                </nav>
            </div>

            <!-- Bottom Exit to Marketplace -->
            <div class="p-4 border-t border-slate-800">
                <Link
                    :href="route('home')"
                    class="flex items-center justify-center gap-2 w-full py-2.5 px-3 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl text-xs transition-colors"
                >
                    <ArrowLeft class="w-4 h-4" />
                    Kembali ke Marketplace
                </Link>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Desktop Topbar -->
            <header class="hidden md:flex bg-white border-b border-slate-200/80 px-8 py-3.5 items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold text-slate-400">Pengelola Sistem:</span>
                    <span class="text-xs font-bold text-slate-800">{{ user?.name }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase tracking-wider">
                        Master Administrator
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <Link
                        :href="route('home')"
                        class="text-xs text-slate-600 hover:text-slate-900 font-semibold flex items-center gap-1.5"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Lihat Marketplace Publik
                    </Link>
                </div>
            </header>

            <!-- Page Slot -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <slot />
            </main>

            <FlashMessages />
        </div>
    </div>
</template>

