<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-3.5 sm:p-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">

            <!-- Left Controls: Entries per page & Sort -->
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Entries per page -->
                <div class="inline-flex items-center gap-2 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-3 py-2 border border-slate-200/80 dark:border-slate-700 shadow-2xs">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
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

                <!-- Sort -->
                <div class="inline-flex items-center gap-2 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-3 py-2 border border-slate-200/80 dark:border-slate-700 shadow-2xs">
                    <i class="mdi mdi-sort text-slate-400 dark:text-slate-500 text-sm"></i>
                    <select
                        :value="sort"
                        class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('sort-change', $event.target.value)"
                    >
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A–Z)</option>
                        <option value="DESC">Name (Z–A)</option>
                    </select>
                </div>
            </div>

            <!-- Right Controls: Search & Add Unit CTA -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
                <form @submit.prevent="$emit('search', search)" class="relative flex-1 sm:w-80 lg:w-96">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input
                        :value="search"
                        type="search"
                        placeholder="Search business units..."
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-3 focus:ring-emerald-500/15 transition-all outline-none shadow-2xs"
                        @input="$emit('update:search', $event.target.value)"
                    />
                </form>

                <button
                    type="button"
                    class="h-9.5 inline-flex items-center justify-center gap-1.5 px-4.5 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-sm shadow-emerald-600/25 hover:shadow-md hover:shadow-emerald-600/35 transition-all cursor-pointer active:scale-98 whitespace-nowrap"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-base leading-none"></i>
                    <span>Add Unit</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    entriesPerPage: { type: [String, Number], default: "10" },
    sort: { type: String, default: "" },
    search: { type: String, default: "" },
});

defineEmits(["update:entriesPerPage", "update:search", "sort-change", "search", "create"]);
</script>

