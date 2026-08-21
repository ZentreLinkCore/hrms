<template>
    <Modal
        :show="show"
        dialog-class="max-w-xl transition-all duration-300 ease-in-out"
        @update:show="$emit('close')"
    >
        <div class="flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="mdi mdi-filter-variant text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white truncate">
                            Filter Activities & Events
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                            Refine schedule by dates, organizer, or attachments
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    aria-label="Close"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Modal Body Content -->
            <div class="p-5 md:p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                <!-- Quick Date Presets -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                        Quick Date Presets
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="preset in datePresets"
                            :key="preset.id"
                            type="button"
                            :class="[
                                'px-3 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer border',
                                activePreset === preset.id
                                    ? 'bg-emerald-600 border-emerald-600 text-white shadow-xs shadow-emerald-500/20'
                                    : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:border-emerald-300'
                            ]"
                            @click="applyDatePreset(preset.id)"
                        >
                            {{ preset.label }}
                        </button>
                    </div>
                </div>

                <!-- Custom Date Range using Range v-date-picker -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Date Range
                    </label>
                    <div class="w-full">
                        <v-date-picker
                            v-model:value="dateRange"
                            type="date"
                            range
                            format="YYYY-MM-DD"
                            value-type="format"
                            separator=" ~ "
                            placeholder="Select date range (YYYY-MM-DD ~ YYYY-MM-DD)"
                            @change="handleDateRangePickerChange"
                        >
                            <template #icon-calendar>
                                <i class="mdi mdi-calendar-range text-slate-400 text-base"></i>
                            </template>
                        </v-date-picker>
                    </div>
                </div>

                <!-- Organizer / Department Filter -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Organizer / Department
                    </label>
                    <c-select
                        v-model="localFilter.organizer"
                        :options="organizerOptions"
                        :searchable="true"
                        :clearable="true"
                        placeholder="All Organizers"
                    />
                </div>

                <!-- Attachment Filter -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Supporting Attachment
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            :class="[
                                'py-2 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer flex items-center justify-center gap-1.5',
                                !localFilter.has_file
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-500/40 text-emerald-700 dark:text-emerald-300 shadow-xs'
                                    : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400'
                            ]"
                            @click="localFilter.has_file = ''"
                        >
                            <span>All Events</span>
                        </button>
                        <button
                            type="button"
                            :class="[
                                'py-2 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer flex items-center justify-center gap-1.5',
                                localFilter.has_file
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-500/40 text-emerald-700 dark:text-emerald-300 shadow-xs'
                                    : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400'
                            ]"
                            @click="localFilter.has_file = 'true'"
                        >
                            <i class="mdi mdi-paperclip text-sm"></i>
                            <span>With Attachment</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <button
                    type="button"
                    class="inline-flex items-center gap-1 px-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="handleReset"
                >
                    <i class="mdi mdi-refresh"></i>
                    <span>Reset All</span>
                </button>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="px-4 py-2 text-xs font-bold rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                        @click="$emit('close')"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-500/20 transition-all active:scale-[0.98] cursor-pointer"
                        @click="handleApply"
                    >
                        <i class="mdi mdi-check"></i>
                        <span>Apply Filters</span>
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { CompanyEventFilters } from '../types/types.company_events';

const props = defineProps<{
    show: boolean;
    filter: CompanyEventFilters;
    organizerOptions?: Array<string | { value: string; label: string }>;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'apply', filter: CompanyEventFilters): void;
    (e: 'reset'): void;
}>();

const localFilter = ref<CompanyEventFilters>({
    search: '',
    start_date: '',
    end_date: '',
    organizer: '',
    has_file: '',
});

const dateRange = ref<[string, string] | null>(null);
const activePreset = ref<string>('current-year');

const datePresets = [
    { id: 'current-year', label: 'This Year' },
    { id: 'current-month', label: 'This Month' },
    { id: 'upcoming', label: 'Upcoming' },
    { id: 'all', label: 'All Time' },
];

function syncFromProps() {
    localFilter.value = {
        search: props.filter.search || '',
        start_date: props.filter.start_date || '',
        end_date: props.filter.end_date || '',
        organizer: props.filter.organizer || '',
        has_file: props.filter.has_file || '',
    };

    if (props.filter.start_date && props.filter.end_date) {
        dateRange.value = [props.filter.start_date, props.filter.end_date];
    } else if (props.filter.start_date) {
        dateRange.value = [props.filter.start_date, props.filter.start_date];
    } else {
        dateRange.value = null;
    }

    if (!props.filter.start_date && !props.filter.end_date) {
        activePreset.value = 'current-year';
    } else {
        activePreset.value = 'custom';
    }
}

watch(() => props.show, (isOpen) => {
    if (isOpen) {
        syncFromProps();
    }
});

function handleDateRangePickerChange(val: [string, string] | null | undefined) {
    activePreset.value = 'custom';
    if (Array.isArray(val) && val[0] && val[1]) {
        localFilter.value.start_date = val[0];
        localFilter.value.end_date = val[1];
    } else {
        localFilter.value.start_date = '';
        localFilter.value.end_date = '';
    }
}

function applyDatePreset(presetId: string) {
    activePreset.value = presetId;
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');

    if (presetId === 'current-year') {
        localFilter.value.start_date = '';
        localFilter.value.end_date = '';
        dateRange.value = null;
    } else if (presetId === 'current-month') {
        const lastDayOfMonth = new Date(year, now.getMonth() + 1, 0).getDate();
        const start = `${year}-${month}-01`;
        const end = `${year}-${month}-${String(lastDayOfMonth).padStart(2, '0')}`;
        localFilter.value.start_date = start;
        localFilter.value.end_date = end;
        dateRange.value = [start, end];
    } else if (presetId === 'upcoming') {
        const start = `${year}-${month}-${day}`;
        const end = `${year + 1}-12-31`;
        localFilter.value.start_date = start;
        localFilter.value.end_date = end;
        dateRange.value = [start, end];
    } else if (presetId === 'all') {
        const start = '2000-01-01';
        const end = '2099-12-31';
        localFilter.value.start_date = start;
        localFilter.value.end_date = end;
        dateRange.value = [start, end];
    }
}

function handleApply() {
    if (dateRange.value && dateRange.value[0] && dateRange.value[1]) {
        localFilter.value.start_date = dateRange.value[0];
        localFilter.value.end_date = dateRange.value[1];
    }
    emit('apply', { ...localFilter.value });
    emit('close');
}

function handleReset() {
    activePreset.value = 'current-year';
    dateRange.value = null;
    localFilter.value = {
        search: props.filter.search || '',
        start_date: '',
        end_date: '',
        organizer: '',
        has_file: '',
    };
    emit('reset');
    emit('close');
}
</script>
