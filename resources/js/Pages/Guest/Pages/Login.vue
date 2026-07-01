<script setup lang="ts">
import Toast from '@/Components/Common/Toast.vue';
import { login as adminLogin } from '@/routes/admin';
import { index as campaignsIndex } from '@/routes/campaigns';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Lock, Mail, Phone, User, UserPlus } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    status?: string;
    defaultTab?: 'login' | 'register';
}>();

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
const logoUrl = computed(() => page.props.branding?.business_settings?.logo_url || null);

const activeTab = ref(props.defaultTab ?? 'login');

watch(
    () => props.defaultTab,
    (value) => {
        if (value) {
            activeTab.value = value;
        }
    },
);

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const appMode = computed(() => page.props.app_mode);

const autoFillDonor = () => {
    loginForm.email = 'donor1@donor.com';
    loginForm.password = '12345678';
};

const registerForm = useForm({
    name: '',
    phone: '',
    email: '',
    password: '',
});

const submitLogin = () => {
    loginForm.post('/login', {
        onFinish: () => {
            loginForm.reset('password');
        },
    });
};

const submitRegister = () => {
    registerForm.post('/register', {
        onFinish: () => {
            registerForm.reset('password');
        },
    });
};

const switchTab = (tab: 'login' | 'register') => {
    activeTab.value = tab;
};
</script>

<template>
    <Head :title="`Donor Portal | ${appName}`" />
    <Toast />

    <div class="flex min-h-screen items-center justify-center bg-slate-50 p-4">
        <div class="flex min-h-175 w-full max-w-5xl flex-col overflow-hidden rounded-[3rem] bg-white shadow-2xl shadow-primary-100/50 md:flex-row">
            <!-- Left Side -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-primary-600 p-12 text-white md:flex md:w-1/2">
                <div class="absolute -top-20 -left-20 h-64 w-64 rounded-full bg-primary-500 opacity-50 blur-3xl"></div>
                <div class="absolute -right-20 -bottom-20 h-64 w-64 rounded-full bg-primary-700 opacity-50 blur-3xl"></div>

                <div class="relative z-10">
                    <Link :href="campaignsIndex.url()" class="mb-12 flex items-center gap-3">
                        <div class="rounded-2xl p-2 transition-all" :class="logoUrl ? 'bg-white shadow-xl shadow-white/20' : 'bg-primary-500'">
                            <img v-if="logoUrl" :src="logoUrl" class="h-8 w-8 rounded-lg object-contain" :alt="appName" />
                            <svg v-else class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12.001 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54l-1.449 1.31z"
                                />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-white">{{ appName }}</span>
                    </Link>
                    <h2 class="mb-6 text-4xl leading-tight font-bold">Track your impact, one gift at a time.</h2>
                    <p class="text-lg leading-relaxed font-light text-primary-100">
                        By creating an account, you can save campaigns for later, view your full donation history, and get updates on how your gifts
                        are changing lives.
                    </p>
                </div>

                <div class="relative z-10">
                    <div class="rounded-2xl border border-primary-400/30 bg-primary-500/30 p-6 backdrop-blur-md">
                        <div class="mb-4 flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-200 font-bold text-primary-700">JD</div>
                            <div>
                                <p class="text-sm font-bold">John Doe</p>
                                <p class="text-xs text-primary-200">Platinum Donor</p>
                            </div>
                        </div>
                        <p class="text-sm italic">
                            "Having a profile helps me see exactly which communities I've helped. The transparency is incredible."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex w-full flex-col justify-center p-8 md:w-1/2 md:p-16">
                <div class="mb-10 flex border-b border-slate-100">
                    <button
                        type="button"
                        class="flex-1 pb-4 text-sm font-bold tracking-widest uppercase transition-all"
                        :class="
                            activeTab === 'login'
                                ? 'border-b-2 border-primary-600 text-primary-600'
                                : 'border-b-2 border-transparent text-slate-400 hover:text-slate-600'
                        "
                        @click="switchTab('login')"
                    >
                        Login
                    </button>
                    <button
                        type="button"
                        class="flex-1 pb-4 text-sm font-bold tracking-widest uppercase transition-all"
                        :class="
                            activeTab === 'register'
                                ? 'border-b-2 border-primary-600 text-primary-600'
                                : 'border-b-2 border-transparent text-slate-400 hover:text-slate-600'
                        "
                        @click="switchTab('register')"
                    >
                        Register
                    </button>
                </div>

                <div v-if="status" class="mb-6 rounded-2xl border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">
                    {{ status }}
                </div>

                <div
                    v-if="appMode === 'demo' && activeTab === 'login'"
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
                            @click="autoFillDonor"
                            type="button"
                            class="rounded-lg bg-success/10 px-3 py-1.5 text-xs font-bold text-success transition-colors hover:bg-success/20"
                        >
                            Use
                        </button>
                    </div>
                    <div class="flex divide-x divide-slate-50">
                        <div class="flex-1 p-4">
                            <div class="mb-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">Email</div>
                            <div class="text-sm font-medium text-slate-600">donor1@donor.com</div>
                        </div>
                        <div class="flex-1 p-4">
                            <div class="mb-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">Password</div>
                            <div class="text-sm font-medium text-slate-600">12345678</div>
                        </div>
                    </div>
                </div>

                <form v-if="activeTab === 'login'" class="space-y-6" @submit.prevent="submitLogin">
                    <div>
                        <h3 class="mb-2 text-2xl font-bold text-slate-900">Welcome Back</h3>
                        <p class="text-sm text-slate-500">Log in to your donor account to continue.</p>
                    </div>

                    <div class="space-y-4">
                        <div class="group relative">
                            <Mail
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="loginForm.email"
                                type="email"
                                placeholder="Email Address"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="loginForm.errors.email" class="mt-1 text-xs text-danger">{{ loginForm.errors.email }}</p>
                        </div>
                        <div class="group relative">
                            <Lock
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="loginForm.password"
                                type="password"
                                placeholder="Password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="loginForm.errors.password" class="mt-1 text-xs text-danger">{{ loginForm.errors.password }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input
                                v-model="loginForm.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                            />
                            <span class="text-xs font-medium text-slate-500">Remember me</span>
                        </label>
                        <button type="button" class="text-xs font-bold text-primary-600">Forgot Password?</button>
                    </div>

                    <button
                        type="submit"
                        :disabled="loginForm.processing"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-primary-600 py-4 font-bold text-white shadow-lg shadow-primary-100 transition-all hover:bg-primary-700 disabled:opacity-70"
                    >
                        Sign In <ArrowRight class="h-4 w-4" />
                    </button>
                </form>

                <form v-else class="space-y-6" @submit.prevent="submitRegister">
                    <div>
                        <h3 class="mb-2 text-2xl font-bold text-slate-900">Join the Mission</h3>
                        <p class="text-sm text-slate-500">Create an account to manage your impact.</p>
                    </div>

                    <div class="space-y-4">
                        <div class="group relative">
                            <User
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="registerForm.name"
                                type="text"
                                placeholder="Full Name"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="registerForm.errors.name" class="mt-1 text-xs text-danger">{{ registerForm.errors.name }}</p>
                        </div>
                        <div class="group relative">
                            <Phone
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="registerForm.phone"
                                type="tel"
                                placeholder="Phone Number"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="registerForm.errors.phone" class="mt-1 text-xs text-danger">{{ registerForm.errors.phone }}</p>
                        </div>
                        <div class="group relative">
                            <Mail
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="registerForm.email"
                                type="email"
                                placeholder="Email Address"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="registerForm.errors.email" class="mt-1 text-xs text-danger">{{ registerForm.errors.email }}</p>
                        </div>
                        <div class="group relative">
                            <Lock
                                class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600"
                            />
                            <input
                                v-model="registerForm.password"
                                type="password"
                                placeholder="Create Password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                            />
                            <p v-if="registerForm.errors.password" class="mt-1 text-xs text-danger">{{ registerForm.errors.password }}</p>
                        </div>
                    </div>

                    <p class="text-[10px] leading-tight text-slate-400">
                        By registering, you agree to receive donation receipts and campaign updates via email.
                    </p>

                    <button
                        type="submit"
                        :disabled="registerForm.processing"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-primary-600 py-4 font-bold text-white shadow-lg shadow-primary-100 transition-all hover:bg-primary-700 disabled:opacity-70"
                    >
                        Create Account <UserPlus class="h-4 w-4" />
                    </button>
                </form>

                <div class="mt-8 flex items-center justify-between">
                    <Link
                        :href="campaignsIndex.url()"
                        class="flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition-colors hover:text-primary-600"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        Browse Campaigns
                    </Link>
                    <Link :href="adminLogin.url()" class="text-sm font-semibold text-primary-600 hover:text-primary-700"> Admin login </Link>
                </div>
            </div>
        </div>
    </div>
</template>
