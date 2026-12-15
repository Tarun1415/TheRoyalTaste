<template>
    <Teleport to="body">
        <Transition name="modal-pop">
            <div
                v-if="modelValue"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-sm"
                @click.self="close"
            >
                <div
                    class="w-full rounded-2xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 shadow-2xl overflow-hidden"
                    :class="maxWidthClass"
                >
                    <div
                        v-if="title || $slots.header"
                        class="flex items-center justify-between px-6 py-4 border-b border-stone-100 dark:border-stone-800"
                    >
                        <slot name="header">
                            <h3 class="text-lg font-bold text-stone-900 dark:text-stone-100">
                                {{ title }}
                            </h3>
                        </slot>
                        <button
                            type="button"
                            class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 dark:hover:text-stone-200 dark:hover:bg-stone-800 transition cursor-pointer"
                            @click="close"
                            aria-label="Close modal"
                        >
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="p-6 max-h-[80vh] overflow-y-auto">
                        <slot />
                    </div>

                    <div
                        v-if="$slots.footer"
                        class="px-6 py-4 bg-stone-50 dark:bg-stone-950/50 border-t border-stone-100 dark:border-stone-800 flex items-center justify-end gap-3"
                    >
                        <slot name="footer" />
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { computed, onMounted, onUnmounted } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    title: { type: String, default: '' },
    size: { type: String, default: 'md' },
});

const emit = defineEmits(['update:modelValue']);

const maxWidthClass = computed(() => {
    switch (props.size) {
        case 'sm':
            return 'max-w-sm';
        case 'lg':
            return 'max-w-2xl';
        case 'xl':
            return 'max-w-4xl';
        default:
            return 'max-w-lg';
    }
});

function close() {
    emit('update:modelValue', false);
}

function onKeyDown(e) {
    if (e.key === 'Escape' && props.modelValue) {
        close();
    }
}

onMounted(() => window.addEventListener('keydown', onKeyDown));
onUnmounted(() => window.removeEventListener('keydown', onKeyDown));
</script>
