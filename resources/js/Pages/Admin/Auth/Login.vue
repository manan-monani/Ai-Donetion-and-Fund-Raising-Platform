<script setup lang="ts">
import Toast from '@/Components/Common/Toast.vue';
import { login as donorLogin } from '@/routes';
import { login as adminLogin } from '@/routes/admin';
import campaigns from '@/routes/campaigns';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineProps<{
    status?: string;
    canResetPassword?: boolean;
}>();

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
const logoUrl = computed(() => page.props.branding?.business_settings?.logo_url || null);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const appMode = computed(() => page.props.app_mode);

const autoFillAdmin = () => {
    form.email = 'admin@admin.com';
    form.password = '12345678';
};

const showPassword = ref(false);
const isAuthenticating = ref(false);

const submit = () => {
    isAuthenticating.value = true;
    form.post(adminLogin.url(), {
        onFinish: () => {
            form.reset('password');
            isAuthenticating.value = false;
        },
        onError: () => {
            isAuthenticating.value = false;
        },
    });
};

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};
</script>

<template>
    <Head :title="`Admin Login | ${appName}`" />
    <Toast />

    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-50 p-4 text-slate-900">
        <div class="bg-pattern absolute inset-0 -z-10"></div>
        <div class="absolute top-[-10%] left-[-10%] -z-10 h-[40%] w-[40%] rounded-full bg-primary-100 opacity-50 blur-[120px]"></div>
        <div class="absolute right-[-10%] bottom-[-10%] -z-10 h-[40%] w-[40%] rounded-full bg-info/10 opacity-50 blur-[120px]"></div>

        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <div
                    class="mb-4 inline-flex items-center justify-center rounded-2xl p-2 transition-all"
                    :class="logoUrl ? 'bg-white shadow-xl shadow-slate-200/50' : 'bg-primary-600 shadow-lg shadow-primary-200'"
                >
                    <img v-if="logoUrl" :src="logoUrl" alt="Logo" class="h-12 w-12 rounded-xl object-contain" />
                    <svg v-else class="h-8 w-8 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path
                            d="M12.001 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54l-1.449 1.31z"
                        />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-900">{{ appName }} Admin</h1>
                <p class="mt-2 text-slate-500">Manage your organization's impact</p>
            </div>

            <div class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-xl shadow-slate-200/60 md:p-10">
                <div v-if="status" class="mb-6 rounded-2xl border border-success/20 bg-success/10 px-4 py-3 text-sm font-semibold text-success">
                    {{ status }}
                </div>

                <div
                    v-if="appMode === 'demo'"
                    class="mb-8 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm transition-all hover:shadow-md"
                >
                    <div class="flex items-center justify-between border-b border-slate-50 bg-slate-50/30 p-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-success/10 text-success">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                                    />
                                </svg>
                            </div>
                            <span class="text-xs font-bold tracking-wider text-slate-700 uppercase">Login with Credentials</span>
                        </div>
                        <button
                            @click="autoFillAdmin"
                            type="button"
                            class="rounded-lg bg-success/10 px-3 py-1.5 text-xs font-bold text-success transition-colors hover:bg-success/20"
                        >
                            Use
                        </button>
                    </div>
                    <div class="flex divide-x divide-slate-50">
                        <div class="flex-1 p-4">
                            <div class="mb-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">Email</div>
                            <div class="text-sm font-medium text-slate-600">admin@admin.com</div>
                        </div>
                        <div class="flex-1 p-4">
                            <div class="mb-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">Password</div>
                            <div class="text-sm font-medium text-slate-600">12345678</div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('Email Address') }}</label>
                        <div class="group relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pr-4 pl-11 text-slate-900 placeholder-slate-400 transition-all focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:outline-none"
                                placeholder="admin@openfund.org"
                            />
                        </div>
                        <div v-if="form.errors.email" class="mt-2 text-sm text-danger">{{ form.errors.email }}</div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between">
                            <label for="password" class="block text-sm font-semibold text-slate-700">{{ __('Password') }}</label>
                            <a v-if="canResetPassword" href="#" class="text-xs font-bold text-primary-600 transition hover:text-primary-700">{{
                                __('Forgot?')
                            }}</a>
                        </div>
                        <div class="group relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3 1.343 3 3v3H9v-3c0-1.657 1.343-3 3-3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0110 0v4" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                v-model="form.password"
                                required
                                class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pr-12 pl-11 text-slate-900 placeholder-slate-400 transition-all focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:outline-none"
                                :placeholder="__('••••••••')"
                            />
                            <button
                                type="button"
                                @click="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-slate-600"
                            >
                                <svg v-if="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17.94 17.94A10.94 10.94 0 0112 20c-7 0-11-8-11-8a21.82 21.82 0 014.58-5.94"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9.9 4.24A10.94 10.94 0 0112 4c7 0 11 8 11 8a21.7 21.7 0 01-3.38 4.63"
                                    />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        <div v-if="form.errors.password" class="mt-2 text-sm text-danger">{{ form.errors.password }}</div>
                    </div>

                    <div class="flex items-center">
                        <input
                            id="remember"
                            type="checkbox"
                            v-model="form.remember"
                            class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                        />
                        <label for="remember" class="ml-2 text-sm font-medium text-slate-600">Keep me signed in for 30 days</label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing || isAuthenticating"
                        class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-primary-600 py-4 text-lg font-bold text-white shadow-lg shadow-primary-100 transition-all hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        <span v-if="form.processing || isAuthenticating">Signing in...</span>
                        <span v-else>Sign In</span>
                        <svg
                            class="h-5 w-5 transition-transform group-hover:translate-x-1"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </form>

                <div class="mt-8 space-y-2 border-t border-slate-100 pt-6 text-center">
                    <Link
                        :href="campaigns.index.url()"
                        class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-slate-800"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                        </svg>
                        Back to Public Site
                    </Link>
                    <div>
                        <Link :href="donorLogin.url()" class="text-sm font-semibold text-primary-600 transition hover:text-primary-700">
                            Donor login
                        </Link>
                    </div>
                </div>
            </div>

            <p class="mt-8 text-center text-xs font-medium tracking-widest text-slate-400 uppercase">Internal Use Only &bull; Secure Access</p>
        </div>
    </div>
</template>

<style scoped>
.bg-pattern {
    background-color: #f8fafc;
    background-image:
        radial-gradient(var(--color-primary-500) 0.5px, transparent 0.5px), radial-gradient(var(--color-primary-500) 0.5px, #f8fafc 0.5px);
    background-size: 20px 20px;
    background-position:
        0 0,
        10px 10px;
    opacity: 0.05;
}
</style>
