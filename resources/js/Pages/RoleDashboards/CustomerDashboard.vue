<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout title="Customer Dashboard">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Customer Dashboard</h2>
                <p class="text-sm text-gray-500">Browse parts, track orders, and manage your account.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-3">
                    <Link :href="route('customer.orders')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">My Orders</h3>
                        <p class="mt-2 text-sm text-gray-500">View purchase history, pending orders, and tracking status.</p>
                    </Link>
                    <Link :href="route('customer.shop')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">Shop Products</h3>
                        <p class="mt-2 text-sm text-gray-500">Search by category, brand, price, and availability.</p>
                    </Link>
                    <Link :href="route('profile.show')" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#0F4C81] hover:shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900">My Account</h3>
                        <p class="mt-2 text-sm text-gray-500">Update profile, change password, and manage account settings.</p>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
