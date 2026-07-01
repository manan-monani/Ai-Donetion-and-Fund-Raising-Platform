<script setup lang="ts">
import { ref } from 'vue';
import AdminSidebar from '@/Components/Admin/Sidebar.vue';
import AdminHeader from '@/Components/Admin/Header.vue';
import Toast from '@/Components/Common/Toast.vue';

const isSidebarCollapsed = ref(false);
const isMobileSidebarOpen = ref(false);

const toggleSidebarSize = () => {
    isSidebarCollapsed.value = !isSidebarCollapsed.value;
};

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};

const activeSection = ref('system');

</script>

<template>
    <div class="h-screen overflow-hidden flex bg-admin-content dark:bg-admin-content-dark text-slate-900 dark:text-slate-100 font-sans transition-colors duration-300">
        <Toast />
        
        <!-- Mobile Backdrop -->
        <div 
            v-if="isMobileSidebarOpen"
            class="fixed inset-0 bg-slate-900/40 dark:bg-black/60 z-40 lg:hidden"
            @click="isMobileSidebarOpen = false"
        ></div>

        <!-- Sidebar -->
        <AdminSidebar 
            :isCollapsed="isSidebarCollapsed" 
            :class="{ 
                'translate-x-0': isMobileSidebarOpen, 
                'ltr:-translate-x-full rtl:translate-x-full': !isMobileSidebarOpen,
                'lg:translate-x-0!': true // Always visible on desktop
            }"
            class="fixed lg:sticky top-0 h-screen z-50"
            @toggleCollapse="toggleSidebarSize"
            @update:activeSection="activeSection = $event"
        />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 min-h-0">
            <AdminHeader 
                @toggleSidebar="toggleMobileSidebar" 
                @toggleSidebarSize="toggleSidebarSize" 
            />

            <!-- Workspace -->
            <main class="p-4 lg:p-5 space-y-4 overflow-y-auto flex-1 min-h-0">
                <slot />
            </main>
        </div>
    </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

:root { 
    --main-font: 'Plus Jakarta Sans', sans-serif; 
}

body { 
    font-family: var(--main-font); 
    -webkit-font-smoothing: antialiased;
}

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.dark ::-webkit-scrollbar-thumb { background: #475569; }
</style>
