<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
        <div class="p-3 md:p-4 flex flex-col lg:flex-row lg:items-center gap-3">

            <!-- Left: select all + filter + period -->
            <div class="flex flex-wrap items-center gap-2 flex-1 min-w-0">
                <label class="inline-flex items-center gap-2 cursor-pointer shrink-0">
                    <input
                        type="checkbox"
                        :checked="selectAll"
                        class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500/30"
                        @change="$emit('toggle-all', $event.target.checked)"
                    />
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400 hidden sm:inline">Select all</span>
                </label>

                <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

                <!-- Type filter -->
                <div class="relative">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all"
                        @click="showFilter = !showFilter"
                    >
                        <i class="mdi mdi-filter-variant text-base leading-none"></i>
                        <span>{{ activeFilterLabel }}</span>
                        <i class="mdi mdi-chevron-down text-sm leading-none"></i>
                    </button>
                    <div
                        v-if="showFilter"
                        class="absolute left-0 top-full mt-1 z-20 min-w-[200px] py-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg"
                    >
                        <button
                            v-for="opt in filterOptions"
                            :key="opt.value"
                            type="button"
                            class="w-full flex items-center justify-between px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors"
                            @click="selectFilter(opt.value)"
                        >
                            {{ opt.label }}
                            <i v-if="filter === opt.value" class="mdi mdi-check text-teal-600 text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Period badge -->
                <div
                    v-if="periodLabel"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800/50 text-indigo-700 dark:text-indigo-300"
                >
                    <i class="mdi mdi-calendar-range text-base leading-none"></i>
                    {{ periodLabel }}
                </div>
            </div>

            <!-- Right: search + bulk actions -->
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative flex-1 min-w-[160px] max-w-xs">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search requests..."
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                </div>

                <template v-if="countChecked > 0">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-500/20 transition-all active:scale-95"
                        @click="$emit('bulk-approve')"
                    >
                        <i class="mdi mdi-check-circle-outline text-base leading-none"></i>
                        Approve ({{ countChecked }})
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-rose-600 hover:bg-rose-700 text-white shadow-sm shadow-rose-500/20 transition-all active:scale-95"
                        @click="$emit('bulk-disapprove')"
                    >
                        <i class="mdi mdi-close-circle-outline text-base leading-none"></i>
                        Disapprove ({{ countChecked }})
                    </button>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    filter:         { type: String, default: 'all' },
    filterOptions:  { type: Array, default: () => [] },
    searchQuery:    { type: String, default: '' },
    selectAll:      { type: Boolean, default: false },
    countChecked:   { type: Number, default: 0 },
    periodLabel:    { type: String, default: '' },
});

const emit = defineEmits([
    'update:searchQuery',
    'update:filter',
    'toggle-all',
    'bulk-approve',
    'bulk-disapprove',
]);

const showFilter = ref(false);

const activeFilterLabel = computed(() =>
    props.filterOptions.find((o) => o.value === props.filter)?.label ?? 'All Types',
);

function selectFilter(value) {
    emit('update:filter', value);
    showFilter.value = false;
}
</script>
