<template>
    <BaseModal
        :model-value="modelValue"
        :title="item ? 'Edit Menu Item' : 'Add Menu Item'"
        size="lg"
        @update:model-value="$emit('update:modelValue', $event)"
    >
        <form id="menu-item-form" class="space-y-4" @submit.prevent="handleSubmit">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Dish Name *
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="e.g., Smoked Paneer Tikka"
                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Category *
                    </label>
                    <input
                        v-model="form.category"
                        list="category-suggestions"
                        required
                        placeholder="Starters, Mains, Biryani & Rice..."
                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                    <datalist id="category-suggestions">
                        <option value="Starters" />
                        <option value="Mains" />
                        <option value="Biryani & Rice" />
                        <option value="Breads" />
                        <option value="Beverages" />
                        <option value="Desserts" />
                    </datalist>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                    Description
                </label>
                <textarea
                    v-model="form.description"
                    rows="2"
                    placeholder="Short appetizing description..."
                    class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Price (₹) *
                    </label>
                    <input
                        v-model.number="form.price"
                        type="number"
                        step="0.01"
                        min="1"
                        required
                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <label class="flex items-center gap-3 p-3 rounded-xl border border-stone-200 dark:border-stone-700 cursor-pointer mt-4 sm:mt-5">
                    <input v-model="form.is_veg" type="checkbox" class="w-4 h-4 accent-emerald-600 rounded" />
                    <span class="text-sm font-semibold text-stone-800 dark:text-stone-200">Vegetarian</span>
                </label>

                <label class="flex items-center gap-3 p-3 rounded-xl border border-stone-200 dark:border-stone-700 cursor-pointer mt-0 sm:mt-5">
                    <input v-model="form.is_available" type="checkbox" class="w-4 h-4 accent-orange-600 rounded" />
                    <span class="text-sm font-semibold text-stone-800 dark:text-stone-200">In Stock</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start pt-2">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Upload Dish Image (JPG, PNG, WEBP)
                    </label>
                    <input
                        type="file"
                        accept="image/*"
                        class="block w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 cursor-pointer"
                        @change="onFileChange"
                    />
                    <p class="mt-2 text-[11px] text-stone-400">Or paste an image URL below:</p>
                    <input
                        v-model="form.image_url"
                        type="url"
                        placeholder="https://images.unsplash.com/..."
                        class="mt-1 w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-xs text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <div v-if="previewUrl" class="rounded-xl overflow-hidden border border-stone-200 dark:border-stone-700 h-32 bg-stone-100">
                    <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover" />
                </div>
            </div>
        </form>

        <template #footer>
            <BaseButton variant="ghost" @click="$emit('update:modelValue', false)">Cancel</BaseButton>
            <BaseButton type="submit" form="menu-item-form" :loading="loading">
                {{ item ? 'Save Changes' : 'Create Item' }}
            </BaseButton>
        </template>
    </BaseModal>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import BaseModal from '../common/BaseModal.vue';
import BaseButton from '../common/BaseButton.vue';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    item: { type: Object, default: null },
    loading: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'submit']);

const form = reactive({
    name: '',
    description: '',
    price: 250,
    category: 'Starters',
    is_veg: true,
    is_available: true,
    image_url: '',
});

const imageFile = ref(null);
const localPreview = ref('');

const previewUrl = computed(() => localPreview.value || form.image_url || '');

watch(
    () => [props.modelValue, props.item],
    ([open]) => {
        if (!open) return;
        imageFile.value = null;
        localPreview.value = '';
        if (props.item) {
            form.name = props.item.name || '';
            form.description = props.item.description || '';
            form.price = Number(props.item.price || 0);
            form.category = props.item.category || 'Starters';
            form.is_veg = Boolean(props.item.is_veg);
            form.is_available = Boolean(props.item.is_available);
            form.image_url = props.item.image_url || '';
        } else {
            form.name = '';
            form.description = '';
            form.price = 250;
            form.category = 'Starters';
            form.is_veg = true;
            form.is_available = true;
            form.image_url = '';
        }
    },
    { immediate: true }
);

function onFileChange(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    imageFile.value = file;
    localPreview.value = URL.createObjectURL(file);
}

function handleSubmit() {
    const fd = new FormData();
    fd.append('name', form.name.trim());
    fd.append('description', form.description.trim());
    fd.append('price', String(form.price));
    fd.append('category', form.category.trim());
    fd.append('is_veg', form.is_veg ? '1' : '0');
    fd.append('is_available', form.is_available ? '1' : '0');

    if (imageFile.value) {
        fd.append('image', imageFile.value);
    } else if (form.image_url) {
        fd.append('image_url', form.image_url.trim());
    }

    emit('submit', fd);
}
</script>
