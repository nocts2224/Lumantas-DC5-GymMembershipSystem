<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    name: '',
    description: '',
    price: '',
    duration_days: 30,
    is_active: true,
});

const submit = () => form.post(route('plans.store'));
</script>

<template>
    <Head>
        <title>Create Plan</title>
        <meta name="description" content="Create a new gym membership plan in FitTrack." />
        <meta name="keywords" content="new gym plan, create membership" />
    </Head>

    <AuthenticatedLayout>
        <div class="max-w-2xl">
            <Link :href="route('plans.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back to plans</Link>
            <h1 class="text-3xl font-bold mt-2 mb-6">New Membership Plan</h1>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-1">Plan Name *</label>
                    <input v-model="form.name" type="text" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description *</label>
                    <textarea v-model="form.description" rows="3" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Price (₱) *</label>
                        <input v-model="form.price" type="number" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Duration (days) *</label>
                        <input v-model="form.duration_days" type="number" min="1" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                </div>

                <label class="flex items-center gap-2">
                    <input v-model="form.is_active" type="checkbox" />
                    <span class="text-sm">Active (available for selection)</span>
                </label>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <Link :href="route('plans.index')" class="px-5 py-2 border rounded-lg hover:bg-gray-50">Cancel</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2 bg-amber-500 text-gray-900 rounded-lg font-semibold hover:bg-amber-400 disabled:opacity-50"
                    >
                        Create Plan
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
