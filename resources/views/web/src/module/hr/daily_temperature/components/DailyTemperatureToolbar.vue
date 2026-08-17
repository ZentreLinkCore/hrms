<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4 space-y-3">
        <!-- Main Controls Row -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <!-- Left Controls: Search + Entries + Sort + Range VDatePicker -->
            <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[180px] max-w-xs sm:w-60">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search employee, ID, unit, temp..."
                        class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                        @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                        @click="$emit('clear-search')"
                    >
                        <i class="mdi mdi-close-circle text-sm"></i>
                    </button>
                </div>

                <!-- Entries Selector -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select
                        :value="entries"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer pr-1"
                        @change="$emit('update:entries', ($event.target as HTMLSelectElement).value)"
                    >
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                </div>

                <!-- Sort -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-sort-alphabetical-variant text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select
                        :value="sort"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('update:sort', ($event.target as HTMLSelectElement).value)"
                    >
                        <option value="">Relevance</option>
                        <option value="asc">Name (A-Z)</option>
                        <option value="desc">Name (Z-A)</option>
                    </select>
                </div>

                <!-- Date Range using single Range VDatePicker -->
                <div class="w-56 sm:w-64 shrink-0">
                    <VDatePicker
                        v-model:value="dateRange"
                        type="date"
                        range
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="Select date range"
                        class="w-full custom-date-picker"
                        input-class="w-full h-9.5 px-3 text-xs font-bold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 transition-all cursor-pointer shadow-2xs"
                        @change="onDateRangeChange"
                    />
                </div>
            </div>

            <!-- Right Actions: Print & Export -->
            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-2xs"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-slate-500 text-sm"></i>
                    <span class="hidden sm:inline">Print</span>
                </button>

                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:text-emerald-700 dark:hover:text-emerald-400 hover:border-emerald-200/80 transition-all cursor-pointer shadow-2xs"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-file-excel text-emerald-600 text-sm"></i>
                    <span class="hidden sm:inline">Export</span>
                </button>
            </div>
        </div>

        <!-- Sub-row: Quick Presets + Status Filter Chips -->
        <div class="flex flex-wrap items-center justify-between gap-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60">
            <!-- Left: Quick Date Presets -->
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider mr-1">Quick Range:</span>
                <button
                    v-for="preset in datePresets"
                    :key="preset.id"
                    type="button"
                    class="h-7 px-2.5 text-[11px] font-bold rounded-lg bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-700 dark:hover:text-emerald-300 transition-all cursor-pointer"
                    @click="$emit('preset-date', preset.id)"
                >
                    {{ preset.label }}
                </button>
            </div>

            <!-- Right: Status Filter Chips -->
            <div class="h-7 inline-flex items-center bg-slate-100 dark:bg-slate-900/60 rounded-lg p-0.5 border border-slate-200/60 dark:border-slate-700/60">
                <button
                    type="button"
                    :class="[
                        'h-6 px-2.5 rounded-md text-[11px] font-bold transition-all cursor-pointer inline-flex items-center gap-1',
                        statusFilter === 'all'
                            ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs'
                            : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                    ]"
                    @click="$emit('update:statusFilter', 'all')"
                >
                    <span>All Logs</span>
                </button>
                <button
                    type="button"
                    :class="[
                        'h-6 px-2.5 rounded-md text-[11px] font-bold transition-all cursor-pointer inline-flex items-center gap-1',
                        statusFilter === 'normal'
                            ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs'
                            : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                    ]"
                    @click="$emit('update:statusFilter', 'normal')"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span>Normal (&lt;37.5°C)</span>
                </button>
                <button
                    type="button"
                    :class="[
                        'h-6 px-2.5 rounded-md text-[11px] font-bold transition-all cursor-pointer inline-flex items-center gap-1',
                        statusFilter === 'fever'
                            ? 'bg-white dark:bg-slate-800 text-rose-600 dark:text-rose-400 shadow-xs'
                            : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                    ]"
                    @click="$emit('update:statusFilter', 'fever')"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                    <span>Fever (&ge;37.5°C)</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, watch } from "vue";

const props = defineProps<{
    searchQuery: string;
    entries: number | string;
    sort: string;
    dateFrom: string;
    dateTo: string;
    statusFilter: "all" | "normal" | "fever";
}>();

const emit = defineEmits<{
    (e: "update:searchQuery", val: string): void;
    (e: "clear-search"): void;
    (e: "update:entries", val: string): void;
    (e: "update:sort", val: string): void;
    (e: "update:dateFrom", val: string): void;
    (e: "update:dateTo", val: string): void;
    (e: "apply-date-range", from: string, to: string): void;
    (e: "preset-date", preset: "today" | "yesterday" | "last7" | "thisMonth"): void;
    (e: "update:statusFilter", val: "all" | "normal" | "fever"): void;
    (e: "print"): void;
    (e: "export"): void;
}>();

const dateRange = ref<[string, string]>([props.dateFrom, props.dateTo]);

watch(
    () => [props.dateFrom, props.dateTo],
    ([from, to]) => {
        if (from && to) {
            dateRange.value = [from, to];
        }
    }
);

function onDateRangeChange(val: [string, string] | null) {
    if (val && val[0] && val[1]) {
        emit("update:dateFrom", val[0]);
        emit("update:dateTo", val[1]);
        emit("apply-date-range", val[0], val[1]);
    }
}

const datePresets = [
    { id: "today" as const, label: "Today" },
    { id: "yesterday" as const, label: "Yesterday" },
    { id: "last7" as const, label: "Last 7 Days" },
    { id: "thisMonth" as const, label: "This Month" },
];
</script>

<style scoped>
:deep(.mx-datepicker) {
    width: 100%;
}
:deep(.mx-input) {
    height: 2.375rem !important;
    border-radius: 0.75rem !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
}
:deep(.mx-icon-calendar) {
    right: 10px !important;
}
</style>
