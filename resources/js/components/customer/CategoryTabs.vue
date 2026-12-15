<template>
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
        <button
            v-for="category in categories"
            :key="category"
            type="button"
            class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
            :class="
                modelValue === category
                    ? 'bg-gradient-to-r from-stone-900 to-stone-800 dark:from-orange-600 dark:to-amber-500 text-white shadow-md shadow-stone-900/15 dark:shadow-orange-600/20'
                    : 'bg-white dark:bg-stone-900 text-stone-600 dark:text-stone-300 border border-stone-200/80 dark:border-stone-800 hover:border-orange-300 dark:hover:border-orange-500/60 hover:text-orange-700 dark:hover:text-orange-400'
            "
            @click="$emit('update:modelValue', category)"
        >
            <span>{{ category }}</span>
            <span
                v-if="counts && counts[category] !== undefined"
                class="text-[11px] px-1.5 py-0.2 rounded-full tabular-nums"
                :class="
                    modelValue === category
                        ? 'bg-white/20 text-amber-200 dark:text-white'
                        : 'bg-stone-100 dark:bg-stone-800 text-stone-500 dark:text-stone-400'
                "
            >
                {{ counts[category] }}
            </span>
        </button>
    </div>
</template>

<script setup>
defineProps({
    categories: { type: Array, required: true },
    modelValue: { type: String, required: true },
    counts: { type: Object, default: null },
});

defineEmits(['update:modelValue']);
</script>
