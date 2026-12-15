<template>
    <article
        class="group relative flex items-stretch justify-between gap-4 p-4 sm:p-5 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/75 dark:border-stone-800 shadow-xs hover:shadow-lg hover:border-orange-200/90 dark:hover:border-orange-500/50 transition-all duration-300"
        :class="{ 'opacity-65 grayscale-[30%]': !item.is_available }"
    >
        <!-- Left: Dish Details -->
        <div class="flex-1 min-w-0 flex flex-col justify-between py-0.5">
            <div>
                <div class="flex items-center gap-2">
                    <!-- FSSAI Veg / Non-Veg Square Dot -->
                    <span
                        class="w-4 h-4 rounded-[4px] bg-white dark:bg-stone-950 flex items-center justify-center shrink-0 border-[1.5px]"
                        :class="item.is_veg ? 'border-emerald-600' : 'border-red-600'"
                        :title="item.is_veg ? 'Vegetarian' : 'Non-Vegetarian'"
                    >
                        <span
                            class="w-2 h-2 rounded-full"
                            :class="item.is_veg ? 'bg-emerald-600' : 'bg-red-600'"
                        />
                    </span>

                    <span class="text-[10px] font-bold uppercase tracking-wider text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-950/60 px-2 py-0.5 rounded-full">
                        {{ item.category }}
                    </span>
                </div>

                <h3 class="mt-2 text-base sm:text-[17px] font-bold text-stone-900 dark:text-white leading-snug group-hover:text-orange-700 dark:group-hover:text-orange-400 transition-colors">
                    {{ item.name }}
                </h3>

                <p class="mt-1 text-base font-extrabold text-stone-900 dark:text-stone-100 tabular-nums">
                    {{ formatCurrency(item.price) }}
                </p>

                <p class="mt-1.5 text-xs text-stone-500 dark:text-stone-400 line-clamp-2 leading-relaxed">
                    {{ item.description }}
                </p>
            </div>
        </div>

        <!-- Right: Dish Photo + Floating Add/Stepper -->
        <div class="relative w-28 sm:w-32 shrink-0 flex flex-col items-center pb-3">
            <div class="relative w-28 h-28 sm:w-32 sm:h-32 rounded-2xl overflow-hidden bg-stone-100 dark:bg-stone-800 shadow-sm border border-stone-100 dark:border-stone-800">
                <img
                    :src="imgSrc"
                    :alt="item.name"
                    class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                    loading="lazy"
                    @error="onImgError"
                />
                <div
                    v-if="!item.is_available"
                    class="absolute inset-0 bg-stone-900/55 backdrop-blur-[1px] flex items-center justify-center"
                >
                    <span class="px-2 py-1 rounded-lg bg-white/95 text-stone-900 text-[10px] font-extrabold uppercase tracking-wider">
                        Sold Out
                    </span>
                </div>
            </div>

            <!-- Overlapping Floating Stepper (Zomato/Swiggy signature) -->
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 z-10 shadow-md rounded-xl">
                <QuantityStepper
                    :quantity="quantity"
                    :disabled="!item.is_available"
                    @add="$emit('add', item)"
                    @increment="$emit('increment', item.id)"
                    @decrement="$emit('decrement', item.id)"
                />
            </div>
        </div>
    </article>
</template>

<script setup>
import { ref, watch } from 'vue';
import QuantityStepper from './QuantityStepper.vue';
import { formatCurrency } from '../../utils/formatCurrency';

const FALLBACK_IMAGE = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';

const props = defineProps({
    item: { type: Object, required: true },
    quantity: { type: Number, default: 0 },
});

defineEmits(['add', 'increment', 'decrement']);

const imgSrc = ref(props.item.image_url || FALLBACK_IMAGE);

watch(
    () => props.item.image_url,
    (val) => {
        imgSrc.value = val || FALLBACK_IMAGE;
    }
);

function onImgError() {
    imgSrc.value = FALLBACK_IMAGE;
}
</script>
