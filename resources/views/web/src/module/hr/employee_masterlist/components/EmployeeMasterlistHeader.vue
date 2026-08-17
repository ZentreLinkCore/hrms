<template>
    <header class="mb-6 space-y-6">
        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Employee Masterlist"
            description="Comprehensive directory containing complete employee master data, statutory registration identifiers, organization hierarchy, compensation records, and employment tenure."
            icon-class="mdi-card-account-details-outline"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <slot name="actions" />
            </template>
        </HeaderBanner>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 md:gap-4">
            <!-- Total Employees -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-emerald-200/60 dark:hover:border-emerald-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-group text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Total Records</p>
                </div>
            </div>

            <!-- Active Employees -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-teal-200/60 dark:hover:border-teal-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-decagram text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.active }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Active</p>
                </div>
            </div>

            <!-- Inactive / Resigned -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-amber-200/60 dark:hover:border-amber-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-off text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.inactive }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Inactive / Resigned</p>
                </div>
            </div>

            <!-- Units / Departments -->
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-indigo-200/60 dark:hover:border-indigo-800/40 transition-all duration-200 group">
                <div class="w-11 h-11 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-domain text-xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats.departments }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Units / Depts</p>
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
        default: () => ({ total: 0, active: 0, inactive: 0, departments: 0 }),
    },
});

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Employee Records" },
    { label: "Employee Masterlist" },
];
</script>
