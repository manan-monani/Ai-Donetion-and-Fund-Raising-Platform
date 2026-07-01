<script setup lang="ts">
import Toast from '@/Components/Common/Toast.vue';
import DonorHeader from '@/Components/Donor/Header.vue';
import DonorSidebar from '@/Components/Donor/Sidebar.vue';
import { usePage } from '@inertiajs/vue3';
import { nextTick, onMounted, watch } from 'vue';

const page = usePage();

const handleHashScroll = () => {
    const hash = window.location.hash;
    if (!hash) {
        return;
    }

    const id = hash.replace('#', '');
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

onMounted(() => {
    nextTick(() => {
        handleHashScroll();
    });
});

watch(
    () => page.url,
    () => {
        nextTick(() => {
            handleHashScroll();
        });
    },
);
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-slate-50 font-sans text-slate-900">
        <Toast />

        <!-- Sidebar -->
        <DonorSidebar class="sticky top-0 h-screen" />

        <!-- Main Content -->
        <div class="flex h-screen min-w-0 flex-1 flex-col overflow-x-hidden">
            <DonorHeader />

            <!-- Workspace -->
            <main class="flex-1 space-y-6 overflow-x-hidden overflow-y-auto p-8">
                <slot />
            </main>
        </div>
    </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
}

::-webkit-scrollbar {
    width: 4px;
}
::-webkit-scrollbar-track {
    background: transparent;
}
::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
</style>
