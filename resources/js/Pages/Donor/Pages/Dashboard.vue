<script setup lang="ts">
import DonorLayout from '@/Layouts/DonorLayout.vue';
import { show as campaignShow } from '@/routes/campaigns';
import { Link, usePage } from '@inertiajs/vue3';
import { Award, Sparkles, TrendingUp, Users } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    stats: {
        total_donations: number;
        total_amount: number;
        verified_amount: number;
        pending_count: number;
        campaigns_supported: number;
    };
    donations: {
        data: Array<any>;
    };
}>();

const page = usePage();
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const formatDate = (value: string | null) => {
    if (!value) {
        return '-';
    }
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return value;
    }
    return date.toLocaleDateString();
};

const statusStyles = (status: string) => {
    if (status === 'verified') {
        return 'bg-success/10 text-success';
    }
    if (status === 'rejected') {
        return 'bg-danger/10 text-danger';
    }
    return 'bg-warning/10 text-warning';
};

const formatPaymentMethod = (method: string) => {
    if (method === 'bank') return 'Bank transfer';
    if (method === 'stripe') return 'Stripe Checkout';
    if (method === 'paypal') return 'PayPal Orders';
    return method || 'offline';
};

const formatReference = (method: string, reference?: string | null) => {
    if (!reference) return '';
    return method === 'bank' ? `Transfer: ${reference}` : `Ref: ${reference}`;
};

const savedCampaigns = computed(() => {
    const unique = new Map<number, any>();
    props.donations.data.forEach((donation) => {
        if (donation.campaign?.id && !unique.has(donation.campaign.id)) {
            unique.set(donation.campaign.id, donation.campaign);
        }
    });
    return Array.from(unique.values()).slice(0, 2);
});

const pendingBankDonation = computed(() => props.donations.data.find((item) => item.status === 'pending' && item.payment_method === 'bank'));
const pendingAutoDonation = computed(() => props.donations.data.find((item) => item.status === 'pending' && item.payment_method !== 'bank'));

const progressPercent = (campaign: any) => {
    const target = Number(campaign?.target_amount || 0);
    const collected = Number(campaign?.collected_amount || 0);
    if (!target) {
        return 0;
    }
    return Math.min(100, Math.round((collected / target) * 100));
};
</script>

<template>
    <DonorLayout>
        <div class="space-y-10">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="relative overflow-hidden rounded-[2rem] bg-primary-600 p-8 text-white shadow-xl shadow-primary-100">
                    <Sparkles class="absolute -right-4 -bottom-4 h-32 w-32 text-primary-500/30" />
                    <p class="mb-2 text-sm font-semibold tracking-wider text-primary-100 uppercase">Total Contributed</p>
                    <h3 class="mb-4 text-4xl font-extrabold">
                        {{ formatAmount(props.stats.total_amount) }}
                    </h3>
                    <p class="flex items-center gap-1 text-xs text-primary-200">
                        <TrendingUp class="h-3 w-3" />
                        {{ props.stats.total_donations }} donations so far
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-100 bg-white p-8 shadow-sm">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-2xl bg-success/10 text-success">
                        <Users class="h-6 w-6" />
                    </div>
                    <p class="mb-1 text-sm font-semibold tracking-wider text-slate-400 uppercase">Causes Supported</p>
                    <h3 class="text-3xl font-bold text-slate-800">
                        {{ props.stats.campaigns_supported }}
                        <span class="text-sm font-medium text-slate-400">Campaigns</span>
                    </h3>
                </div>

                <div class="rounded-[2rem] border border-slate-100 bg-white p-8 shadow-sm">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-2xl bg-warning/10 text-warning">
                        <Award class="h-6 w-6" />
                    </div>
                    <p class="mb-1 text-sm font-semibold tracking-wider text-slate-400 uppercase">Total Donations</p>
                    <h3 class="text-3xl font-bold text-slate-800">
                        {{ props.stats.total_donations }}
                        <span class="text-sm font-medium text-slate-400">Gifts</span>
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div id="donations" class="scroll-mt-24 space-y-6 lg:col-span-8">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-slate-900">Recent Donations</h3>
                    </div>
                    <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-sm">
                        <table class="w-full text-left">
                            <thead class="border-b border-slate-100 bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-bold tracking-widest text-slate-400 uppercase">Campaign</th>
                                    <th class="px-6 py-4 text-xs font-bold tracking-widest text-slate-400 uppercase">Amount</th>
                                    <th class="px-6 py-4 text-xs font-bold tracking-widest text-slate-400 uppercase">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold tracking-widest text-slate-400 uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr v-for="donation in props.donations.data" :key="donation.id" class="transition hover:bg-slate-50">
                                    <td class="px-6 py-5">
                                        <p class="text-sm font-bold text-slate-800">
                                            <Link
                                                v-if="donation.campaign?.slug"
                                                :href="campaignShow.url(donation.campaign.slug)"
                                                class="hover:text-primary-600"
                                            >
                                                {{ donation.campaign?.title || 'Campaign' }}
                                            </Link>
                                            <span v-else>{{ donation.campaign?.title || 'Campaign' }}</span>
                                        </p>
                                        <p class="text-[10px] text-slate-400 uppercase">
                                            {{ formatPaymentMethod(donation.payment_method)
                                            }}{{
                                                formatReference(donation.payment_method, donation.transaction_id)
                                                    ? ` • ${formatReference(donation.payment_method, donation.transaction_id)}`
                                                    : ''
                                            }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-5">
                                        <p class="text-sm font-bold text-slate-800">{{ formatAmount(donation.amount) }}</p>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="rounded-full px-2 py-1 text-[10px] font-bold uppercase" :class="statusStyles(donation.status)">
                                            {{ donation.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-slate-500">{{ formatDate(donation.created_at) }}</td>
                                </tr>
                                <tr v-if="!props.donations.data.length">
                                    <td colspan="4" class="px-6 py-6 text-center text-sm text-slate-500">No donations yet.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="saved" class="scroll-mt-24 space-y-8 lg:col-span-4">
                    <div>
                        <h3 class="mb-6 flex items-center justify-between text-xl font-bold text-slate-900">
                            Saved Causes
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-[10px] text-slate-500">{{ savedCampaigns.length }}</span>
                        </h3>
                        <div class="space-y-4">
                            <Link
                                v-for="campaign in savedCampaigns"
                                :key="campaign.id"
                                :href="campaignShow.url(campaign.slug)"
                                class="group flex cursor-pointer gap-4 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm transition hover:border-primary-200"
                            >
                                <img
                                    v-if="campaign.cover_image_url"
                                    :src="campaign.cover_image_url"
                                    class="h-16 w-16 rounded-xl object-cover"
                                    :alt="campaign.title"
                                />
                                <div v-else class="flex h-16 w-16 items-center justify-center rounded-xl bg-primary-50 font-bold text-primary-600">
                                    {{ campaign.title?.charAt(0) || 'C' }}
                                </div>
                                <div class="flex-1">
                                    <p class="line-clamp-1 text-xs font-bold text-slate-800">{{ campaign.title }}</p>
                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full bg-primary-600" :style="{ width: `${progressPercent(campaign)}%` }"></div>
                                    </div>
                                    <p class="mt-1 text-[10px] font-bold text-slate-400">{{ progressPercent(campaign) }}% Funded</p>
                                </div>
                            </Link>
                            <div v-if="!savedCampaigns.length" class="rounded-2xl border border-slate-100 bg-white p-4 text-sm text-slate-500">
                                No saved causes yet. Browse campaigns to add favorites.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DonorLayout>
</template>
