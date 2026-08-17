<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">

            <!-- Left Controls: Search + Filter Pills -->
            <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                <!-- Search Input -->
                <form @submit.prevent="$emit('filter', localSearch, 'search')" class="relative flex-1 min-w-[200px] max-w-xs sm:w-64">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        v-model="localSearch"
                        type="search"
                        placeholder="Search name, ID, position..."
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
                        @change="$emit('filter', Number($event.target.value), 'entries')">
                        <option :value="10">10</option>
                        <option :value="20">20</option>
                        <option :value="50">50</option>
                        <option :value="100">100</option>
                    </select>
                </div>

                <!-- Separation Type Filter -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-tag-outline text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select :value="type" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer max-w-[130px] truncate"
                        @change="$emit('filter', $event.target.value, 'type')">
                        <option value="All">All Types</option>
                        <option v-for="o in options.types" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-flag-outline text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select :value="status" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer max-w-[130px] truncate"
                        @change="$emit('filter', $event.target.value, 'status')">
                        <option value="All">All Statuses</option>
                        <option v-for="o in options.statuses" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>

                <!-- Department Filter -->
                <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                    <i class="mdi mdi-office-building-outline text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select :value="department" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer max-w-[140px] truncate"
                        @change="$emit('filter', $event.target.value, 'department')">
                        <option value="All">All Depts</option>
                        <option v-for="o in options.departments" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="button"
                    class="w-full sm:w-auto h-9.5 inline-flex items-center justify-center gap-2 px-4 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white shadow-md shadow-emerald-500/20 hover:shadow-emerald-500/35 hover:scale-[1.01] active:scale-[0.98] transition-all whitespace-nowrap cursor-pointer"
                    @click="$emit('create')">
                    <i class="mdi mdi-plus-circle text-base leading-none"></i>
                    <span>File Separation</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
    entries: { type: [String, Number], default: 10 },
    type: { type: String, default: "All" },
    status: { type: String, default: "All" },
    department: { type: String, default: "All" },
    options: { type: Object, default: () => ({ types: [], statuses: [], departments: [] }) },
    search: { type: String, default: "" },
});

const emit = defineEmits(["filter", "create"]);

const localSearch = ref(props.search);
let searchDebounceTimeout = null;

watch(() => props.search, (val) => {
    localSearch.value = val;
});

function onSearchInput() {
    clearTimeout(searchDebounceTimeout);
    searchDebounceTimeout = setTimeout(() => {
        emit("filter", localSearch.value, "search");
    }, 350);
}

function clearSearch() {
    localSearch.value = "";
    emit("filter", "", "search");
}
</script>
