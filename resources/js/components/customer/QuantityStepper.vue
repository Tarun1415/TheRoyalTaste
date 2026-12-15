<template>
    <div v-if="disabled" class="px-3 py-1.5 rounded-xl bg-stone-100 dark:bg-stone-800 text-stone-400 dark:text-stone-500 text-xs font-semibold">
        Unavailable
    </div>
    <button
        v-else-if="quantity === 0"
        type="button"
        class="px-5 py-1.5 rounded-xl bg-white dark:bg-stone-900 text-orange-600 dark:text-orange-400 border border-orange-300 dark:border-orange-500/60 hover:bg-orange-600 hover:text-white hover:border-orange-600 dark:hover:bg-orange-600 dark:hover:text-white text-xs font-extrabold tracking-wider transition-all duration-200 active:scale-95 cursor-pointer shadow-md"
        @click="$emit('add')"
    >
        + ADD
    </button>
    <div
        v-else
        class="inline-flex items-center rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 text-white shadow-md shadow-orange-600/20 overflow-hidden"
    >
        <button
            type="button"
            class="px-2.5 py-1.5 hover:bg-black/10 transition active:scale-90 cursor-pointer"
            aria-label="Decrease quantity"
            @click="$emit('decrement')"
        >
            <Minus class="w-3.5 h-3.5 stroke-[2.5]" />
        </button>
        <span class="min-w-[24px] text-center text-xs font-bold tabular-nums">
            {{ quantity }}
        </span>
        <button
            type="button"
            class="px-2.5 py-1.5 hover:bg-black/10 transition active:scale-90 cursor-pointer"
            aria-label="Increase quantity"
            @click="$emit('increment')"
        >
            <Plus class="w-3.5 h-3.5 stroke-[2.5]" />
        </button>
    </div>
</template>

<script setup>
import { Minus, Plus } from 'lucide-vue-next';

defineProps({
    quantity: { type: Number, default: 0 },
    disabled: { type: Boolean, default: false },
});

defineEmits(['add', 'increment', 'decrement']);
</script>
