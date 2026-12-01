<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { ShieldCheck, Lock, Mail, ChevronDown, ChevronUp, AlertCircle, ArrowRight } from 'lucide-vue-next';

const props = defineProps({
    canResetPassword: {
        type: Boolean,
        default: true,
    },
    status: {
        type: String,
        default: null,
    },
});

const page = usePage();
const flashError = computed(() => page.props.flash?.error);
const flashSuccess = computed(() => page.props.flash?.success);

// Toggle for discreet Super Admin manual credentials login
const showAdminLogin = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submitAdmin = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Welcome to Smart PO - Masuk Akun" />

        <div class="space-y-6">
            <!-- Header Section -->
            <div class="text-center space-y-1.5">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                    Welcome to Smart PO
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
                    Satu platform untuk menemukan dan memesan produk favoritmu.
                </p>
            </div>

            <!-- Flash Error / Success Notifications -->
            <div
                v-if="status || flashSuccess"
                class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-2.5 text-xs text-emerald-800 font-medium"
            >
                <ShieldCheck class="w-4 h-4 text-emerald-600 shrink-0" />
                <span>{{ status || flashSuccess }}</span>
            </div>

            <div
                v-if="flashError"
                class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl flex items-center gap-2.5 text-xs text-rose-800 font-medium"
            >
                <AlertCircle class="w-4 h-4 text-rose-600 shrink-0" />
                <span>{{ flashError }}</span>
            </div>

            <!-- Primary Action: Continue with Google -->
            <div class="space-y-3 pt-1">
                <a
                    :href="route('auth.google.redirect')"
                    class="w-full flex items-center justify-center gap-3 px-5 py-3.5 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-800 font-bold text-sm shadow-xs hover:shadow-md transition-all duration-200 group"
                >
                    <!-- Official Google 4-Color SVG Icon -->
                    <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                        <path
                            fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                        />
                        <path
                            fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                        />
                        <path
                            fill="#FBBC05"
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                        />
                        <path
                            fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                        />
                    </svg>
                    <span>Continue with Google</span>
                </a>

                <!-- Security Statement -->
                <div class="flex items-center justify-center gap-1.5 text-center text-[11px] text-slate-500 font-medium">
                    <ShieldCheck class="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                    <span>Dilindungi oleh Google Single Sign-On &bull; Aman & Terenkripsi</span>
                </div>
            </div>

            <!-- Quick Note about Store Registration -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200/80 text-[11px] text-slate-600 leading-relaxed text-center">
                <span>Ingin membuka toko? Masuk terlebih dahulu dengan akun Google, lalu gunakan fitur </span>
                <span class="font-bold text-emerald-800">"Buka Toko"</span>
                <span> di dalam aplikasi.</span>
            </div>

            <!-- Discreet Super Admin Manual Login Toggle -->
            <div class="pt-2 border-t border-slate-100">
                <button
                    type="button"
                    @click="showAdminLogin = !showAdminLogin"
                    class="w-full flex items-center justify-center gap-1.5 py-1.5 text-[11px] font-semibold text-slate-400 hover:text-slate-600 transition-colors"
                >
                    <Lock class="w-3 h-3" />
                    <span>Akses Super Admin</span>
                    <ChevronDown v-if="!showAdminLogin" class="w-3 h-3" />
                    <ChevronUp v-else class="w-3 h-3" />
                </button>

                <!-- Super Admin Login Form (Collapsible) -->
                <transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-2"
                >
                    <form
                        v-if="showAdminLogin"
                        @submit.prevent="submitAdmin"
                        class="mt-3.5 p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3"
                    >
                        <div class="flex items-center gap-1.5 pb-1 border-b border-slate-200 text-xs font-bold text-slate-700">
                            <Lock class="w-3.5 h-3.5 text-purple-700" />
                            <span>Login Manual Super Admin</span>
                        </div>

                        <div>
                            <InputLabel for="admin_email" value="Email Administrator" class="text-xs font-semibold text-slate-700" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <Mail class="w-3.5 h-3.5" />
                                </div>
                                <TextInput
                                    id="admin_email"
                                    type="email"
                                    v-model="form.email"
                                    placeholder="admin@preorder.test"
                                    class="pl-9 w-full text-xs rounded-xl"
                                    required
                                />
                            </div>
                            <InputError class="mt-1" :message="form.errors.email" />
                        </div>

                        <div>
                            <InputLabel for="admin_password" value="Password" class="text-xs font-semibold text-slate-700" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <Lock class="w-3.5 h-3.5" />
                                </div>
                                <TextInput
                                    id="admin_password"
                                    type="password"
                                    v-model="form.password"
                                    placeholder="••••••••"
                                    class="pl-9 w-full text-xs rounded-xl"
                                    required
                                />
                            </div>
                            <InputError class="mt-1" :message="form.errors.password" />
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <Checkbox v-model:checked="form.remember" name="remember" />
                                <span class="text-[11px] text-slate-600">Ingat Saya</span>
                            </label>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-colors disabled:opacity-50"
                            >
                                <span>Masuk</span>
                                <ArrowRight class="w-3 h-3" />
                            </button>
                        </div>
                    </form>
                </transition>
            </div>
        </div>
    </GuestLayout>
</template>
