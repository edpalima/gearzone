<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const props = defineProps({
    items: Array,
    total: Number,
});

const toast = useToast();

const getErrorMessage = (errors) => {
    if (!errors) {
        return 'Unable to place order. Please try again.';
    }

    if (typeof errors === 'string') {
        return errors;
    }

    if (Array.isArray(errors.cart)) {
        return errors.cart[0];
    }

    if (typeof errors.cart === 'string') {
        return errors.cart;
    }

    if (Array.isArray(errors.default)) {
        return errors.default[0];
    }

    if (typeof errors.default === 'string') {
        return errors.default;
    }

    return 'Unable to place order. Please try again.';
};

const placeOrder = () => {
    router.post(route('customer.checkout.place'), {}, {
        preserveState: false,
        preserveScroll: false,
        onSuccess: () => {
            toast.success('Order placed successfully.');
        },
        onError: (errors) => {
            toast.error(getErrorMessage(errors));
        },
    });
};
</script>

<template>
    <AppLayout title="Checkout">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Checkout</h2>
                <p class="text-sm text-gray-500">Confirm your order and complete the purchase.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div v-for="item in props.items" :key="item.product.id" class="flex items-center justify-between border-b border-gray-100 py-4 last:border-b-0">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ item.product.name }}</h3>
                            <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                        </div>
                        <span class="text-sm font-medium text-gray-700">₱{{ Number(item.line_total).toFixed(2) }}</span>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span class="text-lg font-semibold text-gray-900">₱{{ Number(props.total).toFixed(2) }}</span>
                    </div>

                    <button class="mt-6 inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" @click="placeOrder">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
