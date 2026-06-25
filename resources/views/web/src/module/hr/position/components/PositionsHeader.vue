<template>
    <header class="mb-6">
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-sky-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">HR Access</span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Organizational Data</span>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Positions</span>
                </li>
            </ol>
        </nav>

        <div class="relative overflow-hidden rounded-2xl border border-sky-900/20 bg-gradient-to-r from-sky-600 via-cyan-600 to-slate-800 p-6 md:p-8 shadow-md">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.07%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-1/4 w-32 h-32 rounded-full bg-sky-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-lg shadow-black/10">
                    <i class="mdi mdi-briefcase-account text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Job <span class="text-sky-200">Positions</span>
                    </h1>
                    <p class="mt-1 text-sm text-sky-50/90 max-w-2xl">
                        Roles, responsibilities, and authority levels held by employees within your organization.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-5">
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 px-5 py-4 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-50 to-cyan-100 dark:from-sky-900/40 dark:to-cyan-800/20 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-briefcase-outline text-sky-600 dark:text-sky-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-0.5">Total Positions</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 px-5 py-4 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-50 to-emerald-100 dark:from-teal-900/40 dark:to-emerald-800/20 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-circle text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ stats.active }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-0.5">Active</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 px-5 py-4 shadow-sm col-span-2 md:col-span-1">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-50 to-rose-100 dark:from-rose-900/40 dark:to-rose-800/20 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-close-circle text-rose-600 dark:text-rose-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ stats.inactive }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-0.5">Inactive</p>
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
