<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    orders: Object,
    statuses: Array,
});

const updateStatus = (orderId, status) => {
    if (!orderId || !status) {
        return;
    }

    router.put(route('orders.update', orderId), { status }, {
        preserveState: false,
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="Order Management">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Order Management</h2>
                    <p class="text-sm text-gray-500">View and update customer order statuses across the store.</p>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div v-if="props.orders?.data?.length" class="space-y-6">
                    <div v-for="order in props.orders.data" :key="order.id || order.uid" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Order #{{ order.id ?? 'N/A' }}</h3>
                                <p class="text-sm text-gray-500">Placed by {{ order.user?.name ?? 'Customer' }} on {{ order.created_at ? new Date(order.created_at).toLocaleDateString() : 'Unknown date' }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="rounded-full bg-[#0F4C81] px-3 py-1 text-sm font-semibold text-white">{{ order.status ?? 'unknown' }}</span>
                                <span class="text-sm font-semibold text-gray-900">Total ₱{{ Number(order.total_amount || 0).toFixed(2) }}</span>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-2 sm:grid-cols-2">
                            <div v-for="item in order.items || []" :key="item.id || item.product_id" class="rounded-lg border border-gray-100 bg-slate-50 p-3">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-medium text-gray-900">{{ item.product_name ?? 'Item' }}</span>
                                    <span class="text-sm text-gray-600">Qty {{ item.quantity ?? 0 }}</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">₱{{ Number(item.total_price || 0).toFixed(2) }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Customer: {{ order.user?.email ?? 'Unknown' }}</p>
                                <p class="text-sm text-gray-500">Created: {{ order.created_at ? new Date(order.created_at).toLocaleString() : 'Unknown' }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select
                                    :value="order.status"
                                    @change="updateStatus(order.id, $event.target.value)"
                                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-[#0F4C81] focus:outline-none focus:ring-2 focus:ring-[#0F4C81]/20"
                                >
                                    <option v-for="status in props.statuses || []" :key="status" :value="status">{{ status }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="rounded-xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                    <p class="text-gray-600">No orders found yet.</p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-2" v-if="props.orders?.links?.length">
                <a
                    v-for="(link, index) in props.orders.links"
                    :key="link.label + index"
                    :href="link.url || '#'
                    "
                    class="rounded-md border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm hover:bg-gray-50"
                    :class="{ 'opacity-50 cursor-not-allowed': !link.url }"
                    v-html="link.label"
                ></a>
            </div>
        </div>
    </AppLayout>
</template>
