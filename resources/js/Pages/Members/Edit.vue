<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    member: Object,
    plans: Array,
});

const form = useForm({
    first_name: props.member.first_name,
    last_name: props.member.last_name,
    email: props.member.email,
    phone: props.member.phone,
    date_of_birth: props.member.date_of_birth,
    gender: props.member.gender,
    address: props.member.address || '',
    plan_id: props.member.plan_id,
    joined_at: props.member.joined_at,
    status: props.member.status,
});

const submit = () => form.put(route('members.update', props.member.id));
</script>

<template>
    <Head>
        <title>Edit Member</title>
        <meta name="description" content="Update member information in the FitTrack gym system." />
        <meta name="keywords" content="edit gym member, update member" />
    </Head>

    <AuthenticatedLayout>
        <div class="max-w-3xl">
            <Link :href="route('members.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
            <h1 class="text-3xl font-bold mt-2 mb-6">Edit Member</h1>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">First Name</label>
                        <input v-model="form.first_name" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Last Name</label>
                        <input v-model="form.last_name" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input v-model="form.email" type="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                        <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input v-model="form.phone" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Date of Birth</label>
                        <input v-model="form.date_of_birth" type="date" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Gender</label>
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

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Plan</label>
                        <select v-model="form.plan_id" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            <option v-for="plan in plans" :key="plan.id" :value="plan.id">{{ plan.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Joined Date</label>
                        <input v-model="form.joined_at" type="date" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select v-model="form.status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            <option value="active">Active</option>
                            <option value="expired">Expired</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <Link :href="route('members.index')" class="px-5 py-2 border rounded-lg hover:bg-gray-50">Cancel</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2 bg-amber-500 text-gray-900 rounded-lg font-semibold hover:bg-amber-400 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Member' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
