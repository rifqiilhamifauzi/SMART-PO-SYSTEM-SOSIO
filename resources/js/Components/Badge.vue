<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const config = computed(() => {
    switch (props.status) {
        case 'pending':
            return {
                label: 'Menunggu Konfirmasi',
                classes: 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-500/20',
                dot: 'bg-amber-500',
            };
        case 'confirmed':
            return {
                label: 'Dikonfirmasi',
                classes: 'bg-blue-50 text-blue-700 border-blue-200 ring-blue-500/20',
                dot: 'bg-blue-500',
            };
        case 'processing':
            return {
                label: 'Sedang Diproses',
                classes: 'bg-indigo-50 text-indigo-700 border-indigo-200 ring-indigo-500/20',
                dot: 'bg-indigo-500',
            };
        case 'ready_for_pickup':
            return {
                label: 'Siap Diambil',
                classes: 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-500/20',
                dot: 'bg-emerald-500 animate-pulse',
            };
        case 'shipped':
            return {
                label: 'Dalam Pengiriman',
                classes: 'bg-cyan-50 text-cyan-700 border-cyan-200 ring-cyan-500/20',
                dot: 'bg-cyan-500 animate-pulse',
            };
        case 'completed':
            return {
                label: 'Selesai',
                classes: 'bg-green-50 text-green-700 border-green-200 ring-green-500/20',
                dot: 'bg-green-600',
            };
        case 'rejected':
            return {
                label: 'Ditolak',
                classes: 'bg-rose-50 text-rose-700 border-rose-200 ring-rose-500/20',
                dot: 'bg-rose-500',
            };
        case 'cancelled':
            return {
                label: 'Dibatalkan',
                classes: 'bg-slate-100 text-slate-700 border-slate-200 ring-slate-500/20',
                dot: 'bg-slate-400',
            };
        case 'active':
            return {
                label: 'Aktif',
                classes: 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-500/20',
                dot: 'bg-emerald-500',
            };
        case 'suspended':
            return {
                label: 'Dinonaktifkan',
                classes: 'bg-rose-50 text-rose-700 border-rose-200 ring-rose-500/20',
                dot: 'bg-rose-500',
            };
        case 'approved':
            return {
                label: 'Disetujui',
                classes: 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-500/20',
                dot: 'bg-emerald-500',
            };
        default:
            return {
                label: props.status,
                classes: 'bg-slate-50 text-slate-700 border-slate-200 ring-slate-500/20',
                dot: 'bg-slate-400',
            };
    }
});
</script>

<template>
    <span :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border ring-1 ring-inset', config.classes]">
        <span :class="['w-1.5 h-1.5 rounded-full', config.dot]"></span>
        {{ config.label }}
    </span>
</template>

