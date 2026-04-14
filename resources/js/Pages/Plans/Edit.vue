<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    plan: Object,
});

const form = useForm({
    name: props.plan.name,
    description: props.plan.description,
    price: props.plan.price,
    duration_days: props.plan.duration_days,
    is_active: props.plan.is_active,
});

const submit = () => form.put(route('plans.update', props.plan.id));
</script>

<template>
    <Head>
        <title>Edit Plan</title>
        <meta name="description" content="Edit an existing gym membership plan." />
        <meta name="keywords" content="edit plan, update membership plan" />
    </Head>

    <AuthenticatedLayout>
        <div class="max-w-2xl">
            <Link :href="route('plans.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
            <h1 class="text-3xl font-bold mt-2 mb-6">Edit Plan</h1>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-1">Plan Name</label>
                    <input v-model="form.name" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Price (₱)</label>
                        <input v-model="form.price" type="number" step="0.01" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Duration (days)</label>
                        <input v-model="form.duration_days" type="number" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                </div>

                <label class="flex items-center gap-2">
                    <input v-model="form.is_active" type="checkbox" />
                    <span class="text-sm">Active</span>
                </label>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <Link :href="route('plans.index')" class="px-5 py-2 border rounded-lg hover:bg-gray-50">Cancel</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2 bg-amber-500 text-gray-900 rounded-lg font-semibold hover:bg-amber-400 disabled:opacity-50"
                    >
                        Update Plan
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
