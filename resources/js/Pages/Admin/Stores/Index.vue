<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Badge from '@/Components/Badge.vue';
import StarRating from '@/Components/StarRating.vue';
import {
    Store,
    Search,
    Shield,
    Trash2,
    Eye,
    Power
} from 'lucide-vue-next';

const props = defineProps({
    stores: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search || '');
const type = ref(props.filters.type || '');
const status = ref(props.filters.status || '');

const applyFilters = () => {
    router.get(
        route('admin.stores.index'),
        {
            search: search.value || undefined,
            type: type.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const updateStatus = (store, newStatus) => {
    if (confirm(`Ubah status toko "${store.name}" menjadi "${newStatus}"?`)) {
        router.post(route('admin.stores.status', store.id), { status: newStatus }, {
            preserveScroll: true,
        });
    }
};

const deleteStore = (store) => {
    if (confirm(`Hapus toko "${store.name}" beserta produk dan datanya secara permanen?`)) {
        router.delete(route('admin.stores.destroy', store.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <Store class="w-6 h-6 text-purple-700" />
                    Manajemen Toko & Kios Kampus
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola operasional seluruh kios pujasera kantin resmi dan toko wirausaha mahasiswa
                </p>
            </div>

            <!-- Filter Controls -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="relative w-full sm:w-80">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nama toko atau kios..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600"
                    />
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <select
                        v-model="type"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                    >
                        <option value="">Semua Jenis</option>
                        <option value="canteen">Kantin Resmi UIN</option>
                        <option value="student">Student Marketplace</option>
                    </select>

                    <select
                        v-model="status"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="pending">Menunggu Verifikasi</option>
                        <option value="suspended">Dinonaktifkan</option>
                        <option value="rejected">Ditolak</option>
                    </select>

                    <button
                        @click="applyFilters"
                        class="px-4 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition-colors shrink-0"
                    >
                        Filter
                    </button>
                </div>
            </div>

            <!-- Stores Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="stores.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">Nama Toko</th>
                                <th class="py-3 px-6">Jenis & Lokasi</th>
                                <th class="py-3 px-6">Pemilik</th>
                                <th class="py-3 px-6">Katalog & Order</th>
                                <th class="py-3 px-6">Rating</th>
                                <th class="py-3 px-6">Status Toko</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="st in stores.data" :key="st.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    {{ st.name }}
                                </td>

                                <td class="py-4 px-6">
                                    <span
                                        :class="[
                                            'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold',
                                            st.type === 'canteen' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'
                                        ]"
                                    >
                                        {{ st.type === 'canteen' ? 'Kantin Kampus' : 'Mahasiswa' }}
                                    </span>
                                    <span class="block text-[10px] text-slate-400 mt-0.5">
                                        {{ st.campus_location?.name || st.booth_number || '-' }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-slate-800 font-bold">
                                    {{ st.user?.name }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ st.phone }}</span>
                                </td>

                                <td class="py-4 px-6">
                                    <span class="font-bold text-slate-900">{{ st.products_count || 0 }} Menu</span>
                                    <span class="block text-[10px] text-slate-400">{{ st.orders_count || 0 }} Pesanan</span>
                                </td>

                                <td class="py-4 px-6">
                                    <StarRating :rating="st.rating_avg" :reviews-count="st.rating_count" />
                                </td>

                                <td class="py-4 px-6">
                                    <select
                                        :value="st.status"
                                        @change="updateStatus(st, $event.target.value)"
                                        class="text-xs font-bold py-1 px-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600 capitalize bg-slate-50"
                                    >
                                        <option value="active">Aktif</option>
                                        <option value="pending">Pending</option>
                                        <option value="suspended">Suspended</option>
                                        <option value="rejected">Ditolak</option>
                                    </select>
                                </td>

                                <td class="py-4 px-6 text-right space-x-1.5">
                                    <Link
                                        :href="route('marketplace.store', st.slug)"
                                        class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-slate-100 rounded-lg inline-flex"
                                        title="Kunjungi Toko"
                                    >
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        @click="deleteStore(st)"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-flex"
                                        title="Hapus Toko"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-12 text-center text-xs text-slate-400">
                    Tidak ada toko yang sesuai dengan filter.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

