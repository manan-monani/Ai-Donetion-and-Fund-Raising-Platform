<script setup lang="ts">
import Toast from '@/Components/Common/Toast.vue';
import { login as adminLogin } from '@/routes/admin';
import campaigns from '@/routes/campaigns';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');

const highlights = [
    'Donate without creating an account',
    'Transparent campaigns with verified totals',
    'Offline payments supported (bKash, Nagad, bank transfer)',
];
</script>

<template>
    <Head :title="`No Registration | ${appName}`" />
    <Toast />

    <div
        class="flex min-h-screen flex-col bg-white font-sans text-slate-800 antialiased transition-colors duration-300 lg:flex-row dark:bg-gray-900 dark:text-slate-200"
    >
        <!-- Left Side: Professional Branding -->
        <div class="mesh-gradient relative flex flex-col justify-between overflow-hidden p-12 text-white lg:w-[45%]">
            <!-- Abstract Pattern Overlay -->
            <div
                class="absolute inset-0 opacity-20"
                style="background-image: radial-gradient(#ffffff 0.5px, transparent 0.5px); background-size: 24px 24px"
            ></div>

            <!-- Top Branding -->
            <div class="relative z-10">
                <Link href="/" class="mb-16 flex">
                    <div class="flex items-center space-x-3">
                        <div v-if="$page.props.branding.business_settings?.logo_url" class="h-12 w-auto">
                            <img :src="$page.props.branding.business_settings.logo_url" class="h-full w-auto object-contain" />
                        </div>
                        <div v-else class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-600 shadow-lg shadow-primary-500/20">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 576 512">
                                <path
                                    d="M0 80C0 53.5 21.5 32 48 32h96c26.5 0 48 21.5 48 48v96c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V80zM64 96v64h64V96H64zM0 336c0-26.5 21.5-48 48-48h96c26.5 0 48 21.5 48 48v96c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V336zM64 352v64h64v-64H64zM309.7 185.3l-147.9 29.8C154.2 216.7 148 221.7 148 228v56c0 8.8 7.2 16 16 16h32c6.9 0 13.1-4.2 15.3-10.7l22-66H310l34.8 104.5c4.8 14.5-9.6 28.2-22.8 28.2H320c-8.8 0-16 7.2-16 16V392c0 8.8 7.2 16 16 16h32c12 0 22.4-8.2 25.1-19.9l32.3-139c1.9-8.3-5.2-16-13.8-16h-42.5l-23.4-70.3c-2.8-8.4-11.8-13.3-20.2-11.5l-63.5 12.7c36.4 7.2 63.8 39.2 63.8 77.2v.2c0 7.3-1.1 14.3-3 21.1zM480 32c-26.5 0-48 21.5-48 48v96c0 26.5 21.5 48 48 48h96c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48H480zm16 144v-64h64v64H496zm-16 112c-26.5 0-48 21.5-48 48v96c0 26.5 21.5 48 48 48h96c26.5 0 48-21.5 48-48V336c0-26.5-21.5-48-48-48H480zm16 144v-64h64v64H496z"
                                />
                            </svg>
                        </div>
                        <span v-if="!$page.props.branding.business_settings?.logo_url" class="text-2xl font-extrabold tracking-tight uppercase"
                            >{{ appName }}<span class="text-primary-400">.</span></span
                        >
                    </div>
                </Link>

                <div class="animate-in">
                    <h1 class="mb-6 text-4xl leading-[1.15] font-extrabold lg:text-5xl">Donor registration is not required.</h1>
                    <p class="mb-8 max-w-md text-lg leading-relaxed text-slate-200">
                        {{ appName }} keeps giving simple. You can support any campaign without creating an account.
                    </p>
                </div>
            </div>

            <!-- Middle: Social Proof / Value Prop -->
            <div class="glass-panel animate-in relative z-10 max-w-sm rounded-2xl p-6" style="animation-delay: 0.2s">
                <div class="mb-2 flex items-center gap-4">
                    <div class="flex -space-x-2">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-800 bg-primary-500 text-xs font-bold ring-2 ring-transparent"
                        >
                            A
                        </div>
                        <div
                            class="bg-secondary-500 flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-800 text-xs font-bold ring-2 ring-transparent"
                        >
                            B
                        </div>
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-800 bg-primary-400 text-xs font-bold ring-2 ring-transparent"
                        >
                            C
                        </div>
                    </div>
                    <div class="text-sm font-semibold text-slate-200">Trusted by local donors and community groups.</div>
                </div>
                <p class="text-xs text-slate-300">Every verified donation updates campaign progress transparently.</p>
            </div>

            <!-- Footer: System Stats -->
            <div class="relative z-10 mt-12 flex items-center space-x-8 border-t border-white/10 pt-8 text-sm text-slate-300">
                <div class="flex items-center space-x-2">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    <span>Public donations are always open</span>
                </div>
                <span>Admin access is invite-only</span>
            </div>
        </div>

        <!-- Right Side: Registration Info -->
        <div class="relative flex items-center justify-center bg-white p-8 transition-colors duration-300 lg:w-1/2 lg:p-12 dark:bg-gray-900">
            <div class="w-full max-w-md">
                <div class="mb-10">
                    <h2 class="mb-2 text-2xl font-extrabold text-slate-900 transition-colors dark:text-white">No signup needed</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Donate freely without a username or password.</p>
                </div>

                <div class="space-y-6 rounded-2xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-800 dark:bg-slate-900/40">
                    <div class="space-y-3">
                        <div v-for="(feature, index) in highlights" :key="index" class="flex items-start space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-600 text-xs font-bold text-white">
                                {{ index + 1 }}
                            </div>
                            <p class="text-sm text-slate-700 dark:text-slate-300">{{ __(feature) }}</p>
                        </div>
                    </div>

                    <div class="grid gap-3">
                        <Link
                            :href="campaigns.index.url()"
                            class="w-full transform rounded-2xl bg-primary-600 py-3 text-center font-bold text-white shadow-xl shadow-primary-200 transition-all hover:bg-primary-700 active:scale-95 dark:shadow-none"
                        >
                            Browse campaigns
                        </Link>
                        <Link
                            :href="adminLogin.url()"
                            class="w-full rounded-2xl border border-primary-200 py-3 text-center font-bold text-primary-700 transition-all hover:bg-primary-50 dark:border-primary-700 dark:text-primary-200 dark:hover:bg-primary-900/40"
                        >
                            Admin login
                        </Link>
                    </div>
                </div>

                <div class="mt-8 border-t border-slate-50 pt-6 text-center text-sm text-slate-500 dark:border-gray-800 dark:text-slate-400">
                    Representing an organization? Contact the site owner to request admin access.
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

.mesh-gradient {
    background: linear-gradient(135deg, var(--color-primary-900) 0%, var(--color-primary-600) 100%);
}

.glass-panel {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.input-transition {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-loading {
    pointer-events: none;
    opacity: 0.8;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-in {
    animation: slideIn 0.5s ease-out forwards;
}
</style>
