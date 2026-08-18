<template>
    <header class="space-y-5">
        <!-- Standard HR Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Job Positions"
            description="Manage company job roles, position titles, and structural classifications across business units."
            icon-class="mdi-briefcase-account"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 backdrop-blur-md border border-white/20 text-white text-xs font-bold shadow-2xs">
                        <i class="mdi mdi-briefcase-check text-emerald-200 text-sm"></i>
                        <span>Job Architecture</span>
                    </span>
                </div>
            </template>
        </HeaderBanner>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Total Positions -->
            <div class="flex items-center gap-3.5 bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-4.5 hover:border-emerald-200 dark:hover:border-emerald-800/60 transition-all duration-200 group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/40 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                    <i class="mdi mdi-briefcase-outline text-emerald-600 dark:text-emerald-400 text-2xl"></i>
                </div>
                <div>
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.total }}</p>
                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Total Positions</p>
                </div>
            </div>

            <!-- Active Positions -->
            <div class="flex items-center gap-3.5 bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-4.5 hover:border-emerald-200 dark:hover:border-emerald-800/60 transition-all duration-200 group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/10 to-teal-500/15 dark:from-emerald-950/60 dark:to-teal-900/40 border border-emerald-300/40 dark:border-emerald-800/40 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                    <i class="mdi mdi-check-decagram text-emerald-600 dark:text-emerald-400 text-2xl"></i>
                </div>
                <div>
                    <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 leading-none tracking-tight">{{ stats.active }}</p>
                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Active Positions</p>
                </div>
            </div>

            <!-- Inactive Positions -->
            <div class="flex items-center gap-3.5 bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-4.5 hover:border-rose-200 dark:hover:border-rose-800/60 transition-all duration-200 group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-50 to-rose-100 dark:from-rose-950/60 dark:to-rose-900/40 border border-rose-200/60 dark:border-rose-800/40 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                    <i class="mdi mdi-close-circle-outline text-rose-500 dark:text-rose-400 text-2xl"></i>
                </div>
                <div>
                    <p class="text-2xl font-black text-rose-600 dark:text-rose-400 leading-none tracking-tight">{{ stats.inactive }}</p>
                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Inactive Positions</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineProps({
    stats: {
        type: Object,
        required: true,
        default: () => ({ total: 0, active: 0, inactive: 0 }),
    },
});

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Organizational Data" },
    { label: "Positions" },
];
</script>
