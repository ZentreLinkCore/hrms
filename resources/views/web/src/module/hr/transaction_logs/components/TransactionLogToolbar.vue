<template>
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <!-- Search Input (Matching TransactionTypes.vue search style) -->
            <div class="relative flex-1">
                <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                <input
                    :value="searchQuery"
                    type="text"
                    placeholder="Search by action, module, or user..."
                    class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all"
                    @input="$emit('update:searchQuery', $event.target.value)"
                />
                <button
                    v-if="searchQuery"
                    type="button"
                    @click="$emit('update:searchQuery', '')"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                >
                    <i class="mdi mdi-close-circle text-sm"></i>
                </button>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Module Filter -->
                <select
                    :value="moduleFilter"
                    class="h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer max-w-[180px]"
                    @change="$emit('filter', 'module', $event.target.value)"
                >
                    <option value="">All Modules</option>
                    <option v-for="mod in modules" :key="mod" :value="mod">
                        {{ mod }}
                    </option>
                </select>

                <!-- Action Type Filter -->
                <select
                    :value="actionTypeFilter"
                    class="h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer"
                    @change="$emit('filter', 'action_type', $event.target.value)"
                >
                    <option value="">All Action Types</option>
                    <option value="0">Insert</option>
                    <option value="1">Update</option>
                    <option value="2">Delete</option>
                </select>

                <!-- Date From VDatePicker -->
                <div class="w-36">
                    <VDatePicker
                        :value="dateFrom"
                        v-model:value="dateFromModel"
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="Date From"
                        class="w-full"
                        input-class="w-full h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer"
                        @change="(val) => $emit('filter', 'datefrom', val)"
                    />
                </div>

                <!-- Date To VDatePicker -->
                <div class="w-36">
                    <VDatePicker
                        :value="dateTo"
                        v-model:value="dateToModel"
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="Date To"
                        class="w-full"
                        input-class="w-full h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer"
                        @change="(val) => $emit('filter', 'dateto', val)"
                    />
                </div>

                <!-- Sort Filter -->
                <select
                    :value="sortOrder"
                    class="h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer"
                    @change="$emit('filter', 'sort', $event.target.value)"
                >
                    <option value="desc">Latest first</option>
                    <option value="asc">Oldest first</option>
                </select>

                <!-- Entries Filter -->
                <select
                    :value="entriesPerPage"
                    class="h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all cursor-pointer"
                    @change="$emit('filter', 'entries', $event.target.value)"
                >
                    <option value="10">10 rows</option>
                    <option value="20">20 rows</option>
                    <option value="30">30 rows</option>
                    <option value="50">50 rows</option>
                    <option value="100">100 rows</option>
                    <option value="500">500 rows</option>
                </select>
            </div>
        </div>

        <!-- View Toggles and Print/Export -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
            <button
                type="button"
                class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
                @click="$emit('toggle-view')"
            >
                <i :class="isListView ? 'mdi mdi-view-grid-outline' : 'mdi mdi-format-list-bulleted'"></i>
                {{ isListView ? "Card view" : "Table view" }}
            </button>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-slate-400"></i>
                    Print
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
                    @click="$emit('export')"
                >
                    <i class="mdi mdi-file-excel text-emerald-600"></i>
                    Export
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    searchQuery: { type: String, default: "" },
    moduleFilter: { type: String, default: "" },
    actionTypeFilter: { type: String, default: "" },
    sortOrder: { type: String, default: "desc" },
    entriesPerPage: { type: String, default: "10" },
    isListView: { type: Boolean, default: true },
    modules: { type: Array, default: () => [] },
    dateFrom: { type: String, default: "" },
    dateTo: { type: String, default: "" },
});

const emit = defineEmits(["update:searchQuery", "filter", "search", "toggle-view", "print", "export"]);

const dateFromModel = ref(props.dateFrom);
const dateToModel = ref(props.dateTo);

watch(() => props.dateFrom, (val) => dateFromModel.value = val);
watch(() => props.dateTo, (val) => dateToModel.value = val);
</script>
