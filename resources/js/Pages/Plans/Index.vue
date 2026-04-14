<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    plans: Array,
});

const deletePlan = (plan) => {
    if (confirm(`Delete "${plan.name}"? Members on this plan will be unassigned.`)) {
        router.delete(route('plans.destroy', plan.id));
    }
};
</script>

<template>
    <Head>
        <title>Membership Plans</title>
        <meta name="description" content="Manage gym membership plans - create and edit pricing tiers." />
        <meta name="keywords" content="gym plans, membership pricing, subscription plans" />
    </Head>

    <AuthenticatedLayout>
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Membership Plans</h1>
                <p class="text-gray-500">Admin-only section</p>
            </div>
            <Link
                :href="route('plans.create')"
                class="bg-amber-500 text-gray-900 px-5 py-2.5 rounded-lg font-semibold hover:bg-amber-400"
            >
                + New Plan
            </Link>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="plan in plans"
                :key="plan.id"
                class="bg-white rounded-xl shadow-sm p-6 border border-gray-100"
            >
                <div class="flex justify-between items-start mb-3">
                    <h3 class="text-xl font-bold">{{ plan.name }}</h3>
                    <span
                        class="text-xs px-2 py-1 rounded-full"
                        :class="plan.is_active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-100 text-gray-600'"
                    >
                        {{ plan.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <p class="text-gray-600 text-sm mb-4 min-h-[3rem]">{{ plan.description }}</p>

                <div class="mb-4">
                    <p class="text-3xl font-bold text-amber-600">₱{{ Number(plan.price).toLocaleString() }}</p>
                    <p class="text-xs text-gray-500">{{ plan.duration_days }} days • {{ plan.members_count }} members</p>
                </div>

                <div class="flex gap-2 pt-3 border-t">
                    <Link :href="route('plans.edit', plan.id)" class="flex-1 text-center py-1.5 border rounded hover:bg-gray-50 text-sm">Edit</Link>
                    <button @click="deletePlan(plan)" class="flex-1 py-1.5 text-red-600 border border-red-200 rounded hover:bg-red-50 text-sm">Delete</button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
