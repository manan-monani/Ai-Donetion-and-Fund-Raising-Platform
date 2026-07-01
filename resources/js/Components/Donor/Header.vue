<script setup lang="ts">
import NotificationBell from '@/Components/Common/NotificationBell.vue';
import { index as campaignsIndex } from '@/routes/campaigns';
import donor from '@/routes/donor';
import { Link, usePage } from '@inertiajs/vue3';
import { Globe2 } from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => (page.props as any).auth?.user);
const stats = computed(() => (page.props as any).stats || null);

const impactLevel = computed(() => {
    if (!stats.value?.total_donations) {
        return 'Impact Level 1';
    }
    const level = Math.min(5, Math.max(1, Math.ceil(stats.value.total_donations / 5)));
    return `Impact Level ${level}`;
});

const profileImage = computed(() => {
    if (user.value?.profile_image) {
        return `/storage/${user.value.profile_image}`;
    }
    if (user.value?.name) {
        return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value.name)}&background=4f46e5&color=fff`;
    }
    return 'https://ui-avatars.com/api/?name=Donor&background=4f46e5&color=fff';
});
</script>

<template>
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-100 bg-white/80 px-8 py-4 backdrop-blur-md">
        <h2 class="text-lg font-bold text-slate-800">Welcome back, {{ user?.name || 'Donor' }}!</h2>
        <div class="flex items-center gap-4">
            <Link
                :href="campaignsIndex.url()"
                class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-500 transition hover:border-primary-200 hover:bg-primary-50 hover:text-primary-600"
                title="Public Campaigns"
            >
                <Globe2 class="h-4 w-4" />
            </Link>
            <NotificationBell
                :recent-url="donor.notifications.recent.url()"
                :view-all-url="donor.notifications.index.url()"
                :mark-as-read-url="(id) => donor.notifications.read.url({ id })"
                :mark-all-as-read-url="donor.notifications.read_all.url()"
                :delete-url="(id) => donor.notifications.destroy.url({ id })"
            />
            <div class="flex items-center gap-3 border-l border-slate-100 pl-4">
                <img :src="profileImage" class="h-10 w-10 rounded-full border-2 border-white shadow-sm" alt="Profile" />
                <div class="hidden sm:block">
                    <p class="text-xs font-bold text-slate-900">{{ user?.name || 'Donor' }}</p>
                    <p class="text-[10px] font-bold tracking-widest text-primary-600 uppercase">{{ impactLevel }}</p>
                </div>
            </div>
        </div>
    </header>
</template>
