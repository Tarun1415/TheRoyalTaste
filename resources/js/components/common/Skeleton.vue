<template>
    <div
        class="animate-pulse bg-stone-200/80 dark:bg-stone-800"
        :class="[roundedClass, customClass]"
    />
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    rounded: { type: String, default: 'xl' },
    customClass: { type: String, default: 'h-4 w-full' },
});

const roundedClass = computed(() => {
    switch (props.rounded) {
        case 'full':
            return 'rounded-full';
        case '2xl':
            return 'rounded-2xl';
        case 'lg':
            return 'rounded-lg';
        default:
            return 'rounded-xl';
    }
});
</script>
