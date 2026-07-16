<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 flex flex-col xl:flex-row xl:items-center justify-between gap-3">

            <!-- Left: filters -->
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                    <select :value="entries" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('filter', Number($event.target.value), 'entries')">
                        <option :value="10">10</option>
                        <option :value="20">20</option>
                        <option :value="50">50</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <i class="mdi mdi-tag-outline text-slate-400 dark:text-slate-500 text-base"></i>
                    <select :value="type" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('filter', $event.target.value, 'type')">
                        <option value="All">All Types</option>
                        <option v-for="o in options.types" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <i class="mdi mdi-flag-outline text-slate-400 dark:text-slate-500 text-base"></i>
                    <select :value="status" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('filter', $event.target.value, 'status')">
                        <option value="All">All Statuses</option>
                        <option v-for="o in options.statuses" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>

                <div class="hidden lg:flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
                    <i class="mdi mdi-office-building-outline text-slate-400 dark:text-slate-500 text-base"></i>
                    <select :value="department" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                        @change="$emit('filter', $event.target.value, 'department')">
                        <option value="All">All Departments</option>
                        <option v-for="o in options.departments" :key="o.id" :value="o.id">{{ o.text }}</option>
                    </select>
                </div>
            </div>

            <!-- Right: search + CTA -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full xl:w-auto">
                <form @submit.prevent="$emit('filter', localSearch, 'search')" class="relative flex-1 sm:w-72">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                    <input v-model="localSearch" type="search" placeholder="Search name, ID, position..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none shadow-sm" />
                </form>

                <button type="button"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2 text-sm font-bold rounded-lg bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white shadow-md shadow-teal-500/25 hover:shadow-teal-500/40 transition-all active:scale-[0.97] whitespace-nowrap"
                    @click="$emit('create')">
                    <i class="mdi mdi-plus text-lg leading-none"></i>
                    File Separation
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";

const props = defineProps({
    entries: { type: [String, Number], default: 10 },
    type: { type: String, default: "All" },
    status: { type: String, default: "All" },
    department: { type: String, default: "All" },
    options: { type: Object, default: () => ({ types: [], statuses: [], departments: [] }) },
    search: { type: String, default: "" },
});

defineEmits(["filter", "create"]);

const localSearch = ref(props.search);
</script>
