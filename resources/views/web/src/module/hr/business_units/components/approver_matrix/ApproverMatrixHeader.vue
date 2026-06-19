<template>
    <header class="mb-6">
        <!-- Breadcrumb + back -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm">
                    <li>
                        <router-link to="/hr/business-units" class="text-slate-400 dark:text-slate-500 hover:text-indigo-500 transition-colors">
                            <i class="mdi mdi-home text-base"></i>
                        </router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <router-link to="/hr/business-units" class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider hover:text-indigo-500 transition-colors">
                            Business Units
                        </router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Approver Matrix</span>
                    </li>
                </ol>
            </nav>

            <router-link
                to="/hr/business-units"
                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-indigo-950/50 hover:text-indigo-600 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-700 hover:border-indigo-200/80 dark:hover:border-indigo-800/60 transition-all group"
            >
                <i class="mdi mdi-arrow-left text-sm transition-transform group-hover:-translate-x-0.5"></i>
                Back to Business Units
            </router-link>
        </div>

        <!-- Hero banner — indigo palette to distinguish from Business Units (teal) -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-indigo-600 via-indigo-700 to-slate-800 p-6 md:p-8 shadow-sm">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.07%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>

            <!-- Decorative glow blobs -->
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-violet-500/20 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-1/3 w-32 h-32 rounded-full bg-indigo-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-lg shadow-black/10">
                    <i class="mdi mdi-account-check-outline text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Approver <span class="text-indigo-200">Matrix</span>
                    </h1>
                    <p class="mt-1 text-sm text-indigo-50/90 max-w-2xl">
                        Approval flows, roles, and limits for decision routing
                        <span v-if="classification" class="font-bold text-white"> — {{ classification }}</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Stat cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-5">
            <!-- Total setups -->
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-format-list-checks text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.total }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1.5">Total Setups</p>
                </div>
            </div>

            <!-- Active -->
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
                <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-check-circle text-teal-600 dark:text-teal-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.active }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1.5">Active</p>
                </div>
            </div>

            <!-- Inactive -->
            <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 col-span-2 md:col-span-1">
                <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-close-circle text-rose-600 dark:text-rose-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.inactive }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1.5">Inactive</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
defineProps({
    classification: { type: String, default: "" },
    stats: { type: Object, required: true },
});
</script>
