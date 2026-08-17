<template>
    <header class="mb-6 space-y-6">
        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Employee Separation"
            description="File and manage employee separations, track cross-department exit clearance, and feed cleared accounts to Timekeeping &amp; Payroll for final pay."
            icon-class="mdi-account-arrow-right"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <slot name="actions" />
            </template>
        </HeaderBanner>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 md:gap-4">
            <!-- Total Separations -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-emerald-200/60 dark:hover:border-emerald-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-group text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Total Filed</p>
                </div>
            </div>

            <!-- In Progress -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-amber-200/60 dark:hover:border-amber-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-progress-clock text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.pending }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">In Progress</p>
                </div>
            </div>

            <!-- Cleared -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-emerald-200/60 dark:hover:border-emerald-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-shield-check text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.cleared }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Cleared</p>
                </div>
            </div>

            <!-- Completed -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-slate-500/10 dark:bg-slate-500/20 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-decagram text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.completed }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Completed</p>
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
        default: () => ({ total: 0, pending: 0, cleared: 0, completed: 0 })
    },
});

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Employee Records" },
    { label: "Separation & Clearance" },
];
</script>
