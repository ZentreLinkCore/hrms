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
                        <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">HR Access</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Transaction Logs</span>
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

        <!-- Premium Hero Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-sm">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>
            
            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center shrink-0 shadow-inner">
                    <i class="mdi mdi-database-eye-outline text-3xl text-teal-400"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Transaction <span class="text-teal-400">Logs</span>
                    </h1>
                    <p class="mt-1 text-sm text-slate-400 max-w-2xl leading-relaxed">
                        A secure record-keeping mechanism capturing all organizational and database updates to ensure transparency, data integrity, and compliance.
                    </p>
                </div>
            </div>
        </div>

        <!-- Dynamic Statistics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mt-6">
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-sky-50 dark:bg-sky-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-sky-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg font-black text-slate-900 dark:text-white">{{ stats.total_today }}</p>
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-wider">Total Today</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-plus-box-outline text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg font-black text-slate-900 dark:text-white">{{ stats.total_inserts }}</p>
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-wider">Inserts</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-square-edit-outline text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg font-black text-slate-900 dark:text-white">{{ stats.total_updates }}</p>
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-wider">Updates</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-minus-box-outline text-rose-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-lg font-black text-slate-900 dark:text-white">{{ stats.total_deletes }}</p>
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-wider">Deletes</p>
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
