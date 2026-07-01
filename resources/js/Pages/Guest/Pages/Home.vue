<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { show as campaignShow, index as campaignsIndex } from '@/routes/campaigns';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    campaigns: {
        data: Array<any>;
    };
    stats: {
        verified_amount: number;
        donor_count: number;
        active_campaigns: number;
    };
}>();

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
const currencySymbol = computed(() => page.props.branding?.business_settings?.currency_symbol || '$');

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const progressPercent = (campaign: any) => {
    const target = Number(campaign?.target_amount || 0);
    const collected = Number(campaign?.collected_amount || 0);
    if (!target) {
        return 0;
    }
    return Math.min(100, Math.round((collected / target) * 100));
};

const featuredCampaign = computed(() => props.campaigns.data[0] || null);
const campaignCards = computed(() => {
    if (props.campaigns.data.length <= 1) {
        return props.campaigns.data;
    }
    return props.campaigns.data.slice(1);
});

const heroImage = computed(() => page.props.branding?.business_settings?.cover_url);

const featuredImage = computed(
    () => featuredCampaign.value?.cover_image_url || 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=80',
);

const featuredDeadlineLabel = computed(() => {
    const deadline = featuredCampaign.value?.deadline;
    if (!deadline) {
        return null;
    }
    const now = new Date();
    const end = new Date(deadline);
    const diffDays = Math.ceil((end.getTime() - now.getTime()) / (1000 * 60 * 60 * 24));
    if (Number.isNaN(diffDays)) {
        return null;
    }
    if (diffDays < 0) {
        return 'Ended';
    }
    if (diffDays === 0) {
        return 'Ends today';
    }
    return `${diffDays} days left`;
});

const shareNotice = ref('');

const shareCampaign = async (campaign: any) => {
    if (!campaign || typeof window === 'undefined') {
        return;
    }

    const url = new URL(campaignShow.url(campaign.slug), window.location.origin).toString();
    const title = campaign.title || appName.value;
    const text = `${title} on ${appName.value}`;

    try {
        if (navigator.share) {
            await navigator.share({ title, text, url });
            return;
        }
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }
    }

    try {
        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(url);
            shareNotice.value = 'Link copied to clipboard.';
        } else {
            window.prompt('Copy this link', url);
            shareNotice.value = 'Link ready to copy.';
        }
    } catch (error) {
        shareNotice.value = 'Unable to share this link.';
    }

    window.setTimeout(() => {
        shareNotice.value = '';
    }, 3000);
};
</script>

<template>
    <PublicLayout full-width content-class="py-0">
        <div class="relative overflow-hidden bg-slate-50 text-slate-900">
            <!-- Hero -->
            <section
                class="hero-gradient relative flex min-h-[60vh] items-center justify-center px-4 pt-20 pb-16 text-center"
                :style="{ '--hero-image': `url(${heroImage})` }"
            >
                <div class="max-w-3xl">
                    <span
                        class="mb-4 inline-block rounded-full bg-primary-500/30 px-4 py-1 text-xs font-bold tracking-widest text-primary-100 uppercase backdrop-blur-sm"
                    >
                        Single Organization • Total Transparency
                    </span>
                    <h1 class="mb-4 text-3xl leading-tight font-extrabold text-white md:text-4xl lg:text-5xl">
                        Your Small Gift Creates a <span class="text-primary-300">Big Impact.</span>
                    </h1>
                    <p class="mb-6 text-base leading-relaxed font-light text-slate-200 md:text-base lg:text-lg">
                        {{ appName }} delivers direct relief with instant verification for Stripe/PayPal and manual review for bank transfers.
                    </p>
                    <div class="mb-4 flex flex-col justify-center gap-4 sm:flex-row">
                        <Link
                            :href="campaignsIndex.url()"
                            class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-900 shadow-xl transition hover:bg-slate-100 lg:px-8 lg:py-4 lg:text-base"
                        >
                            View Urgent Cause
                        </Link>
                        <a
                            href="#how-it-works"
                            class="rounded-xl border border-white/30 bg-transparent px-6 py-3 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/10 lg:px-8 lg:py-4 lg:text-base"
                        >
                            How We Verify
                        </a>
                    </div>
                </div>
            </section>

            <!-- Impact Stats -->
            <div class="relative mx-auto -mt-13 max-w-7xl px-4">
                <div class="grid grid-cols-2 divide-x divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-xl md:grid-cols-4">
                    <div class="flex flex-col items-center justify-center p-4 text-center lg:p-6">
                        <p class="text-2xl font-bold text-primary-600 lg:text-3xl">{{ formatAmount(props.stats.verified_amount) }}</p>
                        <p class="text-[10px] font-semibold tracking-wider text-slate-500 uppercase lg:text-xs">Raised</p>
                    </div>
                    <div class="flex flex-col items-center justify-center p-4 text-center lg:p-6">
                        <p class="text-2xl font-bold text-primary-600 lg:text-3xl">{{ props.stats.donor_count }}</p>
                        <p class="text-[10px] font-semibold tracking-wider text-slate-500 uppercase lg:text-xs">Total Donors</p>
                    </div>
                    <div class="flex flex-col items-center justify-center p-4 text-center lg:p-6">
                        <p class="text-2xl font-bold text-primary-600 lg:text-3xl">{{ props.stats.active_campaigns }}</p>
                        <p class="text-[10px] font-semibold tracking-wider text-slate-500 uppercase lg:text-xs">Active Campaigns</p>
                    </div>
                    <div class="flex flex-col items-center justify-center p-4 text-center lg:p-6">
                        <p class="text-2xl font-bold text-primary-600 lg:text-3xl">100%</p>
                        <p class="text-[10px] font-semibold tracking-wider text-slate-500 uppercase lg:text-xs">Verified</p>
                    </div>
                </div>
            </div>

            <!-- Featured Campaign -->
            <section id="featured" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="mb-12 flex items-end justify-between">
                    <div>
                        <h2 class="mb-1 text-2xl font-bold text-slate-900">Urgent Fundraising</h2>
                        <p class="text-sm text-slate-500">The cause that needs your immediate attention.</p>
                    </div>
                    <Link :href="campaignsIndex.url()" class="hidden items-center gap-2 font-semibold text-primary-600 hover:underline md:flex">
                        View All Campaigns
                        <span class="text-base">→</span>
                    </Link>
                </div>

                <div v-if="featuredCampaign" class="flex flex-col overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm lg:flex-row">
                    <div class="relative h-75 overflow-hidden bg-slate-100 lg:h-auto lg:w-1/2">
                        <div class="absolute inset-0 flex items-center justify-center bg-linear-to-br from-primary-50 via-white to-primary-100">
                            <span class="text-primary-200">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="64"
                                    height="64"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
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
                            :src="featuredImage"
                            :alt="featuredCampaign.title"
                            class="absolute inset-0 h-full w-full object-cover transition duration-700 hover:scale-105"
                            @error="(e) => (e.target as HTMLImageElement).classList.add('hidden')"
                        />
                    </div>
                    <div class="flex flex-col justify-center p-8 md:p-12 lg:w-1/2">
                        <div class="mb-4 flex items-center gap-2">
                            <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-bold text-primary-700 uppercase">
                                {{ featuredCampaign.status }}
                            </span>
                            <span v-if="featuredDeadlineLabel" class="text-sm text-slate-400">• {{ featuredDeadlineLabel }}</span>
                        </div>
                        <h3 class="mb-3 text-2xl font-bold text-slate-900">{{ featuredCampaign.title }}</h3>
                        <p class="mb-8 line-clamp-4 leading-relaxed text-slate-600">
                            {{ featuredCampaign.description }}
                        </p>

                        <div class="mb-8">
                            <div class="mb-2 flex justify-between text-sm font-semibold">
                                <span class="text-primary-600">Collected: {{ formatAmount(featuredCampaign.collected_amount) }}</span>
                                <span class="text-slate-400">Target: {{ formatAmount(featuredCampaign.target_amount) }}</span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                                <div
                                    class="progress-bar-animate h-full rounded-full bg-primary-600"
                                    :style="{ width: `${progressPercent(featuredCampaign)}%` }"
                                ></div>
                            </div>
                            <div class="mt-2 text-right">
                                <span class="text-xs font-bold text-primary-600">{{ progressPercent(featuredCampaign) }}% Completed</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <Link
                                :href="campaignShow.url(featuredCampaign.slug)"
                                class="flex-1 rounded-xl bg-primary-600 px-10 py-4 text-center font-bold text-white shadow-lg shadow-primary-100 transition hover:bg-primary-700 sm:flex-none"
                            >
                                Donate Now
                            </Link>
                            <button
                                type="button"
                                @click="shareCampaign(featuredCampaign)"
                                class="flex items-center gap-2 rounded-xl bg-slate-50 px-6 py-4 font-bold text-slate-600 transition hover:bg-slate-100"
                            >
                                Share
                            </button>
                        </div>
                        <p v-if="shareNotice" class="text-xs text-slate-500">{{ shareNotice }}</p>
                    </div>
                </div>
                <div v-else class="rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-sm">
                    <p class="text-slate-600">No active campaigns right now. Please check back soon.</p>
                </div>
            </section>

            <!-- All Campaigns Grid -->
            <section id="campaigns" class="bg-slate-100/50 py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto mb-10 max-w-2xl text-center">
                        <h2 class="mb-2 text-2xl font-bold text-slate-900">Ongoing Missions</h2>
                        <p class="text-sm text-slate-500">Browse all our active efforts and choose where you want to make a difference.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <Link
                            v-for="campaign in campaignCards"
                            :key="campaign.id"
                            :href="campaignShow.url(campaign.slug)"
                            class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        >
                            <div class="relative h-56 overflow-hidden bg-slate-100">
                                <div class="absolute inset-0 flex items-center justify-center bg-linear-to-br from-primary-50 via-white to-slate-100">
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
                                    class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                    @error="(e) => (e.target as HTMLImageElement).classList.add('hidden')"
                                />
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="rounded-full bg-white/90 px-3 py-1 text-[10px] font-bold text-slate-900 uppercase shadow-sm backdrop-blur-sm"
                                    >
                                        {{ campaign.status }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="mb-3 line-clamp-1 text-xl font-bold text-slate-900">{{ campaign.title }}</h4>
                                <p class="mb-6 line-clamp-2 text-sm text-slate-500">{{ campaign.description }}</p>

                                <div class="mb-6 space-y-3">
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-primary-600" :style="{ width: `${progressPercent(campaign)}%` }"></div>
                                    </div>
                                    <div class="flex justify-between text-xs font-bold tracking-wider uppercase">
                                        <span class="text-primary-600">{{ formatAmount(campaign.collected_amount) }}</span>
                                        <span class="text-slate-400">{{ formatAmount(campaign.target_amount) }} Goal</span>
                                    </div>
                                </div>

                                <div
                                    class="block w-full rounded-xl bg-slate-900 py-3 text-center font-bold text-white transition group-hover:bg-primary-600"
                                >
                                    Contribute Now
                                </div>
                            </div>
                        </Link>
                    </div>

                    <div class="mt-16 text-center">
                        <Link
                            :href="campaignsIndex.url()"
                            class="inline-block rounded-full border-2 border-slate-300 px-8 py-3 font-bold text-slate-600 transition hover:border-slate-900 hover:bg-slate-900 hover:text-white"
                        >
                            Explore All Active Campaigns
                        </Link>
                    </div>
                </div>
            </section>

            <!-- How It Works -->
            <section id="how-it-works" class="bg-white py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-2">
                        <div>
                            <h2 class="mb-6 text-4xl leading-tight font-bold text-slate-900">
                                Trust is Built on <span class="text-primary-600">Verification.</span>
                            </h2>
                            <p class="mb-10 text-lg text-slate-600">
                                Online donations verify instantly. Bank transfers are reviewed by our team before they appear in the public goal.
                            </p>

                            <div class="space-y-8">
                                <div class="flex gap-4">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-50 font-bold text-primary-600"
                                    >
                                        1
                                    </div>
                                    <div>
                                        <h5 class="mb-1 font-bold text-slate-900">Choose a Cause</h5>
                                        <p class="text-sm text-slate-500">Pick the campaign that resonates with your heart.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-50 font-bold text-primary-600"
                                    >
                                        2
                                    </div>
                                    <div>
                                        <h5 class="mb-1 font-bold text-slate-900">Pay with Stripe, PayPal, or Bank</h5>
                                        <p class="text-sm text-slate-500">Choose cards, PayPal, or bank transfer based on your preference.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-50 font-bold text-primary-600"
                                    >
                                        3
                                    </div>
                                    <div>
                                        <h5 class="mb-1 font-bold text-slate-900">Verify Automatically or Manually</h5>
                                        <p class="text-sm text-slate-500">
                                            Stripe and PayPal verify instantly. Bank transfers need a receipt for review.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-3xl border border-slate-100 bg-slate-50 p-8">
                            <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm">
                                <div class="mb-4 flex items-center justify-between">
                                    <h6 class="font-bold text-slate-800">Recent Verification</h6>
                                    <span class="rounded bg-success/10 px-2 py-1 text-[10px] font-bold text-success">SUCCESS</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 font-bold text-primary-600">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">Verified Donor</p>
                                        <p class="text-xs text-slate-400">Donation added to the campaign total</p>
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white p-6 opacity-60 shadow-sm">
                                <div class="mb-4 flex items-center justify-between">
                                    <h6 class="font-bold text-slate-800">Pending Review</h6>
                                    <span class="rounded bg-warning/10 px-2 py-1 text-[10px] font-bold text-warning">PENDING</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 font-bold text-slate-400">…</div>
                                    <div>
                                        <p class="text-sm font-bold">New Submission</p>
                                        <p class="text-xs text-slate-400">Bank transfer awaiting review</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-8 text-center">
                                <p class="text-xs font-medium text-slate-400 italic">
                                    "Online donations verify instantly; bank transfers are reviewed."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="py-16">
                <div class="mx-auto max-w-4xl px-4">
                    <div class="relative overflow-hidden rounded-3xl bg-primary-600 p-10 text-center text-white">
                        <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-primary-500 opacity-50 blur-3xl"></div>
                        <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-primary-700 opacity-50 blur-3xl"></div>

                        <h2 class="relative z-10 mb-4 text-2xl font-bold md:text-3xl">Ready to make a difference?</h2>
                        <p class="relative z-10 mx-auto mb-8 max-w-md text-sm text-primary-100">
                            Join verified donors who trust our organization-led campaigns.
                        </p>
                        <Link
                            :href="campaignsIndex.url()"
                            class="relative z-10 inline-block rounded-xl bg-white px-8 py-3.5 text-base font-bold text-primary-700 shadow-lg transition-transform hover:scale-105"
                        >
                            Donate Now
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </PublicLayout>
</template>

<style scoped>
.hero-gradient {
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), var(--hero-image);
    background-size: cover;
    background-position: center;
}

.progress-bar-animate {
    transition: width 1.5s ease-in-out;
}
</style>
