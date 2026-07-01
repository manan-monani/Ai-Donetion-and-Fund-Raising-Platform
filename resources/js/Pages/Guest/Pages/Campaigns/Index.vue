<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { show as campaignShow, index as campaignsIndex } from '@/routes/campaigns';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    campaigns: {
        data: Array<any>;
        links: Array<any>;
        meta?: any;
    };
    filters: {
        status?: string | null;
        search?: string | null;
    };
}>();

const page = usePage();
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');
const appName = computed(() => (page.props as any).branding?.business_settings?.business_name || '6amFund');

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const formatNumber = (amount: number) => {
    const value = Number(amount || 0);
    return value.toLocaleString();
};

const progressPercent = (campaign: any) => {
    const target = Number(campaign.target_amount || 0);
    const collected = Number(campaign.collected_amount || 0);
    if (!target) {
        return 0;
    }
    return Math.min(100, Math.round((collected / target) * 100));
};

const allowedStatuses = ['all', 'urgent', 'active', 'upcoming', 'completed'];
const activeFilter = computed(() => (allowedStatuses.includes(props.filters?.status || '') ? props.filters?.status : 'all'));
const searchTerm = ref(props.filters?.search || '');

watch(
    () => props.filters?.search,
    (value) => {
        searchTerm.value = value || '';
    },
);

const buildQuery = (status?: string) => {
    const query: Record<string, string> = {};
    const nextStatus = status || activeFilter.value || 'all';

    if (nextStatus) {
        query.status = nextStatus;
    }

    if (searchTerm.value) {
        query.search = searchTerm.value;
    }

    return query;
};

const switchStatus = (status: string) => {
    router.get(campaignsIndex.url({ query: buildQuery(status) }), {}, { preserveScroll: true, replace: true });
};

const statusTabClass = (status: string) => {
    if (activeFilter.value !== status) {
        return 'text-slate-500 hover:text-slate-800';
    }

    if (status === 'all') {
        return 'bg-slate-800 text-white shadow-lg shadow-slate-200/50';
    }

    if (status === 'urgent') {
        return 'bg-danger-600 text-white shadow-lg shadow-danger-200/50';
    }

    if (status === 'upcoming') {
        return 'bg-warning-500 text-white shadow-lg shadow-warning-200/50';
    }

    if (status === 'completed') {
        return 'bg-success-600 text-white shadow-lg shadow-success-200/50';
    }

    return 'bg-primary-600 text-white shadow-lg shadow-primary-200/50';
};

const statusBadgeClass = (status: string) => {
    if (status === 'urgent') {
        return 'bg-danger-500 text-white';
    }
    if (status === 'upcoming') {
        return 'bg-warning-500 text-white';
    }
    if (status === 'completed') {
        return 'bg-success-500 text-white';
    }
    return 'bg-primary-600 text-white';
};

const submitSearch = () => {
    router.get(campaignsIndex.url({ query: buildQuery() }), {}, { preserveScroll: true, replace: true });
};
</script>

<template>
    <PublicLayout full-width content-class="py-0">
        <header class="border-b border-slate-100 bg-white pt-12 pb-16">
            <div class="mx-auto max-w-7xl px-4 text-center">
                <h1 class="mb-3 text-3xl font-extrabold text-slate-900 md:text-4xl">Our Missions</h1>
                <p class="mx-auto max-w-2xl text-base text-slate-500">Explore active and completed fundraising efforts managed by {{ appName }}.</p>
            </div>
        </header>

        <div class="relative z-10 mx-auto -mt-8 max-w-7xl px-4">
            <div
                class="flex flex-col items-center justify-between gap-6 rounded-3xl border border-slate-100 bg-white p-6 shadow-xl shadow-slate-200/50 md:flex-row"
            >
                <div class="flex w-full flex-wrap gap-2 rounded-2xl bg-slate-100 p-1.5 md:w-auto">
                    <button
                        type="button"
                        class="flex-1 rounded-xl px-6 py-2.5 text-sm font-bold transition-all duration-300 md:flex-none"
                        :class="statusTabClass('all')"
                        @click="switchStatus('all')"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-xl px-6 py-2.5 text-sm font-bold transition-all duration-300 md:flex-none"
                        :class="statusTabClass('urgent')"
                        @click="switchStatus('urgent')"
                    >
                        Urgent
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-xl px-6 py-2.5 text-sm font-bold transition-all duration-300 md:flex-none"
                        :class="statusTabClass('active')"
                        @click="switchStatus('active')"
                    >
                        Active
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-xl px-6 py-2.5 text-sm font-bold transition-all duration-300 md:flex-none"
                        :class="statusTabClass('upcoming')"
                        @click="switchStatus('upcoming')"
                    >
                        Upcoming
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-xl px-6 py-2.5 text-sm font-bold transition-all duration-300 md:flex-none"
                        :class="statusTabClass('completed')"
                        @click="switchStatus('completed')"
                    >
                        Completed
                    </button>
                </div>

                <form class="group relative w-full md:w-96" @submit.prevent="submitSearch">
                    <span class="absolute top-1/2 left-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-primary-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3m1.3-5.2a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0z" />
                        </svg>
                    </span>
                    <input
                        v-model="searchTerm"
                        type="text"
                        placeholder="Search by title or cause..."
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pr-4 pl-12 transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10"
                    />
                </form>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-4 py-16">
            <div v-if="props.campaigns.data.length" class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="campaign in props.campaigns.data"
                    :key="campaign.id"
                    :href="campaignShow.url(campaign.slug)"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-2xl"
                    :class="campaign.status === 'completed' ? 'opacity-80 grayscale' : ''"
                >
                    <article class="flex h-full flex-col">
                        <div class="relative h-48 overflow-hidden bg-slate-100">
                            <div class="absolute inset-0 flex items-center justify-center bg-linear-to-br from-primary-50 via-white to-primary-100">
                                <span class="text-primary-200">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="32"
                                        height="32"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <img
                                v-if="campaign.cover_image_url"
                                :src="campaign.cover_image_url"
                                :alt="campaign.title"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110"
                                @error="(e) => (e.target as HTMLImageElement).classList.add('hidden')"
                            />
                            <div class="absolute top-6 left-6 flex flex-col gap-2">
                                <span
                                    class="rounded-full px-3 py-1 text-[10px] font-bold tracking-widest uppercase shadow-lg"
                                    :class="statusBadgeClass(campaign.status)"
                                >
                                    {{ campaign.status }}
                                </span>
                            </div>
                            <div v-if="campaign.status === 'completed'" class="absolute inset-0 flex items-center justify-center bg-slate-900/40">
                                <span class="rounded-full bg-success-500 px-6 py-2 text-xs font-bold tracking-widest text-white uppercase shadow-lg">
                                    Successfully Funded
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="mb-2 line-clamp-2 text-base leading-tight font-bold text-slate-900 text-balance">
                                {{ campaign.title }}
                            </h3>
                            <p class="mb-6 line-clamp-2 text-xs text-slate-500">
                                {{ campaign.description }}
                            </p>

                            <div class="mt-auto space-y-3">
                                <div class="mb-1 flex items-end justify-between">
                                    <span class="text-[10px] font-bold tracking-widest text-primary-600 uppercase">
                                        {{ progressPercent(campaign) }}% Raised
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-400">Goal: {{ formatAmount(campaign.target_amount) }}</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-primary-600" :style="{ width: `${progressPercent(campaign)}%` }"></div>
                                </div>
                                <div class="flex items-center justify-between pt-3">
                                    <div>
                                        <p class="text-base font-bold text-slate-900">{{ formatNumber(campaign.collected_amount) }}</p>
                                        <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">Raised</p>
                                    </div>
                                    <div
                                        class="rounded-xl px-6 py-3 text-xs font-bold transition-colors"
                                        :class="
                                            campaign.status === 'completed'
                                                ? 'border border-slate-200 text-slate-400'
                                                : 'bg-slate-900 text-white group-hover:bg-primary-600'
                                        "
                                    >
                                        {{ campaign.status === 'completed' ? 'View Impact' : 'View Cause' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </Link>
            </div>

            <div v-else class="flex flex-col items-center justify-center py-24 text-center">
                <div class="relative mb-8 rounded-full bg-slate-100 p-8">
                    <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 6a4 4 0 0 1 6.32 4.59l4.09 4.08-1.41 1.41-4.08-4.09A4 4 0 1 1 10 6Z"
                        />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.5 8.5 6 6" />
                    </svg>
                    <div class="absolute -top-1 -right-1 rounded-full bg-white p-1 shadow-sm">
                        <svg class="h-6 w-6 text-primary-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14h.01M15 14h.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 1 0 9 9 9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                </div>
                <h3 class="mb-3 text-2xl font-bold text-slate-900">No campaigns found</h3>
                <p class="mx-auto mb-10 max-w-sm leading-relaxed text-slate-500">
                    We couldn't find any missions matching this category right now. Check back later or explore our active campaigns.
                </p>
                <div class="flex flex-col gap-4 sm:flex-row">
                    <button
                        type="button"
                        @click="switchStatus('active')"
                        class="rounded-2xl bg-primary-600 px-8 py-3.5 font-bold text-white shadow-lg shadow-primary-100 transition hover:bg-primary-700"
                    >
                        View Active Missions
                    </button>
                    <Link
                        href="/"
                        class="rounded-2xl border border-slate-200 bg-white px-8 py-3.5 font-bold text-slate-600 transition hover:bg-slate-50"
                    >
                        Back to Home
                    </Link>
                </div>
            </div>
        </main>
    </PublicLayout>
</template>
