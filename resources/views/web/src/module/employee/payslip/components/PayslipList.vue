<template>
    <div class="flex flex-col gap-6">

        <!-- YTD Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-trending-up text-emerald-600 dark:text-emerald-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">YTD Gross Pay</p>
                        <p class="text-xl font-black text-slate-900 dark:text-white tabular-nums">₱ {{ fmt(ytd.gross) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-minus-circle-outline text-rose-500 dark:text-rose-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">YTD Deductions</p>
                        <p class="text-xl font-black text-slate-900 dark:text-white tabular-nums">₱ {{ fmt(ytd.deductions) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl p-5 shadow-sm shadow-emerald-200 dark:shadow-emerald-900/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-cash-check text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-emerald-100 tracking-wider">YTD Net Pay</p>
                        <p class="text-xl font-black text-white tabular-nums">₱ {{ fmt(ytd.net) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Period List Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">

            <!-- Table header -->
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-800 dark:text-white">Pay Periods — {{ selectedYear }}</h3>
                <span class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">
                    {{ periods.length }} records
                </span>
            </div>

            <!-- Column headers (desktop only) -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-5 py-2.5 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
                <div class="col-span-3 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">Pay Period</div>
                <div class="col-span-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">Date Issued</div>
                <div class="col-span-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 text-right">Gross</div>
                <div class="col-span-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 text-right">Deductions</div>
                <div class="col-span-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 text-right">Net Pay</div>
                <div class="col-span-1"></div>
            </div>

            <!-- Period rows -->
            <div class="divide-y divide-slate-50 dark:divide-slate-700/40">
                <button v-for="period in periods" :key="period.id"
                    @click="$emit('select', period)"
                    class="w-full grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 px-5 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors text-left group items-center">

                    <!-- Period label + coverage -->
                    <div class="md:col-span-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 shadow-sm"
                            :class="period.status === 'released' ? 'bg-emerald-50 dark:bg-emerald-900/30' : 'bg-amber-50 dark:bg-amber-900/30'">
                            <i class="mdi mdi-file-document-outline text-base leading-none"
                                :class="period.status === 'released' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400'"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ period.label }}</p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">{{ period.coverage }}</p>
                        </div>
                    </div>

                    <!-- Date issued -->
                    <div class="md:col-span-2">
                        <p class="md:hidden text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Date Issued</p>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">{{ period.date_issued }}</p>
                    </div>

                    <!-- Gross -->
                    <div class="md:col-span-2 md:text-right">
                        <p class="md:hidden text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Gross Pay</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 tabular-nums">₱ {{ fmt(period.gross) }}</p>
                    </div>

                    <!-- Deductions -->
                    <div class="md:col-span-2 md:text-right">
                        <p class="md:hidden text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Deductions</p>
                        <p class="text-sm font-semibold text-rose-500 dark:text-rose-400 tabular-nums">– ₱ {{ fmt(period.deductions) }}</p>
                    </div>

                    <!-- Net Pay (hero) -->
                    <div class="md:col-span-2 md:text-right">
                        <p class="md:hidden text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-0.5">Net Pay</p>
                        <p class="text-base font-black text-emerald-600 dark:text-emerald-400 tabular-nums">₱ {{ fmt(period.net) }}</p>
                    </div>

                    <!-- Status + chevron -->
                    <div class="md:col-span-1 flex items-center justify-end gap-2">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider"
                            :class="period.status === 'released'
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400'">
                            {{ period.status }}
                        </span>
                        <i class="mdi mdi-chevron-right text-slate-400 dark:text-slate-600 text-base opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                </button>
            </div>

            <!-- Empty state -->
            <div v-if="!periods.length" class="py-20 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center mx-auto mb-3 shadow-inner">
                    <i class="mdi mdi-file-document-outline text-slate-400 dark:text-slate-500 text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No payslips available for {{ selectedYear }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { fmt } from '../composables/usePayslip';

defineProps({
    periods:      { type: Array,  required: true },
    ytd:          { type: Object, required: true },
    selectedYear: { type: String, required: true },
});
defineEmits(['select']);
</script>
