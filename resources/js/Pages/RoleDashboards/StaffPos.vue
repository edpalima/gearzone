<script setup>
import { computed, ref, watch } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { router, usePage } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const props = defineProps({
    products: Object,
});

const page = usePage();
const toast = useToast();
const cart = ref([]);

const productList = computed(() => props.products?.data ?? []);
const total = computed(() => cart.value.reduce((sum, item) => sum + Number(item.selling_price) * item.quantity, 0));

watch(
    () => page.props.flash,
    (flash) => {
        if (! flash) {
            return;
        }

        if (flash.success) {
            toast.success(flash.success);
        }

        if (flash.error) {
            toast.error(flash.error);
        }
    },
    { immediate: true, deep: true }
);

const addToCart = (product) => {
    if (! product || product.quantity <= 0) {
        toast.error('Product is out of stock.');
        return;
    }

    const existing = cart.value.find((item) => item.id === product.id);
    if (existing) {
        if (existing.quantity < product.quantity) {
            existing.quantity += 1;
        } else {
            toast.warning('You have reached the available stock quantity.');
        }
    } else {
        cart.value.push({ ...product, quantity: 1 });
    }
};

const removeItem = (productId) => {
    cart.value = cart.value.filter((item) => item.id !== productId);
};

const changeQuantity = (item, delta) => {
    const existing = cart.value.find((cartItem) => cartItem.id === item.id);
    if (! existing) {
        return;
    }

    existing.quantity = Math.max(1, existing.quantity + delta);
    if (existing.quantity > Number(item.quantity)) {
        existing.quantity = Number(item.quantity);
        toast.warning('Cannot exceed available stock.');
    }
};

const completeSale = () => {
    if (! cart.value.length) {
        toast.info('Add items to the sale before completing.');
        return;
    }

    const saleItems = cart.value.map((item) => ({
        product_id: item.id,
        quantity: item.quantity,
    }));

    router.post(route('staff.sales.store'), {
        sale_items: saleItems,
        notes: 'POS sale',
    }, {
        preserveState: false,
        preserveScroll: true,
        onSuccess: () => {
            cart.value = [];
        },
        onError: (errors) => {
            const message = errors?.sale_items ? Object.values(errors.sale_items).flat()[0] : 'Unable to complete sale. Please check the data and try again.';
            toast.error(message);
        },
    });
};
</script>

<template>
    <AppLayout title="POS">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Point of Sale</h2>
                <p class="text-sm text-gray-500">Quickly sell products from the floor and reduce stock instantly.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Products</h3>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <div v-for="product in productList" :key="product.id" class="rounded-lg border border-gray-200 p-4">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-semibold text-gray-900">{{ product.name }}</h4>
                                    <span class="text-sm text-gray-500">{{ product.quantity }} in stock</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">₱{{ Number(product.selling_price).toFixed(2) }}</p>
                                <button
                                    type="button"
                                    class="mt-3 inline-flex items-center rounded-md bg-[#0F4C81] px-3 py-2 text-sm font-semibold text-white hover:bg-[#0a375e] disabled:cursor-not-allowed disabled:bg-gray-300"
                                    :disabled="product.quantity <= 0"
                                    @click="addToCart(product)"
                                >
                                    Add to Sale
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Current Sale</h3>
                        <div v-if="cart.length" class="mt-4 space-y-3">
                            <div v-for="item in cart" :key="item.id" class="flex items-center justify-between border-b border-gray-100 pb-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ item.name }}</p>
                                    <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-semibold text-gray-700">₱{{ Number(item.selling_price * item.quantity).toFixed(2) }}</span>
                                    <button class="text-sm text-red-600" @click="removeItem(item.id)">Remove</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                                <span class="text-lg font-semibold text-gray-900">Total</span>
                                <span class="text-lg font-semibold text-gray-900">₱{{ Number(total).toFixed(2) }}</span>
                            </div>
                            <button class="w-full rounded-md bg-[#FF6B00] px-4 py-2 text-sm font-semibold text-white hover:bg-[#cc5500]" @click="completeSale">
                                Complete Sale
                            </button>
                        </div>
                        <div v-else class="mt-4 text-sm text-gray-500">No items selected yet.</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
