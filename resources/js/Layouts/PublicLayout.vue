<script setup lang="ts">
import Toast from '@/Components/Common/Toast.vue';
import { login as donorLogin } from '@/routes';
import admin from '@/routes/admin';
import { index as campaignsIndex } from '@/routes/campaigns';
import { dashboard as donorDashboard } from '@/routes/donor';
import { about, privacy, terms } from '@/routes/legal';
import { Link, usePage } from '@inertiajs/vue3';
import { Facebook, Instagram, LayoutDashboard, Menu, Twitter, X } from 'lucide-vue-next';
import { computed, nextTick, onMounted, ref, watch } from 'vue';

// ... (previous imports)

const props = defineProps<{
    contentClass?: string;
    fullWidth?: boolean;
}>();

const page = usePage();
const businessSettings = computed(() => (page.props.branding as any)?.business_settings || {});
const authUser = computed(() => (page.props as any).auth?.user);

const logoUrl = computed(() => businessSettings.value.logo_url || null);

const isMobileMenuOpen = ref(false);
const containerClass = computed(() => {
    if (props.fullWidth) {
        return props.contentClass ?? '';
    }

    return ['max-w-7xl mx-auto px-4 sm:px-6 lg:px-8', props.contentClass ?? 'py-12'].filter(Boolean).join(' ');
});
const donorPortalUrl = computed(() => {
    if (authUser.value?.type === 'donor') {
        return donorDashboard.url();
    }

    return donorLogin.url();
});

const scrollToSection = (id: string) => {
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        isMobileMenuOpen.value = false;
        return;
    }

    window.location.href = `/#${id}`;
};

const handleHashScroll = () => {
    const hash = window.location.hash;
    if (!hash) {
        return;
    }

    const id = hash.replace('#', '');
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

onMounted(() => {
    nextTick(() => {
        handleHashScroll();
    });
});

// Icons for social media mapping
const socialIcons: Record<string, any> = {
    facebook: Facebook,
    twitter: Twitter,
    instagram: Instagram,
};

// Filter social links that have values
const socialLinks = computed(() => {
    return [
        { key: 'facebook', url: businessSettings.value.social_facebook },
        { key: 'twitter', url: businessSettings.value.social_twitter },
        { key: 'instagram', url: businessSettings.value.social_instagram },
    ].filter((link) => link.url);
});

const stakeholderUrl = computed(() => {
    if (authUser.value?.type === 'admin' || authUser.value?.type === 'super-admin') {
        return admin.dashboard.url();
    }
    return admin.login.url();
});

const stakeholderLabel = computed(() => {
    if (authUser.value?.type === 'admin' || authUser.value?.type === 'super-admin') {
        return 'Admin Dashboard';
    }
    return 'Login';
});

watch(
    () => page.url,
    () => {
        nextTick(() => {
            handleHashScroll();
        });
    },
);
</script>

<template>
    <div class="flex min-h-screen flex-col overflow-x-hidden bg-gray-50 transition-colors duration-300">
        <Toast />

        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-50 border-b border-slate-100 bg-white/95 shadow-sm backdrop-blur-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <Link href="/" class="flex items-center gap-2 transition-opacity hover:opacity-80">
                        <div class="rounded-lg bg-primary-600 p-2">
                            <img v-if="logoUrl" :src="logoUrl" class="h-5 w-5 object-contain" :alt="businessSettings.business_name || 'Logo'" />
                            <svg v-else class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12.001 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54l-1.449 1.31z"
                                />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-slate-800">
                            {{ businessSettings.business_name || '6amFund' }}
                        </span>
                    </Link>

                    <div class="hidden space-x-8 text-sm font-medium text-slate-600 md:flex">
                        <Link :href="campaignsIndex.url()" class="transition hover:text-primary-600">
                            {{ __('Campaigns') }}
                        </Link>
                        <a href="/#how-it-works" class="transition hover:text-primary-600" @click.prevent="scrollToSection('how-it-works')">
                            {{ __('How it Works') }}
                        </a>
                        <Link :href="about.url()" class="transition hover:text-primary-600">
                            {{ __('About Us') }}
                        </Link>
                    </div>

                    <div class="hidden items-center gap-3 md:flex">
                        <Link
                            :href="stakeholderUrl"
                            class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition-all hover:bg-slate-50 lg:px-5 lg:py-2.5"
                        >
                            {{ stakeholderLabel }}
                        </Link>
                        <a
                            href="/#campaigns"
                            class="rounded-full bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-primary-100 transition-all hover:bg-primary-700 lg:px-5 lg:py-2.5"
                            @click.prevent="scrollToSection('campaigns')"
                        >
                            {{ __('Donate Now') }}
                        </a>
                    </div>

                    <div class="flex items-center md:hidden">
                        <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="text-slate-600 transition-colors hover:text-primary-600">
                            <Menu v-if="!isMobileMenuOpen" class="h-6 w-6" />
                            <X v-else class="h-6 w-6" />
                        </button>
                    </div>
                </div>

                <div v-show="isMobileMenuOpen" class="border-t border-slate-100 py-4 md:hidden">
                    <div class="flex flex-col gap-3">
                        <Link :href="campaignsIndex.url()" class="text-sm font-medium text-slate-600 transition hover:text-primary-600">
                            {{ __('Campaigns') }}
                        </Link>
                        <a
                            href="/#how-it-works"
                            class="text-sm font-medium text-slate-600 transition hover:text-primary-600"
                            @click.prevent="scrollToSection('how-it-works')"
                        >
                            {{ __('How it Works') }}
                        </a>
                        <Link :href="about.url()" class="text-sm font-medium text-slate-600 transition hover:text-primary-600">
                            {{ __('About Us') }}
                        </Link>
                        <Link
                            v-if="authUser"
                            :href="donorDashboard.url()"
                            class="flex items-center gap-2 text-sm font-semibold text-primary-600 transition hover:text-primary-700"
                        >
                            <LayoutDashboard class="h-4 w-4" />
                            {{ __('Dashboard') }}
                        </Link>
                        <Link :href="stakeholderUrl" class="text-sm font-medium text-slate-600 transition hover:text-primary-600">
                            {{ stakeholderLabel }}
                        </Link>
                        <a
                            href="/#campaigns"
                            class="mt-2 inline-flex items-center justify-center rounded-full bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-primary-100 transition-all hover:bg-primary-700"
                            @click.prevent="scrollToSection('campaigns')"
                        >
                            {{ __('Donate Now') }}
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="grow pt-16">
            <div :class="containerClass">
                <slot />
            </div>
        </main>

        <!-- Footer -->
        <footer class="mt-auto border-t border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4">
                    <!-- Column 1: Branding -->
                    <div class="space-y-6 text-center md:text-left">
                        <Link href="/" class="flex items-center justify-center gap-2 md:justify-start">
                            <div class="rounded-lg bg-primary-600 p-2">
                                <img v-if="logoUrl" :src="logoUrl" class="h-5 w-5 object-contain" :alt="businessSettings.business_name || 'Logo'" />
                                <Zap v-else class="h-5 w-5 text-white" />
                            </div>
                            <span class="text-xl font-bold tracking-tight text-slate-800 dark:text-white">
                                {{ businessSettings.business_name || '6amFund' }}
                            </span>
                        </Link>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ businessSettings.tagline || __('Direct Action. Verified Impact. Total Transparency.') }}
                        </p>
                        <!-- Social Links -->
                        <div v-if="socialLinks.length" class="flex items-center justify-center gap-4 md:justify-start">
                            <a
                                v-for="link in socialLinks"
                                :key="link.key"
                                :href="link.url"
                                target="_blank"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 transition-colors hover:bg-primary-600 hover:text-white dark:bg-gray-700"
                            >
                                <component :is="socialIcons[link.key]" :size="16" />
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: Quick Links -->
                    <div class="space-y-6 text-center md:text-left">
                        <h4 class="text-sm font-bold tracking-wider text-slate-900 uppercase dark:text-white">
                            {{ __('Quick Links') }}
                        </h4>
                        <ul class="space-y-4 text-sm text-gray-500 dark:text-gray-400">
                            <li>
                                <Link :href="campaignsIndex.url()" class="transition hover:text-primary-600">{{ __('Browse Campaigns') }}</Link>
                            </li>
                            <li>
                                <Link :href="about.url()" class="transition hover:text-primary-600">{{ __('Our Mission') }}</Link>
                            </li>
                            <li>
                                <Link :href="donorPortalUrl" class="transition hover:text-primary-600">{{ __('Donor Portal') }}</Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 3: Support -->
                    <div class="space-y-6 text-center md:text-left">
                        <h4 class="text-sm font-bold tracking-wider text-slate-900 uppercase dark:text-white">
                            {{ __('Support') }}
                        </h4>
                        <ul class="space-y-4 text-sm text-gray-500 dark:text-gray-400">
                            <li>
                                <Link :href="privacy.url()" class="transition hover:text-primary-600">{{ __('Privacy Policy') }}</Link>
                            </li>
                            <li>
                                <Link :href="terms.url()" class="transition hover:text-primary-600">{{ __('Terms & Conditions') }}</Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 4: Contact -->
                    <div class="space-y-6 text-center md:text-left">
                        <h4 class="text-sm font-bold tracking-wider text-slate-900 uppercase dark:text-white">
                            {{ __('Get in touch') }}
                        </h4>
                        <ul class="space-y-4 text-sm text-gray-500 dark:text-gray-400">
                            <li v-if="businessSettings.contact_email" class="flex items-center justify-center gap-3 md:justify-start">
                                <Mail :size="16" class="shrink-0 text-primary-600" />
                                <a :href="`mailto:${businessSettings.contact_email}`" class="transition hover:text-primary-600">
                                    {{ businessSettings.contact_email }}
                                </a>
                            </li>
                            <li v-if="businessSettings.contact_phone" class="flex items-center justify-center gap-3 md:justify-start">
                                <Phone :size="16" class="shrink-0 text-primary-600" />
                                <a :href="`tel:${businessSettings.contact_phone}`" class="transition hover:text-primary-600">
                                    {{ businessSettings.contact_phone }}
                                </a>
                            </li>
                            <li v-if="businessSettings.contact_address" class="flex items-start justify-center gap-3 md:justify-start">
                                <MapPin :size="16" class="mt-0.5 shrink-0 text-primary-600" />
                                <span>{{ businessSettings.contact_address }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 border-t border-gray-100 pt-8 dark:border-gray-700">
                    <p class="text-center text-xs text-gray-400">
                        &copy; {{ new Date().getFullYear() }} {{ businessSettings.business_name || '6amFund' }}. {{ __('All rights reserved.') }}
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
