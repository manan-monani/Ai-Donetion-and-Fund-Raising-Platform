<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { login as adminLogin } from '@/routes/admin';
import campaigns from '@/routes/campaigns';
import { computed } from 'vue';

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
</script>

<template>
    <GuestLayout>
        <Head :title="`Admin Access | ${appName}`" />
        
        <div class="mb-6 text-center space-y-2">
             <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Admin access is invite-only</h2>
             <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ appName }} does not provide self-serve admin registration. If you represent an organization, please contact the platform owner to request access.
             </p>
        </div>

        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-4 text-sm text-gray-600 dark:text-gray-300">
            Donors can browse campaigns and submit donations without accounts. Only organization admins can manage campaigns and verify donations.
        </div>

        <div class="mt-6 grid gap-3">
            <Link
                :href="adminLogin.url()"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 dark:bg-gray-200 text-white dark:text-gray-900 rounded-md font-semibold text-sm hover:bg-gray-800 dark:hover:bg-white transition"
            >
                Back to Admin Login
            </Link>
            <Link
                :href="campaigns.index.url()"
                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-md font-semibold text-sm hover:bg-gray-100 dark:hover:bg-gray-800 transition"
            >
                View Campaigns
            </Link>
        </div>
    </GuestLayout>
</template>
