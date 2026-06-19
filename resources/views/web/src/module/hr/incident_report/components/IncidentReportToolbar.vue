<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
        <div class="p-3 md:p-4 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <div class="relative flex-1">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search by ID, title, reporter, or department..."
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                </div>

                <select
                    :value="severityFilter"
                    class="px-3 py-2.5 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 lg:w-44"
                    @change="$emit('update:severityFilter', $event.target.value)"
                >
                    <option v-for="opt in severityOptions" :key="opt.id" :value="opt.id">{{ opt.label }}</option>
                </select>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap gap-1 p-1 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                    <button
                        v-for="opt in statusOptions"
                        :key="opt.id"
                        type="button"
                        @click="$emit('update:statusFilter', opt.id)"
                        :class="[
                            'px-3 py-1.5 text-xs font-semibold rounded-lg transition-all',
                            statusFilter === opt.id
                                ? 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 shadow-sm ring-1 ring-slate-200/60 dark:ring-slate-700'
                                : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300',
                        ]"
                    >
                        {{ opt.label }}
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900"
                        @change="$emit('update:entriesPerPage', $event.target.value)"
                    >
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="all">All</option>
                    </select>
                    <button
                        type="button"
                        class="px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        @click="$emit('reset')"
                    >
                        Reset
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition-all active:scale-95"
                        @click="$emit('create')"
                    >
                        <i class="mdi mdi-plus"></i>
                        Report Incident
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    searchQuery: { type: String, default: "" },
    statusFilter: { type: String, default: "all" },
    severityFilter: { type: String, default: "all" },
    entriesPerPage: { type: [String, Number], default: "10" },
    statusOptions: { type: Array, default: () => [] },
    severityOptions: { type: Array, default: () => [] },
});

defineEmits(["update:searchQuery", "update:statusFilter", "update:severityFilter", "update:entriesPerPage", "reset", "create"]);
</script>
