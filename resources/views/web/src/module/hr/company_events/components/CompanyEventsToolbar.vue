<template>
    <div
        class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm overflow-hidden ring-1 ring-slate-100 dark:ring-slate-800"
    >
        <div class="p-3 md:p-4 space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <div class="relative flex-1">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="filter.search"
                        type="search"
                        placeholder="Search events by keyword..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all"
                        @keyup.enter="$emit('apply-filter')"
                        @input="filter.search = $event.target.value"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <v-date-picker
                        v-model:value="filter.start_date"
                        value-type="format"
                        format="YYYY-MM-DD"
                        input-class="inline-bottom"
                        placeholder="Start date"
                    />
                    <v-date-picker
                        v-model:value="filter.end_date"
                        value-type="format"
                        format="YYYY-MM-DD"
                        input-class="inline-bottom"
                        placeholder="End date"
                    />
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10"
                        @change="$emit('update:entriesPerPage', $event.target.value)"
                    >
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                    <span class="text-xs text-slate-500 dark:text-slate-400">entries</span>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                        @click="$emit('create')"
                    >
                        <i class="mdi mdi-plus text-base"></i>
                        Create Event
                    </button>
                    <button
                        type="button"
                        class="px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        @click="$emit('reset-filter')"
                    >
                        <i class="mdi mdi-refresh"></i> Reset
                    </button>
                    <button
                        type="button"
                        class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-800 dark:bg-slate-700 text-white hover:bg-slate-900 dark:hover:bg-slate-600 transition-all"
                        @click="$emit('apply-filter')"
                    >
                        <i class="mdi mdi-magnify"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    filter: { type: Object, required: true },
    entriesPerPage: { type: [String, Number], default: "10" },
});

defineEmits(["update:entriesPerPage", "apply-filter", "reset-filter", "create"]);
</script>
