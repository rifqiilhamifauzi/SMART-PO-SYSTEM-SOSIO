<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Users,
    Search,
    UserCheck,
    Trash2,
    Shield
} from 'lucide-vue-next';

const props = defineProps({
    users: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search || '');
const role = ref(props.filters.role || '');

const applyFilters = () => {
    router.get(
        route('admin.users.index'),
        {
            search: search.value || undefined,
            role: role.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const updateRole = (user, newRole) => {
    if (confirm(`Ubah role pengguna "${user.name}" menjadi "${newRole}"?`)) {
        router.post(route('admin.users.role', user.id), { role: newRole }, {
            preserveScroll: true,
        });
    }
};

const deleteUser = (user) => {
    if (confirm(`Apakah Anda yakin ingin menghapus pengguna "${user.name}"?`)) {
        router.delete(route('admin.users.destroy', user.id), {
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
                    <Users class="w-6 h-6 text-purple-700" />
                    Manajemen Pengguna Platform
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola data civitas akademika, pemilik kios kantin, dan hak akses pengguna
                </p>
            </div>

            <!-- Search & Role Filter Bar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="relative w-full sm:w-80">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nama, email, NIM..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600"
                    />
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <select
                        v-model="role"
                        @change="applyFilters"
                        class="text-xs rounded-xl border border-slate-200 py-1.5 px-3 focus:outline-none focus:border-purple-600 w-full sm:w-auto"
                    >
                        <option value="">Semua Role</option>
                        <option value="super_admin">Super Admin</option>
                        <option value="seller_store">Seller Kantin</option>
                        <option value="seller_student">Seller Mahasiswa</option>
                        <option value="user">User / Pembeli</option>
                    </select>

                    <button
                        @click="applyFilters"
                        class="px-4 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition-colors shrink-0"
                    >
                        Cari
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div v-if="users.data.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6">Nama Pengguna</th>
                                <th class="py-3 px-6">Email & Kontak</th>
                                <th class="py-3 px-6">NIM / Identitas</th>
                                <th class="py-3 px-6">Toko Terkait</th>
                                <th class="py-3 px-6">Role Akses</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="u in users.data" :key="u.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    {{ u.name }}
                                </td>

                                <td class="py-4 px-6">
                                    {{ u.email }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ u.phone || 'No telp -' }}</span>
                                </td>

                                <td class="py-4 px-6 font-mono text-slate-700">
                                    {{ u.nim || '-' }}
                                    <span class="block text-[10px] text-slate-400 font-sans">{{ u.major || '' }}</span>
                                </td>

                                <td class="py-4 px-6">
                                    <span v-if="u.store" class="font-bold text-emerald-800">
                                        {{ u.store.name }}
                                    </span>
                                    <span v-else class="text-slate-400 italic text-[11px]">Tidak ada toko</span>
                                </td>

                                <td class="py-4 px-6">
                                    <select
                                        :value="u.role"
                                        @change="updateRole(u, $event.target.value)"
                                        class="text-xs font-bold py-1 px-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600 bg-slate-50"
                                    >
                                        <option value="super_admin">Super Admin</option>
                                        <option value="seller_store">Seller Kantin</option>
                                        <option value="seller_student">Seller Mahasiswa</option>
                                        <option value="user">User / Pembeli</option>
                                        <option v-if="['admin', 'seller', 'buyer'].includes(u.role)" :value="u.role">
                                            {{ u.role }}
                                        </option>
                                    </select>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <button
                                        type="button"
                                        @click="deleteUser(u)"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-flex"
                                        title="Hapus Pengguna"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="p-12 text-center text-xs text-slate-400">
                    Tidak ada data pengguna yang sesuai.
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="users.links && users.links.length > 3" class="flex items-center justify-center gap-1.5 pt-4">
                <template v-for="(link, i) in users.links" :key="i">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        :class="[
                            'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors',
                            link.active
                                ? 'bg-purple-700 text-white shadow-sm'
                                : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'
                        ]"
                    />
                    <span
                        v-else
                        v-html="link.label"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-300 cursor-not-allowed"
                    />
                </template>
            </div>
        </div>
    </AdminLayout>
</template>

