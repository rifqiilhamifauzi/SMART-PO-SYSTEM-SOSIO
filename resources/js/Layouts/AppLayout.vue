<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import FlashMessages from '@/Components/FlashMessages.vue';

defineProps({
    title: {
        type: String,
        default: 'Smart Pre-Ordering System',
    },
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#F8FAFC] text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">
        <Head :title="title" />

        <!-- Navigation Bar -->
        <Navbar />

        <!-- Main Dynamic Content Slot -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Flash Toast Notification Container -->
        <FlashMessages />

        <!-- Site Footer -->
        <Footer />
    </div>
</template>

