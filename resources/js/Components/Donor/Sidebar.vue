<script setup lang="ts">
import { logout } from '@/routes';
import donor from '@/routes/donor';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Bookmark, History, LayoutDashboard, LogOut, Settings } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();

const appName = computed(() => page.props.branding?.business_settings?.business_name || '6amFund');
const logoUrl = computed(() => page.props.branding?.business_settings?.logo_url || null);

const activeItem = ref<'dashboard' | 'donations' | 'saved' | 'settings'>('dashboard');

const setActiveFromLocation = () => {
    if (page.url.startsWith('/donor/profile')) {
        activeItem.value = 'settings';
        return;
    }

    if (typeof window !== 'undefined') {
        const hash = window.location.hash;
        if (hash === '#donations') {
            activeItem.value = 'donations';
            return;
        }
        if (hash === '#saved') {
            activeItem.value = 'saved';
            return;
        }
    }

    activeItem.value = 'dashboard';
};

const scrollToSection = (id: string, key: 'donations' | 'saved' | 'dashboard') => {
    activeItem.value = key;

    if (typeof window === 'undefined') {
        return;
    }

    const isDashboard = page.url === donor.dashboard.url() || page.url === '/donor';
    if (isDashboard) {
        const element = document.getElementById(id);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }
    }

    router.visit(`${donor.dashboard.url()}#${id}`);
};

const navClass = (key: typeof activeItem.value) => {
    return key === activeItem.value
        ? 'bg-primary-50 text-primary-600 border-r-4 border-primary-600'
        : 'text-slate-500 hover:bg-slate-50 hover:text-primary-600';
};

onMounted(() => {
    setActiveFromLocation();
    window.addEventListener('hashchange', setActiveFromLocation);
});

onUnmounted(() => {
    window.removeEventListener('hashchange', setActiveFromLocation);
});
</script>

<template>
    <aside class="flex h-screen w-20 flex-col border-r border-slate-200 bg-white transition-all duration-300 lg:w-64">
        <div class="flex shrink-0 items-center gap-3 p-6">
            <div class="shrink-0 rounded-lg bg-primary-600 p-2">
                <img v-if="logoUrl" :src="logoUrl" class="h-5 w-5 object-contain" :alt="appName" />
                <svg v-else class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path
                        d="M12.001 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54l-1.449 1.31z"
                    />
                </svg>
            </div>
            <span class="hidden text-xl font-bold tracking-tight text-slate-800 lg:block">{{ appName }}</span>
        </div>

        <nav class="mt-6 flex-1 overflow-y-auto">
            <ul class="space-y-1">
                <li>
                    <Link
                        :href="donor.dashboard.url()"
                        class="flex items-center gap-4 px-6 py-4 font-semibold transition"
                        :class="navClass('dashboard')"
                        @click="activeItem = 'dashboard'"
                    >
                        <LayoutDashboard class="h-5 w-5" />
                        <span class="hidden lg:block">Dashboard</span>
                    </Link>
                </li>
                <li>
                    <a
                        href="#donations"
                        class="flex items-center gap-4 px-6 py-4 font-medium transition"
                        :class="navClass('donations')"
                        @click.prevent="scrollToSection('donations', 'donations')"
                    >
                        <History class="h-5 w-5" />
                        <span class="hidden lg:block">My Donations</span>
                    </a>
                </li>
                <li>
                    <a
                        href="#saved"
                        class="flex items-center gap-4 px-6 py-4 font-medium transition"
                        :class="navClass('saved')"
                        @click.prevent="scrollToSection('saved', 'saved')"
                    >
                        <Bookmark class="h-5 w-5" />
                        <span class="hidden lg:block">Saved Causes</span>
                    </a>
                </li>
                <li>
                    <Link
                        :href="donor.profile.edit.url()"
                        class="flex items-center gap-4 px-6 py-4 font-medium transition"
                        :class="navClass('settings')"
                        @click="activeItem = 'settings'"
                    >
                        <Settings class="h-5 w-5" />
                        <span class="hidden lg:block">Settings</span>
                    </Link>
                </li>
            </ul>
        </nav>

        <div class="shrink-0 border-t border-slate-100 p-6">
            <Link
                :href="logout.url()"
                method="post"
                as="button"
                class="flex w-full items-center gap-4 rounded-xl p-2 font-semibold text-danger transition hover:bg-danger/10"
            >
                <LogOut class="h-5 w-5" />
                <span class="hidden lg:block">Logout</span>
            </Link>
        </div>
    </aside>
</template>
