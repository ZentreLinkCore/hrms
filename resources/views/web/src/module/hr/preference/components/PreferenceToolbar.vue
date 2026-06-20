<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm p-4 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Left: View & Row Controls -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Row limit select -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                    <select
                        :value="entriesPerPage"
                        @change="$emit('update:entries', $event.target.value)"
                        class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-750 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer"
                    >
                        <option value="10">10 Entries</option>
                        <option value="20">20 Entries</option>
                        <option value="30">30 Entries</option>
                        <option value="50">50 Entries</option>
                        <option value="100">100 Entries</option>
                        <option value="500">500 Entries</option>
                    </select>
                </div>

                <!-- Toggle Layout View Option -->
                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-750 transition-all cursor-pointer"
                    @click="$emit('toggle-view')"
                >
                    <i :class="isListView ? 'mdi mdi-view-grid-outline' : 'mdi mdi-format-list-bulleted'"></i>
                    <span>{{ isListView ? "Grid View" : "Table View" }}</span>
                </button>
            </div>

            <!-- Right: Actions Toolbar -->
            <div class="flex flex-wrap items-center gap-2 justify-end">
                <!-- Add Preference -->
                <button
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-teal-650 hover:bg-teal-700 text-white shadow-sm transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap"
                    type="button"
                    @click="$emit('add-preference')"
                >
                    <i class="mdi mdi-plus"></i>
                    <span>Add Preference</span>
                </button>

                <!-- Advanced Filters -->
                <button
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap"
                    type="button"
                    @click="$emit('open-filters')"
                >
                    <i class="mdi mdi-filter-variant"></i>
                    <span>Filters</span>
                </button>

                <!-- Print Table -->
                <button
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap"
                    type="button"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer-outline"></i>
                    <span>Print</span>
                </button>

                <!-- Export Table -->
                <button
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap"
                    type="button"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-export-variant"></i>
                    <span>Export</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    entriesPerPage: {
        type: String,
        default: "10"
    },
    isListView: {
        type: Boolean,
        default: true
    }
});

defineEmits(["update:entries", "toggle-view", "add-preference", "open-filters", "print", "export"]);
</script>
