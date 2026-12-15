<template>
    <BaseModal :model-value="modelValue" title="Accept Order & Set Prep Time" size="sm" @update:model-value="$emit('update:modelValue', $event)">
        <div v-if="order" class="space-y-4">
            <div class="rounded-xl bg-stone-50 dark:bg-stone-800/70 p-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-stone-900 dark:text-white">
                        {{ order.order_number }} · Table {{ order.table_number }}
                    </p>
                    <p class="text-xs text-stone-500 dark:text-stone-400">{{ order.customer_name }}</p>
                </div>
                <span class="text-sm font-bold text-orange-600">{{ order.items?.length || 0 }} items</span>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400 mb-2">
                    Select Preparation Time
                </label>
                <div class="grid grid-cols-4 gap-2">
                    <button
                        v-for="mins in presets"
                        :key="mins"
                        type="button"
                        class="py-2 rounded-xl text-sm font-bold border transition cursor-pointer"
                        :class="
                            estimatedMinutes === mins
                                ? 'bg-orange-600 text-white border-orange-600 shadow-sm'
                                : 'bg-white dark:bg-stone-800 text-stone-700 dark:text-stone-200 border-stone-200 dark:border-stone-700 hover:border-orange-400'
                        "
                        @click="estimatedMinutes = mins"
                    >
                        {{ mins }}m
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                    Custom Minutes
                </label>
                <input
                    v-model.number="estimatedMinutes"
                    type="number"
                    min="1"
                    max="180"
                    class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm font-semibold text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                />
            </div>
        </div>

        <template #footer>
            <BaseButton variant="ghost" @click="$emit('update:modelValue', false)">Cancel</BaseButton>
            <BaseButton variant="success" :loading="loading" @click="submit">
                Confirm & Accept
            </BaseButton>
        </template>
    </BaseModal>
</template>

<script setup>
import { ref, watch } from 'vue';
import BaseModal from '../common/BaseModal.vue';
import BaseButton from '../common/BaseButton.vue';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    order: { type: Object, default: null },
    loading: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'confirm']);

const presets = [10, 15, 20, 30];
const estimatedMinutes = ref(20);

watch(
    () => props.modelValue,
    (open) => {
        if (open) estimatedMinutes.value = 20;
    }
);

function submit() {
    const mins = Math.max(1, Math.min(180, Number(estimatedMinutes.value) || 20));
    emit('confirm', mins);
}
</script>
