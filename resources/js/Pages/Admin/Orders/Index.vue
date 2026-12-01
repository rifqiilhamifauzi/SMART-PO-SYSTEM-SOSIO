<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Badge from '@/Components/Badge.vue';
import {
    ClipboardList,
    Search,
    Store,
    Clock,
    MapPin
} from 'lucide-vue-next';

const props = defineProps({
    orders: {
        type: Object,
        required: true,
    },
    stores: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const storeId = ref(props.filters.store_id || '');

const applyFilters = () => {
    router.get(
        route('admin.orders.index'),
        {
            search: search.value || undefined,
            status: status.value || undefined,
            store_id: storeId.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(price);
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <ClipboardList class="w-6 h-6 text-purple-700" />
                    Pengawasan Transaksi & Pesanan Platform
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Log seluruh transaksi pre-order yang berlangsung di kantin kampus dan toko mahasiswa
                </p>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="No. pesanan, nama pembeli..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600"
                    />
                </div>

                <select
                    v-model="status"
                    @change="applyFilters"
                    class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                >
                    <option value="">Semua Status Pesanan</option>
                    <option value="pending">Menunggu Konfirmasi</option>
                    <option value="confirmed">Dikonfirmasi</option>
                    <option value="processing">Sedang Diproses</option>
                    <option value="ready_for_pickup">Siap Diambil</option>
                    <option value="shipped">Dalam Pengiriman</option>
                    <option value="completed">Selesai</option>
                    <option value="rejected">Ditolak</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>

                <select
                    v-model="storeId"
                    @change="applyFilters"
                    class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                >
                    <option value="">Semua Toko</option>
                    <option v-for="s in stores" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="orders.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">No. Pesanan</th>
                                <th class="py-3 px-6">Toko</th>
                                <th class="py-3 px-6">Pembeli</th>
                                <th class="py-3 px-6">Rincian Menu</th>
                                <th class="py-3 px-6">Total</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6">Waktu Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="o in orders.data" :key="o.id" class="hover:bg-slate-50/80">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                    {{ o.order_number }}
                                </td>

                                <td class="py-4 px-6 font-bold text-emerald-800">
                                    {{ o.store?.name }}
                                </td>

                                <td class="py-4 px-6 font-bold text-slate-800">
                                    {{ o.user?.name }}
                                </td>

                                <td class="py-4 px-6">
                                    <div class="space-y-0.5">
                                        <span v-for="item in o.items" :key="item.id" class="block">
                                            {{ item.quantity }}x {{ item.product_name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="py-4 px-6 font-black text-emerald-900">
                                    {{ formatPrice(o.total_amount) }}
                                </td>

                                <td class="py-4 px-6">
                                    <Badge :status="o.status" />
                                </td>

                                <td class="py-4 px-6 text-slate-400 text-[11px]">
                                    {{ new Date(o.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-12 text-center text-xs text-slate-400">
                    Tidak ada pesanan ditemukan.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

