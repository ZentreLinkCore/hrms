<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <div class="p-3 md:p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <!-- Left Controls: Entries, Search, and Status Filter -->
            <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[200px] max-w-xs sm:w-64">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search location or serial..."
                        class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                        @click="$emit('update:searchQuery', '')"
                    >
                        <i class="mdi mdi-close-circle text-sm"></i>
                    </button>
                </div>

                <!-- Show Entries Selector -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer pr-1"
                        @change="$emit('update:entriesPerPage', $event.target.value)"
                    >
                        <option value="10" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">10</option>
                        <option value="20" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">20</option>
                        <option value="30" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">30</option>
                        <option value="50" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">50</option>
                        <option value="100" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">100</option>
                        <option value="all" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">All</option>
                    </select>
                </div>

                <!-- Status Filter Pills -->
                <div class="h-9.5 flex items-center p-1 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <button
                        v-for="option in statusOptions"
                        :key="option.value"
                        type="button"
                        @click="$emit('update:statusFilter', option.value)"
                        :class="[
                            'px-2.5 py-1 text-xs font-bold rounded-lg transition-all whitespace-nowrap cursor-pointer',
                            statusFilter === option.value
                                ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs'
                                : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200',
                        ]"
                    >
                        {{ option.label }}
                    </button>
                </div>
            </div>

            <!-- Right Controls: Add Device & Export Action Buttons -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <!-- Add Device -->
                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-2 px-4 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white shadow-xs shadow-emerald-600/25 transition-all duration-150 active:scale-95 cursor-pointer whitespace-nowrap"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-base leading-none"></i>
                    <span>Add Device</span>
                </button>

                <!-- Print -->
                <button
                    type="button"
                    title="Print device list"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-50 dark:hover:bg-slate-700/60 hover:border-slate-300 dark:hover:border-slate-600 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-base text-slate-500 dark:text-slate-400"></i>
                    <span>Print</span>
                </button>

                <!-- Excel Export -->
                <button
                    type="button"
                    title="Export to Excel"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-700 dark:hover:text-emerald-300 hover:border-emerald-300 dark:hover:border-emerald-800 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('export-excel')"
                >
                    <i class="mdi mdi-file-excel text-base text-emerald-600 dark:text-emerald-400"></i>
                    <span>Excel</span>
                </button>

                <!-- PDF Export -->
                <button
                    type="button"
                    title="Export to PDF"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-rose-50 dark:hover:bg-rose-950/40 hover:text-rose-700 dark:hover:text-rose-300 hover:border-rose-300 dark:hover:border-rose-800 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('export-pdf')"
                >
                    <i class="mdi mdi-file-pdf-box text-base text-rose-600 dark:text-rose-400"></i>
                    <span>PDF</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    searchQuery: { type: String, default: "" },
    statusFilter: { type: String, default: "all" },
    entriesPerPage: { type: [String, Number], default: "10" },
});

defineEmits([
    "update:searchQuery",
    "update:statusFilter",
    "update:entriesPerPage",
    "print",
    "export-excel",
    "export-pdf",
    "create",
]);

const statusOptions = [
    { value: "all", label: "All" },
    { value: "online", label: "Online" },
    { value: "offline", label: "Offline" },
];
</script>
