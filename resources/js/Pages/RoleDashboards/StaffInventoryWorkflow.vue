<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout title="Staff Inventory Workflow">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Staff Inventory Workflow</h2>
                    <p class="text-sm text-gray-500">Handle stock operations, review product activity, and support store sales.</p>
                </div>
                <Link :href="route('inventory.products.index')" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">
                    Open Inventory
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Stock Adjustments</h3>
                        <p class="mt-2 text-sm text-gray-500">Record stock in, stock out, and inventory changes for each product.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Product Lookup</h3>
                        <p class="mt-2 text-sm text-gray-500">Quickly find parts by SKU, name, category, or supplier.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">POS Support</h3>
                        <p class="mt-2 text-sm text-gray-500">Assist with checkouts, verify stock availability, and confirm order status.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
