<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Logo from '@/Components/Logo.vue';

const plans = ref([]);
const loading = ref(true);

// Consume our own public API via Axios
onMounted(async () => {
    try {
        const { data } = await axios.get('/api/v1/plans');
        plans.value = data.data;
    } catch (e) {
        console.error('Failed to load plans', e);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <Head>
        <title>FitTrack - Premier Gym Membership Management</title>
        <meta
            name="description"
            content="FitTrack is a modern gym membership management system. Easily manage members, subscriptions, and fitness plans all in one place."
        />
        <meta
            name="keywords"
            content="gym membership, fitness tracker, gym management software, workout plans, FitTrack, health club, membership system"
        />
        <meta name="author" content="FitTrack Team" />
        <meta property="og:title" content="FitTrack - Gym Membership System" />
        <meta property="og:description" content="Manage your gym members and subscriptions with ease." />
        <meta property="og:type" content="website" />
    </Head>

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white">
        <!-- Nav -->
        <nav class="flex justify-between items-center px-8 py-5">
            <div class="flex items-center gap-2"><Logo size="lg" /></div>
            <Link
                :href="route('login')"
                class="bg-amber-500 text-gray-900 px-5 py-2 rounded-lg font-semibold hover:bg-amber-400 transition"
            >
                Staff Login
            </Link>
        </nav>

        <!-- Hero -->
        <section class="max-w-5xl mx-auto text-center px-6 py-20">
            <h1 class="text-5xl md:text-6xl font-bold leading-tight">
                Transform Your Body.
                <span class="text-amber-400">Track Your Journey.</span>
            </h1>
            <p class="mt-6 text-xl text-gray-300 max-w-2xl mx-auto">
                FitTrack is the complete gym membership system that helps fitness centers
                manage members, plans, and subscriptions effortlessly.
            </p>
            <div class="mt-10 flex gap-4 justify-center">
                <a href="#plans" class="bg-amber-500 text-gray-900 px-8 py-3 rounded-lg font-bold hover:bg-amber-400">
                    View Plans
                </a>
                <a href="#features" class="border border-gray-600 px-8 py-3 rounded-lg hover:bg-gray-800">
                    Learn More
                </a>
            </div>
        </section>

        <!-- Features -->
        <section id="features" class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-8">
            <div class="bg-gray-800 p-6 rounded-xl">
                <div class="text-4xl mb-3"><Icon name="lifter" size="2xl" class="text-white" /></div>
                <h3 class="text-xl font-bold mb-2">Member Management</h3>
                <p class="text-gray-400">Register, update, and track every gym member in one secure dashboard.</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl">
                <div class="text-4xl mb-3"><Icon name="creditCard" size="2xl" class="text-white" /></div>
                <h3 class="text-xl font-bold mb-2">Flexible Plans</h3>
                <p class="text-gray-400">Create custom membership plans with different durations and pricing.</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl">
                <div class="text-4xl mb-3"><Icon name="chartUp" size="2xl" class="text-white" /></div>
                <h3 class="text-xl font-bold mb-2">Real-time Stats</h3>
                <p class="text-gray-400">Monitor active members, revenue, and subscriptions as they happen.</p>
            </div>
        </section>

        <!-- Plans from API -->
        <section id="plans" class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="text-4xl font-bold text-center mb-4">Membership Plans</h2>
            <p class="text-gray-400 text-center mb-12">Loaded live from our public API via Axios</p>

            <div v-if="loading" class="text-center text-gray-400">Loading plans...</div>

            <div v-else class="grid md:grid-cols-3 gap-6">
                <div
                    v-for="plan in plans.slice(0, 6)"
                    :key="plan.id"
                    class="bg-gray-800 border border-gray-700 rounded-xl p-6 hover:border-amber-500 transition"
                >
                    <h3 class="text-2xl font-bold text-amber-400">{{ plan.name }}</h3>
                    <p class="text-gray-400 mt-2 text-sm min-h-[3rem]">{{ plan.description }}</p>
                    <div class="mt-4">
                        <span class="text-4xl font-bold">₱{{ Number(plan.price).toLocaleString() }}</span>
                        <span class="text-gray-400"> / {{ plan.duration_days }} days</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-gray-800 py-8 text-center text-gray-500 text-sm">
            © 2026 FitTrack. Built with Laravel, Inertia & Vue.
        </footer>
    </div>
</template>
