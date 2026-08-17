<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">

            <!-- Left Controls: Search + Filter Pills -->
            <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                <!-- Search Input -->
                <form @submit.prevent="$emit('filter', localSearch, 'search')" class="relative flex-1 min-w-[220px] max-w-sm sm:w-72">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        v-model="localSearch"
                        type="search"
                        placeholder="Search name, EmpID, position, unit, TIN..."
                        class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                        @input="onSearchInput" />
                    <button
                        v-if="localSearch"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                        @click="clearSearch">
                        <i class="mdi mdi-close-circle text-sm"></i>
                    </button>
                </form>

                <!-- Entries Selector -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select :value="entries" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer pr-1"
                        @change="$emit('filter', $event.target.value, 'entries')">
                        <option value="10">10 Rows</option>
                        <option value="20">20 Rows</option>
                        <option value="30">30 Rows</option>
                        <option value="50">50 Rows</option>
                        <option value="100">100 Rows</option>
                        <option value="500">500 Rows</option>
                    </select>
                </div>

                <!-- Sort Selector -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-sort-alphabetical-variant text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select :value="sort" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('filter', $event.target.value, 'sort')">
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A-Z)</option>
                        <option value="DESC">Name (Z-A)</option>
                    </select>
                </div>
            </div>

            <!-- Right: Print & Export Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-2xs"
                    @click="$emit('print')">
                    <i class="mdi mdi-printer text-slate-500 dark:text-slate-400 text-sm"></i>
                    <span>Print</span>
                </button>

                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:text-emerald-700 dark:hover:text-emerald-400 hover:border-emerald-200/80 transition-all cursor-pointer shadow-2xs"
                    @click="$emit('export')">
                    <i class="mdi mdi-file-excel text-emerald-600 text-sm"></i>
                    <span>Export</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
    entries: { type: [String, Number], default: "10" },
    sort: { type: String, default: "" },
    search: { type: String, default: "" },
});

const emit = defineEmits(["filter", "print", "export"]);

const localSearch = ref(props.search);
let debounceTimer = null;

watch(() => props.search, (val) => {
    localSearch.value = val;
});

function onSearchInput() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        emit("filter", localSearch.value, "search");
    }, 350);
}

function clearSearch() {
    localSearch.value = "";
    emit("filter", "", "search");
}
</script>
