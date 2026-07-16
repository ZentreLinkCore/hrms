<template>
    <header class="mb-6">
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li><span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">HR Access</span></li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li><span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Employee Records</span></li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li><span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Separation</span></li>
            </ol>
        </nav>

        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-teal-600 via-teal-700 to-slate-800 p-6 md:p-8 shadow-sm">
            <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/5"></div>
            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-arrow-right text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Employee <span class="text-teal-200">Separation</span>
                    </h1>
                    <p class="mt-1 text-sm text-teal-50/90 max-w-2xl">
                        File and approve separations, run exit clearance, and endorse cleared employees to Timekeeping &amp; Payroll for final pay.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-group text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Total</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-progress-clock text-amber-600 dark:text-amber-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.pending }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">In Progress</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-shield-check text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.cleared }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Cleared</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-decagram text-slate-600 dark:text-slate-300 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.completed }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Completed</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    stats: { type: Object, required: true },
});
</script>
