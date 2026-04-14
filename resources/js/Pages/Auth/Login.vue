<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import Logo from '@/Components/Logo.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head>
        <title>Login</title>
        <meta name="description" content="Sign in to FitTrack to manage your gym members and plans." />
        <meta name="keywords" content="fittrack login, gym management login" />
    </Head>

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 to-black px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <Link href="/" class="flex items-center justify-center"><Logo size="lg" /></Link>
                <p class="text-gray-500 text-sm mt-1">Staff Login</p>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"
                        placeholder="admin@fittrack.test"
                    />
                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none"
                        placeholder="The password is 'password'"
                    />
                </div>

                <label class="flex items-center text-sm text-gray-600">
                    <input v-model="form.remember" type="checkbox" class="mr-2" />
                    Remember me
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-amber-500 text-gray-900 py-2.5 rounded-lg font-semibold hover:bg-amber-400 disabled:opacity-50"
                >
                    {{ form.processing ? 'Signing in...' : 'Sign In' }}
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-6">
                Demo: admin@fittrack.test / password
            </p>
        </div>
    </div>
</template>
