<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    member: Object,
});

const formatDate = (d) => d ? new Date(d).toLocaleDateString() : '—';
</script>

<template>
    <Head>
        <title>{{ member.full_name }}</title>
        <meta name="description" content="View gym member details and subscription information." />
        <meta name="keywords" content="gym member details, member profile" />
    </Head>

    <AuthenticatedLayout>
        <div class="max-w-3xl">
            <Link :href="route('members.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back to members</Link>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-4">
                <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-8 text-white">
                    <h1 class="text-3xl font-bold">{{ member.full_name }}</h1>
                    <p class="opacity-90">{{ member.email }}</p>
                    <span class="inline-block mt-3 px-3 py-1 bg-white/20 rounded-full text-sm capitalize">
                        {{ member.status }}
                    </span>
                </div>

                <div class="p-6 grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium">{{ member.phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Gender</p>
                        <p class="font-medium capitalize">{{ member.gender }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date of Birth</p>
                        <p class="font-medium">{{ formatDate(member.date_of_birth) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Plan</p>
                        <p class="font-medium">{{ member.plan?.name || '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Joined</p>
                        <p class="font-medium">{{ formatDate(member.joined_at) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Expires</p>
                        <p class="font-medium">{{ formatDate(member.expires_at) }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Address</p>
                        <p class="font-medium">{{ member.address || '—' }}</p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t flex justify-end gap-3">
                    <Link :href="route('members.edit', member.id)" class="px-4 py-2 bg-amber-500 text-gray-900 rounded-lg font-semibold hover:bg-amber-400">
                        Edit Member
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
