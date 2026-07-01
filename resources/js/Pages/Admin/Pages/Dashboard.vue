<script setup lang="ts">
import DonationDetailsDrawer from '@/Components/Admin/DonationDetailsDrawer.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import admin from '@/routes/admin';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Activity, Check, Clock3, Image as ImageIcon, Plus, Rocket, Verified, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    stats: {
        pending_donations: number;
        verified_amount: number;
        campaigns_count: number;
    };
    pending_donations: {
        data: Array<any>;
    };
    campaign_progress: Array<{
        id: number;
        title: string;
        percentage: number;
    }>;
    activity_logs: Array<{
        id: number;
        description: string;
        time: string;
    }>;
}>();

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');

const pendingDonations = computed(() => props.pending_donations?.data ?? []);
const campaignProgress = computed(() => props.campaign_progress ?? []);
const activityLogs = computed(() => props.activity_logs ?? []);
const hasPending = computed(() => Number(props.stats?.pending_donations || 0) > 0);

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const formatCompactAmount = (amount: number) => {
    const value = Number(amount || 0);
    const formatter = new Intl.NumberFormat('en-US', {
        notation: 'compact',
        maximumFractionDigits: 1,
    });
    return `${currencySymbol.value}${formatter.format(value)}`;
};

const formatCount = (count: number) => {
    const safeValue = Number.isFinite(count) ? count : 0;
    return safeValue < 10 ? `0${safeValue}` : `${safeValue}`;
};

const getInitials = (name?: string | null) => {
    if (!name) {
        return 'AN';
    }

    const parts = name.trim().split(/\s+/).filter(Boolean);
    if (!parts.length) {
        return 'AN';
    }

    const first = parts[0]?.[0] ?? '';
    const last = parts.length > 1 ? (parts[parts.length - 1]?.[0] ?? '') : '';

    return `${first}${last}`.toUpperCase() || 'AN';
};

const verifyDonation = (donationId: number) => {
    router.post(admin.donations.verify.url(donationId), {}, { preserveScroll: true });
};

const rejectDonation = (donationId: number) => {
    router.post(admin.donations.reject.url(donationId), {}, { preserveScroll: true });
};

const isDrawerOpen = ref(false);
const selectedDonation = ref<any>(null);

const openDrawer = (donation: any) => {
    selectedDonation.value = donation;
    isDrawerOpen.value = true;
};

const closeDrawer = () => {
    isDrawerOpen.value = false;
    setTimeout(() => {
        selectedDonation.value = null;
    }, 500);
};

const formatPaymentMethod = (method: string) => {
    if (method === 'bank') return 'Bank transfer';
    if (method === 'stripe') return 'Stripe Checkout';
    if (method === 'paypal') return 'PayPal Orders';
    return method;
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-10">
            <!-- Header -->
            <div class="flex flex-col gap-4 px-2 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-2xl font-black tracking-tighter text-slate-900 dark:text-white">Dashboard</h1>
                    <p class="mt-1 text-sm font-medium text-slate-500 dark:text-slate-400">
                        {{ appName }} fundraising overview and organization health.
                    </p>
                </div>
                <Link
                    :href="admin.campaigns.create.url()"
                    class="flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-[10px] font-black text-white shadow-lg shadow-brand-600/20 transition-all hover:bg-brand-700"
                >
                    <Plus class="h-3.5 w-3.5 text-white" />
                    NEW CAMPAIGN
                </Link>
            </div>

            <!-- Strategic Stats -->
            <div class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="glass-card flex items-center justify-between p-5">
                    <div>
                        <p class="mb-2 text-[10px] font-bold tracking-widest text-gray-400 uppercase">Verified Impact</p>
                        <h3 class="text-2xl font-black tracking-tighter text-gray-900 dark:text-white">
                            {{ formatCompactAmount(props.stats.verified_amount) }}
                        </h3>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="rounded-lg bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-600 dark:bg-emerald-900/20"
                                >Total Verified</span
                            >
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-brand-600 shadow-inner dark:bg-brand-900/10">
                        <Verified class="h-6 w-6" />
                    </div>
                </div>

                <div class="glass-card flex items-center justify-between p-5" :class="{ 'action-needed-card': hasPending }">
                    <div>
                        <p class="mb-2 text-[10px] font-bold tracking-widest text-rose-400 uppercase">Pending Review</p>
                        <h3 class="text-2xl font-black tracking-tighter text-rose-600">{{ formatCount(props.stats.pending_donations) }}</h3>
                        <div v-if="hasPending" class="mt-3 flex items-center gap-2">
                            <span class="h-2 w-2 animate-ping rounded-full bg-rose-500"></span>
                            <span class="text-[10px] font-black text-rose-500 uppercase">Requires Action</span>
                        </div>
                        <div v-else class="mt-3">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">All caught up</span>
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-100/50 text-rose-600 dark:bg-rose-900/20">
                        <Clock3 class="h-6 w-6" />
                    </div>
                </div>

                <div class="glass-card flex items-center justify-between p-5">
                    <div>
                        <p class="mb-2 text-[10px] font-bold tracking-widest text-gray-400 uppercase">Active Missions</p>
                        <h3 class="text-2xl font-black tracking-tighter text-gray-900 dark:text-white">
                            {{ formatCount(props.stats.campaigns_count) }}
                        </h3>
                        <div class="mt-3">
                            <div class="flex gap-1">
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="index < 2 ? 'bg-brand-600' : 'bg-brand-300'"
                                    v-for="(dot, index) in 4"
                                    :key="index"
                                ></span>
                            </div>
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/10">
                        <Rocket class="h-6 w-6" />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Verification Feed -->
                <div class="space-y-4 lg:col-span-8">
                    <div class="flex items-center justify-between px-2">
                        <h3 class="text-lg font-black text-gray-900 dark:text-white">Verification Feed</h3>
                        <div class="flex items-center gap-3">
                            <Link
                                :href="admin.donations.index.url()"
                                class="truncate rounded-2xl border border-gray-100 bg-white px-5 py-2.5 text-[10px] font-bold tracking-widest text-slate-500 uppercase shadow-sm transition hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800"
                            >
                                View All
                            </Link>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Verification Items -->
                        <div
                            v-for="donation in pendingDonations"
                            :key="donation.id"
                            @click="openDrawer(donation)"
                            class="glass-card group flex cursor-pointer flex-col items-center justify-between gap-4 p-4 transition-colors hover:bg-slate-50/70 md:flex-row dark:hover:bg-slate-800/60"
                        >
                            <div class="flex flex-1 items-center gap-5">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-base font-black text-brand-600 shadow-inner dark:bg-brand-900/20"
                                >
                                    {{ getInitials(donation.is_anonymous ? 'Anonymous' : donation.name) }}
                                </div>
                                <div>
                                    <h5 class="mb-1 max-w-37.5 leading-none text-sm font-black text-gray-900 dark:text-white">
                                        {{ donation.is_anonymous ? 'Anonymous' : donation.name || 'N/A' }}
                                    </h5>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="max-w-37.5 truncate rounded bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-500 uppercase dark:bg-brand-900/20"
                                            >{{ donation.campaign?.title || '-' }}</span
                                        >
                                        <span class="text-[10px] font-medium text-gray-400">{{ donation.time || '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-l border-gray-100 px-4 dark:border-slate-800">
                                <div class="mb-1 flex items-center gap-2">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full"
                                        :class="
                                            donation.payment_method === 'bkash'
                                                ? 'bg-pink-500'
                                                : donation.payment_method === 'nagad'
                                                   ? 'bg-orange-400'
                                                   : 'bg-blue-500'
                                        "
                                    ></span>
                                    <span class="text-[9px] font-black tracking-widest text-gray-400 uppercase"
                                        >{{ donation.payment_method }} Receipt</span
                                    >
                                </div>
                                <code class="text-[10px] font-black tracking-tight text-gray-800 dark:text-slate-200">{{ donation.transaction_id }}</code>
                            </div>

                            <div class="text-right">
                                <p class="mb-0.5 text-lg leading-none font-black text-gray-900 dark:text-white">{{ formatAmount(donation.amount) }}</p>
                                <p class="text-[9px] font-bold tracking-widest text-gray-400 uppercase">Manual Submit</p>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button
                                    v-if="donation.screenshot_url"
                                    @click.stop="openDrawer(donation)"
                                    title="Inspect Image"
                                    class="flex items-center justify-center rounded-xl border border-gray-100 bg-white p-2.5 text-gray-400 shadow-sm transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-brand-900/50 dark:hover:bg-brand-900/20"
                                >
                                    <ImageIcon class="h-4.5 w-4.5" />
                                </button>
                                <button
                                    v-if="donation.status === 'pending'"
                                    @click.stop="verifyDonation(donation.id)"
                                    title="Confirm"
                                    class="flex items-center justify-center rounded-xl border border-gray-100 bg-white p-2.5 text-emerald-500 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-600 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-emerald-900/50 dark:hover:bg-emerald-900/20"
                                >
                                    <Check class="h-4.5 w-4.5" />
                                </button>
                                <button
                                    @click.stop="rejectDonation(donation.id)"
                                    title="Reject"
                                    class="flex items-center justify-center rounded-xl border border-gray-100 bg-white p-2.5 text-rose-400 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-500 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-rose-900/50 dark:hover:bg-rose-900/20"
                                >
                                    <X class="h-4.5 w-4.5" />
                                </button>
                            </div>
                        </div>

                        <div v-if="!pendingDonations.length" class="glass-card p-10 text-center text-sm font-bold text-gray-400">
                            No verification requests currently pending
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar: Impact & Health -->
                <div class="space-y-8 lg:col-span-4">
                    <!-- Impact Health Tracker -->
                    <div class="glass-card p-6">
                        <h3 class="mb-6 flex items-center gap-2 text-base font-black text-gray-900 dark:text-white">
                            <Activity class="h-4.5 w-4.5 text-brand-600" />
                            Impact Health
                        </h3>

                        <div class="space-y-10">
                            <!-- Circular Progress -->
                            <div v-for="campaign in campaignProgress" :key="campaign.id" class="flex items-center gap-4">
                                <div class="relative h-14 w-14 shrink-0">
                                    <svg class="h-full w-full" viewBox="0 0 36 36">
                                        <path
                                            class="stroke-current text-gray-100 dark:text-slate-800"
                                            stroke-width="4"
                                            fill="none"
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        />
                                        <path
                                            class="progress-ring stroke-current text-brand-600"
                                            stroke-width="4"
                                            :stroke-dasharray="`${campaign.percentage}, 100`"
                                            stroke-linecap="round"
                                            fill="none"
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        />
                                        <text x="18" y="20.35" class="fill-gray-900 text-[7px] font-black dark:fill-white" text-anchor="middle">
                                            {{ campaign.percentage }}%
                                        </text>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h6 class="truncate text-sm leading-tight font-black text-gray-900 dark:text-white">{{ campaign.title }}</h6>
                                    <div class="mt-2 flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        <span class="text-[9px] font-bold text-emerald-500 uppercase">On Track</span>
                                    </div>
                                </div>
                            </div>

                            <div v-if="!campaignProgress.length" class="py-4 text-center text-xs font-bold tracking-widest text-gray-400 uppercase">
                                No active missions
                            </div>
                        </div>

                        <Link
                            :href="admin.campaigns.index.url()"
                            class="mt-10 block w-full rounded-2xl border border-gray-100 bg-gray-50 py-3.5 text-center text-[10px] font-black tracking-[0.2em] text-gray-500 uppercase transition-all hover:bg-white hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700"
                            >View All Campaigns</Link
                        >
                    </div>
                </div>
            </div>
        </div>
        <!-- Donation Details Drawer -->
        <DonationDetailsDrawer :show="isDrawerOpen" :donation="selectedDonation" @close="closeDrawer" />
    </AdminLayout>
</template>

<style scoped>
@reference "../../../../css/app.css";

.glass-card {
    @apply rounded-3xl border border-gray-100 bg-white shadow-sm transition-all duration-300;
}

.dark .glass-card {
    @apply border-slate-800 bg-slate-900 shadow-none;
}

.glass-card:hover {
    @apply -translate-y-1 shadow-xl shadow-gray-100/50;
}

.dark .glass-card:hover {
    @apply border-slate-700 shadow-none;
}

.action-needed-card {
    @apply border-rose-100 ring-4 ring-rose-50;
}

.dark .action-needed-card {
    @apply border-rose-900/40 ring-rose-900/10;
}

.progress-ring {
    transition: stroke-dasharray 0.5s ease;
}
</style>
