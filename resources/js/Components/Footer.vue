<script setup>
import { Link } from '@inertiajs/vue3';
import { MapPin, Phone, Mail, ShieldCheck, Clock, Heart } from 'lucide-vue-next';
import BrandLogoIcon from '@/Components/BrandLogoIcon.vue';
</script>

<template>
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-20">
        <!-- Main Footer Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Brand & Campus Bio -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#145C47] to-[#2E8B68] flex items-center justify-center text-white font-black shadow-lg shadow-emerald-900/30">
                            <BrandLogoIcon icon-class="w-5 h-5 text-white" />
                        </div>
                        <div>
                            <span class="font-extrabold text-lg text-white tracking-tight">Smart<span class="text-emerald-400">PO</span></span>
                            <span class="text-[10px] text-emerald-300 font-semibold block uppercase tracking-wider">UIN Sunan Gunung Djati Bandung</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        Smart Pre-Ordering System merupakan ekosistem pemesanan digital kampus yang mengintegrasikan Pujasera Kantin Kampus UIN Bandung dan inkubator kewirausahaan mahasiswa (Student Entrepreneurship Platform).
                    </p>

                    <div class="space-y-2 text-xs text-slate-400 pt-2">
                        <div class="flex items-center gap-2.5">
                            <MapPin class="w-4 h-4 text-emerald-400 shrink-0" />
                            <span>Jl. A.H. Nasution No. 105, Cipadung, Cibiru, Kota Bandung 40614</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <Phone class="w-4 h-4 text-emerald-400 shrink-0" />
                            <span>(022) 7800525 / Pusat Inkubator Bisnis Kampus</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <Mail class="w-4 h-4 text-emerald-400 shrink-0" />
                            <span>preorder@uinsgd.ac.id</span>
                        </div>
                    </div>
                </div>

                <!-- Marketplace Links -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Marketplace</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li>
                            <Link :href="route('marketplace.canteen')" class="hover:text-emerald-400 transition-colors">
                                Kantin UIN SGD
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('marketplace.student')" class="hover:text-emerald-400 transition-colors">
                                Student Marketplace
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('marketplace.products')" class="hover:text-emerald-400 transition-colors">
                                Katalog Menu PO
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('marketplace.canteen', { location_id: 1 })" class="hover:text-emerald-400 transition-colors">
                                Kantin Gedung GSG
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('marketplace.canteen', { location_id: 2 })" class="hover:text-emerald-400 transition-colors">
                                Kantin Rektorat
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Mahasiswa & Penjual -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Wirausaha</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li>
                            <Link :href="route('store.register')" class="hover:text-emerald-400 transition-colors">
                                Buka Toko Mahasiswa
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('store.status')" class="hover:text-emerald-400 transition-colors">
                                Status Verifikasi Toko
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('seller.dashboard')" class="hover:text-emerald-400 transition-colors">
                                Dashboard Penjual
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('chat.index')" class="hover:text-emerald-400 transition-colors">
                                Fitur Chat Real-time
                            </Link>
                        </li>
                        <li>
                            <span class="text-slate-500">Panduan Batch PO Kampus</span>
                        </li>
                    </ul>
                </div>

                <!-- Keamanan & Layanan -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Keunggulan</h4>
                    <div class="space-y-3 text-xs text-slate-400">
                        <div class="flex items-start gap-2">
                            <ShieldCheck class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                            <span>Toko Mahasiswa Terverifikasi Dokumen Sah</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <Clock class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                            <span>Estimasi Siap Ambil Akurat & Bebas Antre</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="mt-12 pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
                <p>&copy; 2026 Smart Pre-Ordering System &bull; UIN Sunan Gunung Djati Bandung. All rights reserved.</p>
                <p class="flex items-center gap-1">
                    Dikembangkan untuk Mahasiswa, Kios Kantin, & Kemajuan Kewirausahaan Kampus
                </p>
            </div>
        </div>
    </footer>
</template>

