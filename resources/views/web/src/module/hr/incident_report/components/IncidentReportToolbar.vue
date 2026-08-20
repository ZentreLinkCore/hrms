<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <div class="p-4 space-y-3">
            <!-- Search + Dropdown Filters Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Search input -->
                <div class="relative sm:col-span-2 lg:col-span-1">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search IR#, title, employee, reporter…"
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                        @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
                    />
                </div>

                <!-- Category Filter -->
                <select
                    :value="categoryFilter"
                    class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                    @change="$emit('update:categoryFilter', ($event.target as HTMLSelectElement).value)"
                >
                    <option value="all">All Categories</option>
                    <option v-for="opt in categories" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                </select>

                <!-- Department Filter -->
                <select
                    :value="departmentFilter"
                    class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                    @change="$emit('update:departmentFilter', ($event.target as HTMLSelectElement).value)"
                >
                    <option value="all">All Departments</option>
                    <option v-for="opt in departments" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                </select>

                <!-- Severity Filter -->
                <select
                    :value="severityFilter"
                    class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                    @change="$emit('update:severityFilter', ($event.target as HTMLSelectElement).value)"
                >
                    <option value="all">All Severities</option>
                    <option v-for="opt in severities" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                </select>
            </div>

            <!-- Status Tabs + Entries + Reset Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-slate-100 dark:border-slate-700/60">
                <!-- Status Pill Tabs -->
                <div class="flex flex-wrap gap-1 p-1 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                    <button
                        v-for="opt in statuses"
                        :key="opt.id"
                        type="button"
                        @click="$emit('update:statusFilter', opt.id)"
                        :class="[
                            'px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer',
                            statusFilter === opt.id
                                ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs ring-1 ring-slate-200/60 dark:ring-slate-700'
                                : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300',
                        ]"
                    >
                        {{ opt.text }}
                    </button>
                </div>

                <!-- Right Controls -->
                <div class="flex items-center gap-2">
                    <!-- Entries per page -->
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-1.5 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                        @change="$emit('update:entriesPerPage', ($event.target as HTMLSelectElement).value)"
                    >
                        <option value="5">5 / page</option>
                        <option value="10">10 / page</option>
                        <option value="20">20 / page</option>
                        <option value="all">All</option>
                    </select>

                    <!-- Reset -->
                    <button
                        type="button"
                        class="px-3 py-1.5 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer flex items-center gap-1"
                        @click="$emit('reset')"
                    >
                        <i class="mdi mdi-refresh text-sm"></i>
                        <span>Reset</span>
                    </button>

                    <!-- Create CTA Button in Toolbar -->
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-all active:scale-95 cursor-pointer"
                        @click="$emit('create')"
                    >
                        <i class="mdi mdi-plus text-base"></i>
                        <span>File Report</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { FilterOption } from "../types/types.incident_report";

defineProps({
    searchQuery: { type: String, default: "" },
    statusFilter: { type: String, default: "all" },
    severityFilter: { type: String, default: "all" },
    categoryFilter: { type: String, default: "all" },
    departmentFilter: { type: String, default: "all" },
    entriesPerPage: { type: [String, Number], default: "10" },
    categories: { type: Array as () => FilterOption[], default: () => [] },
    severities: { type: Array as () => FilterOption[], default: () => [] },
    statuses: { type: Array as () => FilterOption[], default: () => [] },
    departments: { type: Array as () => FilterOption[], default: () => [] },
});

defineEmits([
    "update:searchQuery",
    "update:statusFilter",
    "update:severityFilter",
    "update:categoryFilter",
    "update:departmentFilter",
    "update:entriesPerPage",
    "reset",
    "create",
]);
</script>
