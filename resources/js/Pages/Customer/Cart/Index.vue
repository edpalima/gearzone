<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    items: Array,
    total: Number,
});

const removeItem = (productId) => {
    router.delete(route('customer.cart.remove', productId));
};
</script>

<template>
    <AppLayout title="Shopping Cart">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Shopping Cart</h2>
                    <p class="text-sm text-gray-500">Review your selected parts before checkout.</p>
                </div>
                <Link :href="route('customer.shop')" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">
                    Continue Shopping
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div v-if="props.items.length" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div v-for="item in props.items" :key="item.product.id" class="flex items-center justify-between border-b border-gray-100 py-4 last:border-b-0">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ item.product.name }}</h3>
                            <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700">₱{{ Number(item.line_total).toFixed(2) }}</span>
                            <button class="text-sm font-medium text-red-600 hover:text-red-800" @click="removeItem(item.product.id)">Remove</button>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span class="text-lg font-semibold text-gray-900">₱{{ Number(props.total).toFixed(2) }}</span>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <Link :href="route('customer.checkout')" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                            Proceed to Checkout
                        </Link>
                    </div>
                </div>

                <div v-else class="rounded-xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                    <p class="text-gray-600">Your cart is empty.</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
