<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import admin from '@/routes/admin';
import { Link, usePage } from '@inertiajs/vue3';
import { Megaphone, Pencil } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    campaigns: {
        data: Array<any>;
        links: Array<any>;
        meta?: any;
    };
    filters: {
        status?: string | null;
    };
}>();

const page = usePage();
const currencySymbol = computed(() => (page.props as any).branding?.business_settings?.currency_symbol || '$');

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const activeFilter = computed(() => props.filters?.status || 'all');
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Campaigns</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Manage organization fundraising campaigns.</p>
                </div>
                <Link
                    :href="admin.campaigns.create.url()"
                    class="rounded-2xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xl shadow-brand-600/20 hover:bg-brand-700"
                >
                    Create Campaign
                </Link>
            </div>

            <div class="flex flex-wrap gap-2">
                <Link
                    :href="admin.campaigns.index.url()"
                    class="rounded-full border px-4 py-2 text-xs font-bold"
                    :class="
                        activeFilter === 'all' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 text-slate-600 hover:border-slate-300'
                    "
                >
                    All
                </Link>
                <Link
                    :href="admin.campaigns.index.url({ query: { status: 'urgent' } })"
                    class="rounded-full border px-4 py-2 text-xs font-bold"
                    :class="
                        activeFilter === 'urgent'
                            ? 'border-danger-500 bg-danger-500 text-white'
                            : 'border-slate-200 text-slate-600 hover:border-slate-300'
                    "
                >
                    Urgent
                </Link>
                <Link
                    :href="admin.campaigns.index.url({ query: { status: 'active' } })"
                    class="rounded-full border px-4 py-2 text-xs font-bold"
                    :class="
                        activeFilter === 'active'
                            ? 'border-emerald-500 bg-emerald-500 text-white'
                            : 'border-slate-200 text-slate-600 hover:border-slate-300'
                    "
                >
                    Active
                </Link>
                <Link
                    :href="admin.campaigns.index.url({ query: { status: 'upcoming' } })"
                    class="rounded-full border px-4 py-2 text-xs font-bold"
                    :class="
                        activeFilter === 'upcoming'
                            ? 'border-warning-500 bg-warning-500 text-white'
                            : 'border-slate-200 text-slate-600 hover:border-slate-300'
                    "
                >
                    Upcoming
                </Link>
                <Link
                    :href="admin.campaigns.index.url({ query: { status: 'completed' } })"
                    class="rounded-full border px-4 py-2 text-xs font-bold"
                    :class="
                        activeFilter === 'completed'
                            ? 'border-sky-500 bg-sky-500 text-white'
                            : 'border-slate-200 text-slate-600 hover:border-slate-300'
                    "
                >
                    Completed
                </Link>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white dark:border-slate-700 dark:bg-slate-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-900/40">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Campaign</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase">Raised</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase">Goal</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            <tr v-for="campaign in props.campaigns.data" :key="campaign.id" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/60">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ campaign.title }}</div>
                                    <div class="text-xs text-slate-500">/{{ campaign.slug }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-[11px] font-bold"
                                        :class="
                                            campaign.status === 'urgent'
                                                ? 'bg-danger-100 text-danger-700'
                                                : campaign.status === 'active'
                                                  ? 'bg-emerald-100 text-emerald-700'
                                                  : campaign.status === 'upcoming'
                                                    ? 'bg-warning-100 text-warning-700'
                                                    : 'bg-sky-100 text-sky-700'
                                        "
                                    >
                                        {{ campaign.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    {{ formatAmount(campaign.collected_amount) }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    {{ formatAmount(campaign.target_amount) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link
                                            :href="admin.campaigns.edit.url(campaign.id)"
                                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-50 text-slate-500 transition-all hover:bg-brand-50 hover:text-brand-600 dark:bg-slate-800 dark:hover:bg-brand-900/20"
                                            title="Edit Campaign"
                                        >
                                            <Pencil :size="14" />
                                        </Link>
                                        <Link
                                            :href="admin.campaigns.updates.index.url(campaign.id)"
                                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-50 text-slate-500 transition-all hover:bg-brand-50 hover:text-brand-600 dark:bg-slate-800 dark:hover:bg-brand-900/20"
                                            title="Campaign Updates"
                                        >
                                            <Megaphone :size="14" />
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!props.campaigns.data.length">
                                <td colspan="5" class="px-6 py-6 text-center text-sm text-slate-500">No campaigns found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    v-if="props.campaigns.meta?.links && props.campaigns.meta.links.length > 3"
                    class="flex justify-end border-t border-slate-100 p-6 dark:border-slate-700"
                >
                    <div class="flex space-x-1">
                        <Link
                            v-for="(link, key) in props.campaigns.meta.links"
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
    </AdminLayout>
</template>
