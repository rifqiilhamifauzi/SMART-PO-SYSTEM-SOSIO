<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import ProductCard from '@/Components/ProductCard.vue';
import {
    ShoppingBag,
    CheckCircle2,
    Clock,
    Wallet,
    ChevronRight,
    ArrowRight,
    Sparkles,
    Store as StoreIcon,
    UtensilsCrossed,
    MessageSquare,
    MapPin,
    AlertCircle,
    PackageCheck,
    Receipt,
    User,
    GraduationCap
} from 'lucide-vue-next';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            activeOrdersCount: 0,
            completedOrdersCount: 0,
            totalSpent: 0,
            unreadMessagesCount: 0,
        }),
    },
    activeOrders: {
        type: Array,
        default: () => [],
    },
    recentOrders: {
        type: Array,
        default: () => [],
    },
    recommendedProducts: {
        type: Array,
        default: () => [],
    },
    userStore: {
        type: Object,
        default: null,
    },
});

const formatCurrency = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getStatusStep = (status) => {
    switch (status) {
        case 'pending': return 1;
        case 'confirmed': return 2;
        case 'processing': return 3;
        case 'ready_for_pickup':
        case 'shipped': return 4;
        case 'completed': return 5;
        default: return 0;
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Dashboard Pembeli - Smart Pre-Order" />

        <div class="space-y-8">
            <!-- Welcome Banner with Campus Styling -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-950 text-white p-6 sm:p-8 shadow-xl shadow-emerald-950/15">
                <div class="absolute -right-16 -top-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute right-10 bottom-0 opacity-10 pointer-events-none hidden lg:block">
                    <UtensilsCrossed class="w-56 h-56 text-white" />
                </div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-700/60 text-emerald-200 text-xs font-medium backdrop-blur-sm mb-3">
                            <GraduationCap class="w-3.5 h-3.5" />
                            <span>Portal Mahasiswa & Civitas UIN Sunan Gunung Djati</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                            Halo, {{ $page.props.auth?.user?.name }}! 👋
                        </h1>
                        <p class="text-emerald-100/90 text-sm mt-1.5 max-w-xl">
                            Pantau pesanan makanan kantin, jajanan wirausaha mahasiswa, dan kelola aktivitas pre-order kampus Anda dengan mudah.
                        </p>
                    </div>

                    <!-- Quick Navigation Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <Link
                            :href="route('marketplace.canteen')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-emerald-900 font-bold text-xs hover:bg-emerald-50 transition-colors shadow-sm"
                        >
                            <UtensilsCrossed class="w-4 h-4 text-emerald-700" />
                            Kantin Kampus
                        </Link>
                        <Link
                            :href="route('marketplace.student')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700/70 hover:bg-emerald-700 text-white font-semibold text-xs transition-colors border border-emerald-600/50"
                        >
                            <Sparkles class="w-4 h-4 text-emerald-300" />
                            Toko Mahasiswa
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Active Orders -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">Pesanan Aktif</p>
                        <p class="text-2xl font-black text-slate-900 mt-1">{{ stats.activeOrdersCount }}</p>
                        <span class="text-[11px] text-amber-600 font-medium flex items-center gap-1 mt-1">
                            <Clock class="w-3 h-3" /> Sedang berjalan
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <Clock class="w-6 h-6" />
                    </div>
                </div>

                <!-- Completed Orders -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">Pesanan Selesai</p>
                        <p class="text-2xl font-black text-slate-900 mt-1">{{ stats.completedOrdersCount }}</p>
                        <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1 mt-1">
                            <CheckCircle2 class="w-3 h-3" /> Berhasil diambil
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <PackageCheck class="w-6 h-6" />
                    </div>
                </div>

                <!-- Total Spent -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">Total Belanja</p>
                        <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ formatCurrency(stats.totalSpent) }}</p>
                        <span class="text-[11px] text-slate-400 font-medium flex items-center gap-1 mt-1">
                            <Receipt class="w-3 h-3" /> Total transaksi PO
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <Wallet class="w-6 h-6" />
                    </div>
                </div>

                <!-- Unread Chat -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">Pesan Masuk</p>
                        <p class="text-2xl font-black text-slate-900 mt-1">{{ stats.unreadMessagesCount }}</p>
                        <Link :href="route('chat.index')" class="text-[11px] text-emerald-700 hover:underline font-semibold flex items-center gap-1 mt-1">
                            Buka pesan <ChevronRight class="w-3 h-3" />
                        </Link>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <MessageSquare class="w-6 h-6" />
                    </div>
                </div>
            </div>

            <!-- Active Orders Live Tracker (If Any) -->
            <div v-if="activeOrders.length > 0" class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-amber-500 animate-ping"></div>
                        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Pelacakan Pesanan Aktif</h2>
                    </div>
                    <Link :href="route('orders.index')" class="text-xs font-semibold text-emerald-800 hover:text-emerald-700 flex items-center gap-1">
                        Semua Pesanan <ArrowRight class="w-3.5 h-3.5" />
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="order in activeOrders"
                        :key="order.id"
                        class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden"
                    >
                        <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-slate-500">#{{ order.order_number }}</span>
                                    <Badge :status="order.status" />
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm mt-1">{{ order.store?.name }}</h3>
                                <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                    <MapPin class="w-3.5 h-3.5 text-slate-400" />
                                    {{ order.pickup_location || order.store?.campus_location?.name || 'Kios Kantin Kampus' }}
                                </p>
                            </div>

                            <Link
                                :href="route('orders.show', order.id)"
                                class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 hover:bg-emerald-100 text-xs font-semibold transition-colors shrink-0"
                            >
                                Detail
                            </Link>
                        </div>

                        <!-- Progress Steps Bar -->
                        <div class="py-4">
                            <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 mb-1.5">
                                <span :class="getStatusStep(order.status) >= 1 ? 'text-emerald-700 font-bold' : ''">Menunggu</span>
                                <span :class="getStatusStep(order.status) >= 2 ? 'text-emerald-700 font-bold' : ''">Dikonfirmasi</span>
                                <span :class="getStatusStep(order.status) >= 3 ? 'text-emerald-700 font-bold' : ''">Diproses</span>
                                <span :class="getStatusStep(order.status) >= 4 ? 'text-emerald-700 font-bold' : ''">Siap Ambil</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden flex">
                                <div
                                    class="h-full bg-gradient-to-r from-emerald-600 to-emerald-500 transition-all duration-500 rounded-full"
                                    :style="{ width: `${Math.min(getStatusStep(order.status) * 25, 100)}%` }"
                                ></div>
                            </div>
                        </div>

                        <!-- Items Summary -->
                        <div class="text-xs text-slate-600 flex items-center justify-between pt-2 border-t border-slate-50">
                            <span class="truncate max-w-[200px]">
                                {{ order.items?.map(i => `${i.quantity}x ${i.product?.name || 'Menu'}`).join(', ') }}
                            </span>
                            <span class="font-bold text-slate-900 shrink-0">
                                {{ formatCurrency(order.total_amount) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Entrepreneurship Call to Action / Store Status -->
            <div class="rounded-2xl border border-emerald-100 bg-gradient-to-r from-emerald-50/70 via-teal-50/50 to-white p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-800 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-900/10">
                            <StoreIcon class="w-6 h-6" />
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">
                                {{ userStore ? `Toko Anda: ${userStore.name}` : 'Mulai Usaha Mandiri di Kampus' }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xl">
                                {{ userStore
                                    ? `Status toko Anda saat ini: ${userStore.status === 'active' ? 'Aktif berjualan di Student Marketplace' : 'Sedang menunggu verifikasi admin'}.`
                                    : 'Punya produk makanan, minuman, kerajinan tangan, atau merchandise? Buka toko mahasiswa Anda sendiri dan jangkau ribuan mahasiswa UIN SGD!'
                                }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <Link
                            v-if="userStore && userStore.status === 'active'"
                            :href="route('seller.dashboard')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-700 transition-colors shadow-sm"
                        >
                            Kelola Toko Saya <ArrowRight class="w-4 h-4" />
                        </Link>
                        <Link
                            v-else-if="userStore"
                            :href="route('store.status')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 transition-colors shadow-sm"
                        >
                            Lihat Status Verifikasi <ArrowRight class="w-4 h-4" />
                        </Link>
                        <Link
                            v-else
                            :href="route('store.register')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-700 transition-colors shadow-sm"
                        >
                            <Sparkles class="w-4 h-4" />
                            Daftarkan Toko Sekarang
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Riwayat Pesanan Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar pesanan PO yang pernah Anda lakukan</p>
                    </div>
                    <Link :href="route('orders.index')" class="text-xs font-semibold text-emerald-800 hover:text-emerald-700 flex items-center gap-1">
                        Lihat Semua <ArrowRight class="w-3.5 h-3.5" />
                    </Link>
                </div>

                <div v-if="recentOrders.length === 0" class="bg-white rounded-2xl p-8 border border-slate-200/80 text-center">
                    <ShoppingBag class="w-12 h-12 text-slate-300 mx-auto mb-3" />
                    <h3 class="font-bold text-sm text-slate-700">Belum Ada Pesanan</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        Anda belum melakukan pemesanan pre-order. Yuk jelajahi menu makanan di kantin atau jajanan mahasiswa!
                    </p>
                    <Link
                        :href="route('marketplace.products')"
                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-semibold hover:bg-emerald-700 transition-colors"
                    >
                        Mulai Belanja Sekarang
                    </Link>
                </div>

                <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden divide-y divide-slate-100">
                    <div
                        v-for="order in recentOrders"
                        :key="order.id"
                        class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors"
                    >
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center shrink-0 text-slate-600">
                                <ShoppingBag class="w-5 h-5 text-emerald-800" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-slate-600">#{{ order.order_number }}</span>
                                    <Badge :status="order.status" />
                                </div>
                                <h4 class="font-bold text-sm text-slate-900 mt-0.5">{{ order.store?.name }}</h4>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    {{ formatDate(order.created_at) }} • {{ order.items?.length || 0 }} item
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 border-t sm:border-t-0 pt-3 sm:pt-0">
                            <div class="text-left sm:text-right">
                                <p class="text-[11px] text-slate-400 font-medium">Total Tagihan</p>
                                <p class="font-black text-sm text-slate-900">{{ formatCurrency(order.total_amount) }}</p>
                            </div>

                            <Link
                                :href="route('orders.show', order.id)"
                                class="px-3.5 py-1.5 rounded-xl border border-slate-200 hover:border-emerald-700 hover:text-emerald-800 text-slate-700 font-semibold text-xs transition-colors"
                            >
                                Lihat Detail
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recommended Products for Today -->
            <div v-if="recommendedProducts.length > 0" class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Rekomendasi Menu Pre-Order Kampus</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Menu terpopuler dari kantin & wirausaha mahasiswa hari ini</p>
                    </div>
                    <Link :href="route('marketplace.products')" class="text-xs font-semibold text-emerald-800 hover:text-emerald-700 flex items-center gap-1">
                        Katalog Lengkap <ArrowRight class="w-3.5 h-3.5" />
                    </Link>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    <ProductCard
                        v-for="product in recommendedProducts"
                        :key="product.id"
                        :product="product"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

