<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs p-4 space-y-4">
        <!-- Top Row: Search & CSelect Filters -->
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <!-- Search Bar -->
            <div class="relative flex-1 min-w-[260px]">
                <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg z-10"></i>
                <input
                    :value="searchQuery"
                    type="search"
                    placeholder="Search employee, document #, department, or medical remarks..."
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none"
                    @input="$emit('update:searchQuery', $event.target.value)"
                />
            </div>

            <!-- Filter Controls Group using CSelect -->
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Payroll Period Filter -->
                <div class="w-56 min-w-[200px]">
                    <CSelect
                        :model-value="payPeriodFilter"
                        :options="computedPayPeriodOptions"
                        placeholder="All Payroll Periods"
                        @update:model-value="$emit('filter', 'pay_period_id', $event)"
                    />
                </div>

                <!-- Status Filter -->
                <div class="w-36 min-w-[130px]">
                    <CSelect
                        :model-value="statusFilter"
                        :options="statusOptions"
                        placeholder="All Statuses"
                        @update:model-value="$emit('filter', 'status', $event)"
                    />
                </div>

                <!-- Sort Order -->
                <div class="w-36 min-w-[130px]">
                    <CSelect
                        :model-value="sortOrder"
                        :options="sortOptions"
                        placeholder="Sort Order"
                        @update:model-value="$emit('filter', 'sort', $event)"
                    />
                </div>

                <!-- Entries Per Page -->
                <div class="w-32 min-w-[110px]">
                    <CSelect
                        :model-value="entriesPerPage"
                        :options="entriesOptions"
                        placeholder="Rows per page"
                        @update:model-value="$emit('filter', 'entries', $event)"
                    />
                </div>
            </div>
        </div>

        <!-- Bottom Row: View Mode Toggles & Action Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
            <!-- View Mode Switcher -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-slate-900/60 rounded-xl border border-slate-200/60 dark:border-slate-700/60">
                <button
                    type="button"
                    :class="[
                        'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer',
                        isListView
                            ? 'bg-white dark:bg-slate-800 text-teal-700 dark:text-teal-300 shadow-2xs'
                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200',
                    ]"
                    @click="$emit('toggle-view', true)"
                >
                    <i class="mdi mdi-table-large"></i>
                    <span>Table View</span>
                </button>
                <button
                    type="button"
                    :class="[
                        'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer',
                        !isListView
                            ? 'bg-white dark:bg-slate-800 text-teal-700 dark:text-teal-300 shadow-2xs'
                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200',
                    ]"
                    @click="$emit('toggle-view', false)"
                >
                    <i class="mdi mdi-view-grid-outline"></i>
                    <span>Card View</span>
                </button>
            </div>

            <!-- Export & Print Actions -->
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-750 transition-all shadow-2xs active:scale-98 cursor-pointer"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-slate-400 text-sm"></i>
                    <span>Print Report</span>
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50/80 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition-all shadow-2xs active:scale-98 cursor-pointer"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-file-excel text-emerald-600 dark:text-emerald-400 text-sm"></i>
                    <span>Export Excel</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
import CSelect from "@/src/components/select/CSelect.vue";

const props = defineProps({
    searchQuery: { type: String, default: "" },
    statusFilter: { type: [String, Number], default: "" },
    sortOrder: { type: String, default: "desc" },
    entriesPerPage: { type: [String, Number], default: "10" },
    isListView: { type: Boolean, default: true },
    payPeriods: { type: Array, default: () => [] },
    payPeriodFilter: { type: [String, Number], default: "" },
});

defineEmits(["update:searchQuery", "filter", "search", "toggle-view", "print", "export"]);

const computedPayPeriodOptions = computed(() => [
    { value: "", label: "All Payroll Periods" },
    ...props.payPeriods.map((p) => ({
        value: p.id,
        label: p.label,
    })),
]);

const statusOptions = [
    { value: "", label: "All Statuses" },
    { value: "0", label: "Pending" },
    { value: "1", label: "Approved" },
    { value: "2", label: "Disapproved" },
    { value: "3", label: "Canceled" },
];

const sortOptions = [
    { value: "desc", label: "Latest First" },
    { value: "asc", label: "Oldest First" },
];

const entriesOptions = [
    { value: "10", label: "10 rows" },
    { value: "20", label: "20 rows" },
    { value: "30", label: "30 rows" },
    { value: "50", label: "50 rows" },
];
</script>
