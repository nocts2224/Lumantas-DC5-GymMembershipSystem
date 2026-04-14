<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import Icon from '@/Components/Icon.vue';
import Logo from '@/Components/Logo.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash);

const logout = () => router.post(route('logout'));

const navItems = [
    { name: 'Dashboard', route: 'dashboard', icon: 'chart' },
    { name: 'Members',   route: 'members.index', icon: 'people' },
    { name: 'Plans',     route: 'plans.index', icon: 'creditCard', adminOnly: true },
];

const isActive = (routeName) => route().current(routeName.split('.')[0] + '.*');
</script>

<template>
    <div class="min-h-screen flex bg-gray-50">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="px-6 py-5 border-b border-gray-800">
                <Logo size="md" />
                <p class="text-xs text-gray-400 mt-1">Gym Management</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                <template v-for="item in navItems" :key="item.route">
                    <Link
                        v-if="!item.adminOnly || user?.role === 'admin'"
                        :href="route(item.route)"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition"
                        :class="isActive(item.route)
                            ? 'bg-amber-500 text-gray-900 font-semibold'
                            : 'text-gray-300 hover:bg-gray-800'"
                    >
                        <Icon :name="item.icon" size="md" class="flex-shrink-0" />
                        <span>{{ item.name }}</span>
                    </Link>
                </template>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <p class="text-sm font-medium">{{ user?.name }}</p>
                <p class="text-xs text-gray-400 capitalize">{{ user?.role }}</p>
                <button
                    @click="logout"
                    class="mt-3 w-full text-left text-sm text-red-400 hover:text-red-300"
                >
                    Sign out →
                </button>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 overflow-auto">
            <!-- Flash messages -->
            <div
                v-if="flash?.success"
                class="bg-green-100 border-l-4 border-green-500 text-green-800 px-6 py-3"
            >
                ✓ {{ flash.success }}
            </div>

            <div class="p-8">
                <slot />
            </div>
        </main>
    </div>
</template>
