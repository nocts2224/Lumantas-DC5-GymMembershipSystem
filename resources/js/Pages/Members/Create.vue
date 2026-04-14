<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    plans: Array,
});

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    date_of_birth: '',
    gender: 'male',
    address: '',
    plan_id: '',
    joined_at: new Date().toISOString().split('T')[0],
});

const submit = () => form.post(route('members.store'));
</script>

<template>
    <Head>
        <title>Register New Member</title>
        <meta name="description" content="Register a new gym member into the FitTrack system." />
        <meta name="keywords" content="add gym member, register member, new member" />
    </Head>

    <AuthenticatedLayout>
        <div class="max-w-3xl">
            <Link :href="route('members.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back to members</Link>
            <h1 class="text-3xl font-bold mt-2 mb-6">Register New Member</h1>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">First Name *</label>
                        <input v-model="form.first_name" type="text" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.first_name" class="text-red-500 text-xs mt-1">{{ form.errors.first_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Last Name *</label>
                        <input v-model="form.last_name" type="text" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.last_name" class="text-red-500 text-xs mt-1">{{ form.errors.last_name }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Email *</label>
                        <input v-model="form.email" type="email" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone *</label>
                        <input v-model="form.phone" type="text" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Date of Birth *</label>
                        <input v-model="form.date_of_birth" type="date" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.date_of_birth" class="text-red-500 text-xs mt-1">{{ form.errors.date_of_birth }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Gender *</label>
                        <select v-model="form.gender" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <textarea v-model="form.address" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Membership Plan *</label>
                        <select v-model="form.plan_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            <option value="">Select a plan...</option>
                            <option v-for="plan in plans" :key="plan.id" :value="plan.id">
                                {{ plan.name }} — ₱{{ Number(plan.price).toLocaleString() }} ({{ plan.duration_days }}d)
                            </option>
                        </select>
                        <p v-if="form.errors.plan_id" class="text-red-500 text-xs mt-1">{{ form.errors.plan_id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Start Date *</label>
                        <input v-model="form.joined_at" type="date" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <Link :href="route('members.index')" class="px-5 py-2 border rounded-lg hover:bg-gray-50">Cancel</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2 bg-amber-500 text-gray-900 rounded-lg font-semibold hover:bg-amber-400 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Register Member' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
