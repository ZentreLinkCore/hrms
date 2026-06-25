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
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">HR</span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Incident Report</span>
                </li>
            </ol>
        </nav>

        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-rose-600 via-rose-700 to-slate-800 p-6 md:p-8 shadow-sm">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clipboard-alert-outline text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Incident Reports</h1>
                    <p class="mt-1 text-sm text-rose-50/90 max-w-2xl">
                        Log, track, and review workplace incidents. Clear status and severity at a glance.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 md:gap-4 mt-6 py-4 px-4 md:px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-file-document-multiple text-slate-600 dark:text-slate-300 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ stats.total }}</p>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-alert-circle-outline text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ stats.open }}</p>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Open</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-magnify-scan text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ stats.investigating }}</p>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Investigating</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-alert-octagon-outline text-rose-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ stats.critical }}</p>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Critical</p>
                </div>
            </div>
            <div class="flex items-center gap-3 col-span-2 md:col-span-1 border-t md:border-t-0 border-slate-100 dark:border-slate-700 pt-3 md:pt-0">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-decagram text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ stats.resolved }}</p>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Resolved</p>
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
