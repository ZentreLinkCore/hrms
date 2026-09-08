<template>
    <div class="space-y-3.5">
        <!-- 1. Leave Credit Selector Card (Mirrors Mobile LeaveCreditSelector.tsx) -->
        <div v-if="selectedLeaveCredit"
            class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-3">
            <!-- Top row: Section title + Balance / Status badge -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="mdi mdi-calendar-check text-base text-emerald-600 dark:text-emerald-400"></i>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Leave Type</span>
                </div>
                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full"
                    :class="selectedLeaveCredit.idleave === 3
                        ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-300 dark:border dark:border-amber-700/60'
                        : (selectedLeaveCredit.balance < totalRequestedDays
                            ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-300 dark:border dark:border-rose-700/60'
                            : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300 dark:border dark:border-emerald-700/60')">
                    {{ selectedLeaveCredit.idleave === 3
                        ? 'Unpaid Leave (LWOP)'
                        : (selectedLeaveCredit.balance < totalRequestedDays
                            ? `Shortage (${selectedLeaveCredit.balance}d Left)`
                            : `${selectedLeaveCredit.balance} ${selectedLeaveCredit.balance === 1 ? 'Day' : 'Days'} Available`) }}
                </span>
            </div>

            <!-- Middle row: Leave Name with color dot + Change Button -->
            <div class="flex items-center justify-between pt-0.5">
                <div class="flex items-center gap-2.5 min-w-0 flex-1 mr-3">
                    <span class="w-3 h-3 rounded-full shrink-0"
                        :class="selectedLeaveCredit.idleave === 3 ? 'bg-amber-500' : 'bg-emerald-500'"></span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ selectedLeaveCredit.leavetype }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                            {{ selectedLeaveCredit.idleave === 3
                                ? 'For unpaid absences when leave credits are exhausted'
                                : `Used: ${selectedLeaveCredit.used || 0} · Pending: ${selectedLeaveCredit.pending || 0}` }}
                        </p>
                    </div>
                </div>
                <button type="button" @click="$emit('change-leave-type')"
                    class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline flex items-center gap-1 cursor-pointer shrink-0">
                    <i class="mdi mdi-pencil-outline text-xs"></i> Change Leave Type
                </button>
            </div>

            <!-- Insufficient Balance Warning Banner -->
            <div v-if="selectedLeaveCredit.idleave !== 3 && selectedLeaveCredit.balance < totalRequestedDays"
                class="flex items-center gap-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-300">
                <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
                <span class="text-[11px] font-semibold">
                    Insufficient leave credits. Balance: {{ selectedLeaveCredit.balance }} day(s). Required: {{ totalRequestedDays }} day(s).
                </span>
            </div>
        </div>

        <!-- 2. Leave Breakdown Card (Mirrors Mobile LeaveForm.tsx) -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-4">
            <!-- Header -->
            <div class="flex items-center justify-between gap-3 pt-1">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-7 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-calendar-blank-outline text-sm leading-none"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white">Leave Breakdown</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Confirm covered period for each day</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="generateLeaveSchedule"
                    :disabled="!startDate || isGeneratingLeave"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 border border-emerald-200/60 dark:border-emerald-800/40 transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer shrink-0"
                >
                    <i class="mdi text-xs leading-none" :class="isGeneratingLeave ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                    <span>{{ isGeneratingLeave ? 'Loading...' : 'Refresh' }}</span>
                </button>
            </div>

            <!-- Empty State -->
            <div
                v-if="!showLeaveTable || (!leaveEvents.length && !isGeneratingLeave)"
                class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40"
            >
                <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-2">
                    <i class="mdi mdi-calendar-search text-xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">No leave schedule yet</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    Pick a date range above to load your leave schedule.
                </p>
            </div>

            <!-- Loading State Skeleton -->
            <div v-else-if="isGeneratingLeave" class="space-y-2.5">
                <div v-for="n in 2" :key="n" class="h-20 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
            </div>

            <!-- Day List (Event Cards matching mobile LeaveForm.tsx) -->
            <div v-else class="space-y-2.5 max-h-75 overflow-y-auto pr-0.5 scrollbar">
                <div
                    v-for="(ev, idx) in leaveEvents"
                    :key="`${ev.date}-${idx}`"
                    class="p-3 rounded-xl border space-y-2.5 transition-all"
                    :class="[
                        ev.isHoliday
                            ? 'border-rose-200 dark:border-rose-900/50 bg-rose-50/60 dark:bg-rose-950/30'
                            : (ev.isRestDay
                                ? 'border-slate-200 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/30 opacity-75'
                                : 'border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50')
                    ]"
                >
                    <!-- Row 1: Date & Shift Info -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <!-- Date Box (App Parity) -->
                            <div
                                class="w-9 h-9 rounded-lg flex flex-col items-center justify-center shrink-0"
                                :class="[
                                    ev.isHoliday
                                        ? 'bg-rose-500/15 text-rose-600 dark:text-rose-400'
                                        : (ev.isRestDay
                                            ? 'bg-slate-200 dark:bg-slate-800 text-slate-500 dark:text-slate-400'
                                            : 'bg-emerald-500/12 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400')
                                ]"
                            >
                                <span class="text-[9px] font-bold uppercase leading-none tracking-wider">{{ ev.dayName }}</span>
                                <span class="text-sm font-extrabold leading-tight">{{ ev.dayNumber }}</span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span v-if="ev.isHoliday" class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                        {{ ev.dayName }}, {{ ev.date }}
                                    </p>
                                </div>
                                <p
                                    class="text-[11px] truncate mt-0.5"
                                    :class="ev.isHoliday ? 'text-rose-600 dark:text-rose-400 font-medium' : 'text-slate-500 dark:text-slate-400'"
                                >
                                    {{ ev.isHoliday
                                        ? (ev.holidayTitle || ev.description || 'Declared Holiday')
                                        : (ev.isRestDay
                                            ? 'Rest Day (Excluded)'
                                            : `${ev.title || 'Shift'} (${formatTimeClean(ev.stime)} – ${formatTimeClean(ev.etime)})`) }}
                                </p>
                            </div>
                        </div>

                        <!-- Right Status Badge -->
                        <div v-if="ev.isHoliday" class="px-2.5 py-0.5 rounded-full bg-rose-500/15 text-rose-600 dark:text-rose-400 text-[11px] font-bold shrink-0">
                            Holiday
                        </div>
                        <div v-else-if="!ev.isRestDay" class="px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-[11px] font-bold shrink-0">
                            {{ (ev.period || 1) === 1 ? '1.0 Day' : '0.5 Day' }}
                        </div>
                    </div>

                    <!-- Row 2: Period selection chips (only if working day) -->
                    <div v-if="!ev.isRestDay" class="flex items-center gap-1.5 pt-2 border-t border-slate-200/60 dark:border-slate-700">
                        <button
                            v-for="p in periodOptions"
                            :key="p.value"
                            type="button"
                            @click="onUpdateEventPeriod(idx, p.value)"
                            :class="[
                                'flex-1 py-1.5 px-2 rounded-lg border text-center text-xs transition-all cursor-pointer',
                                (ev.period || 1) === p.value
                                    ? 'border-emerald-500 bg-emerald-100/90 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-bold shadow-2xs'
                                    : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-700/60'
                            ]"
                        >
                            {{ p.label }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useMyTeamApi } from '@/src/module/manager/myteam/api/myteam.api';
import { dayNameOf } from '../../utils/timekeeping_applications.utils';

const props = defineProps<{
    startDate: string;
    endDate: string;
    totalDays: number;
    selectedLeaveCredit?: any;
    isManager?: boolean;
    currentEmployee?: any;
}>();

const emit = defineEmits<{
    (e: 'update:data', val: any[]): void;
    (e: 'update:valid', val: boolean): void;
    (e: 'change-leave-type'): void;
}>();

const toast = useToast();
const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();

const leaveEvents = ref<any[]>([]);
const isGeneratingLeave = ref(false);
const showLeaveTable = ref(false);

const periodOptions = [
    { label: 'Whole (1.0d)', value: 1 },
    { label: '1st Half (0.5d)', value: 2 },
    { label: '2nd Half (0.5d)', value: 3 },
];

function formatTimeClean(t: any): string {
    if (!t) return '08:00';
    const str = String(t).trim();
    if (str.includes(':')) {
        const parts = str.split(':');
        return `${parts[0].padStart(2, '0')}:${parts[1].padStart(2, '0')}`;
    }
    return str;
}

const totalRequestedDays = computed(() => {
    return leaveEvents.value
        .filter((ev) => !ev.isRestDay && ev.idshift !== 1)
        .reduce((sum, ev) => sum + (Number(ev.days) || 1), 0);
});

const isFormValid = computed(() => {
    if (!props.selectedLeaveCredit || !leaveEvents.value.length) return false;
    const workingEvents = leaveEvents.value.filter((ev) => !ev.isRestDay && ev.idshift !== 1);
    if (!workingEvents.length) return false;
    if (props.selectedLeaveCredit.idleave !== 3 && props.selectedLeaveCredit.balance < totalRequestedDays.value) return false;
    return workingEvents.every((ev) => !!ev.period);
});

function onUpdateEventPeriod(index: number, period: number) {
    if (!leaveEvents.value[index]) return;
    const item = leaveEvents.value[index];
    item.period = period;
    const origReghrs = item.origreghrs || item.reghrs || 8;
    const origDays = item.origdays || item.days || 1;

    if (period === 2) {
        // 1st Half
        item.reghrs = origReghrs / 2;
        item.days = origDays / 2;
        item.ftime = item.break ? String(item.break) : item.origftime;
        item.etime = item.ftime;
        item.stime = item.origstime;
    } else if (period === 3) {
        // 2nd Half
        item.reghrs = origReghrs / 2;
        item.days = origDays / 2;
        item.stime = item.break ? String(item.break).substring(0, 5) : '13:00';
        item.ftime = item.origftime;
        item.etime = item.origetime;
    } else {
        // Whole Day
        item.reghrs = origReghrs;
        item.days = origDays;
        item.stime = item.origstime;
        item.etime = item.origetime;
        item.ftime = item.origftime;
    }
}

async function generateLeaveSchedule() {
    if (!props.startDate) return;
    if (props.isManager && !props.currentEmployee) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingLeave.value = true;
    showLeaveTable.value = true;
    try {
        const payload: any = {
            type: 'leave',
            date: { startDate: props.startDate, endDate: props.endDate || props.startDate },
        };
        if (props.isManager && props.currentEmployee) {
            payload.idacct = props.currentEmployee.id;
            payload.empid = props.currentEmployee.empid;
        }

        const res = props.isManager
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        leaveEvents.value = (res.generated_events || []).map((ev: any) => {
            const rawDate = (ev.start || ev.date || '').split('T')[0].split(' ')[0];
            const parts = rawDate.split('-');
            const dayNum = parts.length === 3 ? parts[2].padStart(2, '0') : '';
            const isRest = !!ev.isRestDay || (ev.title && ev.title.toLowerCase().includes('rest')) || ev.idshift === 1;
            const isHol = !!ev.h_flag || ev.h_flag === 1 || !!ev.isHoliday;

            return {
                ...ev,
                date: rawDate,
                dayName: dayNameOf(rawDate),
                dayNumber: dayNum,
                isRestDay: isRest,
                isHoliday: isHol,
                holidayTitle: ev.description || ev.holidayTitle || null,
                origdays: ev.days || 1,
                origreghrs: ev.reghrs || 8,
                origstime: ev.stime,
                origftime: ev.ftime || ev.origftime,
                origetime: ev.etime,
                period: 1,
            };
        });
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate leave schedule.');
    } finally {
        isGeneratingLeave.value = false;
    }
}

watch(
    [leaveEvents, () => props.selectedLeaveCredit],
    () => {
        emit('update:data', leaveEvents.value);
        emit('update:valid', isFormValid.value);
    },
    { deep: true }
);

watch(
    () => props.startDate,
    (newVal) => {
        if (newVal) {
            generateLeaveSchedule();
        }
    }
);

onMounted(() => {
    if (props.startDate) {
        generateLeaveSchedule();
    }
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
