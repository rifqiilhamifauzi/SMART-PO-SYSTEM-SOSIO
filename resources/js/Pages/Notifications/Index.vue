<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Bell,
    CheckCheck,
    ClipboardList,
    MessageSquare,
    Store,
    Info,
    ArrowRight
} from 'lucide-vue-next';

const props = defineProps({
    notifications: {
        type: Object,
        required: true,
    },
});

const markAllRead = () => {
    router.post(route('notifications.markAllRead'));
};

const openNotification = (notif) => {
    router.post(route('notifications.read', notif.id));
};
</script>

<template>
    <AppLayout title="Notifikasi Saya - Smart PO">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <Bell class="w-6 h-6 text-emerald-700" />
                        Pusat Notifikasi
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Pemberitahuan perubahan status pesanan, pesan chat baru, dan info toko
                    </p>
                </div>

                <button
                    v-if="notifications.data.some(n => !n.is_read)"
                    type="button"
                    @click="markAllRead"
                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline flex items-center gap-1.5"
                >
                    <CheckCheck class="w-4 h-4" />
                    Tandai Semua Dibaca
                </button>
            </div>

            <!-- Notifications List -->
            <div v-if="notifications.data.length > 0" class="space-y-3">
                <div
                    v-for="notif in notifications.data"
                    :key="notif.id"
                    @click="openNotification(notif)"
                    :class="[
                        'p-4 rounded-2xl border transition-all cursor-pointer flex items-start gap-3.5',
                        notif.is_read
                            ? 'bg-white border-slate-200/80 hover:border-slate-300'
                            : 'bg-emerald-50/50 border-emerald-200 shadow-sm hover:border-emerald-300'
                    ]"
                >
                    <!-- Type Icon -->
                    <div
                        :class="[
                            'w-10 h-10 rounded-2xl flex items-center justify-center shrink-0 shadow-sm',
                            notif.type === 'order' || notif.type === 'status'
                                ? 'bg-emerald-100 text-emerald-800'
                                : notif.type === 'chat'
                                ? 'bg-amber-100 text-amber-800'
                                : 'bg-purple-100 text-purple-800'
                        ]"
                    >
                        <ClipboardList v-if="notif.type === 'order' || notif.type === 'status'" class="w-5 h-5" />
                        <MessageSquare v-else-if="notif.type === 'chat'" class="w-5 h-5" />
                        <Store v-else class="w-5 h-5" />
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h4 :class="['text-xs font-bold truncate', notif.is_read ? 'text-slate-800' : 'text-emerald-950']">
                                {{ notif.title }}
                            </h4>
                            <span class="text-[10px] text-slate-400 shrink-0">
                                {{ new Date(notif.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            {{ notif.message }}
                        </p>
                    </div>

                    <div v-if="!notif.is_read" class="w-2 h-2 rounded-full bg-emerald-600 shrink-0 mt-2"></div>
                </div>
            </div>

            <!-- Empty Notifications -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <Bell class="w-8 h-8 text-slate-300 mx-auto mb-2" />
                <h3 class="text-sm font-bold text-slate-800">Tidak ada notifikasi</h3>
                <p class="text-xs text-slate-400 mt-1">Anda akan menerima update pesanan dan pesan di sini.</p>
            </div>
        </div>
    </AppLayout>
</template>

