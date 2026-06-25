<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm overflow-hidden">
        <div class="p-3 md:p-4 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <!-- Search Input -->
                <form class="relative flex-1" @submit.prevent="$emit('search', searchQuery)">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search logs by action, user, module..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                </form>

                <!-- Filters -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Module Filter -->
                    <select
                        :value="moduleFilter"
                        class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 max-w-[200px]"
                        @change="$emit('filter', 'module', $event.target.value)"
                    >
                        <option value="">All Modules</option>
                        <option v-for="mod in modules" :key="mod" :value="mod">
                            {{ mod }}
                        </option>
                    </select>

                    <!-- Action Type Filter -->
                    <select
                        :value="actionTypeFilter"
                        class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10"
                        @change="$emit('filter', 'action_type', $event.target.value)"
                    >
                        <option value="">All Action Types</option>
                        <option value="0">Insert</option>
                        <option value="1">Update</option>
                        <option value="2">Delete</option>
                    </select>

                    <!-- Sort Filter -->
                    <select
                        :value="sortOrder"
                        class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10"
                        @change="$emit('filter', 'sort', $event.target.value)"
                    >
                        <option value="desc">Latest first</option>
                        <option value="asc">Oldest first</option>
                    </select>

                    <!-- Entries Filter -->
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10"
                        @change="$emit('filter', 'entries', $event.target.value)"
                    >
                        <option value="10">10 rows</option>
                        <option value="20">20 rows</option>
                        <option value="30">30 rows</option>
                        <option value="50">50 rows</option>
                        <option value="100">100 rows</option>
                        <option value="500">500 rows</option>
                    </select>
                </div>
            </div>

            <!-- View Toggles and Print/Export -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                    @click="$emit('toggle-view')"
                >
                    <i :class="isListView ? 'mdi mdi-view-grid-outline' : 'mdi mdi-format-list-bulleted'"></i>
                    {{ isListView ? "Card view" : "Table view" }}
                </button>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        @click="$emit('print')"
                    >
                        <i class="mdi mdi-printer text-slate-400"></i>
                        Print
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        @click="$emit('export')"
                    >
                        <i class="mdi mdi-file-excel text-emerald-600"></i>
                        Export
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    searchQuery: { type: String, default: "" },
    moduleFilter: { type: String, default: "" },
    actionTypeFilter: { type: String, default: "" },
    sortOrder: { type: String, default: "desc" },
    entriesPerPage: { type: String, default: "10" },
    isListView: { type: Boolean, default: true },
    modules: { type: Array, default: () => [] },
});

defineEmits(["update:searchQuery", "filter", "search", "toggle-view", "print", "export"]);
</script>
