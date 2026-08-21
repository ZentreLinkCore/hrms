<template>
    <div
        class="bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden"
    >
        <div class="p-3.5 md:p-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <!-- Entries Selector -->
                <div class="flex items-center gap-2">
                    <div class="w-20 sm:w-24">
                        <c-select
                            :model-value="String(entriesPerPage)"
                            :options="['6', '10', '20', '30', '50']"
                            :searchable="false"
                            :clearable="false"
                            @update:model-value="$emit('update:entries-per-page', $event)"
                        />
                    </div>
                </div>

                <!-- Search Input -->
                <div class="relative flex-1 min-w-0">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="filter.search"
                        type="search"
                        placeholder="Search events by title, organizer, location..."
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700/60 rounded-xl text-xs sm:text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-3 focus:ring-emerald-500/10 transition-all"
                        @input="$emit('update:search', ($event.target as HTMLInputElement).value)"
                    />
                </div>

                <!-- Right controls: Filter modal trigger, File Event CTA -->
                <div class="flex items-center justify-between sm:justify-end gap-2.5 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 dark:border-slate-800 shrink-0">
                    <!-- Filter Modal Trigger Button -->
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all cursor-pointer"
                        @click="$emit('open-filter')"
                    >
                        <i class="mdi mdi-filter-variant text-base text-emerald-600 dark:text-emerald-400"></i>
                        <span>Filter</span>
                        <span
                            v-if="activeFilterCount && activeFilterCount > 0"
                            class="inline-flex items-center justify-center min-w-4 h-4 px-1 rounded-full bg-emerald-600 text-white text-[10px] font-black"
                        >
                            {{ activeFilterCount }}
                        </span>
                    </button>

                    <!-- File Event Button -->
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-500/20 transition-all active:scale-[0.98] cursor-pointer"
                        @click="$emit('create')"
                    >
                        <i class="mdi mdi-plus text-base"></i>
                        <span>File Event</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { CompanyEventFilters } from '../types/types.company_events';

defineProps<{
    filter: CompanyEventFilters;
    entriesPerPage: string | number;
    activeFilterCount?: number;
}>();

defineEmits<{
    (e: 'update:entries-per-page', value: string): void;
    (e: 'update:search', value: string): void;
    (e: 'open-filter'): void;
    (e: 'create'): void;
}>();
</script>
