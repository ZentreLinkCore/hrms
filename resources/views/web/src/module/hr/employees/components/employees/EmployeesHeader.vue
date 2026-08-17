<template>
    <header class="mb-6 space-y-6">
        <HeaderBanner
            portal="hr"
            title="Employee Directory"
            description="View and manage all team members across your organization. Track status, departments, and employment details."
            icon-class="mdi-account-group-outline"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <slot name="actions" />
            </template>
        </HeaderBanner>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-group text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ totalEmployees }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Total Employees</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-decagram text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ statsData.active }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Active</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-domain text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ statsData.departments }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">Units / Depts</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-plus text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ statsData.newThisMonth }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-1.5">New Hires (Month)</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import HeaderBanner from "@/src/components/HeaderBanner.vue";

const props = defineProps({
    totalEmployees: {
        type: Number,
        default: 0
    },
    isGridViewVisible: {
        type: Boolean,
        default: false
    },
    statsData: {
        type: Object,
        default: () => ({
            active: 0,
            departments: 0,
            newThisMonth: 0
        })
    }
});

const breadcrumbs = [
    { label: "HR Access" },
    { label: "Employee Records" },
    { label: "Employee Directory" },
];
</script>