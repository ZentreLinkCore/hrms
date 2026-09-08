<template>
    <div class="rounded-2xl border border-blue-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
        <!-- 1. Section Header -->
        <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-blue-50 dark:border-slate-700 bg-blue-50/40 dark:bg-slate-800/90">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-blue-500/15 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-repeat text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-900 dark:text-white">Shift Change Setup</p>
                    <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Set the new schedule for covered dates</p>
                </div>
            </div>
            <button type="button" @click="generateSchedule" :disabled="!startDate || isGenerating"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 disabled:opacity-50 disabled:cursor-not-allowed bg-blue-100 hover:bg-blue-200 dark:bg-blue-950/50 dark:hover:bg-blue-900/60 text-blue-600 dark:text-blue-400 text-[11px] font-semibold rounded-md transition-all shrink-0 cursor-pointer">
                <i class="mdi text-xs leading-none" :class="isGenerating ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                <span>{{ isGenerating ? 'Loading...' : 'Refresh' }}</span>
            </button>
        </div>

        <!-- 2. Content Body -->
        <div class="p-4">
            <!-- Empty State -->
            <div v-if="!generatedEvents.length"
                class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-blue-200 dark:border-slate-700 bg-blue-50/20 dark:bg-slate-850/60">
                <div v-if="isGenerating" class="flex flex-col items-center gap-2 py-2">
                    <i class="mdi mdi-loading mdi-spin text-2xl text-blue-600 dark:text-blue-400"></i>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Loading schedule preview...</p>
                </div>
                <div v-else class="flex flex-col items-center">
                    <div class="w-11 h-11 rounded-full bg-blue-500/15 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-2.5">
                        <i class="mdi mdi-calendar-search text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800 dark:text-slate-100 mb-0.5">No shift comparison yet</p>
                    <p class="text-[10.5px] text-slate-500 dark:text-slate-400 max-w-70">
                        Tap <button type="button" @click="generateSchedule" class="font-bold text-blue-600 dark:text-blue-400 hover:underline cursor-pointer">Refresh</button> above to preview current vs. new shifts.
                    </p>
                </div>
            </div>

            <!-- Active State with Schedule Preview -->
            <div v-else class="space-y-3.5">
                <!-- Quick Shift / Apply to All Days Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl border bg-blue-50/70 dark:bg-blue-950/20 border-blue-200 dark:border-blue-900/50">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-2xs">
                            <i class="mdi mdi-lightning-bolt text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-100">
                                {{ generatedEvents.length > 1 ? 'Apply to All Days' : 'Quick Shift Selector' }}
                            </p>
                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">
                                {{ generatedEvents.length > 1 ? `Batch assign all ${generatedEvents.length} days at once` : 'Quickly set schedule for this date' }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <button type="button" @click="toggleShiftDropdown('bulk', $event)"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-xs active:scale-95 cursor-pointer">
                            <i class="mdi mdi-calendar-sync text-sm"></i>
                            <span>{{ newShift ? getShiftLabel(newShift) : 'Choose Shift' }}</span>
                            <i class="mdi mdi-chevron-down text-sm transition-transform duration-200"
                                :class="{ 'rotate-180': activeDropdownId === 'bulk' }"></i>
                        </button>
                    </div>
                </div>

                <!-- Configuration Progress Bar -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-600 dark:text-slate-300">Configuration Progress</span>
                        <span class="font-bold text-slate-500 dark:text-slate-400">
                            {{ configuredCount }}/{{ generatedEvents.length }} set ({{ configuredPercent }}%)
                        </span>
                    </div>
                    <div class="h-1.5 rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300"
                            :class="configuredPercent === 100 ? 'bg-emerald-500' : 'bg-blue-600'"
                            :style="{ width: `${configuredPercent}%` }"></div>
                    </div>
                </div>

                <!-- Stacked Form Cards (Exact 3-Row Layout from Mobile) -->
                <div class="space-y-3">
                    <div v-for="(ev, idx) in generatedEvents" :key="`${ev.date || ev.start}-${idx}`"
                        class="rounded-xl border p-3.5 transition-all"
                        :class="ev.isHoliday
                            ? 'border-rose-300 dark:border-rose-900/60 bg-white dark:bg-slate-900/80'
                            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/80'">
                        
                        <!-- Row 1: Date & Status Banner -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                <!-- Date Badge -->
                                <div class="w-9.5 h-9.5 rounded-lg flex flex-col items-center justify-center shrink-0 border"
                                    :class="ev.isHoliday
                                        ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400'
                                        : 'bg-blue-50 dark:bg-blue-950/40 border-blue-200 dark:border-blue-900/50 text-blue-600 dark:text-blue-400'">
                                    <span class="text-[9px] font-bold uppercase leading-none">{{ ev.dayName }}</span>
                                    <span class="text-sm font-extrabold leading-tight mt-0.5">{{ ev.dayNumber }}</span>
                                </div>

                                <!-- Date Info -->
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <span v-if="ev.isHoliday" class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                        <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                                            {{ ev.dayName }}, {{ ev.date || ev.start }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] leading-tight block mt-0.5"
                                        :class="ev.isHoliday ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                        {{ ev.isHoliday ? (ev.holidayTitle || 'Holiday') : (ev.isRestDay ? 'Scheduled Off' : 'Active Work Day') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Status and Holiday Badges -->
                            <div class="flex items-center gap-1.5 shrink-0">
                                <div v-if="ev.isHoliday"
                                    class="px-2 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 text-[10px] font-bold flex items-center gap-1 border border-rose-200/60 dark:border-rose-800/40">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Holiday</span>
                                </div>

                                <div v-if="ev.newshift"
                                    class="px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold flex items-center gap-1 border border-emerald-200/60 dark:border-emerald-800/40">
                                    <i class="mdi mdi-check text-xs font-black"></i>
                                    <span>Configured</span>
                                </div>
                                <div v-else
                                    class="px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 text-[10px] font-bold flex items-center gap-1 border border-amber-200/60 dark:border-amber-800/40">
                                    <span>Needs Selection</span>
                                </div>
                            </div>
                        </div>

                        <!-- Side-by-Side: Current Schedule (Left) & Requested New Shift (Right) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                            <!-- Left Column: Current Schedule -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5 h-4">
                                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                        Current Schedule
                                    </span>
                                    <div class="px-2 py-0.5 rounded border text-[9.5px] font-bold shrink-0"
                                        :class="ev.isRestDay
                                            ? 'bg-slate-100 dark:bg-slate-700 border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300'
                                            : 'bg-white dark:bg-slate-700/50 border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200'">
                                        {{ ev.isRestDay ? 'Off' : 'Active' }}
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 min-h-12.5">
                                    <div class="flex items-center min-w-0 flex-1 mr-2">
                                        <div class="w-6.5 h-6.5 rounded-full bg-slate-200/70 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0 mr-2.5 text-xs">
                                            <i class="mdi mdi-clock-outline"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate leading-tight">
                                                {{ ev.isRestDay ? 'Rest Day' : ev.title }}
                                            </p>
                                            <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-0.5">
                                                {{ ev.isRestDay ? 'Scheduled Off' : 'Current assigned schedule' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Requested New Shift * -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5 h-4">
                                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                        Requested New Shift <span class="text-rose-500">*</span>
                                    </span>
                                    <button v-if="ev.newshift" type="button" @click.stop="resetDayShift(idx)"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 cursor-pointer">
                                        <i class="mdi mdi-close text-xs leading-none"></i>
                                        <span>Reset</span>
                                    </button>
                                </div>

                                <div @click="toggleShiftDropdown(idx, $event)"
                                    class="flex items-center justify-between p-2.5 rounded-lg border transition-all cursor-pointer select-none min-h-12.5"
                                    :class="ev.newshift
                                        ? 'border-blue-500 dark:border-blue-500 bg-blue-50/70 dark:bg-blue-950/30'
                                        : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 hover:border-blue-400 dark:hover:border-blue-500'">
                                    <div class="flex items-center min-w-0 flex-1 mr-2">
                                        <div class="w-6.5 h-6.5 rounded-full flex items-center justify-center shrink-0 mr-2.5 text-xs"
                                            :class="ev.newshift
                                                ? 'bg-blue-600 text-white shadow-2xs'
                                                : 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400'">
                                            <i class="mdi mdi-calendar-sync"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-bold truncate leading-tight"
                                                :class="ev.newshift ? 'text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300'">
                                                {{ getShiftLabel(ev.newshift) }}
                                            </p>
                                            <p class="text-[10px] mt-0.5 truncate"
                                                :class="ev.newshift ? 'text-blue-600/80 dark:text-blue-400/80' : 'text-slate-400 dark:text-slate-500'">
                                                {{ getShiftHours(ev.newshift) || 'Choose from available company shifts' }}
                                            </p>
                                        </div>
                                    </div>
                                    <i class="mdi mdi-chevron-down text-slate-400 text-sm shrink-0 transition-transform duration-200"
                                        :class="{ 'rotate-180 text-blue-600': activeDropdownId === idx }"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Anchored Dropdown Menu Teleported to body -->
        <Teleport to="body">
            <div v-if="activeDropdownId !== null"
                ref="dropdownRef"
                :style="dropdownStyle"
                @scroll.stop
                class="fixed z-99999 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-2xl overflow-hidden flex flex-col p-1.5 animate-in fade-in zoom-in-95 duration-150">
                
                <!-- Search Input Header -->
                <div class="p-1 border-b border-slate-100 dark:border-slate-800 mb-1">
                    <div class="relative flex items-center">
                        <i class="mdi mdi-magnify text-slate-400 text-sm absolute left-2 pointer-events-none"></i>
                        <input
                            ref="dropdownSearchInput"
                            v-model="shiftDropdownSearch"
                            type="text"
                            placeholder="Search shift by name or time..."
                            class="w-full pl-7 pr-7 py-1 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-850 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:border-blue-500"
                            @click.stop
                        />
                        <button v-if="shiftDropdownSearch" type="button" @click.stop="shiftDropdownSearch = ''"
                            class="absolute right-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <i class="mdi mdi-close text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Shift Options List -->
                <div class="overflow-y-auto max-h-56 divide-y divide-slate-100/60 dark:divide-slate-800/60 scrollbar">
                    <button
                        v-for="opt in filteredShifts"
                        :key="opt.id || opt.value"
                        type="button"
                        @click.stop="selectShiftForDay(opt.id || opt.value)"
                        class="w-full text-left p-2 rounded-lg hover:bg-blue-50/80 dark:hover:bg-slate-800 flex items-center justify-between gap-2 transition-all cursor-pointer group"
                        :class="isCurrentShiftSelected(opt.id || opt.value) ? 'bg-blue-50/50 dark:bg-blue-950/30' : ''">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 truncate">
                                    {{ opt.name || opt.label }}
                                </span>
                                <span v-if="opt.code" class="text-[9px] px-1 py-0.2 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 font-mono">
                                    {{ opt.code }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-0.5 text-[10.5px] text-slate-400 dark:text-slate-500">
                                <span v-if="opt.time_in && opt.time_out" class="flex items-center gap-1">
                                    <i class="mdi mdi-clock-outline text-[11px]"></i>
                                    <span>{{ formatTimeDisplay(opt.time_in) }} – {{ formatTimeDisplay(opt.time_out) }}</span>
                                </span>
                                <span v-else>Scheduled Off</span>
                            </div>
                        </div>
                        <i v-if="isCurrentShiftSelected(opt.id || opt.value)" class="mdi mdi-check text-blue-600 dark:text-blue-400 text-base shrink-0 font-black"></i>
                    </button>

                    <div v-if="filteredShifts.length === 0" class="py-4 text-center">
                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">No shifts match</p>
                        <p class="text-[10px] text-slate-400">Try searching another term</p>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';
import { useToast } from 'vue-toastification';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useMyTeamApi } from '@/src/module/manager/myteam/api/myteam.api';
import { formatTimeDisplay } from '../../utils/timekeeping_applications.utils';

const props = defineProps<{
    startDate: string;
    endDate: string;
    isManager?: boolean;
    currentEmployee?: any;
    options?: any;
}>();

const emit = defineEmits<{
    (e: 'update:data', val: any[]): void;
    (e: 'update:valid', val: boolean): void;
}>();

const toast = useToast();
const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();

const isGenerating = ref(false);
const generatedEvents = ref<any[]>([]);
const apiShiftOptions = ref<any[]>([]);
const newShift = ref('');

// Shift Dropdown Anchored State
const activeDropdownId = ref<number | 'bulk' | null>(null);
const activeDropdownTargetEl = ref<HTMLElement | null>(null);
const shiftDropdownSearch = ref('');
const dropdownStyle = ref<Record<string, string>>({});
const dropdownRef = ref<HTMLElement | null>(null);
const dropdownSearchInput = ref<HTMLInputElement | null>(null);

const configuredCount = computed(() => generatedEvents.value.filter((e) => e.newshift).length);
const configuredPercent = computed(() => {
    if (!generatedEvents.value.length) return 0;
    return Math.round((configuredCount.value / generatedEvents.value.length) * 100);
});

const isFormValid = computed(() => {
    return generatedEvents.value.length > 0 && generatedEvents.value.every((ev) => !!ev.newshift);
});

// Normalized Shift Options with rich time & code data
const normalizedShiftOptions = computed<any[]>(() => {
    const rawList = apiShiftOptions.value.length
        ? apiShiftOptions.value
        : (props.options?.shift || []);

    return rawList.map((s: any) => {
        const id = s.id ?? s.value ?? s.idshift;
        const name = s.name ?? s.shift ?? s.label ?? `Shift ${id}`;
        const time_in = s.time_in ?? s.stime ?? s.start_time ?? '';
        const time_out = s.time_out ?? s.ftime ?? s.etime ?? s.end_time ?? '';
        const code = s.code ?? s.shift_code ?? '';

        return {
            id,
            value: id,
            name,
            label: (time_in && time_out)
                ? `${name} (${formatTimeDisplay(time_in)} – ${formatTimeDisplay(time_out)})`
                : name,
            time_in,
            time_out,
            code,
        };
    });
});

const filteredShifts = computed(() => {
    const q = shiftDropdownSearch.value.trim().toLowerCase();
    if (!q) return normalizedShiftOptions.value;
    return normalizedShiftOptions.value.filter((opt) => {
        const name = (opt.name || '').toLowerCase();
        const code = (opt.code || '').toLowerCase();
        const inFormatted = formatTimeDisplay(opt.time_in).toLowerCase();
        const outFormatted = formatTimeDisplay(opt.time_out).toLowerCase();
        return name.includes(q) || code.includes(q) || inFormatted.includes(q) || outFormatted.includes(q);
    });
});

function getShiftObj(val: any) {
    if (val === null || val === undefined || val === '') return null;
    return normalizedShiftOptions.value.find((s) => s.id === val || s.id == val || s.value === val || s.name === val) || null;
}

function getShiftLabel(val: any) {
    if (val === null || val === undefined || val === '') return 'Tap to select new shift...';
    const found = getShiftObj(val);
    return found ? found.name : String(val);
}

function getShiftHours(val: any) {
    const found = getShiftObj(val);
    if (!found || (!found.time_in && !found.time_out)) return '';
    const inFormatted = formatTimeDisplay(found.time_in);
    const outFormatted = formatTimeDisplay(found.time_out);
    return `Working Hours: ${inFormatted} – ${outFormatted}`;
}

function isCurrentShiftSelected(shiftId: any): boolean {
    if (activeDropdownId.value === 'bulk') {
        return newShift.value === shiftId || newShift.value == shiftId;
    }
    if (typeof activeDropdownId.value === 'number' && generatedEvents.value[activeDropdownId.value]) {
        const current = generatedEvents.value[activeDropdownId.value].newshift;
        return current === shiftId || current == shiftId;
    }
    return false;
}

function applyBulkShift() {
    if (!newShift.value) return;
    generatedEvents.value.forEach((ev) => {
        ev.newshift = newShift.value;
    });
}

function resetDayShift(idx: number) {
    if (generatedEvents.value[idx]) {
        generatedEvents.value[idx].newshift = null;
    }
}

function updateDropdownPosition(event?: Event) {
    if (activeDropdownId.value === null || !activeDropdownTargetEl.value) return;

    if (event && dropdownRef.value && (dropdownRef.value === event.target || dropdownRef.value.contains(event.target as Node))) {
        return;
    }

    const rect = activeDropdownTargetEl.value.getBoundingClientRect();
    const dropdownWidth = Math.min(Math.max(rect.width, 280), 380);
    const dropdownMaxHeight = 280;
    const windowHeight = window.innerHeight;
    const windowWidth = window.innerWidth;

    let top = rect.bottom + 6;
    if (top + dropdownMaxHeight > windowHeight && rect.top - dropdownMaxHeight > 0) {
        top = rect.top - dropdownMaxHeight - 6;
    }

    let left = rect.left;
    if (left + dropdownWidth > windowWidth - 16) {
        left = windowWidth - dropdownWidth - 16;
    }
    if (left < 16) left = 16;

    dropdownStyle.value = {
        top: `${top}px`,
        left: `${left}px`,
        width: `${dropdownWidth}px`,
    };
}

function toggleShiftDropdown(targetId: number | 'bulk', event: MouseEvent) {
    event.stopPropagation();
    if (activeDropdownId.value === targetId) {
        closeShiftDropdown();
        return;
    }

    activeDropdownId.value = targetId;
    activeDropdownTargetEl.value = event.currentTarget as HTMLElement;
    shiftDropdownSearch.value = '';

    nextTick(() => {
        updateDropdownPosition();
        dropdownSearchInput.value?.focus();
    });
}

function selectShiftForDay(shiftValue: any) {
    if (activeDropdownId.value === 'bulk') {
        newShift.value = shiftValue;
        applyBulkShift();
    } else if (typeof activeDropdownId.value === 'number') {
        if (generatedEvents.value[activeDropdownId.value]) {
            generatedEvents.value[activeDropdownId.value].newshift = shiftValue;
        }
    }
    closeShiftDropdown();
}

function closeShiftDropdown() {
    activeDropdownId.value = null;
    activeDropdownTargetEl.value = null;
    shiftDropdownSearch.value = '';
}

function handleClickOutside(event: MouseEvent) {
    if (activeDropdownId.value === null) return;
    const target = event.target as Node;
    if (dropdownRef.value && dropdownRef.value.contains(target)) return;
    if (activeDropdownTargetEl.value && activeDropdownTargetEl.value.contains(target)) return;
    closeShiftDropdown();
}

async function generateSchedule() {
    if (!props.startDate) return;
    if (props.isManager && !props.currentEmployee) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGenerating.value = true;
    closeShiftDropdown();
    try {
        const payload: any = {
            type: 'cs',
            date: { startDate: props.startDate, endDate: props.endDate || props.startDate },
        };
        if (props.isManager && props.currentEmployee) {
            payload.idacct = props.currentEmployee.id;
            payload.empid = props.currentEmployee.empid;
        }

        const res = props.isManager
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        const rawEvents = res.generated_events || [];
        const dayNames = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

        generatedEvents.value = rawEvents.map((ev: any) => {
            const dateStr = ev.start || ev.date || props.startDate;
            const d = new Date(`${dateStr}T00:00:00`);
            const dayOfWeek = isNaN(d.getDay()) ? 0 : d.getDay();
            const dd = isNaN(d.getDate()) ? dateStr.slice(-2) : String(d.getDate()).padStart(2, '0');
            const isRest = (ev.title || '').toLowerCase().includes('rest') || ev.className === 'bg-success-subtle';
            const isHoliday = ev.h_flag === 1 || !!ev.h_flag;

            return {
                ...ev,
                date: dateStr,
                dayName: dayNames[dayOfWeek],
                dayNumber: dd,
                title: ev.title || (isRest ? 'Rest Day' : 'Work Day'),
                isRestDay: isRest,
                isHoliday: isHoliday,
                holidayTitle: ev.description || (isHoliday ? 'Holiday' : null),
                oldshift: ev.oldshift || ev.idshift || '',
                newshift: ev.newshift || null,
                idpayperiod: ev.idpayperiod,
                start: ev.start || dateStr,
                end: ev.end || dateStr,
            };
        });

        if (res.shifts && Array.isArray(res.shifts) && res.shifts.length) {
            apiShiftOptions.value = res.shifts;
        } else if (props.options?.shift && Array.isArray(props.options.shift) && props.options.shift.length) {
            apiShiftOptions.value = props.options.shift;
        }
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate schedule.');
    } finally {
        isGenerating.value = false;
    }
}

// Watch changes to events and emit update
watch(
    generatedEvents,
    (events) => {
        emit('update:data', events);
        emit('update:valid', isFormValid.value);
    },
    { deep: true }
);

watch(
    () => props.startDate,
    (newVal) => {
        if (newVal) {
            generateSchedule();
        }
    }
);

onMounted(() => {
    window.addEventListener('resize', () => updateDropdownPosition());
    window.addEventListener('scroll', updateDropdownPosition, true);
    document.addEventListener('click', handleClickOutside);

    if (props.startDate) {
        generateSchedule();
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', () => updateDropdownPosition());
    window.removeEventListener('scroll', updateDropdownPosition, true);
    document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
}
.scrollbar::-webkit-scrollbar {
    width: 4px;
}
.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.3);
    border-radius: 10px;
}
</style>
