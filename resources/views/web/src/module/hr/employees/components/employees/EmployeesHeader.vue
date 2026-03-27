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

                <!-- Primary Actions -->
                <div class="flex items-center gap-3 flex-shrink-0">
                    <button class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm uppercase tracking-widest">
                        <i class="mdi mdi-tray-arrow-up text-lg"></i>
                        Import
                    </button>
                    <button 
                        @click.prevent="emit('add-employee')"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-black rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white shadow-lg shadow-teal-500/20 transition-all transform hover:-translate-y-0.5 active:translate-y-0 uppercase tracking-widest">
                        <i class="mdi mdi-plus text-lg"></i>
                        Add Employee
                    </button>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="flex flex-wrap items-center gap-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center">
                        <i class="mdi mdi-account-group text-teal-600 dark:text-teal-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ totalEmployees }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Total Employees</p>
                    </div>
                </div>

                <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden sm:block" />

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center">
                        <i class="mdi mdi-check-circle text-emerald-600 dark:text-emerald-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ statsData.active }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Active</p>
                    </div>
                </div>

                <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden sm:block" />

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-900/40 flex items-center justify-center">
                        <i class="mdi mdi-domain text-purple-600 dark:text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ statsData.departments }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Departments</p>
                    </div>
                </div>

                <div class="w-px h-10 bg-slate-200 dark:bg-slate-700 hidden md:block" />

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-50 dark:bg-orange-900/40 flex items-center justify-center">
                        <i class="mdi mdi-account-plus text-orange-600 dark:text-orange-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ statsData.newThisMonth }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">New Hires</p>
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