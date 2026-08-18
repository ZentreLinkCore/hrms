<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <div class="px-4 py-3 md:px-5 md:py-3.5 flex flex-col xl:flex-row xl:items-center justify-between gap-3.5">
            <!-- Left Controls: Entries & Search -->
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 flex-1">
                <!-- Entries Select -->
                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-3 py-2 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <span class="text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="bg-transparent text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('update:entriesPerPage', $event.target.value)"
                    >
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                </div>

                <!-- Search Input -->
                <form @submit.prevent="$emit('search', search)" class="relative flex-1 max-w-md w-full">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg pointer-events-none"></i>
                    <input
                        :value="search"
                        type="search"
                        placeholder="Search positions or business units..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs sm:text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                        @input="$emit('update:search', $event.target.value)"
                    />
                </form>
            </div>

            <!-- Right Controls: Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Add Position -->
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 px-4.5 py-2 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white shadow-xs shadow-emerald-600/25 transition-all duration-150 active:scale-95 cursor-pointer whitespace-nowrap"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-base leading-none"></i>
                    <span>Add Position</span>
                </button>

                <!-- Upload -->
                <button
                    type="button"
                    title="Import positions from spreadsheet"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-slate-300 dark:hover:border-slate-600 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('upload')"
                >
                    <i class="mdi mdi-upload text-base text-slate-500 dark:text-slate-400"></i>
                    <span>Upload</span>
                </button>

                <!-- Print -->
                <button
                    type="button"
                    title="Print position list"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-slate-300 dark:hover:border-slate-600 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-base text-slate-500 dark:text-slate-400"></i>
                    <span>Print</span>
                </button>

                <!-- Export -->
                <button
                    type="button"
                    title="Export to Excel"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-emerald-700 dark:hover:text-emerald-300 hover:border-emerald-300 dark:hover:border-emerald-800 transition-all shadow-2xs cursor-pointer active:scale-95 whitespace-nowrap"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-file-excel text-base text-emerald-600 dark:text-emerald-400"></i>
                    <span>Export</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    entriesPerPage: { type: [String, Number], default: "10" },
    search: { type: String, default: "" },
});

defineEmits(["update:entriesPerPage", "update:search", "search", "create", "upload", "print", "export"]);
</script>
