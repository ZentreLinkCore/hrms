<template>
    <div class="rounded-2xl border border-cyan-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
        <!-- Header (Mirrors mobile AttendanceAdjustmentForm header) -->
        <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-cyan-50 dark:border-slate-700 bg-cyan-50/40 dark:bg-slate-800/90">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-900 dark:text-white leading-tight">Time Log Correction</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">Set the actual time in / out for each day</p>
                </div>
            </div>
            <button type="button" @click="generateAaSchedule" :disabled="!startDate || isGeneratingAa"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 hover:bg-cyan-100 dark:hover:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/60 text-xs font-semibold shadow-2xs transition-all shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="mdi text-xs leading-none" :class="isGeneratingAa ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                <span>{{ isGeneratingAa ? 'Loading...' : 'Refresh' }}</span>
            </button>
        </div>

        <div class="p-4">
            <!-- Empty State -->
            <div v-if="!showAaTable || aaEvents.length === 0"
                class="flex flex-col items-center justify-center text-center py-8 px-4 rounded-xl border border-dashed border-cyan-200 dark:border-slate-700 bg-cyan-50/20 dark:bg-slate-850/60">
                <div class="w-10 h-10 rounded-full bg-cyan-100 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mb-2">
                    <i class="mdi mdi-clock-alert-outline text-xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                    {{ isGeneratingAa ? 'Loading schedule preview...' : 'No attendance logs found for selected dates' }}
                </p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-65">
                    {{ isGeneratingAa ? 'Fetching shift records from server...' : 'Pick a date range above, then tap Refresh to preview schedule.' }}
                </p>
            </div>

            <!-- Skeleton Loading -->
            <div v-else-if="isGeneratingAa" class="space-y-3">
                <div v-for="n in 3" :key="n" class="h-28 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
            </div>

            <!-- Day Cards List (Exact layout matching mobile AttendanceAdjustmentForm) -->
            <div v-else class="space-y-3">
                <div v-for="(ev, idx) in aaEvents" :key="`${ev.date || ev.start}-${idx}`"
                    class="rounded-xl border p-3.5 transition-all"
                    :class="ev.isHoliday
                        ? 'border-rose-300 dark:border-rose-900/60 bg-white dark:bg-slate-900/80'
                        : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/80'">
                    
                    <!-- Row 1: Date & Net Hours -->
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <!-- Date Badge -->
                            <div class="w-9.5 h-9.5 rounded-lg flex flex-col items-center justify-center shrink-0 border"
                                :class="ev.isHoliday
                                    ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400'
                                    : 'bg-cyan-50 dark:bg-cyan-950/40 border-cyan-200 dark:border-cyan-900/50 text-cyan-600 dark:text-cyan-400'">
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
                                    {{ ev.isHoliday ? (ev.holidayTitle || 'Holiday') : (ev.title || 'Work Day') }}
                                </span>
                            </div>
                        </div>

                        <!-- Badges: Holiday & Net Hours Pill -->
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span v-if="ev.isHoliday"
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Holiday</span>
                            </span>

                            <!-- Net Hours Pill -->
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold text-cyan-600 dark:text-cyan-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                {{ formatNetHours(ev) }}h Net
                            </span>
                        </div>
                    </div>

                    <!-- Row 2: Selectable Time Inputs -->
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Time In Box -->
                        <div>
                            <label class="text-[11px] font-medium text-slate-500 dark:text-slate-400 block mb-1">Time In</label>
                            <label class="w-full flex items-center h-10.5 px-3 rounded-xl border transition-all cursor-pointer select-none focus-within:ring-2 focus-within:ring-cyan-500/20 focus-within:border-cyan-500"
                                :class="ev.timein
                                    ? 'border-cyan-300 dark:border-cyan-800/80 bg-cyan-50/50 dark:bg-slate-900'
                                    : 'border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 hover:border-cyan-400'">
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <i class="mdi mdi-clock-outline text-sm leading-none shrink-0"
                                        :class="ev.timein ? 'text-cyan-600 dark:text-cyan-400' : 'text-slate-400'"></i>
                                    <input
                                        type="time"
                                        v-model="ev.timein"
                                        class="w-full bg-transparent border-0 p-0 text-xs font-bold font-mono text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-0 cursor-pointer dark:scheme-dark"
                                    />
                                </div>
                            </label>
                        </div>

                        <!-- Time Out Box -->
                        <div>
                            <label class="text-[11px] font-medium text-slate-500 dark:text-slate-400 block mb-1">Time Out</label>
                            <label class="w-full flex items-center h-10.5 px-3 rounded-xl border transition-all cursor-pointer select-none focus-within:ring-2 focus-within:ring-amber-500/20 focus-within:border-amber-500"
                                :class="ev.timeout
                                    ? 'border-amber-300 dark:border-amber-800/80 bg-amber-50/40 dark:bg-slate-900'
                                    : 'border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 hover:border-amber-400'">
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <i class="mdi mdi-clock-outline text-sm leading-none shrink-0"
                                        :class="ev.timeout ? 'text-amber-500' : 'text-slate-400'"></i>
                                    <input
                                        type="time"
                                        v-model="ev.timeout"
                                        class="w-full bg-transparent border-0 p-0 text-xs font-bold font-mono text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-0 cursor-pointer dark:scheme-dark"
                                    />
                                </div>
                            </label>
                        </div>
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

const props = defineProps<{
    startDate: string;
    endDate: string;
    isManager?: boolean;
    currentEmployee?: any;
}>();

const emit = defineEmits<{
    (e: 'update:data', val: any[]): void;
    (e: 'update:valid', val: boolean): void;
}>();

const toast = useToast();
const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();

const aaEvents = ref<any[]>([]);
const isGeneratingAa = ref(false);
const showAaTable = ref(false);

const isFormValid = computed(() => {
    return aaEvents.value.length > 0 && aaEvents.value.every((ev) => !!ev.timein && !!ev.timeout);
});

// Calculates net hours deducting 1-hour lunch break if gross hours > 5 (matching mobile exactly)
function aaHours(ev: any) {
    if (!ev?.timein || !ev?.timeout) return '0.00';
    const [ih, im] = String(ev.timein).split(':').map(Number);
    const [oh, om] = String(ev.timeout).split(':').map(Number);
    if (isNaN(ih) || isNaN(im) || isNaN(oh) || isNaN(om)) return '0.00';
    let total = (oh * 60 + om) - (ih * 60 + im);
    if (total < 0) total += 24 * 60;
    let hours = total / 60;
    if (hours > 5) {
        hours -= 1; // standard 1h lunch deduction
    }
    return hours > 0 ? hours.toFixed(2) : '0.00';
}

function formatNetHours(ev: any) {
    const h = parseFloat(aaHours(ev));
    return isNaN(h) ? '0' : (Number.isInteger(h) ? h.toString() : h.toFixed(1));
}

async function generateAaSchedule() {
    if (!props.startDate) return;
    if (props.isManager && !props.currentEmployee) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingAa.value = true;
    showAaTable.value = true;
    try {
        const payload: any = {
            type: 'aa',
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

        aaEvents.value = rawEvents.map((ev: any) => {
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
                timein: ev.timein ? String(ev.timein).substring(0, 5) : (isRest ? '' : '08:00'),
                timeout: ev.timeout ? String(ev.timeout).substring(0, 5) : (isRest ? '' : '17:00'),
                idpayperiod: ev.idpayperiod,
                idshift: ev.idshift,
                start: ev.start || dateStr,
                end: ev.end || dateStr,
            };
        });
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate attendance adjustment schedule.');
    } finally {
        isGeneratingAa.value = false;
    }
}

watch(
    aaEvents,
    (events) => {
        emit('update:data', events.map((ev) => ({ ...ev, hrs: aaHours(ev) })));
        emit('update:valid', isFormValid.value);
    },
    { deep: true }
);

watch(
    () => props.startDate,
    (newVal) => {
        if (newVal) {
            generateAaSchedule();
        }
    }
);

onMounted(() => {
    if (props.startDate) {
        generateAaSchedule();
    }
});
</script>
