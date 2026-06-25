<template>
    <div
        class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl overflow-hidden ring-1 ring-slate-100 dark:ring-slate-800"
    >
        <div class="p-3 md:p-4">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <!-- Search -->
                <div class="relative w-full lg:flex-1 lg:max-w-md">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search by location or serial no..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <!-- Status filter -->
                    <div class="flex items-center p-0.5 bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700/60 shadow-inner">
                        <button
                            v-for="option in statusOptions"
                            :key="option.value"
                            type="button"
                            @click="$emit('update:statusFilter', option.value)"
                            :class="[
                                'px-3 py-1.5 text-xs font-semibold rounded-md transition-all whitespace-nowrap',
                                statusFilter === option.value
                                    ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm ring-1 ring-slate-200/50 dark:ring-transparent'
                                    : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200',
                            ]"
                        >
                            {{ option.label }}
                        </button>
                    </div>

                    <!-- Entries -->
                    <div class="flex items-center gap-2">
                        <select
                            :value="entriesPerPage"
                            class="px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all"
                            @change="$emit('update:entriesPerPage', $event.target.value)"
                        >
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="all">All</option>
                        </select>
                        <span class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">entries</span>
                    </div>

                    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

                    <!-- Export actions -->
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm"
                            @click="$emit('print')"
                        >
                            <i class="mdi mdi-printer-outline text-base"></i>
                            <span class="hidden sm:inline">Print</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm"
                            @click="$emit('export-excel')"
                        >
                            <i class="mdi mdi-microsoft-excel text-base text-emerald-600"></i>
                            <span class="hidden sm:inline">Excel</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                            @click="$emit('export-pdf')"
                        >
                            <i class="mdi mdi-file-pdf-box text-base"></i>
                            <span class="hidden sm:inline">PDF</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    searchQuery: { type: String, default: "" },
    statusFilter: { type: String, default: "all" },
    entriesPerPage: { type: [String, Number], default: 10 },
});

defineEmits(["update:searchQuery", "update:statusFilter", "update:entriesPerPage", "print", "export-excel", "export-pdf"]);

const statusOptions = [
    { value: "all", label: "All" },
    { value: "online", label: "Online" },
    { value: "offline", label: "Offline" },
];
</script>
