<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, AlertTriangle, XCircle, Info, X } from 'lucide-vue-next';

const page = usePage();
const flash = computed(() => page.props.flash || {});
const visible = ref(true);

watch(flash, (newVal) => {
    if (newVal.success || newVal.error || newVal.warning || newVal.info) {
        visible.value = true;
        setTimeout(() => {
            visible.value = false;
        }, 5000);
    }
}, { deep: true });

const dismiss = () => {
    visible.value = false;
};
</script>

<template>
    <div v-if="visible && (flash.success || flash.error || flash.warning || flash.info)" class="fixed bottom-5 right-5 z-50 max-w-md w-full px-4 animate-in fade-in slide-in-from-bottom-5 duration-300">
        <!-- Success Toast -->
        <div v-if="flash.success" class="flex items-start gap-3 p-4 bg-white border border-emerald-200 rounded-2xl shadow-xl shadow-emerald-900/5 text-slate-800">
            <div class="p-2 bg-emerald-100 text-emerald-700 rounded-xl shrink-0">
                <CheckCircle2 class="w-5 h-5" />
            </div>
            <div class="flex-1 pt-0.5">
                <h4 class="text-sm font-semibold text-emerald-900">Berhasil!</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ flash.success }}</p>
            </div>
            <button @click="dismiss" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <X class="w-4 h-4" />
            </button>
        </div>

        <!-- Error Toast -->
        <div v-else-if="flash.error" class="flex items-start gap-3 p-4 bg-white border border-rose-200 rounded-2xl shadow-xl shadow-rose-900/5 text-slate-800">
            <div class="p-2 bg-rose-100 text-rose-700 rounded-xl shrink-0">
                <XCircle class="w-5 h-5" />
            </div>
            <div class="flex-1 pt-0.5">
                <h4 class="text-sm font-semibold text-rose-900">Perhatian!</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ flash.error }}</p>
            </div>
            <button @click="dismiss" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <X class="w-4 h-4" />
            </button>
        </div>

        <!-- Warning Toast -->
        <div v-else-if="flash.warning" class="flex items-start gap-3 p-4 bg-white border border-amber-200 rounded-2xl shadow-xl shadow-amber-900/5 text-slate-800">
            <div class="p-2 bg-amber-100 text-amber-700 rounded-xl shrink-0">
                <AlertTriangle class="w-5 h-5" />
            </div>
            <div class="flex-1 pt-0.5">
                <h4 class="text-sm font-semibold text-amber-900">Pemberitahuan</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ flash.warning }}</p>
            </div>
            <button @click="dismiss" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <X class="w-4 h-4" />
            </button>
        </div>

        <!-- Info Toast -->
        <div v-else-if="flash.info" class="flex items-start gap-3 p-4 bg-white border border-sky-200 rounded-2xl shadow-xl shadow-sky-900/5 text-slate-800">
            <div class="p-2 bg-sky-100 text-sky-700 rounded-xl shrink-0">
                <Info class="w-5 h-5" />
            </div>
            <div class="flex-1 pt-0.5">
                <h4 class="text-sm font-semibold text-sky-900">Info</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ flash.info }}</p>
            </div>
            <button @click="dismiss" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <X class="w-4 h-4" />
            </button>
        </div>
    </div>
</template>

