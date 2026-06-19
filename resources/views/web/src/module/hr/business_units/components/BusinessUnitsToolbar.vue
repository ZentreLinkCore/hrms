<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">

            <!-- Left: controls -->
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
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

                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <i class="mdi mdi-sort text-slate-400 dark:text-slate-500 text-base"></i>
                    <select
                        :value="sort"
                        class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('sort-change', $event.target.value)"
                    >
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A–Z)</option>
                        <option value="DESC">Name (Z–A)</option>
                    </select>
                </div>
            </div>

            <!-- Right: search + CTA -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
                <form @submit.prevent="$emit('search', search)" class="relative flex-1 sm:w-80 lg:w-96">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                    <input
                        :value="search"
                        type="search"
                        placeholder="Search business units..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none shadow-sm"
                        @input="$emit('update:search', $event.target.value)"
                    />
                </form>

                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2 text-sm font-bold rounded-lg bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white shadow-md shadow-teal-500/25 hover:shadow-teal-500/40 transition-all active:scale-[0.97] whitespace-nowrap"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-lg leading-none"></i>
                    Add Unit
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
