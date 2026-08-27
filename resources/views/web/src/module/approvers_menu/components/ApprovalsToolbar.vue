<template>
    <div class="relative z-10 bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl shadow-xs p-4 transition-all">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

            <!-- Left: Select all + Type filter + Cutoff Period -->
            <div class="flex flex-wrap items-center gap-3 flex-1 min-w-0">
                <!-- Select All Checkbox -->
                <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-700/60 cursor-pointer select-none hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors">
                    <input
                        type="checkbox"
                        :checked="selectAll"
                        class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500/30 cursor-pointer"
                        @change="$emit('toggle-all', ($event.target as HTMLInputElement).checked)"
                    />
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300">
                        Select All
                    </span>
                </label>

                <!-- Type Filter Dropdown -->
                <div class="relative" v-click-outside="closeFilter">
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-700/60 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-all cursor-pointer"
                        @click="showFilter = !showFilter"
                    >
                        <i class="mdi text-base leading-none" :class="activeFilterIcon"></i>
                        <span>{{ activeFilterLabel }}</span>
                        <i class="mdi mdi-chevron-down text-sm leading-none transition-transform" :class="{ 'rotate-180': showFilter }"></i>
                    </button>

                    <Transition
                        enter-active-class="transition duration-150 ease-out"
                        enter-from-class="transform scale-95 opacity-0"
                        enter-to-class="transform scale-100 opacity-100"
                        leave-active-class="transition duration-100 ease-in"
                        leave-from-class="transform scale-100 opacity-100"
                        leave-to-class="transform scale-95 opacity-0"
                    >
                        <div
                            v-if="showFilter"
                            class="absolute left-0 top-full mt-1.5 z-30 min-w-[220px] p-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl space-y-0.5"
                        >
                            <button
                                v-for="opt in filterOptions"
                                :key="opt.value"
                                type="button"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer"
                                :class="filter === opt.value
                                    ? 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 font-bold'
                                    : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/40'"
                                @click="selectFilter(opt.value)"
                            >
                                <span class="flex items-center gap-2">
                                    <i v-if="opt.icon" class="mdi text-sm" :class="opt.icon"></i>
                                    {{ opt.label }}
                                </span>
                                <i v-if="filter === opt.value" class="mdi mdi-check text-teal-600 dark:text-teal-400 text-sm"></i>
                            </button>
                        </div>
                    </Transition>
                </div>

                <!-- Pay Period Badge -->
                <div
                    v-if="periodLabel"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200/60 dark:border-indigo-800/40 text-indigo-700 dark:text-indigo-300"
                >
                    <i class="mdi mdi-calendar-range text-base leading-none"></i>
                    <span>Period: {{ periodLabel }}</span>
                </div>
            </div>

            <!-- Right: Search Input + Bulk Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[200px] max-w-sm">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="text"
                        placeholder="Search requests, names, IDs..."
                        class="w-full pl-10 pr-9 py-2 bg-slate-50/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/70 rounded-xl text-xs sm:text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none"
                        @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1"
                        @click="$emit('update:searchQuery', '')"
                    >
                        <i class="mdi mdi-close-circle text-base"></i>
                    </button>
                </div>

                <!-- Bulk Action Buttons -->
                <Transition
                    enter-active-class="transition duration-200 ease-out transform"
                    enter-from-class="scale-95 opacity-0"
                    enter-to-class="scale-100 opacity-100"
                    leave-active-class="transition duration-150 ease-in transform"
                    leave-from-class="scale-100 opacity-100"
                    leave-to-class="scale-95 opacity-0"
                >
                    <div v-if="countChecked > 0" class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-500/20 transition-all active:scale-[0.97] cursor-pointer"
                            @click="$emit('bulk-approve')"
                        >
                            <i class="mdi mdi-check-circle-outline text-base leading-none"></i>
                            Approve ({{ countChecked }})
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/20 transition-all active:scale-[0.97] cursor-pointer"
                            @click="$emit('bulk-disapprove')"
                        >
                            <i class="mdi mdi-close-circle-outline text-base leading-none"></i>
                            Disapprove ({{ countChecked }})
                        </button>
                    </div>
                </Transition>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { FilterOption } from '../types/types.approvers_menu';

const props = withDefaults(defineProps<{
    filter?: string;
    filterOptions?: FilterOption[];
    searchQuery?: string;
    selectAll?: boolean;
    countChecked?: number;
    periodLabel?: string;
}>(), {
    filter: 'all',
    filterOptions: () => [],
    searchQuery: '',
    selectAll: false,
    countChecked: 0,
    periodLabel: '',
});

const emit = defineEmits<{
    (e: 'update:searchQuery', val: string): void;
    (e: 'update:filter', val: string): void;
    (e: 'toggle-all', val: boolean): void;
    (e: 'bulk-approve'): void;
    (e: 'bulk-disapprove'): void;
}>();

const showFilter = ref(false);

const activeFilterObj = computed(() =>
    props.filterOptions.find((o) => o.value === props.filter)
);

const activeFilterLabel = computed(() =>
    activeFilterObj.value?.label ?? 'All Types'
);

const activeFilterIcon = computed(() =>
    activeFilterObj.value?.icon ?? 'mdi-filter-variant'
);

function selectFilter(value: string) {
    emit('update:filter', value);
    showFilter.value = false;
}

function closeFilter() {
    showFilter.value = false;
}
</script>
