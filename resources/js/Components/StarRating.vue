<script setup>
import { computed } from 'vue';
import { Star } from 'lucide-vue-next';

const props = defineProps({
    rating: {
        type: [Number, String],
        default: 0,
    },
    reviewsCount: {
        type: Number,
        default: 0,
    },
    interactive: {
        type: Boolean,
        default: false,
    },
    modelValue: {
        type: Number,
        default: 0,
    },
    size: {
        type: String,
        default: 'sm', // sm, md, lg
    },
});

const emit = defineEmits(['update:modelValue']);

const numericRating = computed(() => Number(props.interactive ? props.modelValue : props.rating));

const sizeClasses = computed(() => {
    switch (props.size) {
        case 'lg': return 'w-6 h-6';
        case 'md': return 'w-5 h-5';
        default: return 'w-4 h-4';
    }
});

const selectRating = (star) => {
    if (props.interactive) {
        emit('update:modelValue', star);
    }
};
</script>

<template>
    <div class="inline-flex items-center gap-1.5">
        <div class="flex items-center gap-0.5">
            <button
                v-for="star in 5"
                :key="star"
                type="button"
                :disabled="!interactive"
                @click="selectRating(star)"
                :class="[
                    'transition-colors duration-150',
                    interactive ? 'cursor-pointer hover:scale-110 active:scale-95' : 'cursor-default'
                ]"
            >
                <Star
                    :class="[
                        sizeClasses,
                        star <= numericRating
                            ? 'fill-amber-400 text-amber-400'
                            : 'fill-slate-100 text-slate-300'
                    ]"
                />
            </button>
        </div>
        <span v-if="!interactive && (rating > 0 || reviewsCount > 0)" class="text-xs font-semibold text-slate-700">
            {{ Number(rating).toFixed(1) }}
            <span v-if="reviewsCount > 0" class="text-slate-400 font-normal">({{ reviewsCount }})</span>
        </span>
    </div>
</template>

