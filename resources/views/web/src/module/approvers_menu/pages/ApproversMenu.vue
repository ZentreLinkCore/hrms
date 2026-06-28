<template>
    <div class="flex flex-col p-4 md:p-6 lg:p-8 gap-6 min-h-screen bg-slate-50/40 dark:bg-slate-950">

        <header>
            <nav class="mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors"><i class="mdi mdi-home text-base"></i></a></li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">{{ portalName }}</span></li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Approvers Menu</span></li>
                </ol>
            </nav>
            <div class="space-y-1">
                <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Approvers Menu</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                    Manage pending approvals for applications, cancellations, and log sheets.
                </p>
            </div>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <router-link
                v-for="cat in categories"
                :key="cat.name"
                :to="cat.path"
                class="group bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 p-5 flex flex-col gap-4 hover:shadow-md hover:border-teal-200 dark:hover:border-teal-700/50 hover:-translate-y-0.5 transition-all duration-200"
            >
                <div class="flex items-start justify-between">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" :class="cat.bgColor">
                        <i class="mdi text-2xl leading-none" :class="[cat.icon, cat.iconColor]"></i>
                    </div>
                    <span
                        v-if="cat.badge"
                        class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 text-[10px] font-black rounded-full"
                    >
                        {{ cat.badge }}
                    </span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-black text-slate-800 dark:text-slate-100 leading-tight">{{ cat.name }}</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ cat.description }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-teal-600 dark:text-teal-400 group-hover:text-teal-700 transition-colors">
                        Open
                    </span>
                    <div class="w-7 h-7 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center group-hover:bg-teal-600 transition-colors">
                        <i class="mdi mdi-arrow-right text-teal-600 dark:text-teal-400 text-sm leading-none group-hover:text-white transition-colors"></i>
                    </div>
                </div>
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const portalPrefix = computed(() => {
    const match = route.path.match(/^\/[^\/]+/);
    return match ? match[0] : '/manager';
});

const portalName = computed(() => {
    const prefix = portalPrefix.value;
    if (prefix === '/employee') return 'Employee';
    if (prefix === '/hr') return 'HR';
    if (prefix === '/timekeeping') return 'Timekeeping';
    if (prefix === '/payroll') return 'Payroll';
    return 'Manager';
});

const categories = computed(() => [
    {
        name: 'Applications Request',
        description: 'Approve or disapprove change shift, overtime, leaves, and other timekeeping filings.',
        icon: 'mdi-clipboard-check-outline',
        bgColor: 'bg-teal-50 dark:bg-teal-900/30',
        iconColor: 'text-teal-600 dark:text-teal-400',
        path: `${portalPrefix.value}/approvers-menu/applications-request`,
        badge: 4,
    },
    {
        name: 'Application Cancellation',
        description: 'Review employee requests to cancel previously filed applications.',
        icon: 'mdi-cancel',
        bgColor: 'bg-amber-50 dark:bg-amber-900/30',
        iconColor: 'text-amber-600 dark:text-amber-400',
        path: `${portalPrefix.value}/approvers-menu/appcancellation`,
        badge: 2,
    },
    {
        name: 'Logsheet',
        description: 'Approve attendance log corrections and missed clock-in/out entries.',
        icon: 'mdi-clock-check-outline',
        bgColor: 'bg-violet-50 dark:bg-violet-900/30',
        iconColor: 'text-violet-600 dark:text-violet-400',
        path: `${portalPrefix.value}/approvers-menu/logsheet`,
        badge: 2,
    },
]);
</script>
