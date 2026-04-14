<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    members: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');

// Simple debounce helper
let searchTimeout = null;

watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(
            route('members.index'),
            { search: value },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                only: ['members'], // partial reload — only refetch members prop
                showProgress: false,    
            }
        );
    }, 300); // wait 300ms after user stops typing
});

const deleteMember = (member) => {
    if (confirm(`Remove ${member.full_name}? This cannot be undone.`)) {
        router.delete(route('members.destroy', member.id));
    }
};

const formatDate = (d) => new Date(d).toLocaleDateString();
</script>

<template>
    <Head>
        <title>Members</title>
        <meta name="description" content="Manage all gym members - view, add, edit, and remove member records." />
        <meta name="keywords" content="gym members, member list, manage members" />
    </Head>

    <AuthenticatedLayout>
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Members</h1>
                <p class="text-gray-500">Manage your gym members</p>
            </div>
            <Link
                :href="route('members.create')"
                class="bg-amber-500 text-gray-900 px-5 py-2.5 rounded-lg font-semibold hover:bg-amber-400"
            >
                + New Member
            </Link>
        </div>

        <!-- Search -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
            <input
                v-model="search"
                type="text"
                placeholder="Search by name or email..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"
            />
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 text-left text-sm text-gray-600">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Name</th>
                        <th class="px-6 py-3 font-semibold">Email</th>
                        <th class="px-6 py-3 font-semibold">Plan</th>
                        <th class="px-6 py-3 font-semibold">Expires</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="member in members.data" :key="member.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">{{ member.full_name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ member.email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ member.plan?.name || '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ member.expires_at ? formatDate(member.expires_at) : '—' }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="text-xs px-2 py-1 rounded-full font-medium"
                                :class="{
                                    'bg-green-100 text-green-700': member.status === 'active',
                                    'bg-red-100 text-red-700': member.status === 'expired',
                                    'bg-yellow-100 text-yellow-700': member.status === 'suspended',
                                }"
                            >
                                {{ member.status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 text-sm">
                            <Link :href="route('members.show', member.id)" class="text-blue-600 hover:underline">View</Link>
                            <Link :href="route('members.edit', member.id)" class="text-amber-600 hover:underline">Edit</Link>
                            <button @click="deleteMember(member)" class="text-red-600 hover:underline">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="members.data.length === 0">
                        <td colspan="6" class="text-center py-12 text-gray-400">No members found</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="members.links" class="flex gap-1 mt-6 justify-center">
            <Link
                v-for="link in members.links"
                :key="link.label"
                :href="link.url || '#'"
                v-html="link.label"
                class="px-3 py-1.5 text-sm rounded border"
                :class="link.active
                    ? 'bg-amber-500 text-gray-900 border-amber-500 font-semibold'
                    : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'"
            />
        </div>
    </AuthenticatedLayout>
</template>
