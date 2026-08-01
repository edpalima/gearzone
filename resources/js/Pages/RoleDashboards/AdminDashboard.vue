<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    dashboardStats: {
        type: Object,
        default: () => ({
            products: 0,
            orders: 0,
            sales: 0,
        }),
    },
});
</script>

<template>
    <AppLayout title="Admin Dashboard">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Admin Dashboard</h2>
                <p class="text-sm text-gray-500">Full control over inventory, users, sales, reports, and system settings.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-3 mb-6">
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase">Total Products</h3>
                        <p class="mt-4 text-4xl font-bold text-gray-900">{{ props.dashboardStats.products }}</p>
                        <p class="mt-2 text-sm text-gray-500">Active inventory items available in the catalog.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase">Total Orders</h3>
                        <p class="mt-4 text-4xl font-bold text-gray-900">{{ props.dashboardStats.orders }}</p>
                        <p class="mt-2 text-sm text-gray-500">All customer orders recorded in the system.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase">Total Sales</h3>
                        <p class="mt-4 text-4xl font-bold text-gray-900">₱{{ Number(props.dashboardStats.sales || 0).toFixed(2) }}</p>
                        <p class="mt-2 text-sm text-gray-500">Total revenue from completed orders.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
