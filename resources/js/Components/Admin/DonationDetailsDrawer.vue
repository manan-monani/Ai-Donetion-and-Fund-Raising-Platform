<script setup lang="ts">
import Drawer from '@/Components/Common/Drawer.vue';
import admin from '@/routes/admin';
import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    show: boolean;
    donation: any | null;
}>();

const emit = defineEmits(['close']);

const close = () => {
    emit('close');
};

const page = usePage();
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const formatPaymentMethod = (method: string) => {
    if (method === 'bank') return 'Bank transfer';
    if (method === 'stripe') return 'Stripe Checkout';
    if (method === 'paypal') return 'PayPal Orders';
    return method;
};

const verifyDonation = (donationId: number) => {
    router.post(admin.donations.verify.url(donationId), {}, { preserveScroll: true });
    close();
};

const rejectDonation = (donationId: number) => {
    router.post(admin.donations.reject.url(donationId), {}, { preserveScroll: true });
    close();
};
</script>

<template>
    <Drawer :show="show" title="Donation Details" max-width="max-w-xl" @close="close">
        <div v-if="donation" class="space-y-8">
            <!-- Status Banner -->
            <div
                class="flex items-center justify-between rounded-2xl p-4"
                :class="
                    donation.status === 'verified'
                        ? 'bg-emerald-50 text-emerald-700'
                        : donation.status === 'rejected'
                          ? 'bg-rose-50 text-rose-700'
                          : 'bg-amber-50 text-amber-700'
                "
            >
                <div class="flex items-center gap-3">
                    <div
                        class="h-2 w-2 animate-pulse rounded-full"
                        :class="donation.status === 'verified' ? 'bg-emerald-500' : donation.status === 'rejected' ? 'bg-rose-500' : 'bg-amber-500'"
                    />
                    <span class="text-sm font-bold tracking-wider uppercase">{{ donation.status }}</span>
                </div>
                <span class="text-xs font-medium opacity-70">ID: #{{ donation.id }}</span>
            </div>

            <!-- Main Info -->
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Amount</p>
                    <p class="text-2xl font-black text-slate-900 dark:text-white">{{ formatAmount(donation.amount) }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Date</p>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{
                            new Date(donation.created_at).toLocaleDateString()
                        }}</span>
                        <span class="text-xs text-slate-400">{{ new Date(donation.created_at).toLocaleTimeString() }}</span>
                    </div>
                </div>
            </div>

            <!-- Donor Section -->
            <div class="space-y-4">
                <h3 class="text-xs font-black tracking-widest text-slate-900 uppercase dark:text-white">Donor Information</h3>
                <div class="space-y-4 rounded-2xl border border-slate-100 bg-slate-50 p-5 dark:border-slate-700/50 dark:bg-slate-800/50">
                    <div class="flex items-start gap-4">
                        <div v-if="donation.user?.profile_image" class="h-10 w-10 overflow-hidden rounded-full border-2 border-white shadow-sm">
                            <img :src="donation.user.profile_image" class="h-full w-full object-cover" />
                        </div>
                        <div
                            v-else
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 font-bold text-slate-500 uppercase dark:bg-slate-700"
                        >
                            {{ donation.user?.name ? donation.user.name[0] : donation.name ? donation.name[0] : 'N' }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ donation.is_anonymous ? 'Anonymous' : donation.name || 'N/A' }}
                                </p>
                                <span
                                    v-if="donation.is_anonymous"
                                    class="rounded bg-slate-200 px-1.5 py-0.5 text-[9px] font-bold tracking-tighter text-slate-600 uppercase"
                                    >Publicly Hidden</span
                                >
                            </div>
                            <p class="text-xs text-slate-500">{{ donation.phone || 'No phone provided' }}</p>
                        </div>
                    </div>

                    <!-- Linked Account (Admin Only Info) -->
                    <div v-if="donation.user" class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="text-[10px] font-black tracking-widest text-brand-600 uppercase">Linked Donor Account</p>
                            <span class="rounded-md bg-brand-50 px-2 py-0.5 text-[9px] font-bold text-brand-600 uppercase">System Match</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="12"
                                    height="12"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="font-bold text-slate-400"
                                >
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                    {{ donation.user.name }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="12"
                                    height="12"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="text-slate-400"
                                >
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <p class="text-xs text-slate-500">{{ donation.user.email }}</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
                        <p class="mb-1 text-[10px] font-black tracking-widest text-slate-400 uppercase">Guest Submission Information</p>
                        <p class="text-[10px] text-slate-400 italic">This donor was not logged in at the time of donation.</p>
                    </div>

                    <div v-if="donation.message" class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
                        <p class="mb-2 text-[10px] font-black tracking-widest text-slate-400 uppercase">Message from Donor</p>
                        <p class="text-sm text-slate-600 italic dark:text-slate-400">"{{ donation.message }}"</p>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="space-y-4">
                <h3 class="text-xs font-black tracking-widest text-slate-900 uppercase dark:text-white">Payment Selection</h3>
                <div class="space-y-4 rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-slate-100 p-2 text-slate-600 dark:bg-slate-800">
                                <svg
                                    v-if="donation.payment_method === 'bank'"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M3 21h18" />
                                    <path d="M19 10v11" />
                                    <path d="M5 10v11" />
                                    <path d="M2 10l10-8 10 8" />
                                    <path d="M9 21v-4a2 2 0 0 1 4 0v4" />
                                </svg>
                                <svg
                                    v-else
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <line x1="2" x2="22" y1="10" y2="10" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ formatPaymentMethod(donation.payment_method) }}
                                </p>
                                <p class="font-mono text-[10px] font-medium text-slate-500">Ref: {{ donation.transaction_id || 'PENDING' }}</p>
                                <div
                                    v-if="donation.bank_details"
                                    class="mt-2 space-y-0.5 rounded-lg border border-slate-100 bg-slate-50 p-2 text-[10px] dark:border-slate-700/50 dark:bg-slate-900/30"
                                >
                                    <p class="font-bold text-slate-700 dark:text-slate-300">Target Bank: {{ donation.bank_details.bank_name }}</p>
                                    <p class="text-slate-500">
                                        A/C:
                                        {{ donation.bank_details.account_number || donation.bank_details.bank_account_number }}
                                    </p>
                                    <p v-if="donation.bank_details.account_name || donation.bank_details.bank_account_name" class="text-slate-500">
                                        Name:
                                        {{ donation.bank_details.account_name || donation.bank_details.bank_account_name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div v-if="donation.screenshot_url" class="flex gap-2">
                            <a
                                :href="donation.screenshot_url"
                                target="_blank"
                                class="rounded-lg bg-brand-50 px-3 py-1.5 text-[10px] font-bold text-brand-600 uppercase transition-colors hover:bg-brand-100"
                                >Download Proof</a
                            >
                        </div>
                    </div>

                    <!-- Receipt Preview -->
                    <div v-if="donation.screenshot_url" class="border-t border-slate-100 pt-4 dark:border-slate-700">
                        <p class="mb-3 text-[10px] font-black tracking-widest text-slate-400 uppercase">Transfer Receipt</p>
                        <img
                            :src="donation.screenshot_url"
                            alt="Receipt"
                            class="w-full rounded-xl border border-slate-200 shadow-sm dark:border-slate-700"
                        />
                    </div>
                </div>
            </div>

            <!-- Campaign Context -->
            <div class="space-y-4">
                <h3 class="text-xs font-black tracking-widest text-slate-900 uppercase dark:text-white">Applied To Campaign</h3>
                <div
                    class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-700/50 dark:bg-slate-800/30"
                >
                    <img
                        v-if="donation.campaign?.cover_image_url"
                        :src="donation.campaign.cover_image_url"
                        class="h-12 w-16 rounded-lg object-cover shadow-sm"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-900 dark:text-white">
                            {{ donation.campaign?.title }}
                        </p>
                        <p class="truncate font-mono text-[10px] text-slate-500">
                            {{ donation.campaign?.slug }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <template v-if="donation?.status === 'pending' && donation?.payment_method === 'bank'" #footer>
            <div class="grid grid-cols-2 gap-4">
                <button
                    @click="verifyDonation(donation.id)"
                    class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-extrabold tracking-widest text-white uppercase shadow-lg shadow-emerald-600/20 transition-all hover:-translate-y-0.5 hover:bg-emerald-700"
                >
                    Approve
                </button>
                <button
                    @click="rejectDonation(donation.id)"
                    class="w-full rounded-xl bg-rose-600 py-3 text-sm font-extrabold tracking-widest text-white uppercase shadow-lg shadow-rose-600/20 transition-all hover:-translate-y-0.5 hover:bg-rose-700"
                >
                    Reject
                </button>
            </div>
        </template>
    </Drawer>
</template>
