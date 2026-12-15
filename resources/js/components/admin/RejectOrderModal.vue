<template>
    <BaseModal :model-value="modelValue" title="Reject Order" size="sm" @update:model-value="$emit('update:modelValue', $event)">
        <div v-if="order" class="space-y-4">
            <p class="text-sm text-stone-600 dark:text-stone-300">
                Provide a clear reason for rejecting <strong>{{ order.order_number }}</strong> (Table {{ order.table_number }}).
            </p>

            <div class="flex flex-wrap gap-1.5">
                <button
                    v-for="preset in quickReasons"
                    :key="preset"
                    type="button"
                    class="px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-red-50 hover:text-red-700 transition cursor-pointer"
                    @click="reason = preset"
                >
                    {{ preset }}
                </button>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                    Rejection Reason *
                </label>
                <textarea
                    v-model="reason"
                    rows="3"
                    placeholder="e.g., Ingredient out of stock..."
                    class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500"
                />
            </div>
        </div>

        <template #footer>
            <BaseButton variant="ghost" @click="$emit('update:modelValue', false)">Cancel</BaseButton>
            <BaseButton
                variant="danger"
                :loading="loading"
                :disabled="reason.trim().length < 3"
                @click="$emit('confirm', reason.trim())"
            >
                Reject Order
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

defineEmits(['update:modelValue', 'confirm']);

const quickReasons = [
    'Item currently out of stock',
    'Kitchen closing shortly',
    'Unable to fulfill special request',
];

const reason = ref('');

watch(
    () => props.modelValue,
    (open) => {
        if (open) reason.value = '';
    }
);
</script>
