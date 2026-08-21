<template>
    <header class="space-y-6">
        <!-- Global HR Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            :breadcrumbs="breadcrumbs"
            title="Activities & Events"
            description="Organized gatherings for team building, professional development, and community engagement."
            icon-class="mdi-calendar-star"
        >
            <template #actions>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 backdrop-blur-md border border-white/20 text-white text-xs font-bold shadow-2xs">
                        <i class="mdi mdi-calendar-check text-emerald-200 text-sm"></i>
                        <span>Event Hub</span>
                    </span>
                </div>
            </template>
        </HeaderBanner>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
            <div
                v-for="stat in statItems"
                :key="stat.key"
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/70 dark:border-slate-700/70 shadow-xs hover:shadow-md transition-all duration-200 group"
            >
                <div :class="['w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105', stat.iconBg, stat.iconColor]">
                    <i :class="['mdi text-xl', stat.icon]"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">
                        {{ stats[stat.key] ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-1.5">
                        {{ stat.label }}
                    </p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import type { CompanyEventsStats } from '../types/types.company_events';

defineProps<{
    stats: CompanyEventsStats | Record<string, number>;
}>();

const breadcrumbs = [
    { label: 'HR Access', to: '/hr/dashboard' },
    { label: 'Company Events' },
];

const statItems = [
    {
        key: 'total',
        label: 'Total Events',
        icon: 'mdi-calendar-multiple',
        iconBg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
        iconColor: 'text-emerald-600 dark:text-emerald-400',
    },
    {
        key: 'upcoming',
        label: 'Upcoming Events',
        icon: 'mdi-calendar-clock',
        iconBg: 'bg-teal-500/10 dark:bg-teal-500/20',
        iconColor: 'text-teal-600 dark:text-teal-400',
    },
    {
        key: 'thisMonth',
        label: 'This Month',
        icon: 'mdi-calendar-today',
        iconBg: 'bg-cyan-500/10 dark:bg-cyan-500/20',
        iconColor: 'text-cyan-600 dark:text-cyan-400',
    },
];
</script>
