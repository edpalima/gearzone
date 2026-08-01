<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    product: Object,
    categories: Array,
    brands: Array,
    suppliers: Array,
});

const form = useForm({
    sku: props.product.sku,
    barcode: props.product.barcode ?? '',
    name: props.product.name,
    description: props.product.description ?? '',
    category_id: props.product.category_id ?? '',
    brand_id: props.product.brand_id ?? '',
    supplier_id: props.product.supplier_id ?? '',
    cost_price: props.product.cost_price ?? 0,
    selling_price: props.product.selling_price ?? 0,
    quantity: props.product.quantity ?? 0,
    minimum_stock: props.product.minimum_stock ?? 0,
    location: props.product.location ?? '',
    image: null,
    status: props.product.status ?? 'active',
});

const submit = () => {
    form.put(route('inventory.products.update', props.product.id));
};
</script>

<template>
    <AppLayout title="Edit Product">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Edit Product</h2>
                <p class="text-sm text-gray-500">Update core product information and stock details.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <form class="grid gap-6 md:grid-cols-2" @submit.prevent="submit">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">SKU</label>
                            <input v-model="form.sku" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Barcode</label>
                            <input v-model="form.barcode" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">Name</label>
                            <input v-model="form.name" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">Description</label>
                            <textarea v-model="form.description" rows="3" class="w-full rounded-md border-gray-300"></textarea>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Category</label>
                            <select v-model="form.category_id" class="w-full rounded-md border-gray-300">
                                <option value="">Select category</option>
                                <option v-for="category in props.categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Brand</label>
                            <select v-model="form.brand_id" class="w-full rounded-md border-gray-300">
                                <option value="">Select brand</option>
                                <option v-for="brand in props.brands" :key="brand.id" :value="brand.id">{{ brand.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Supplier</label>
                            <select v-model="form.supplier_id" class="w-full rounded-md border-gray-300">
                                <option value="">Select supplier</option>
                                <option v-for="supplier in props.suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                            <select v-model="form.status" class="w-full rounded-md border-gray-300">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Cost Price</label>
                            <input v-model="form.cost_price" type="number" step="0.01" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Selling Price</label>
                            <input v-model="form.selling_price" type="number" step="0.01" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Quantity</label>
                            <input v-model="form.quantity" type="number" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Minimum Stock</label>
                            <input v-model="form.minimum_stock" type="number" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Location</label>
                            <input v-model="form.location" class="w-full rounded-md border-gray-300" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">Product Image</label>
                            <input type="file" class="w-full rounded-md border-gray-300" @input="form.image = $event.target.files[0]" />
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
