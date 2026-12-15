<template>
    <CustomerLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-28 lg:pb-12">
            <!-- Top Restaurant Strip & Table QR Banner -->
            <div class="pt-5 space-y-4">
                <div class="rounded-2xl bg-gradient-to-r from-[#1C1917] to-stone-800 text-white p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4 shadow-md">
                    <div>
                        <div class="flex items-center gap-2 text-xs text-amber-300 font-semibold">
                            <Sparkles class="w-3.5 h-3.5" />
                            <span>Live Dine-In Menu</span>
                            <span>•</span>
                            <span class="text-emerald-300">Kitchen Open</span>
                        </div>
                        <h1 class="mt-1 text-xl sm:text-2xl font-extrabold tracking-tight">
                            The Royal Taste Menu
                        </h1>
                        <p class="text-xs sm:text-sm text-stone-300 mt-0.5">
                            Freshly prepared to order · 15–20 mins average prep time
                        </p>
                    </div>

                    <div class="flex items-center gap-3 text-xs">
                        <div class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/10 text-center">
                            <span class="block text-sm font-extrabold text-amber-300">{{ menuStore.items.length }}</span>
                            <span class="text-[10px] text-stone-300 uppercase tracking-wider">Dishes</span>
                        </div>
                        <div class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/10 text-center">
                            <span class="block text-sm font-extrabold text-emerald-300">4.9 ★</span>
                            <span class="text-[10px] text-stone-300 uppercase tracking-wider">Rating</span>
                        </div>
                    </div>
                </div>

                <!-- Missing Table QR Notice + Quick Table Pills -->
                <div
                    v-if="!tableStore.hasTable"
                    class="rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs"
                >
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
                            <QrCode class="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-amber-950 dark:text-amber-200">Please scan the QR code on your table</h2>
                            <p class="mt-0.5 text-xs text-amber-800 dark:text-amber-300/80 leading-relaxed">
                                Browse freely below. Scanning your table QR (e.g. <code class="px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-900/70 font-semibold">/menu?table=5</code>) or picking a table links your order.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 flex-wrap shrink-0">
                        <span class="text-[11px] font-semibold text-amber-900 dark:text-amber-300 mr-1">Quick select:</span>
                        <button
                            v-for="num in [1, 2, 3, 4, 5]"
                            :key="num"
                            type="button"
                            class="px-2.5 py-1 rounded-lg bg-white dark:bg-stone-900 border border-amber-300 dark:border-amber-700 text-xs font-bold text-amber-900 dark:text-amber-200 hover:bg-amber-600 hover:text-white hover:border-amber-600 transition cursor-pointer"
                            @click="selectQuickTable(num)"
                        >
                            T{{ num }}
                        </button>
                    </div>
                </div>

                <div
                    v-else-if="menuStore.tableValid === false"
                    class="rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 p-4 flex items-start gap-3"
                >
                    <AlertTriangle class="w-5 h-5 text-red-600 dark:text-red-400 shrink-0 mt-0.5" />
                    <div>
                        <h2 class="text-sm font-bold text-red-900 dark:text-red-200">Table {{ tableStore.tableNumber }} is currently unavailable</h2>
                        <p class="text-xs text-red-700 dark:text-red-300/80 mt-0.5">
                            Please scan an active table QR code or choose another table from the header.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main Desktop Split: Category-Wise Menu (Left 8 cols) + Live Cart Sidebar (Right 4 cols) -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8">
                    <!-- Visual Category Thumbnails Strip -->
                    <div
                        v-if="!menuStore.loading && menuStore.categoryCards.length > 0"
                        class="mb-4 flex items-center gap-3 overflow-x-auto no-scrollbar pb-2"
                    >
                        <button
                            type="button"
                            class="shrink-0 flex flex-col items-center gap-1.5 p-2 rounded-2xl border transition cursor-pointer w-20"
                            :class="
                                menuStore.selectedCategory === 'All'
                                    ? 'bg-orange-50 dark:bg-orange-950/60 border-orange-400 dark:border-orange-500 shadow-xs'
                                    : 'bg-white dark:bg-stone-900 border-stone-200/80 dark:border-stone-800 hover:border-orange-200 dark:hover:border-stone-700'
                            "
                            @click="menuStore.selectedCategory = 'All'"
                        >
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white flex items-center justify-center shadow-xs">
                                <UtensilsCrossed class="w-5 h-5" />
                            </div>
                            <span class="text-[11px] font-bold text-stone-800 dark:text-stone-200 truncate w-full text-center">All</span>
                        </button>

                        <button
                            v-for="cat in menuStore.categoryCards"
                            :key="cat.name"
                            type="button"
                            class="shrink-0 flex flex-col items-center gap-1.5 p-2 rounded-2xl border transition cursor-pointer w-24"
                            :class="
                                menuStore.selectedCategory === cat.name
                                    ? 'bg-orange-50 dark:bg-orange-950/60 border-orange-400 dark:border-orange-500 shadow-xs'
                                    : 'bg-white dark:bg-stone-900 border-stone-200/80 dark:border-stone-800 hover:border-orange-200 dark:hover:border-stone-700'
                            "
                            @click="menuStore.selectedCategory = cat.name"
                        >
                            <img
                                :src="cat.image_url"
                                :alt="cat.name"
                                class="w-12 h-12 rounded-full object-cover border border-stone-200 dark:border-stone-700"
                            />
                            <span class="text-[11px] font-bold text-stone-800 dark:text-stone-200 truncate w-full text-center">
                                {{ cat.name }}
                            </span>
                        </button>
                    </div>

                    <!-- Sticky Search, Veg Filter & Category Pills -->
                    <div class="sticky top-16 sm:top-18 z-20 -mx-4 px-4 sm:mx-0 sm:px-4 py-3 sm:rounded-2xl bg-[#FDFBF7]/95 dark:bg-stone-950/95 backdrop-blur-xl border-y sm:border border-stone-200/70 dark:border-stone-800 shadow-2xs space-y-3">
                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
                            <div class="relative flex-1 min-w-[200px]">
                                <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                                <input
                                    v-model="menuStore.searchQuery"
                                    type="search"
                                    placeholder="Search biryani, paneer, tandoor, naan..."
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white dark:bg-stone-900 border border-stone-200/90 dark:border-stone-700 text-sm text-stone-900 dark:text-white placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500 shadow-2xs"
                                />
                            </div>

                            <!-- Veg / Non-Veg Filter Pills -->
                            <div class="flex items-center rounded-xl bg-white dark:bg-stone-900 border border-stone-200/90 dark:border-stone-700 p-1 shrink-0 shadow-2xs">
                                <button
                                    v-for="opt in vegOptions"
                                    :key="opt.value"
                                    type="button"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer flex items-center gap-1.5"
                                    :class="
                                        menuStore.vegFilter === opt.value
                                            ? 'bg-stone-900 dark:bg-orange-600 text-white'
                                            : 'text-stone-600 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white'
                                    "
                                    @click="menuStore.vegFilter = opt.value"
                                >
                                    <span
                                        v-if="opt.dot"
                                        class="w-2 h-2 rounded-full"
                                        :class="opt.dot"
                                    />
                                    <span>{{ opt.label }}</span>
                                </button>
                            </div>
                        </div>

                        <CategoryTabs
                            v-model="menuStore.selectedCategory"
                            :categories="menuStore.categoryTabs"
                            :counts="menuStore.categoryCounts"
                        />
                    </div>

                    <!-- Loading Skeletons -->
                    <div v-if="menuStore.loading" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            v-for="n in 6"
                            :key="n"
                            class="flex justify-between gap-3.5 p-4 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/60 dark:border-stone-800"
                        >
                            <div class="flex-1 space-y-2.5 py-1">
                                <Skeleton custom-class="h-4 w-20" />
                                <Skeleton custom-class="h-5 w-3/4" />
                                <Skeleton custom-class="h-4 w-16" />
                                <Skeleton custom-class="h-3 w-full" />
                            </div>
                            <Skeleton custom-class="w-28 h-28 shrink-0" rounded="2xl" />
                        </div>
                    </div>

                    <!-- Error State -->
                    <EmptyState
                        v-else-if="menuStore.error"
                        class="mt-6"
                        title="Couldn't load the menu"
                        :description="menuStore.error"
                    >
                        <template #action>
                            <BaseButton @click="menuStore.loadMenu(tableStore.tableNumber)">
                                Try Again
                            </BaseButton>
                        </template>
                    </EmptyState>

                    <!-- Empty Search Results -->
                    <EmptyState
                        v-else-if="menuStore.groupedFilteredItems.length === 0"
                        class="mt-6"
                        title="No dishes match your filter"
                        description="Try clearing your search or switching back to all categories."
                    >
                        <template #action>
                            <BaseButton variant="outline" @click="menuStore.resetFilters">
                                Reset Filters
                            </BaseButton>
                        </template>
                    </EmptyState>

                    <!-- Category-Wise Menu Sections -->
                    <div v-else class="mt-6 space-y-10">
                        <section
                            v-for="group in menuStore.groupedFilteredItems"
                            :key="group.category"
                            class="space-y-4"
                        >
                            <div class="flex items-end justify-between border-b border-stone-200/80 dark:border-stone-800 pb-2.5">
                                <div>
                                    <div class="flex items-center gap-2.5">
                                        <h2 class="text-lg sm:text-xl font-extrabold text-stone-900 dark:text-white tracking-tight">
                                            {{ group.category }}
                                        </h2>
                                        <span class="px-2.5 py-0.5 rounded-full bg-orange-100 dark:bg-orange-950/70 text-orange-700 dark:text-orange-300 text-xs font-bold tabular-nums">
                                            {{ group.items.length }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ group.subtitle }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <MenuItemCard
                                    v-for="item in group.items"
                                    :key="item.id"
                                    :item="item"
                                    :quantity="cartStore.getQuantity(item.id)"
                                    @add="handleAdd"
                                    @increment="cartStore.increment"
                                    @decrement="cartStore.decrement"
                                />
                            </div>
                        </section>
                    </div>
                </div>

                <!-- Right: Sticky Desktop Live Cart Sidebar -->
                <aside class="hidden lg:block lg:col-span-4 sticky top-24">
                    <div class="rounded-3xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 shadow-lg shadow-stone-900/5 overflow-hidden">
                        <div class="px-5 py-4 bg-[#1C1917] dark:bg-stone-950 text-white flex items-center justify-between border-b border-stone-800">
                            <div class="flex items-center gap-2.5">
                                <ShoppingBag class="w-4 h-4 text-amber-400" />
                                <h2 class="text-sm font-bold tracking-wide">Your Table Order</h2>
                            </div>
                            <span
                                v-if="tableStore.hasTable"
                                class="px-2.5 py-0.5 rounded-full bg-orange-500/20 text-amber-300 text-xs font-bold"
                            >
                                Table {{ tableStore.tableNumber }}
                            </span>
                        </div>

                        <!-- Empty Cart State -->
                        <div v-if="cartStore.isEmpty" class="p-8 text-center space-y-3">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-orange-500 flex items-center justify-center">
                                <UtensilsCrossed class="w-7 h-7" />
                            </div>
                            <h3 class="text-sm font-bold text-stone-900 dark:text-white">Your plate is waiting</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 leading-relaxed">
                                Click <strong>+ ADD</strong> on any dish to build your order. GST and payment options appear at checkout.
                            </p>
                        </div>

                        <!-- Populated Cart Sidebar -->
                        <div v-else class="p-5 space-y-4">
                            <ul class="divide-y divide-stone-100 dark:divide-stone-800 max-h-[320px] overflow-y-auto pr-1">
                                <li
                                    v-for="item in cartStore.items"
                                    :key="item.menu_item_id"
                                    class="py-3 flex items-center justify-between gap-2.5"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5">
                                            <span
                                                class="w-3 h-3 rounded-xs border flex items-center justify-center shrink-0"
                                                :class="item.is_veg ? 'border-emerald-600' : 'border-red-600'"
                                            >
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full"
                                                    :class="item.is_veg ? 'bg-emerald-600' : 'bg-red-600'"
                                                />
                                            </span>
                                            <p class="text-xs font-bold text-stone-900 dark:text-stone-100 truncate">{{ item.name }}</p>
                                        </div>
                                        <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                            {{ formatCurrency(item.price) }} × {{ item.quantity }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <QuantityStepper
                                            :quantity="item.quantity"
                                            @increment="cartStore.increment(item.menu_item_id)"
                                            @decrement="cartStore.decrement(item.menu_item_id)"
                                        />
                                        <span class="w-14 text-right text-xs font-bold text-stone-900 dark:text-stone-100 tabular-nums">
                                            {{ formatCurrency(item.price * item.quantity) }}
                                        </span>
                                    </div>
                                </li>
                            </ul>

                            <div class="pt-3 border-t border-dashed border-stone-200 dark:border-stone-700 space-y-1.5 text-xs">
                                <div class="flex justify-between text-stone-500 dark:text-stone-400">
                                    <span>Subtotal</span>
                                    <span class="font-semibold text-stone-800 dark:text-stone-200 tabular-nums">{{ formatCurrency(cartStore.subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-stone-500 dark:text-stone-400">
                                    <span>GST (5%)</span>
                                    <span class="font-semibold text-stone-800 dark:text-stone-200 tabular-nums">{{ formatCurrency(cartStore.tax) }}</span>
                                </div>
                                <div class="flex justify-between pt-2 text-sm font-extrabold text-stone-900 dark:text-white">
                                    <span>Grand Total</span>
                                    <span class="text-orange-600 dark:text-orange-400 tabular-nums">{{ formatCurrency(cartStore.total) }}</span>
                                </div>
                            </div>

                            <RouterLink to="/cart" class="block">
                                <BaseButton size="lg" class="w-full">
                                    Proceed to Checkout
                                    <ArrowRight class="w-4 h-4" />
                                </BaseButton>
                            </RouterLink>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <CartBar :total-items="cartStore.totalItems" :subtotal="cartStore.subtotal" />
    </CustomerLayout>
</template>

<script setup>
import { onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    AlertTriangle,
    ArrowRight,
    QrCode,
    Search,
    ShoppingBag,
    Sparkles,
    UtensilsCrossed,
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import CustomerLayout from '../../layouts/CustomerLayout.vue';
import CategoryTabs from '../../components/customer/CategoryTabs.vue';
import MenuItemCard from '../../components/customer/MenuItemCard.vue';
import QuantityStepper from '../../components/customer/QuantityStepper.vue';
import CartBar from '../../components/customer/CartBar.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import { useTableStore } from '../../stores/table';
import { useMenuStore } from '../../stores/menu';
import { useCartStore } from '../../stores/cart';
import { formatCurrency } from '../../utils/formatCurrency';

const route = useRoute();
const router = useRouter();
const toast = useToast();
const tableStore = useTableStore();
const menuStore = useMenuStore();
const cartStore = useCartStore();

const vegOptions = [
    { value: 'all', label: 'All', dot: null },
    { value: 'veg', label: 'Veg', dot: 'bg-emerald-600' },
    { value: 'non-veg', label: 'Non-Veg', dot: 'bg-red-600' },
];

function syncTableFromUrl() {
    if (route.query.table) {
        tableStore.setTable(route.query.table);
    }
}

onMounted(() => {
    syncTableFromUrl();
    menuStore.loadMenu(tableStore.tableNumber);
});

watch(
    () => route.query.table,
    () => {
        syncTableFromUrl();
        menuStore.loadMenu(tableStore.tableNumber);
    }
);

function selectQuickTable(num) {
    tableStore.setTable(num);
    router.replace({ path: '/menu', query: { ...route.query, table: String(num) } });
    toast.success(`Selected Table ${num}`);
}

function handleAdd(item) {
    cartStore.addItem(item);
    toast.success(`Added ${item.name} to cart`, { timeout: 1800 });
}
</script>
