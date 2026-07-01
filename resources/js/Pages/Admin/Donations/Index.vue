<script setup lang="ts">
import Drawer from '@/Components/Common/Drawer.vue';
import SelectInput from '@/Components/Common/SelectInput.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import admin from '@/routes/admin';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Download, Filter, SearchX } from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';

const props = defineProps<{
    donations: {
        data: Array<any>;
        links: Array<any>;
        meta?: any;
    };
    campaigns: Array<any>;
    filters: {
        status?: string | null;
        campaign_id?: number | null;
        payment_method?: string | null;
        date_range?: string | null;
        start_date?: string | null;
        end_date?: string | null;
    };
}>();

const page = usePage();
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');

const filterForm = reactive({
    status: props.filters.status || '',
    campaign_id: props.filters.campaign_id || '',
    payment_method: props.filters.payment_method || '',
    date_range: props.filters.date_range || '',
    start_date: props.filters.start_date || '',
    end_date: props.filters.end_date || '',
});

const isDrawerOpen = ref(false);
const isFilterDrawerOpen = ref(false);
const selectedDonation = ref<any>(null);

const activeFiltersCount = computed(() => {
    let count = 0;
    if (filterForm.status) count++;
    if (filterForm.campaign_id) count++;
    if (filterForm.payment_method) count++;
    if (filterForm.date_range) count++;
    if (filterForm.start_date || filterForm.end_date) count++;
    return count;
});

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

const applyFilters = () => {
    isFilterDrawerOpen.value = false;

    // Remove empty strings to keep URL clean
    const cleanFilters = Object.fromEntries(Object.entries(filterForm).filter(([_, v]) => v !== ''));

    router.get(admin.donations.index.url(), cleanFilters, { preserveState: true, replace: true });
};

const clearFilters = () => {
    filterForm.status = '';
    filterForm.campaign_id = '';
    filterForm.payment_method = '';
    filterForm.date_range = '';
    filterForm.start_date = '';
    filterForm.end_date = '';
    applyFilters();
};

const verifyDonation = (donationId: number) => {
    router.post(admin.donations.verify.url(donationId), {}, { preserveScroll: true });
};

const rejectDonation = (donationId: number) => {
    router.post(admin.donations.reject.url(donationId), {}, { preserveScroll: true });
};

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

const exportCsv = () => {
    const cleanFilters = Object.fromEntries(Object.entries(filterForm).filter(([_, v]) => v !== ''));
    window.location.href = admin.donations.index.url({ query: { ...cleanFilters, export: 'csv' } });
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Donations</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Review bank transfers manually. Stripe and PayPal are auto-verified.</p>
                </div>
                <button
                    @click="exportCsv"
                    class="flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-xl shadow-emerald-600/20 transition-all hover:-translate-y-0.5 hover:bg-emerald-700"
                >
                    <Download :size="16" />
                    Download CSV
                </button>
            </div>

            <div
                class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/60 bg-white p-4 dark:border-slate-700 dark:bg-slate-800"
            >
                <div class="flex items-center gap-2">
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                        <span
                            v-if="activeFiltersCount > 0"
                            class="rounded-md bg-brand-50 px-2 py-1 text-[10px] font-bold tracking-widest text-brand-600 uppercase"
                            >{{ activeFiltersCount }} Active Filter{{ activeFiltersCount > 1 ? 's' : '' }}</span
                        >
                        <span v-else class="text-xs text-slate-500"
                            >All {{ props.donations.meta?.total !== undefined ? props.donations.meta.total : props.donations.data.length }} donations
                            shown</span
                        >
                    </p>
                </div>
                <div class="flex gap-2">
                    <button
                        v-if="activeFiltersCount > 0"
                        @click="clearFilters"
                        class="hidden rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition-all hover:bg-slate-50 md:block dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        Reset All
                    </button>
                    <button
                        @click="isFilterDrawerOpen = true"
                        class="flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-700 transition-colors hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600"
                    >
                        <Filter class="h-4 w-4" />
                        Filters
                    </button>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white dark:border-slate-700 dark:bg-slate-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-900/40">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Donor</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Campaign</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Payment</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase">Amount</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            <tr
                                v-for="donation in props.donations.data"
                                :key="donation.id"
                                @click="openDrawer(donation)"
                                class="cursor-pointer transition-colors hover:bg-slate-50/70 dark:hover:bg-slate-800/60"
                            >
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">
                                        {{ donation.is_anonymous ? 'Anonymous' : donation.name || 'N/A' }}
                                    </div>
                                    <div class="text-xs text-slate-500">{{ donation.phone || '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ donation.campaign?.title || '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ donation.campaign?.slug || '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs font-semibold text-slate-600">{{ formatPaymentMethod(donation.payment_method) }}</div>
                                    <div class="text-xs text-slate-500">Ref: {{ donation.transaction_id || '-' }}</div>
                                    <a
                                        v-if="donation.screenshot_url && donation.payment_method === 'bank'"
                                        :href="donation.screenshot_url"
                                        target="_blank"
                                        class="text-xs text-brand-600 hover:underline"
                                        >View proof</a
                                    >
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    {{ formatAmount(donation.amount) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-[11px] font-bold"
                                        :class="
                                            donation.status === 'verified'
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : donation.status === 'rejected'
                                                  ? 'bg-rose-100 text-rose-700'
                                                  : 'bg-amber-100 text-amber-700'
                                        "
                                    >
                                        {{ donation.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            class="rounded-lg p-1.5 text-slate-400 transition-colors hover:bg-brand-50 hover:text-brand-600"
                                            title="View Details"
                                            @click.stop="openDrawer(donation)"
                                        >
                                            <svg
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
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </button>
                                        <button
                                            v-if="donation.status === 'pending' && donation.payment_method === 'bank'"
                                            @click.stop="verifyDonation(donation.id)"
                                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500"
                                        >
                                            Verify
                                        </button>
                                        <button
                                            v-if="donation.status === 'pending' && donation.payment_method === 'bank'"
                                            @click.stop="rejectDonation(donation.id)"
                                            class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-500"
                                        >
                                            Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!props.donations.data.length">
                                <td colspan="6" class="p-16 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center justify-center text-center">
                                        <div
                                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800/50 dark:text-slate-500"
                                        >
                                            <SearchX class="h-8 w-8" stroke-width="1.5" />
                                        </div>
                                        <h3 class="mb-1 text-sm font-bold text-slate-900 dark:text-white">No donations found</h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            We couldn't find any donations matching your current filters.
                                        </p>
                                        <button
                                            v-if="activeFiltersCount > 0"
                                            @click="clearFilters"
                                            class="mt-6 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-bold text-slate-700 shadow-sm transition-all hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                                        >
                                            Clear all filters
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    v-if="props.donations.meta?.links && props.donations.meta.links.length > 3"
                    class="flex justify-end border-t border-slate-100 p-6 dark:border-slate-700"
                >
                    <div class="flex space-x-1">
                        <Link
                            v-for="(link, key) in props.donations.meta.links"
                            :key="key"
                            :href="link.url || '#'"
                            v-html="link.label"
                            class="rounded-lg border border-transparent px-3 py-1 text-xs transition-colors"
                            :class="
                                link.active
                                    ? 'bg-brand-600 text-white'
                                    : 'text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-700'
                            "
                            :preserve-state="true"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Donation Details Drawer -->
        <Drawer :show="isDrawerOpen" title="Donation Details" max-width="max-w-xl" @close="closeDrawer">
            <div v-if="selectedDonation" class="space-y-8">
                <!-- Status Banner -->
                <div
                    class="flex items-center justify-between rounded-2xl p-4"
                    :class="
                        selectedDonation.status === 'verified'
                            ? 'bg-emerald-50 text-emerald-700'
                            : selectedDonation.status === 'rejected'
                              ? 'bg-rose-50 text-rose-700'
                              : 'bg-amber-50 text-amber-700'
                    "
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="h-2 w-2 animate-pulse rounded-full"
                            :class="
                                selectedDonation.status === 'verified'
                                    ? 'bg-emerald-500'
                                    : selectedDonation.status === 'rejected'
                                      ? 'bg-rose-500'
                                      : 'bg-amber-500'
                            "
                        />
                        <span class="text-sm font-bold tracking-wider uppercase">{{ selectedDonation.status }}</span>
                    </div>
                    <span class="text-xs font-medium opacity-70">ID: #{{ selectedDonation.id }}</span>
                </div>

                <!-- Main Info -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Amount</p>
                        <p class="text-2xl font-black text-slate-900 dark:text-white">{{ formatAmount(selectedDonation.amount) }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Date</p>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{
                                new Date(selectedDonation.created_at).toLocaleDateString()
                            }}</span>
                            <span class="text-xs text-slate-400">{{ new Date(selectedDonation.created_at).toLocaleTimeString() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Donor Section -->
                <div class="space-y-4">
                    <h3 class="text-xs font-black tracking-widest text-slate-900 uppercase dark:text-white">Donor Information</h3>
                    <div class="space-y-4 rounded-2xl border border-slate-100 bg-slate-50 p-5 dark:border-slate-700/50 dark:bg-slate-800/50">
                        <div class="flex items-start gap-4">
                            <div
                                v-if="selectedDonation.user?.profile_image"
                                class="h-10 w-10 overflow-hidden rounded-full border-2 border-white shadow-sm"
                            >
                                <img :src="selectedDonation.user.profile_image" class="h-full w-full object-cover" />
                            </div>
                            <div
                                v-else
                                class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 font-bold text-slate-500 uppercase dark:bg-slate-700"
                            >
                                {{
                                    selectedDonation.user?.name
                                        ? selectedDonation.user.name[0]
                                        : selectedDonation.name
                                          ? selectedDonation.name[0]
                                          : 'N'
                                }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        {{ selectedDonation.is_anonymous ? 'Anonymous' : selectedDonation.name || 'N/A' }}
                                    </p>
                                    <span
                                        v-if="selectedDonation.is_anonymous"
                                        class="rounded bg-slate-200 px-1.5 py-0.5 text-[9px] font-bold tracking-tighter text-slate-600 uppercase"
                                        >Publicly Hidden</span
                                    >
                                </div>
                                <p class="text-xs text-slate-500">{{ selectedDonation.phone || 'No phone provided' }}</p>
                            </div>
                        </div>

                        <!-- Linked Account (Admin Only Info) -->
                        <div v-if="selectedDonation.user" class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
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
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ selectedDonation.user.name }}</p>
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
                                    <p class="text-xs text-slate-500">{{ selectedDonation.user.email }}</p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
                            <p class="mb-1 text-[10px] font-black tracking-widest text-slate-400 uppercase">Guest Submission Information</p>
                            <p class="text-[10px] text-slate-400 italic">This donor was not logged in at the time of donation.</p>
                        </div>

                        <div v-if="selectedDonation.message" class="border-t border-slate-200/60 pt-4 dark:border-slate-700">
                            <p class="mb-2 text-[10px] font-black tracking-widest text-slate-400 uppercase">Message from Donor</p>
                            <p class="text-sm text-slate-600 italic dark:text-slate-400">"{{ selectedDonation.message }}"</p>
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
                                        v-if="selectedDonation.payment_method === 'bank'"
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
                                        {{ formatPaymentMethod(selectedDonation.payment_method) }}
                                    </p>
                                    <p class="font-mono text-[10px] font-medium text-slate-500">
                                        Ref: {{ selectedDonation.transaction_id || 'PENDING' }}
                                    </p>
                                    <div
                                        v-if="selectedDonation.bank_details"
                                        class="mt-2 space-y-0.5 rounded-lg border border-slate-100 bg-slate-50 p-2 text-[10px] dark:border-slate-700/50 dark:bg-slate-900/30"
                                    >
                                        <p class="font-bold text-slate-700 dark:text-slate-300">
                                            Target Bank: {{ selectedDonation.bank_details.bank_name }}
                                        </p>
                                        <p class="text-slate-500">
                                            A/C:
                                            {{ selectedDonation.bank_details.account_number || selectedDonation.bank_details.bank_account_number }}
                                        </p>
                                        <p
                                            v-if="selectedDonation.bank_details.account_name || selectedDonation.bank_details.bank_account_name"
                                            class="text-slate-500"
                                        >
                                            Name: {{ selectedDonation.bank_details.account_name || selectedDonation.bank_details.bank_account_name }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div v-if="selectedDonation.screenshot_url" class="flex gap-2">
                                <a
                                    :href="selectedDonation.screenshot_url"
                                    target="_blank"
                                    class="rounded-lg bg-brand-50 px-3 py-1.5 text-[10px] font-bold text-brand-600 uppercase transition-colors hover:bg-brand-100"
                                    >Download Proof</a
                                >
                            </div>
                        </div>

                        <!-- Receipt Preview -->
                        <div v-if="selectedDonation.screenshot_url" class="border-t border-slate-100 pt-4 dark:border-slate-700">
                            <p class="mb-3 text-[10px] font-black tracking-widest text-slate-400 uppercase">Transfer Receipt</p>
                            <img
                                :src="selectedDonation.screenshot_url"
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
                            v-if="selectedDonation.campaign?.cover_image_url"
                            :src="selectedDonation.campaign.cover_image_url"
                            class="h-12 w-16 rounded-lg object-cover shadow-sm"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ selectedDonation.campaign?.title }}</p>
                            <p class="truncate font-mono text-[10px] text-slate-500">{{ selectedDonation.campaign?.slug }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <template v-if="selectedDonation?.status === 'pending' && selectedDonation?.payment_method === 'bank'" #footer>
                <div class="grid grid-cols-2 gap-4">
                    <button
                        @click="
                            verifyDonation(selectedDonation.id);
                            closeDrawer();
                        "
                        class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-extrabold tracking-widest text-white uppercase shadow-lg shadow-emerald-600/20 transition-all hover:-translate-y-0.5 hover:bg-emerald-700"
                    >
                        Approve
                    </button>
                    <button
                        @click="
                            rejectDonation(selectedDonation.id);
                            closeDrawer();
                        "
                        class="w-full rounded-xl bg-rose-600 py-3 text-sm font-extrabold tracking-widest text-white uppercase shadow-lg shadow-rose-600/20 transition-all hover:-translate-y-0.5 hover:bg-rose-700"
                    >
                        Reject
                    </button>
                </div>
            </template>
        </Drawer>

        <!-- Filters Drawer -->
        <Drawer :show="isFilterDrawerOpen" title="Filter Donations" max-width="max-w-md" @close="isFilterDrawerOpen = false">
            <div class="space-y-6">
                <div>
                    <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">Transfer Way (Payment Method)</label>
                    <SelectInput
                        v-model="filterForm.payment_method"
                        :options="[
                            { label: 'All Methods', value: '' },
                            { label: 'Bank Transfer', value: 'bank' },
                            { label: 'Stripe', value: 'stripe' },
                            { label: 'PayPal', value: 'paypal' },
                        ]"
                    />
                </div>
                <div>
                    <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">Status Lookup</label>
                    <SelectInput
                        v-model="filterForm.status"
                        :options="[
                            { label: 'All Statuses', value: '' },
                            { label: 'Pending Verification', value: 'pending' },
                            { label: 'Verified Donations', value: 'verified' },
                            { label: 'Rejected / Failed', value: 'rejected' },
                        ]"
                    />
                </div>
                <div>
                    <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">Campaign Filter</label>
                    <SelectInput
                        v-model="filterForm.campaign_id"
                        searchable
                        :options="[{ label: 'All Campaigns', value: '' }, ...props.campaigns.map((c) => ({ label: c.title, value: c.id }))]"
                    />
                </div>
                <div>
                    <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">Quick Date Range</label>
                    <SelectInput
                        v-model="filterForm.date_range"
                        :options="[
                            { label: 'All Time', value: '' },
                            { label: 'Today', value: 'today' },
                            { label: 'Past 7 Days', value: 'week' },
                            { label: 'Past 30 Days', value: 'month' },
                        ]"
                    />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">Start Date</label>
                        <input
                            v-model="filterForm.start_date"
                            type="date"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-900 transition-all focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 focus:outline-none dark:border-slate-700 dark:bg-slate-900/50 dark:text-white"
                        />
                    </div>
                    <div>
                        <label class="mb-2 block text-xs font-bold text-slate-600 dark:text-slate-400">End Date</label>
                        <input
                            v-model="filterForm.end_date"
                            type="date"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-900 transition-all focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 focus:outline-none dark:border-slate-700 dark:bg-slate-900/50 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <template #footer>
                <div class="grid grid-cols-2 gap-4">
                    <button
                        @click="clearFilters"
                        class="w-full rounded-xl border border-slate-200 py-3 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                    >
                        Reset All
                    </button>
                    <button
                        @click="applyFilters"
                        class="w-full rounded-xl bg-brand-600 py-3 text-sm font-extrabold tracking-widest text-white uppercase shadow-lg shadow-brand-600/20 transition-all hover:-translate-y-0.5 hover:bg-brand-700"
                    >
                        Apply Filters
                    </button>
                </div>
            </template>
        </Drawer>
    </AdminLayout>
</template>
