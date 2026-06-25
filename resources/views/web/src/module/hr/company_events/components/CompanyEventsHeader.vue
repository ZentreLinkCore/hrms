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
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                        Activities & Events
                    </span>
                </li>
            </ol>
        </nav>

        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-teal-500 via-teal-600 to-emerald-600 p-6 md:p-8 shadow-sm">
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"
            ></div>
            <div class="relative flex flex-col md:flex-row md:items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center shrink-0">
                    <i class="mdi mdi-calendar-star text-3xl text-white"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Activities <span class="font-semibold text-teal-100">or Events</span>
                    </h1>
                    <p class="text-teal-50/90 text-sm mt-1 max-w-2xl">
                        Organized gatherings for team building, professional development, and community engagement.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mt-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm"
        >
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-calendar-multiple text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Events</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-calendar-clock text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white">{{ stats.upcoming }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Upcoming</p>
                </div>
            </div>
            <div class="flex items-center gap-3 col-span-2 md:col-span-1 border-t md:border-t-0 border-slate-100 dark:border-slate-700 pt-4 md:pt-0">
                <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-calendar-today text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white">{{ stats.thisMonth }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">This Month</p>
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
