<template>
    <header class="mb-6">
        <!-- Breadcrumbs & Navigation -->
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
                        <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Admin Access</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Settings</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Preferences</span>
                    </li>
                </ol>
            </nav>
            <button
                type="button"
                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-teal-650 dark:hover:text-teal-450 transition-colors group cursor-pointer"
                @click="$emit('back')"
            >
                <i class="mdi mdi-arrow-left transition-transform group-hover:-translate-x-1"></i>
                Back
            </button>
        </div>

        <!-- Banner Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-sm">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>

            <div class="relative flex items-center gap-5 z-1">
                <!-- Icon Container -->
                <div class="hidden sm:flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 border border-white/10 shadow-inner shrink-0">
                    <img class="h-9 w-9 object-contain" src="/public/assets/images/illustrations/reports-greeting.png" alt="Preferences" />
                </div>
                <div>
                    <h1 class="text-2xl font-black text-white tracking-tight">
                        System <span class="text-teal-400">Preferences</span>
                    </h1>
                    <p class="mt-1 text-sm text-slate-350 max-w-2xl leading-relaxed">
                        Configure system parameters, regional formats, organizational configurations, and measures.
                    </p>
                </div>
            </div>
        </div>

        <!-- System Statistics Widget -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4 mt-6">
            <!-- Total preferences count -->
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-tune text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Preferences</p>
                </div>
            </div>

            <!-- Active settings in view -->
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-circle-outline text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.active }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Active in Page</p>
                </div>
            </div>

            <!-- Measure types count -->
            <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-scale-balance text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.measures }}</p>
                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Measure Classes</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    stats: {
        type: Object,
        required: true
    }
});

defineEmits(["back"]);
</script>
