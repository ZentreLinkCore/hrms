<template>
    <div v-if="!data?.id" class="space-y-6">
        <!-- Skeleton: Employment Summary -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 animate-pulse">
            <div class="flex items-center gap-2 mb-6">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700"></div>
                <div class="h-5 w-40 bg-slate-100 dark:bg-slate-700 rounded"></div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div v-for="i in 6" :key="i">
                    <div class="h-3 w-16 bg-slate-50 dark:bg-slate-800 rounded mb-2"></div>
                    <div class="h-4 w-24 bg-slate-100 dark:bg-slate-700 rounded"></div>
                </div>
            </div>
        </div>

        <!-- Skeleton: Recent Applications -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 animate-pulse">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700"></div>
                    <div class="h-5 w-48 bg-slate-100 dark:bg-slate-700 rounded"></div>
                </div>
                <div class="h-4 w-16 bg-slate-100 dark:bg-slate-700 rounded"></div>
            </div>
            <div class="space-y-4">
                <div v-for="i in 4" :key="i" class="flex items-center gap-4 p-3 border border-transparent">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 shrink-0"></div>
                    <div class="flex-1">
                        <div class="h-4 w-32 bg-slate-100 dark:bg-slate-700 rounded mb-2"></div>
                        <div class="h-3 w-48 bg-slate-50 dark:bg-slate-800 rounded"></div>
                    </div>
                    <div class="w-20 h-6 rounded-full bg-slate-100 dark:bg-slate-700"></div>
                </div>
            </div>
        </div>
    </div>

    <template v-else>
    <!-- Employment Summary Card -->
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                <i class="fa fa-briefcase text-cyan-600 dark:text-cyan-400"></i>
            </div>
            Employment Summary
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Position</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.position }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Department</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.unit }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Hire Date</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ formatDate(data.hire_date) }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Employment Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Test</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Work Shift</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.wshift }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Company</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.site_info?.name || 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 mt-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                    <i class="fa fa-clipboard-list text-violet-600 dark:text-violet-400"></i>
                </div>
                Recent Applications
            </h2>
            <button class="text-xs font-semibold text-cyan-600 dark:text-cyan-400 hover:underline">View All</button>
        </div>

        <div class="space-y-3">
            <!-- Application Item: Approved -->
            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-calendar-alt text-emerald-600 dark:text-emerald-400"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Vacation Leave</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Mar 20 – Mar 22, 2025 &bull; 3 days</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Approved
                </span>
            </div>

            <!-- Application Item: Pending -->
            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-clock text-amber-600 dark:text-amber-400"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Overtime Request</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Apr 1, 2025 &bull; 3 hrs</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Pending
                </span>
            </div>

            <!-- Application Item: Approved -->
            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-check-circle text-sky-600 dark:text-sky-400"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Official Business</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Mar 15, 2025 &bull; Full day</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Approved
                </span>
            </div>

            <!-- Application Item: Rejected -->
            <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-shield-alt text-rose-600 dark:text-rose-400"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Sick Leave</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Feb 28, 2025 &bull; 1 day</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Rejected
                </span>
            </div>
        </div>
    </div>
    </template>
</template>

<script setup>
const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};
</script>