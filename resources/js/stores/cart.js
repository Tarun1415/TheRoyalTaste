import { computed, ref, watch } from 'vue';
import { defineStore } from 'pinia';

const STORAGE_KEY = 'trt_cart_items';

function loadSavedItems() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

export const useCartStore = defineStore('cart', () => {
    const items = ref(loadSavedItems());

    watch(
        items,
        (val) => {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(val));
        },
        { deep: true }
    );

    const totalItems = computed(() =>
        items.value.reduce((sum, item) => sum + Number(item.quantity || 0), 0)
    );

    const subtotal = computed(() =>
        Number(
            items.value
                .reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0)
                .toFixed(2)
        )
    );

    const tax = computed(() => Number((subtotal.value * 0.05).toFixed(2)));
    const total = computed(() => Number((subtotal.value + tax.value).toFixed(2)));
    const isEmpty = computed(() => items.value.length === 0);

    function getQuantity(menuItemId) {
        const found = items.value.find((i) => i.menu_item_id === menuItemId);
        return found ? found.quantity : 0;
    }

    function addItem(menuItem) {
        const existing = items.value.find((i) => i.menu_item_id === menuItem.id);
        if (existing) {
            existing.quantity += 1;
            return;
        }
        items.value.push({
            menu_item_id: menuItem.id,
            name: menuItem.name,
            price: Number(menuItem.price),
            image_url: menuItem.image_url,
            is_veg: Boolean(menuItem.is_veg),
            quantity: 1,
            instructions: '',
        });
    }

    function increment(menuItemId) {
        const existing = items.value.find((i) => i.menu_item_id === menuItemId);
        if (existing && existing.quantity < 50) {
            existing.quantity += 1;
        }
    }

    function decrement(menuItemId) {
        const index = items.value.findIndex((i) => i.menu_item_id === menuItemId);
        if (index === -1) return;

        if (items.value[index].quantity <= 1) {
            items.value.splice(index, 1);
        } else {
            items.value[index].quantity -= 1;
        }
    }

    function updateInstructions(menuItemId, instructions) {
        const existing = items.value.find((i) => i.menu_item_id === menuItemId);
        if (existing) {
            existing.instructions = instructions;
        }
    }

    function removeItem(menuItemId) {
        items.value = items.value.filter((i) => i.menu_item_id !== menuItemId);
    }

    function clearCart() {
        items.value = [];
    }

    return {
        items,
        totalItems,
        subtotal,
        tax,
        total,
        isEmpty,
        getQuantity,
        addItem,
        increment,
        decrement,
        updateInstructions,
        removeItem,
        clearCart,
    };
});
