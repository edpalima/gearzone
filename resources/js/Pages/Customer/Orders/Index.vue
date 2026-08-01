<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    orders: Array,
});
</script>

<template>
    <AppLayout title="My Orders">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">My Orders</h2>
                    <p class="text-sm text-gray-500">Review your completed purchases and order details.</p>
                </div>
                <Link :href="route('customer.shop')" class="inline-flex items-center rounded-md bg-[#0F4C81] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#0a375e]">
                    Continue Shopping
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div v-if="props.orders.length" class="space-y-6">
                    <div v-for="order in props.orders" :key="order.id" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Order #{{ order.id }}</h3>
                                <p class="text-sm text-gray-500">Placed {{ new Date(order.created_at).toLocaleDateString() }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="rounded-full bg-[#0F4C81] px-3 py-1 text-sm font-semibold text-white">{{ order.status }}</span>
                                <span class="text-sm font-semibold text-gray-900">Total ₱{{ Number(order.total_amount).toFixed(2) }}</span>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-2 sm:grid-cols-2">
                            <div v-for="item in order.items" :key="item.id" class="rounded-lg border border-gray-100 bg-slate-50 p-3">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-medium text-gray-900">{{ item.product_name }}</span>
                                    <span class="text-sm text-gray-600">Qty {{ item.quantity }}</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">₱{{ Number(item.total_price).toFixed(2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="rounded-xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                    <p class="text-gray-600">You have no orders yet. Start shopping to place your first order.</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
