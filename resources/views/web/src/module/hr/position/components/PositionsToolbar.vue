<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-4 py-3 md:px-5 md:py-3.5 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800/80 rounded-xl px-3 py-2 border border-slate-200/80 dark:border-slate-700/60">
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

                <form @submit.prevent="$emit('search', search)" class="relative flex-1 sm:w-72 lg:w-80">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                    <input
                        :value="search"
                        type="search"
                        placeholder="Search positions..."
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/60 rounded-xl text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all outline-none shadow-sm"
                        @input="$emit('update:search', $event.target.value)"
                    />
                </form>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-sky-500 to-cyan-600 hover:from-sky-600 hover:to-cyan-700 text-white shadow-md shadow-sky-500/25 transition-all active:scale-[0.97] whitespace-nowrap"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-lg leading-none"></i>
                    Add Position
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-sm font-semibold rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/60 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all whitespace-nowrap"
                    @click="$emit('upload')"
                >
                    <i class="mdi mdi-upload text-base"></i>
                    Upload
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-sm font-semibold rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/60 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all whitespace-nowrap"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-base"></i>
                    Print
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-sm font-semibold rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/60 text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:text-emerald-700 dark:hover:text-emerald-400 hover:border-emerald-200/80 transition-all whitespace-nowrap"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-file-excel text-base text-emerald-600"></i>
                    Export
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
