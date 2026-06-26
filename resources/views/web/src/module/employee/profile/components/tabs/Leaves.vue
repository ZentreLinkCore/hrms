<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                <i class="fa fa-calendar-alt text-emerald-600 dark:text-emerald-400"></i>
            </div>
            Leave Balances
        </h2>

        <!-- Empty State -->
        <div v-if="!leaves.length"
            class="py-12 flex flex-col items-center justify-center text-center bg-slate-50 dark:bg-slate-900/30 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center mb-3 shadow-sm">
                <i class="fa fa-calendar-times text-slate-300 dark:text-slate-600 text-xl"></i>
            </div>
            <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No leave balances found</p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Leave entitlements will appear here</p>
        </div>

        <!-- Leave Cards -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="leave in leaves" :key="leave.id"
                class="relative overflow-hidden rounded-xl border border-slate-100 dark:border-slate-700/50 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-800/50 p-4 hover:shadow-md transition-all">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                            :class="getLeaveTypeColor(leave.leavetype).bg">
                            <i class="fa fa-calendar text-sm" :class="getLeaveTypeColor(leave.leavetype).icon"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 leading-tight">{{ leave.leavetype || leave.str_leavetype }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500 dark:text-slate-400">Balance</span>
                        <span class="text-lg font-bold" :class="getLeaveTypeColor(leave.leavetype).text">
                            {{ leave.balance }}
                            <span class="text-xs font-medium text-slate-400 dark:text-slate-500">days</span>
                        </span>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full h-1.5 rounded-full bg-slate-100 dark:bg-slate-700">
                        <div class="h-1.5 rounded-full transition-all"
                            :class="getLeaveTypeColor(leave.leavetype).bar"
                            :style="`width: ${Math.min(100, (Number(leave.balance) / (leave.entitlement || 15)) * 100)}%`">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-[10px] text-slate-400 dark:text-slate-500">
                        <span>Used: {{ leave.used || 0 }}</span>
                        <span>Total: {{ leave.entitlement || '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    leaves: { type: Array, default: () => [] }
});

const leaveColorPalette = [
    { bg: 'bg-emerald-100 dark:bg-emerald-900/30', icon: 'text-emerald-600 dark:text-emerald-400', text: 'text-emerald-600 dark:text-emerald-400', bar: 'bg-emerald-500' },
    { bg: 'bg-sky-100 dark:bg-sky-900/30', icon: 'text-sky-600 dark:text-sky-400', text: 'text-sky-600 dark:text-sky-400', bar: 'bg-sky-500' },
    { bg: 'bg-violet-100 dark:bg-violet-900/30', icon: 'text-violet-600 dark:text-violet-400', text: 'text-violet-600 dark:text-violet-400', bar: 'bg-violet-500' },
    { bg: 'bg-amber-100 dark:bg-amber-900/30', icon: 'text-amber-600 dark:text-amber-400', text: 'text-amber-600 dark:text-amber-400', bar: 'bg-amber-500' },
    { bg: 'bg-rose-100 dark:bg-rose-900/30', icon: 'text-rose-600 dark:text-rose-400', text: 'text-rose-600 dark:text-rose-400', bar: 'bg-rose-500' },
];

const colorMap = {};

const getLeaveTypeColor = (type) => {
    if (!type) return leaveColorPalette[0];
    if (!colorMap[type]) {
        const keys = Object.keys(colorMap);
        colorMap[type] = leaveColorPalette[keys.length % leaveColorPalette.length];
    }
    return colorMap[type];
};
</script>
