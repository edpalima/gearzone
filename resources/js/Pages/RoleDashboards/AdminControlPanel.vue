<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout title="Admin Control Panel">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Admin Control Panel</h2>
                    <p class="text-sm text-gray-500">Manage users, inventory, sales, and operational reports from one place.</p>
                </div>
                <Link :href="route('inventory.products.index')" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">
                    Review Inventory
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-4">
                    <Link :href="route('admin.users.index')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">User Management</h3>
                        <p class="mt-2 text-sm text-gray-500">Create and manage admin, staff, and customer accounts.</p>
                    </Link>
                    <Link :href="route('inventory.products.index')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">Inventory Control</h3>
                        <p class="mt-2 text-sm text-gray-500">Oversee products, suppliers, stock history, and replenishment.</p>
                    </Link>
                    <Link :href="route('staff.pos')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">Sales &amp; Receipts</h3>
                        <p class="mt-2 text-sm text-gray-500">Review completed transactions and payment records.</p>
                    </Link>
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Reports</h3>
                        <p class="mt-2 text-sm text-gray-500">Monitor stock movement, best sellers, and growth indicators.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
