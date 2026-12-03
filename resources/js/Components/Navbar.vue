<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    ShoppingBag,
    MessageSquare,
    Bell,
    Store as StoreIcon,
    User as UserIcon,
    Search,
    Menu,
    X,
    ChevronDown,
    LayoutDashboard,
    ClipboardList,
    ShieldAlert,
    ShieldCheck,
    LogOut,
    Sparkles
} from 'lucide-vue-next';
import BrandLogoIcon from '@/Components/BrandLogoIcon.vue';

const page = usePage();
const auth = computed(() => page.props.auth || {});
const user = computed(() => auth.value.user);
const cartCount = computed(() => page.props.cartCount || 0);
const unreadMessages = computed(() => page.props.unreadMessagesCount || 0);
const unreadNotifications = computed(() => page.props.unreadNotificationsCount || 0);

const mobileMenuOpen = ref(false);
const userDropdownOpen = ref(false);

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
};

const toggleUserDropdown = () => {
    userDropdownOpen.value = !userDropdownOpen.value;
};
</script>

<template>
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 transition-all">
        <!-- Main Navigation Bar -->
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-2 sm:gap-3 h-14 sm:h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-3 lg:gap-5 shrink-0">
                    <Link :href="route('home')" class="flex items-center gap-2 sm:gap-2.5 group shrink-0">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-[#145C47] to-[#2E8B68] flex items-center justify-center text-white shadow-sm group-hover:scale-105 transition-transform shrink-0">
                            <BrandLogoIcon icon-class="w-4 h-4 sm:w-5 sm:h-5 text-white" />
                        </div>
                        <div class="shrink-0">
                            <div class="flex items-center gap-1.5">
                                <span class="font-black text-base sm:text-lg text-slate-900 tracking-tight leading-none group-hover:text-emerald-800 transition-colors whitespace-nowrap">
                                    Smart<span class="text-[#145C47]">PO</span>
                                </span>
                                <span class="hidden sm:inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 uppercase tracking-wider whitespace-nowrap">
                                    UIN SGD
                                </span>
                            </div>
                            <span class="hidden xl:block text-[10px] text-slate-400 font-medium mt-0.5 leading-none whitespace-nowrap">
                                Campus Marketplace & PO System
                            </span>
                        </div>
                    </Link>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-0.5 lg:gap-1 ml-1 lg:ml-3">
                        <Link
                            :href="route('home')"
                            :class="[
                                'px-2.5 lg:px-3 py-2 rounded-xl text-xs font-semibold transition-colors whitespace-nowrap shrink-0',
                                route().current('home')
                                    ? 'bg-emerald-50 text-emerald-800 font-bold'
                                    : 'text-slate-600 hover:text-emerald-700 hover:bg-slate-50'
                            ]"
                        >
                            Beranda
                        </Link>
                        <Link
                            :href="route('marketplace.canteen')"
                            :class="[
                                'px-2.5 lg:px-3 py-2 rounded-xl text-xs font-semibold transition-colors whitespace-nowrap shrink-0',
                                route().current('marketplace.canteen')
                                    ? 'bg-emerald-50 text-emerald-800 font-bold'
                                    : 'text-slate-600 hover:text-emerald-700 hover:bg-slate-50'
                            ]"
                        >
                            Kantin UIN SGD
                        </Link>
                        <Link
                            :href="route('marketplace.student')"
                            :class="[
                                'px-2.5 lg:px-3 py-2 rounded-xl text-xs font-semibold transition-colors whitespace-nowrap shrink-0',
                                route().current('marketplace.student')
                                    ? 'bg-emerald-50 text-emerald-800 font-bold'
                                    : 'text-slate-600 hover:text-emerald-700 hover:bg-slate-50'
                            ]"
                        >
                            Student Marketplace
                        </Link>
                        <Link
                            :href="route('marketplace.products')"
                            :class="[
                                'px-2.5 lg:px-3 py-2 rounded-xl text-xs font-semibold transition-colors whitespace-nowrap shrink-0',
                                route().current('marketplace.products')
                                    ? 'bg-emerald-50 text-emerald-800 font-bold'
                                    : 'text-slate-600 hover:text-emerald-700 hover:bg-slate-50'
                            ]"
                        >
                            Katalog Produk
                        </Link>
                    </nav>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                    <!-- Quick Role CTA Button for logged-in users -->
                    <Link
                        v-if="user && (user.is_super_admin || user.is_admin)"
                        :href="route('admin.dashboard')"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800 transition-all shadow-xs whitespace-nowrap shrink-0"
                    >
                        <ShieldAlert class="w-3.5 h-3.5 shrink-0" />
                        <span>Panel Admin</span>
                    </Link>

                    <Link
                        v-else-if="user && (user.is_seller_store || user.is_seller_student || user.is_seller || (user.store && user.store.status === 'active'))"
                        :href="route('seller.dashboard')"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#145C47] text-white hover:bg-emerald-800 transition-all shadow-xs whitespace-nowrap shrink-0"
                    >
                        <StoreIcon class="w-3.5 h-3.5 shrink-0" />
                        <span>Dashboard Toko</span>
                    </Link>

                    <Link
                        v-else-if="user && user.has_pending_application"
                        :href="route('open-store.status')"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100 transition-all shadow-xs whitespace-nowrap shrink-0"
                    >
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                        <span>Status Pengajuan</span>
                    </Link>

                    <Link
                        v-else-if="user"
                        :href="route('open-store.create')"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#145C47] text-white hover:bg-emerald-800 hover:shadow transition-all whitespace-nowrap shrink-0"
                    >
                        <StoreIcon class="w-3.5 h-3.5 shrink-0" />
                        <span>Buka Toko</span>
                    </Link>

                    <!-- Search Link Shortcut (hidden on home since hero has top search bar) -->
                    <Link
                        v-if="!route().current('home')"
                        :href="route('marketplace.products')"
                        class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-slate-100 rounded-xl transition-colors hidden sm:flex"
                        title="Cari Menu & Toko"
                    >
                        <Search class="w-5 h-5" />
                    </Link>

                    <!-- Cart Button (for authenticated users) -->
                    <Link
                        v-if="user"
                        :href="route('cart.index')"
                        class="relative p-2 text-slate-700 hover:text-emerald-700 hover:bg-slate-100 rounded-xl transition-colors"
                        title="Keranjang Belanja"
                    >
                        <ShoppingBag class="w-5 h-5" />
                        <span
                            v-if="cartCount > 0"
                            class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-emerald-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white shadow-sm"
                        >
                            {{ cartCount > 9 ? '9+' : cartCount }}
                        </span>
                    </Link>

                    <!-- Chat Button -->
                    <Link
                        v-if="user"
                        :href="route('chat.index')"
                        class="relative p-2 text-slate-700 hover:text-emerald-700 hover:bg-slate-100 rounded-xl transition-colors"
                        title="Pesan & Percakapan"
                    >
                        <MessageSquare class="w-5 h-5" />
                        <span
                            v-if="unreadMessages > 0"
                            class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-amber-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white shadow-sm"
                        >
                            {{ unreadMessages > 9 ? '9+' : unreadMessages }}
                        </span>
                    </Link>

                    <!-- Notifications Button -->
                    <Link
                        v-if="user"
                        :href="route('notifications.index')"
                        class="relative p-2 text-slate-700 hover:text-emerald-700 hover:bg-slate-100 rounded-xl transition-colors"
                        title="Notifikasi"
                    >
                        <Bell class="w-5 h-5" />
                        <span
                            v-if="unreadNotifications > 0"
                            class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white shadow-sm"
                        >
                            {{ unreadNotifications > 9 ? '9+' : unreadNotifications }}
                        </span>
                    </Link>

                    <!-- User Account / Profile Dropdown -->
                    <div v-if="user" class="relative">
                        <button
                            @click="toggleUserDropdown"
                            class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors focus:outline-none"
                        >
                            <div class="w-8 h-8 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center justify-center font-bold text-xs">
                                {{ user.name.substring(0, 1).toUpperCase() }}
                            </div>
                            <span class="hidden lg:block text-xs font-semibold text-slate-800 max-w-[120px] truncate">
                                {{ user.name }}
                            </span>
                            <ChevronDown class="w-3.5 h-3.5 text-slate-400 hidden lg:block" />
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            v-if="userDropdownOpen"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs"
                            @click="userDropdownOpen = false"
                        >
                            <!-- User info banner -->
                            <div class="px-3.5 py-2.5 border-b border-slate-100">
                                <p class="font-bold text-slate-900 truncate">{{ user.name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ user.email }}</p>
                                <div class="mt-1">
                                    <span v-if="user.is_super_admin || user.role === 'super_admin'" class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Super Admin
                                    </span>
                                    <span v-else-if="user.is_seller_store || user.role === 'seller_store'" class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800">
                                        Seller Kantin
                                    </span>
                                    <span v-else-if="user.is_seller_student || user.role === 'seller_student'" class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Seller Mahasiswa
                                    </span>
                                    <span v-else class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        User / Pembeli
                                    </span>
                                </div>
                            </div>

                            <Link
                                :href="route('orders.index')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition-colors"
                            >
                                <ClipboardList class="w-4 h-4 text-emerald-600" />
                                Pesanan Saya
                            </Link>

                            <Link
                                :href="route('chat.index')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition-colors"
                            >
                                <MessageSquare class="w-4 h-4 text-emerald-600" />
                                Chat dengan Toko
                            </Link>

                            <!-- Seller Portal Link -->
                            <div class="border-t border-slate-100 my-1"></div>

                            <Link
                                v-if="user.is_seller_store || user.is_seller_student || user.is_seller || (user.store && user.store.status === 'active')"
                                :href="route('seller.dashboard')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-emerald-800 font-semibold bg-emerald-50/50 hover:bg-emerald-100 transition-colors"
                            >
                                <LayoutDashboard class="w-4 h-4 text-emerald-700" />
                                Dashboard Toko Saya
                            </Link>
                            <Link
                                v-else-if="user.has_pending_application"
                                :href="route('open-store.status')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-amber-800 hover:bg-amber-50 transition-colors font-medium"
                            >
                                <StoreIcon class="w-4 h-4 text-amber-600" />
                                Status Pengajuan Toko
                            </Link>
                            <Link
                                v-else
                                :href="route('open-store.create')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-emerald-800 font-medium hover:bg-emerald-50 transition-colors"
                            >
                                <Sparkles class="w-4 h-4 text-emerald-600" />
                                Buka Toko Pre-Order
                            </Link>

                            <!-- Admin Portal Link -->
                            <template v-if="user.is_super_admin || user.is_admin">
                                <div class="border-t border-slate-100 my-1"></div>
                                <Link
                                    :href="route('admin.dashboard')"
                                    class="flex items-center gap-2.5 px-3.5 py-2 text-purple-800 font-semibold bg-purple-50 hover:bg-purple-100 transition-colors"
                                >
                                    <ShieldAlert class="w-4 h-4 text-purple-600" />
                                    Panel Administrator
                                </Link>
                                <Link
                                    :href="route('admin.seller-applications.index')"
                                    class="flex items-center gap-2.5 px-3.5 py-2 text-purple-800 font-semibold hover:bg-purple-50 transition-colors"
                                >
                                    <ShieldCheck class="w-4 h-4 text-purple-600" />
                                    Verifikasi Buka Toko
                                </Link>
                            </template>

                            <div class="border-t border-slate-100 my-1"></div>

                            <Link
                                :href="route('profile.edit')"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <UserIcon class="w-4 h-4 text-slate-400" />
                                Pengaturan Profil
                            </Link>

                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="w-full flex items-center gap-2.5 px-3.5 py-2 text-rose-600 hover:bg-rose-50 transition-colors text-left"
                            >
                                <LogOut class="w-4 h-4" />
                                Keluar (Logout)
                            </Link>
                        </div>
                    </div>

                    <!-- Guest Auth Actions -->
                    <div v-else class="flex items-center gap-2">
                        <Link
                            :href="route('login')"
                            class="px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:text-emerald-800 hover:bg-slate-100 rounded-xl transition-colors"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="route('register')"
                            class="px-4 py-1.5 text-xs font-semibold bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl shadow-sm transition-colors"
                        >
                            Daftar
                        </Link>
                    </div>

                    <!-- Mobile Hamburger -->
                    <button
                        @click="toggleMobileMenu"
                        class="p-2 text-slate-600 hover:text-slate-900 rounded-xl md:hidden"
                    >
                        <X v-if="mobileMenuOpen" class="w-6 h-6" />
                        <Menu v-else class="w-6 h-6" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="mobileMenuOpen" class="md:hidden border-t border-slate-200/80 bg-white/95 backdrop-blur-md px-4 pt-3 pb-4 space-y-1.5 shadow-lg">
                <Link
                    :href="route('home')"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'block px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors',
                        route().current('home')
                            ? 'bg-emerald-50 text-emerald-800 font-bold'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-emerald-800'
                    ]"
                >
                    Beranda
                </Link>
                <Link
                    :href="route('marketplace.canteen')"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'block px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors',
                        route().current('marketplace.canteen')
                            ? 'bg-emerald-50 text-emerald-800 font-bold'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-emerald-800'
                    ]"
                >
                    Kantin UIN SGD
                </Link>
                <Link
                    :href="route('marketplace.student')"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'block px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors',
                        route().current('marketplace.student')
                            ? 'bg-emerald-50 text-emerald-800 font-bold'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-emerald-800'
                    ]"
                >
                    Student Marketplace
                </Link>
                <Link
                    :href="route('marketplace.products')"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'block px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors',
                        route().current('marketplace.products')
                            ? 'bg-emerald-50 text-emerald-800 font-bold'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-emerald-800'
                    ]"
                >
                    Katalog Produk
                </Link>

                <div v-if="user" class="pt-2 mt-2 border-t border-slate-100 space-y-1">
                    <Link
                        :href="route('orders.index')"
                        @click="mobileMenuOpen = false"
                        class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Pesanan Saya
                    </Link>
                    <Link
                        v-if="user.is_seller_store || user.is_seller_student || user.is_seller || (user.store && user.store.status === 'active')"
                        :href="route('seller.dashboard')"
                        @click="mobileMenuOpen = false"
                        class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-emerald-800 bg-emerald-50"
                    >
                        Dashboard Toko Saya
                    </Link>
                    <Link
                        v-else-if="user.has_pending_application"
                        :href="route('open-store.status')"
                        @click="mobileMenuOpen = false"
                        class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-amber-800 bg-amber-50"
                    >
                        Status Pengajuan Toko
                    </Link>
                    <Link
                        v-else
                        :href="route('open-store.create')"
                        @click="mobileMenuOpen = false"
                        class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-emerald-800 hover:bg-emerald-50"
                    >
                        Buka Toko Pre-Order
                    </Link>

                    <template v-if="user.is_super_admin || user.is_admin">
                        <Link
                            :href="route('admin.dashboard')"
                            @click="mobileMenuOpen = false"
                            class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-purple-800 bg-purple-50"
                        >
                            Panel Administrator
                        </Link>
                        <Link
                            :href="route('admin.seller-applications.index')"
                            @click="mobileMenuOpen = false"
                            class="block px-3.5 py-2.5 rounded-xl text-xs font-semibold text-purple-800 hover:bg-purple-50"
                        >
                            Verifikasi Buka Toko
                        </Link>
                    </template>
                </div>
            </div>
        </Transition>
    </header>
</template>

