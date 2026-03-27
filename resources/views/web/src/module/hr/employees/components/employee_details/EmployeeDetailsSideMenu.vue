<template>
    <nav class="flex flex-col gap-1.5">
        <button 
            v-for="tab in tabs" 
            :key="tab.id"
            @click="changeTab(tab.id)"
            :class="[
                'group flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300 relative overflow-hidden',
                currentTab === tab.id 
                    ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-lg shadow-slate-900/10 dark:shadow-white/5' 
                    : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'
            ]"
        >
            <div :class="[
                'w-8 h-8 rounded-xl flex items-center justify-center text-lg transition-colors',
                currentTab === tab.id ? 'bg-white/10 dark:bg-black/5' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700'
            ]">
                <i :class="tab.icon"></i>
            </div>
            <span class="text-sm font-bold tracking-tight">{{ tab.name }}</span>
            
            <!-- Active Indicator Dot -->
            <div v-if="currentTab === tab.id" class="absolute right-4 w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></div>
        </button>
    </nav>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const router = useRouter();
const route = useRoute();

const currentTab = ref(route.query.tab || 'general');

const tabs = [
    { id: 'general', name: 'General Information', icon: 'mdi mdi-account-details-outline' },
    { id: 'remuneration', name: 'Remuneration', icon: 'mdi mdi-finance' },
    { id: 'documents', name: 'Documents', icon: 'mdi mdi-file-document-outline' }
];

const changeTab = (tab) => {
    currentTab.value = tab;
    router.push({
        path: "/hr/employees/details",
        query: {
            empid: route.query.empid,
            tab: currentTab.value
        }
    });
};
</script>