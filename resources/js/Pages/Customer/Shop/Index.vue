<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const props = defineProps({
    products: Object,
});

const toast = useToast();

const addToCart = (product) => {
    router.post(route('customer.cart.add'), {
        product_id: product.id,
        quantity: 1,
    }, {
        onSuccess: () => {
            toast.success(`${product.name} added to cart.`);
        },
        onError: (errors) => {
            const message = errors?.default || 'Unable to add item to cart.';
            toast.error(message);
        },
    });
};
</script>

<template>
    <AppLayout title="Shop Products">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Shop Products</h2>
                    <p class="text-sm text-gray-500">Browse available parts and check current stock.</p>
                </div>
                <Link :href="route('customer.cart')" class="inline-flex items-center rounded-md bg-[#0F4C81] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#0a375e]">
                    View Cart
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div v-if="props.products?.data?.length" class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <div v-for="product in props.products.data" :key="product.id" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <img v-if="product.image" :src="`/storage/${product.image}`" alt="" class="mb-4 h-36 w-full rounded-lg object-cover" />
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">{{ product.name }}</h3>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">In stock: {{ product.quantity }}</span>
                        </div>
                        <p class="mt-3 text-sm text-gray-500">{{ product.description || 'Vehicle part available for purchase.' }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-base font-semibold text-gray-900">₱{{ Number(product.selling_price).toFixed(2) }}</span>
                            <span class="text-sm text-gray-500">{{ product.category?.name || 'General' }}</span>
                        </div>
                        <button class="mt-4 inline-flex items-center rounded-md bg-[#FF6B00] px-3 py-2 text-sm font-semibold text-white hover:bg-[#cc5500]" @click="addToCart(product)">
                            Add to Cart
                        </button>
                    </div>
                </div>

                <div v-else class="rounded-xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                    <p class="text-gray-600">No products are currently available.</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
