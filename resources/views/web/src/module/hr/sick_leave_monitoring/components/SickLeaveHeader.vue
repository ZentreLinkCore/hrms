<template>
    <header class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb">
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
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Sick Leave Monitoring</span>
                    </li>
                </ol>
            </nav>
            <button
                type="button"
                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors group"
                @click="$emit('back')"
            >
                <i class="mdi mdi-arrow-left transition-transform group-hover:-translate-x-1"></i>
                Back
            </button>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-teal-700 via-teal-800 to-slate-800 p-6 md:p-8 shadow-sm">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
                    <i class="mdi mdi-hospital-box-outline text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Sick Leave Monitoring</h1>
                    <p class="mt-1 text-sm text-teal-50/90 max-w-2xl">
                        Track applications, approvals, and active sick leaves across your organization.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4 mt-6">
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.total_pending }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pending Applications</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-calendar-check text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.total_approved_this_month }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Approved This Month</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-heart-outline text-teal-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.total_today }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">On Sick Leave Today</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    stats: { type: Object, required: true },
});

defineEmits(["back"]);
</script>
