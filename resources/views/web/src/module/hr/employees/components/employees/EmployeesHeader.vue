<template>
    <header class="mb-8">
        <div class="flex flex-col gap-6">
            <!-- Title Row -->
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                <div class="space-y-1">
                    <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        Employee Directory
                    </h1>
                    <p class="text-slate-500 dark:text-slate-400 max-w-xl text-sm font-medium">
                        View and manage all team members across your organization. Track status, departments, and performance.
                    </p>
                </div>

            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm relative">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-account-group text-teal-600 dark:text-teal-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight truncate">{{ totalEmployees }}</p>
                        <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider truncate">Total</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-check-circle text-emerald-600 dark:text-emerald-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight truncate">{{ statsData.active }}</p>
                        <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider truncate">Active</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-slate-100 dark:border-slate-700 pt-4 md:border-t-0 md:pt-0">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-domain text-purple-600 dark:text-purple-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight truncate">{{ statsData.departments }}</p>
                        <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider truncate">Units</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-slate-100 dark:border-slate-700 pt-4 md:border-t-0 md:pt-0">
                    <div class="w-10 h-10 rounded-lg bg-orange-50 dark:bg-orange-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-account-plus text-orange-600 dark:text-orange-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight truncate">{{ statsData.newThisMonth }}</p>
                        <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider truncate">New Hires</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
const emit = defineEmits(['update:toggle', 'add-employee', 'open-filter']);

const props = defineProps({
    totalEmployees: {
        type: Number,
        required: true
    },
    isGridViewVisible: {
        type: Boolean,
        default: true
    },
    statsData: {
        type: Object,
        required: true
    }
});
</script>