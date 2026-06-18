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
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                        Maintenance
                    </span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                        Device List
                    </span>
                </li>
            </ol>
        </nav>

        <div class="space-y-1">
            <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                Device Management
            </h1>
            <p class="text-slate-500 dark:text-slate-400 max-w-xl text-sm font-medium">
                Monitor biometric and access devices across all locations. Track connectivity and last sync times.
            </p>
        </div>

        <div
            class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mt-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm"
        >
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-devices text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ stats.total }}</p>
                    <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Total Devices</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-wifi text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ stats.online }}</p>
                    <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Online</p>
                </div>
            </div>

            <div class="flex items-center gap-3 col-span-2 md:col-span-1 border-t border-slate-100 dark:border-slate-700 pt-4 md:border-t-0 md:pt-0">
                <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-wifi-off text-rose-600 dark:text-rose-400 text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ stats.offline }}</p>
                    <p class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Offline</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    stats: {
        type: Object,
        required: true,
    },
});
</script>
