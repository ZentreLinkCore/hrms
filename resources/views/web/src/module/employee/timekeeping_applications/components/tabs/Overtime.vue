<template>
    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-xs space-y-3">
        <!-- Section Header (Mirrors Mobile OvertimeForm.tsx Header) -->
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-7 h-7 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-base"></i>
                </div>
                <div class="min-w-0">
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        Overtime Computation
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        Expected hours beyond regular shift
                    </p>
                </div>
            </div>

            <!-- Refresh Button (Mobile Parity) -->
            <button
                type="button"
                @click="generateOtSchedule"
                :disabled="!startDate || isGeneratingOt"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold transition-all cursor-pointer bg-amber-100/80 hover:bg-amber-200/80 dark:bg-amber-950/50 dark:hover:bg-amber-900/60 text-amber-700 dark:text-amber-300 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <i class="mdi text-xs leading-none" :class="isGeneratingOt ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                <span>{{ isGeneratingOt ? 'Loading...' : 'Refresh' }}</span>
            </button>
        </div>

        <!-- Single-Day Rule Warning Banner (Matches Mobile isOverLimit) -->
        <div
            v-if="totalDays > 1"
            class="flex items-center gap-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-300"
        >
            <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
            <span class="text-[11px] font-semibold">Overtime application is single date only.</span>
        </div>

        <!-- Loading State Skeleton -->
        <div v-if="isGeneratingOt" class="space-y-3 animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/40">
            <div class="flex items-center justify-between">
                <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-md w-32"></div>
                <div class="h-6 bg-slate-200 dark:bg-slate-700 rounded-full w-20"></div>
            </div>
            <div class="h-20 bg-slate-200 dark:bg-slate-700/60 rounded-xl"></div>
        </div>

        <!-- Overtime Metric Card (Matches Mobile OvertimeForm.tsx exactly) -->
        <div
            v-else-if="otSummary && otSummary.otPlanHours >= 1"
            class="p-3.5 rounded-xl border border-amber-200/80 dark:border-amber-800/40 bg-amber-50/60 dark:bg-amber-950/20 space-y-3"
        >
            <!-- Shift Info Header & OT Badge -->
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5 mb-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">
                            Scheduled Shift
                        </span>
                    </div>
                    <p class="text-sm font-extrabold text-slate-900 dark:text-white truncate">
                        {{ otSummary.title || 'Regular Shift' }}
                    </p>
                </div>

                <div class="px-3 py-1 rounded-full bg-amber-100 dark:bg-amber-950/80 border border-amber-300 dark:border-amber-700/60 text-amber-700 dark:text-amber-300 font-extrabold text-xs shadow-2xs shrink-0">
                    +{{ otSummary.otPlanHours.toFixed(1) }}h OT
                </div>
            </div>

            <!-- Formatted OT Window Card (White inner card) -->
            <div class="p-3 rounded-xl border border-amber-100 dark:border-amber-900/30 bg-white dark:bg-slate-900 shadow-2xs space-y-2.5">
                <!-- OT Window Label Row -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <i class="mdi mdi-clock-outline text-amber-600 text-xs"></i>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-200">
                            Overtime Window
                        </span>
                    </div>
                    <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400">
                        {{ otSummary.otPlanHours.toFixed(1) }} hrs duration
                    </span>
                </div>

                <!-- Time Route Display (From Start Time -> To End Time) -->
                <div class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 flex items-center justify-between">
                    <!-- Start / From Time -->
                    <div class="flex-1 text-center min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-0.5">
                            Start Time
                        </p>
                        <p class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white font-mono truncate">
                            {{ formattedStartTime }}
                        </p>
                    </div>

                    <!-- Arrow Connector -->
                    <div class="px-3 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-arrow-right text-lg text-amber-600 dark:text-amber-400 font-bold"></i>
                    </div>

                    <!-- End / Until Time -->
                    <div class="flex-1 text-center min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-0.5">
                            End Time
                        </p>
                        <p class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white font-mono truncate">
                            {{ formattedEndTime }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Threshold alert if below 1 hour -->
            <div
                v-if="otSummary.otPlanHours < 1"
                class="flex items-center gap-2 p-2.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-300 text-[11px] font-semibold"
            >
                <i class="mdi mdi-alert-circle-outline text-sm shrink-0"></i>
                <span>OT must be at least 1 hour beyond regular shift.</span>
            </div>

            <!-- Footnote -->
            <div class="flex items-center gap-1.5 pt-2 border-t border-slate-200/50 dark:border-slate-700/50 text-[11px] text-slate-500 dark:text-slate-400">
                <i class="mdi mdi-information-outline text-xs text-slate-400 shrink-0"></i>
                <span class="truncate">Actual overtime will be verified against biometric logs upon approval.</span>
            </div>
        </div>

        <!-- Overtime Form Unavailable State (Mirrors Mobile FilingApplicationScreen.tsx:446-471) -->
        <div
            v-else
            class="p-6 rounded-xl border border-dashed border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-850/40 flex flex-col items-center justify-center text-center space-y-2"
        >
            <div class="w-11 h-11 rounded-full bg-amber-100 dark:bg-amber-950/50 flex items-center justify-center text-amber-600 dark:text-amber-400 mb-1">
                <i class="mdi mdi-clock-alert-outline text-2xl"></i>
            </div>
            <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                {{ otError || 'No eligible overtime hours detected' }}
            </p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-xs leading-relaxed">
                Overtime filing requires biometric attendance logs or approved attendance adjustments beyond your regular schedule (minimum 1.0 hour).
            </p>
            <button
                type="button"
                @click="generateOtSchedule"
                :disabled="!startDate || isGeneratingOt"
                class="mt-1 px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 dark:bg-amber-950/60 dark:hover:bg-amber-900/60 text-amber-800 dark:text-amber-300 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-2xs"
            >
                <i class="mdi text-xs" :class="isGeneratingOt ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                <span>Recheck Overtime Eligibility</span>
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useMyTeamApi } from '@/src/module/manager/myteam/api/myteam.api';
import { formatOtTimeWithDate, resolveOtDates } from '../../utils/timekeeping_applications.utils';

const props = defineProps<{
    startDate: string;
    endDate: string;
    totalDays: number;
    isManager?: boolean;
    currentEmployee?: any;
}>();

const emit = defineEmits<{
    (e: 'update:data', val: any): void;
    (e: 'update:valid', val: boolean): void;
}>();

const toast = useToast();
const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();

export interface OvertimeSummaryData {
    title: string;
    stime: string;
    etime: string;
    otPlanHours: number;
    isQualified: boolean;
    otStartDate?: string;
    otEndDate?: string;
    idpayperiod?: number;
    idshift?: number;
    dfrom?: string;
    dto?: string;
    reghrs?: number;
    eto_stat?: number;
    rawEvent?: any;
}

const otSummary = ref<OvertimeSummaryData | null>(null);
const isGeneratingOt = ref(false);
const otError = ref('');

const resolvedDates = computed(() => {
    if (!otSummary.value) return { startDate: props.startDate, endDate: props.startDate };
    return resolveOtDates(
        props.startDate,
        otSummary.value.stime,
        otSummary.value.etime,
        otSummary.value.rawEvent?.shift_stime,
        otSummary.value.rawEvent?.shift_ftime,
        otSummary.value.rawEvent?.timein,
        otSummary.value.rawEvent?.date_in,
        otSummary.value.rawEvent?.date_out,
        otSummary.value.otStartDate || otSummary.value.rawEvent?.ot_start_date,
        otSummary.value.otEndDate || otSummary.value.rawEvent?.ot_end_date
    );
});

const formattedStartTime = computed(() => {
    if (!otSummary.value?.stime) return '—';
    return formatOtTimeWithDate(otSummary.value.stime, resolvedDates.value.startDate, props.startDate);
});

const formattedEndTime = computed(() => {
    if (!otSummary.value?.etime) return '—';
    return formatOtTimeWithDate(otSummary.value.etime, resolvedDates.value.endDate, props.startDate);
});

const isFormValid = computed(() => {
    return !!otSummary.value && otSummary.value.otPlanHours >= 1 && props.totalDays <= 1;
});

async function generateOtSchedule() {
    if (!props.startDate) return;
    if (props.isManager && !props.currentEmployee) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingOt.value = true;
    otError.value = '';
    try {
        const payload: any = {
            type: 'ot',
            date: { startDate: props.startDate, endDate: props.startDate },
        };
        if (props.isManager && props.currentEmployee) {
            payload.idacct = props.currentEmployee.id;
            payload.empid = props.currentEmployee.empid;
        }

        const res = props.isManager
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        const genEvents = res?.generated_events;
        const ev = Array.isArray(genEvents) ? genEvents[0] : genEvents;

        if (ev) {
            const stime = ev.stime ? String(ev.stime).substring(0, 5) : '00:00';
            const etime = ev.etime ? String(ev.etime).substring(0, 5) : '00:00';

            let planHours = 0;
            if (stime !== '00:00' && etime !== '00:00' && stime !== etime) {
                const [sh, sm] = stime.split(':').map(Number);
                const [eh, em] = etime.split(':').map(Number);
                let diffMinutes = (eh * 60 + em) - (sh * 60 + sm);
                if (diffMinutes < 0) diffMinutes += 24 * 60;
                planHours = Math.round((diffMinutes / 60) * 10) / 10;
            }

            const isQualified = planHours >= 1;

            const dates = resolveOtDates(
                props.startDate,
                stime,
                etime,
                ev.shift_stime,
                ev.shift_ftime,
                ev.timein,
                ev.date_in,
                ev.date_out,
                ev.ot_start_date,
                ev.ot_end_date
            );

            otSummary.value = {
                title: ev.title || 'Regular Shift',
                stime,
                etime,
                otPlanHours: planHours,
                isQualified,
                otStartDate: dates.startDate,
                otEndDate: dates.endDate,
                idpayperiod: ev.idpayperiod,
                idshift: ev.idshift,
                dfrom: ev.dfrom || props.startDate,
                dto: ev.dto || props.endDate || props.startDate,
                reghrs: ev.reghrs,
                eto_stat: ev.eto_stat,
                rawEvent: ev,
            };

            const payloadData = {
                ...ev,
                title: ev.title || 'Regular Shift',
                stime,
                etime,
                ot_start_date: dates.startDate,
                ot_end_date: dates.endDate,
                formatted_start_time: formatOtTimeWithDate(stime, dates.startDate, props.startDate),
                formatted_end_time: formatOtTimeWithDate(etime, dates.endDate, props.startDate),
                dfrom: ev.dfrom || props.startDate,
                dto: ev.dto || props.endDate || props.startDate,
                reghrs: ev.reghrs || 8,
                idshift: ev.idshift,
                idpayperiod: ev.idpayperiod,
                planhrs: planHours,
            };

            emit('update:data', payloadData);
            emit('update:valid', isQualified && props.totalDays <= 1);
            otError.value = '';
        } else {
            otSummary.value = null;
            emit('update:data', null);
            emit('update:valid', false);
            otError.value = 'No regular shift found for this date to compute overtime.';
        }
    } catch (err: any) {
        otSummary.value = null;
        emit('update:data', null);
        emit('update:valid', false);
        otError.value = err?.response?.data?.message || err?.message || 'Failed to compute overtime schedule.';
    } finally {
        isGeneratingOt.value = false;
    }
}

watch(
    () => isFormValid.value,
    (valid) => {
        emit('update:valid', valid);
    }
);

watch(
    [() => props.startDate, () => props.totalDays, () => props.currentEmployee],
    () => {
        if (props.startDate) {
            generateOtSchedule();
        }
    }
);

onMounted(() => {
    if (props.startDate) {
        generateOtSchedule();
    }
});
</script>
