<script setup>
defineProps({
    iconClass: {
        type: String,
        default: 'w-5 h-5 text-white',
    },
});
</script>

<template>
    <svg
        :class="iconClass"
        viewBox="0 0 24 24"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        <!-- Handle -->
        <path
            d="M8.5 8.5V6.75a3.5 3.5 0 0 1 7 0V8.5"
            stroke="currentColor"
            stroke-width="1.9"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <!-- Shopping Bag Body -->
        <path
            d="M5.25 8.5h13.5l-.85 10.2a2.25 2.25 0 0 1-2.24 2.05H8.34a2.25 2.25 0 0 1-2.24-2.05L5.25 8.5Z"
            stroke="currentColor"
            stroke-width="1.9"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <!-- Pre-Order Clock Dial -->
        <circle
            cx="12"
            cy="14.5"
            r="3.1"
            stroke="currentColor"
            stroke-width="1.65"
        />
        <path
            d="M12 13.15v1.45l1.05.75"
            stroke="currentColor"
            stroke-width="1.65"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>
</template>
