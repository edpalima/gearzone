<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    products: Object,
});

const productItems = computed(() => props.products.data ?? []);

const destroy = (product) => {
    if (confirm(`Delete ${product.name}?`)) {
        router.delete(route('inventory.products.destroy', product.id));
    }
};

const stockIn = (product) => {
    const quantity = prompt(`Enter stock-in quantity for ${product.name}:`);
    if (!quantity || Number(quantity) <= 0) {
        return;
    }

    router.post(route('inventory.products.stock-in', product.id), {
        quantity: Number(quantity),
        notes: 'Stock in',
    });
};

const stockOut = (product) => {
    const quantity = prompt(`Enter stock-out quantity for ${product.name}:`);
    if (!quantity || Number(quantity) <= 0) {
        return;
    }

    router.post(route('inventory.products.stock-out', product.id), {
        quantity: Number(quantity),
        notes: 'Stock out',
    });
};
</script>

<template>
    <AppLayout title="Inventory Products">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Products</h2>
                    <p class="text-sm text-gray-500">Manage inventory, stock levels, and product details.</p>
                </div>
                <Link :href="route('inventory.products.create')" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">
                    Add Product
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">SKU</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Stock</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Price</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="product in productItems" :key="product.id">
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ product.sku }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ product.name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ product.category?.name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ product.quantity }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">₱{{ Number(product.selling_price).toFixed(2) }}</td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        <button type="button" class="mr-3 text-sm font-medium text-emerald-600 hover:text-emerald-800" @click="stockIn(product)">
                                            Stock In
                                        </button>
                                        <button type="button" class="mr-3 text-sm font-medium text-amber-600 hover:text-amber-800" @click="stockOut(product)">
                                            Stock Out
                                        </button>
                                        <Link :href="route('inventory.products.edit', product.id)" class="mr-3 text-sm font-medium text-slate-700 hover:text-slate-900">
                                            Edit
                                        </Link>
                                        <button type="button" class="text-sm font-medium text-red-600 hover:text-red-800" @click="destroy(product)">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
