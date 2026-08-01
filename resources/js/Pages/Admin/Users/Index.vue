<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    users: Object,
});

const updateRole = (user, role) => {
    router.put(route('admin.users.update', user.id), { role });
};

const destroyUser = (user) => {
    if (confirm(`Delete ${user.name}?`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};
</script>

<template>
    <AppLayout title="User Management">
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">User Management</h2>
                <p class="text-sm text-gray-500">Manage admin, staff, and customer access.</p>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Role</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="user in props.users" :key="user.id">
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ user.name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ user.email }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ user.role }}</td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        <button class="mr-3 text-slate-700 hover:text-slate-900" @click="updateRole(user, 'admin')">Admin</button>
                                        <button class="mr-3 text-slate-700 hover:text-slate-900" @click="updateRole(user, 'staff')">Staff</button>
                                        <button class="mr-3 text-slate-700 hover:text-slate-900" @click="updateRole(user, 'customer')">Customer</button>
                                        <button class="text-red-600 hover:text-red-800" @click="destroyUser(user)">Delete</button>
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
