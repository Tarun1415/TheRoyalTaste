<template>
    <Transition name="fade-slide">
        <div
            v-if="totalItems > 0"
            class="fixed bottom-4 inset-x-4 z-40 max-w-2xl mx-auto lg:hidden"
        >
            <RouterLink
                to="/cart"
                class="flex items-center justify-between px-5 py-3.5 rounded-2xl bg-stone-900/95 backdrop-blur-md text-white shadow-2xl shadow-stone-950/35 border border-white/10 hover:bg-stone-900 transition-all active:scale-[0.99]"
            >
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center shadow-inner">
                        <ShoppingBag class="w-4 h-4 text-white" />
                    </div>
                    <div>
                        <p class="text-sm font-bold leading-tight">
                            {{ totalItems }} {{ totalItems === 1 ? 'item' : 'items' }} • {{ formatCurrency(subtotal) }}
                        </p>
                        <p class="text-[11px] text-stone-300">Tap to review order & checkout</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 text-xs font-bold tracking-wide shadow-sm">
                    View Cart
                    <ArrowRight class="w-3.5 h-3.5" />
                </span>
            </RouterLink>
        </div>
    </Transition>
</template>

<script setup>
import { ArrowRight, ShoppingBag } from 'lucide-vue-next';
import { formatCurrency } from '../../utils/formatCurrency';

defineProps({
    totalItems: { type: Number, required: true },
    subtotal: { type: Number, required: true },
});
</script>
