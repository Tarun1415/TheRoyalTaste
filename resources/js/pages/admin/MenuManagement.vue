<template>
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                Menu Catalog ({{ items.length }} dishes)
            </p>
            <BaseButton size="sm" @click="openCreateModal">
                <Plus class="w-4 h-4" />
                Add Dish
            </BaseButton>
        </div>
            <!-- Filters -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative w-full sm:w-72">
                    <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search dishes..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                    <button
                        v-for="cat in categories"
                        :key="cat"
                        type="button"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer shrink-0"
                        :class="
                            selectedCategory === cat
                                ? 'bg-stone-900 dark:bg-orange-600 text-white'
                                : 'bg-white dark:bg-stone-900 text-stone-600 dark:text-stone-300 border border-stone-200 dark:border-stone-800'
                        "
                        @click="selectedCategory = cat"
                    >
                        {{ cat }}
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <Skeleton v-for="n in 6" :key="n" custom-class="h-32 w-full" rounded="2xl" />
            </div>

            <!-- Empty -->
            <EmptyState
                v-else-if="filteredItems.length === 0"
                title="No dishes found"
                description="Add a new menu item or adjust your search filter."
            >
                <template #action>
                    <BaseButton @click="openCreateModal">Add First Dish</BaseButton>
                </template>
            </EmptyState>

            <!-- Dishes Grid -->
            <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <div
                    v-for="item in filteredItems"
                    :key="item.id"
                    class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-4 shadow-sm flex gap-3.5"
                >
                    <img
                        :src="item.image_url || fallbackImg"
                        :alt="item.name"
                        class="w-22 h-22 rounded-xl object-cover shrink-0 bg-stone-100"
                    />

                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span
                                        class="w-3.5 h-3.5 rounded-xs border flex items-center justify-center shrink-0"
                                        :class="item.is_veg ? 'border-emerald-600' : 'border-red-600'"
                                    >
                                        <span
                                            class="w-1.5 h-1.5 rounded-full"
                                            :class="item.is_veg ? 'bg-emerald-600' : 'bg-red-600'"
                                        />
                                    </span>
                                    <h3 class="text-sm font-bold text-stone-900 dark:text-white truncate">
                                        {{ item.name }}
                                    </h3>
                                </div>
                                <span class="text-sm font-extrabold text-orange-600 shrink-0 tabular-nums">
                                    {{ formatCurrency(item.price) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                {{ item.category }}
                            </p>
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-2">
                            <button
                                type="button"
                                class="px-2.5 py-1 rounded-full text-[11px] font-bold transition cursor-pointer"
                                :class="
                                    item.is_available
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                        : 'bg-stone-200 text-stone-600 dark:bg-stone-800 dark:text-stone-400'
                                "
                                @click="toggleAvailability(item)"
                            >
                                {{ item.is_available ? 'In Stock' : 'Out of Stock' }}
                            </button>

                            <div class="flex items-center gap-1">
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-stone-500 hover:text-orange-600 hover:bg-stone-100 dark:hover:bg-stone-800 transition cursor-pointer"
                                    title="Edit"
                                    @click="openEditModal(item)"
                                >
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-stone-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition cursor-pointer"
                                    title="Delete"
                                    @click="handleDelete(item)"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <MenuItemForm
            v-model="modalOpen"
            :item="editingItem"
            :loading="saving"
            @submit="handleFormSubmit"
        />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import MenuItemForm from '../../components/admin/MenuItemForm.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import {
    createAdminMenuItem,
    deleteAdminMenuItem,
    fetchAdminMenuItems,
    updateAdminMenuItem,
} from '../../api/admin';
import { extractErrorMessage } from '../../api/axios';
import { formatCurrency } from '../../utils/formatCurrency';

const fallbackImg = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80';
const toast = useToast();

const items = ref([]);
const loading = ref(true);
const saving = ref(false);
const search = ref('');
const selectedCategory = ref('All');
const modalOpen = ref(false);
const editingItem = ref(null);

const categories = computed(() => {
    const unique = [...new Set(items.value.map((i) => i.category))];
    return ['All', ...unique];
});

const filteredItems = computed(() => {
    const q = search.value.trim().toLowerCase();
    return items.value.filter((item) => {
        if (selectedCategory.value !== 'All' && item.category !== selectedCategory.value) {
            return false;
        }
        if (q && !item.name.toLowerCase().includes(q) && !item.category.toLowerCase().includes(q)) {
            return false;
        }
        return true;
    });
});

async function loadItems() {
    loading.value = true;
    try {
        const { data } = await fetchAdminMenuItems();
        items.value = data.items || [];
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        loading.value = false;
    }
}

onMounted(loadItems);

function openCreateModal() {
    editingItem.value = null;
    modalOpen.value = true;
}

function openEditModal(item) {
    editingItem.value = item;
    modalOpen.value = true;
}

async function handleFormSubmit(formData) {
    saving.value = true;
    try {
        if (editingItem.value) {
            const { data } = await updateAdminMenuItem(editingItem.value.id, formData);
            const idx = items.value.findIndex((i) => i.id === editingItem.value.id);
            if (idx !== -1) items.value[idx] = data.item;
            toast.success('Dish updated!');
        } else {
            const { data } = await createAdminMenuItem(formData);
            items.value.unshift(data.item);
            toast.success('Dish added to menu!');
        }
        modalOpen.value = false;
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        saving.value = false;
    }
}

async function toggleAvailability(item) {
    const fd = new FormData();
    fd.append('name', item.name);
    fd.append('description', item.description || '');
    fd.append('price', String(item.price));
    fd.append('category', item.category);
    fd.append('is_veg', item.is_veg ? '1' : '0');
    fd.append('is_available', !item.is_available ? '1' : '0');

    try {
        const { data } = await updateAdminMenuItem(item.id, fd);
        const idx = items.value.findIndex((i) => i.id === item.id);
        if (idx !== -1) items.value[idx] = data.item;
        toast.success(`${data.item.name} is now ${data.item.is_available ? 'In Stock' : 'Out of Stock'}`);
    } catch (err) {
        toast.error(extractErrorMessage(err));
    }
}

async function handleDelete(item) {
    if (!window.confirm(`Delete "${item.name}" from the menu?`)) return;
    try {
        await deleteAdminMenuItem(item.id);
        items.value = items.value.filter((i) => i.id !== item.id);
        toast.info('Dish deleted.');
    } catch (err) {
        toast.error(extractErrorMessage(err));
    }
}
</script>
