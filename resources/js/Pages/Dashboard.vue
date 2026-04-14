<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Icon from '@/Components/Icon.vue';

// Props passed from Laravel controller
const props = defineProps({
    stats: Object,
    recent_members: Array,
});

// External public API consumption via Axios
const quote = ref(null);
const quoteLoading = ref(true);

onMounted(async () => {
    try {
        const { data } = await axios.get('https://zenquotes.io/api/random');
        quote.value = data[0];
    } catch (e) {
        quote.value = { q: 'The only bad workout is the one that didn\'t happen.', a: 'Unknown' };
    } finally {
        quoteLoading.value = false;
    }
});

const statCards = [
    { label: 'Total Members',   key: 'total_members',   color: 'bg-blue-500',   icon: 'people' },
    { label: 'Active',          key: 'active_members',  color: 'bg-green-500',  icon: 'checkmark' },
    { label: 'Expired',         key: 'expired_members', color: 'bg-red-500',    icon: 'clock' },
    { label: 'Active Plans',    key: 'total_plans',     color: 'bg-purple-500', icon: 'creditCard' },
];
</script>

<template>
    <Head>
        <title>Dashboard</title>
        <meta name="description" content="FitTrack admin dashboard - view member statistics and activity." />
        <meta name="keywords" content="gym dashboard, member statistics, fitness management" />
    </Head>

    <AuthenticatedLayout>
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Welcome back! Here's what's happening at your gym.</p>
        </div>

        <!-- Stat cards (Laravel props) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
            <div
                v-for="card in statCards"
                :key="card.key"
                class="bg-white rounded-xl shadow-sm p-5 border border-gray-100"
            >
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-500">{{ card.label }}</p>
                        <p class="text-3xl font-bold mt-2">{{ stats[card.key] }}</p>
                    </div>
                    <div :class="card.color" class="w-10 h-10 rounded-lg flex items-center justify-center text-xl">
                        <Icon :name="card.icon" size="md" class="text-white" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue card -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl p-6 mb-8 shadow">
            <p class="text-sm opacity-90">Revenue This Month</p>
            <p class="text-4xl font-bold mt-1">₱{{ Number(stats.monthly_revenue).toLocaleString() }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Recent members -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h2 class="text-lg font-bold mb-4">Recent Members</h2>
                <ul class="space-y-3">
                    <li
                        v-for="member in recent_members"
                        :key="member.id"
                        class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0"
                    >
                        <div>
                            <p class="font-medium">{{ member.full_name }}</p>
                            <p class="text-xs text-gray-500">{{ member.plan?.name }}</p>
                        </div>
                        <span
                            class="text-xs px-2 py-1 rounded-full"
                            :class="member.status === 'active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700'"
                        >
                            {{ member.status }}
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Daily motivation from external API -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><Icon name="thought" size="lg" class="text-gray-900" /> Daily Motivation</h2>
                <p class="text-xs text-gray-400 mb-2">Fetched live via Axios from zenquotes.io</p>
                <div v-if="quoteLoading" class="text-gray-400">Loading inspiration...</div>
                <div v-else>
                    <p class="text-gray-700 italic">"{{ quote.q }}"</p>
                    <p class="text-right text-sm text-gray-500 mt-3">— {{ quote.a }}</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
