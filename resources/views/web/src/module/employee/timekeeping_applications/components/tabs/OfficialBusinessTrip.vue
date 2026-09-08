<template>
    <div class="space-y-3.5">
        <!-- Main Form Card (Mirrors Mobile OfficialBusinessTripForm) -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-4">
            <!-- Trip Classification -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">
                    Trip Classification
                </label>
                <c-select
                    v-model="obtTripType"
                    :options="obtTripTypeOptions"
                    placeholder="Select Trip Classification..."
                    :searchable="false"
                    class="w-full text-xs font-semibold"
                    control-class="bg-slate-50/80 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl"
                />
            </div>

            <!-- Schedule Header -->
            <div class="flex items-center justify-between gap-3 pt-1">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-7 rounded-full bg-purple-500/15 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-briefcase text-sm leading-none"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white">Itinerary Schedule</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Confirm covered period for each day</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="generateObtSchedule"
                    :disabled="!startDate || isGeneratingObt"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 hover:bg-purple-100 dark:hover:bg-purple-900/40 border border-purple-200/60 dark:border-purple-800/40 transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer shrink-0"
                >
                    <i class="mdi text-xs leading-none" :class="isGeneratingObt ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                    <span>{{ isGeneratingObt ? 'Loading...' : 'Refresh' }}</span>
                </button>
            </div>

            <!-- Empty State -->
            <div
                v-if="!showObtTable || (!obtEvents.length && !isGeneratingObt)"
                class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40"
            >
                <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center mb-2">
                    <i class="mdi mdi-briefcase-search-outline text-xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">No trip schedule yet</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    Pick a date range above to load your itinerary schedule.
                </p>
            </div>

            <!-- Loading State -->
            <div v-else-if="isGeneratingObt" class="space-y-2.5">
                <div v-for="n in 2" :key="n" class="h-20 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
            </div>

            <!-- Day List (Event Cards matching mobile OfficialBusinessTripForm) -->
            <div v-else class="space-y-2.5 max-h-75 overflow-y-auto pr-0.5 scrollbar">
                <div
                    v-for="(ev, idx) in obtEvents"
                    :key="`${ev.date}-${idx}`"
                    class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 space-y-2.5 transition-all"
                >
                    <!-- Row 1: Date & Shift Info -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <div class="w-9 h-9 rounded-lg bg-purple-500/12 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 flex flex-col items-center justify-center shrink-0">
                                <span class="text-[9px] font-bold uppercase leading-none tracking-wider">{{ ev.dayName }}</span>
                                <span class="text-sm font-extrabold leading-tight">{{ ev.dayNumber }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                    {{ ev.title || 'Day Shift' }}
                                </p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                    {{ ev.reghrs }}h standard coverage
                                </p>
                            </div>
                        </div>

                        <div class="px-2.5 py-0.5 rounded-full bg-purple-500/12 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 text-[11px] font-bold shrink-0">
                            {{ (ev.period || 1) === 1 ? 'Whole Day' : 'Half Day' }}
                        </div>
                    </div>

                    <!-- Row 2: Period selection chips -->
                    <div class="flex items-center gap-1.5 pt-2 border-t border-slate-200/60 dark:border-slate-700">
                        <button
                            v-for="p in periodOptions"
                            :key="p.value"
                            type="button"
                            @click="onUpdateEventPeriod(idx, p.value)"
                            :class="[
                                'flex-1 py-1.5 px-2 rounded-lg border text-center text-xs transition-all cursor-pointer',
                                (ev.period || 1) === p.value
                                    ? 'border-purple-500 bg-purple-100/90 dark:bg-purple-950/80 text-purple-700 dark:text-purple-300 font-bold shadow-2xs'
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
    isManager?: boolean;
    currentEmployee?: any;
}>();

const emit = defineEmits<{
    (e: 'update:data', val: { obt_type: string; events: any[] }): void;
    (e: 'update:valid', val: boolean): void;
}>();

const toast = useToast();
const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();

const obtTripType = ref('Client Site Visit');
const obtEvents = ref<any[]>([]);
const isGeneratingObt = ref(false);
const showObtTable = ref(false);

const obtTripTypeOptions = [
    { label: 'Client Site Visit', value: 'Client Site Visit' },
    { label: 'Technical Fieldwork / Inspection', value: 'Technical Fieldwork' },
    { label: 'Official Conference / Summit', value: 'Official Conference' },
    { label: 'Inter-Branch Travel', value: 'Inter-Branch Travel' },
    { label: 'Corporate Training / Seminar', value: 'Training' },
    { label: 'Customer / Client Visit', value: 'Customer / Client Visit' },
    { label: 'Branch / Site Inspection', value: 'Branch / Site Inspection' },
    { label: 'Supplier / Vendor Meeting', value: 'Supplier / Vendor Meeting' },
    { label: 'Court / Legal Appearance', value: 'Court / Legal Appearance' },
    { label: 'Other Official Business', value: 'Other Official Business' },
];

const periodOptions = [
    { label: 'Whole (1.0d)', value: 1 },
    { label: '1st Half (0.5d)', value: 2 },
    { label: '2nd Half (0.5d)', value: 3 },
];

const isFormValid = computed(() => {
    return !!obtTripType.value && obtEvents.value.length > 0 && obtEvents.value.every((ev) => !!ev.period);
});

function onUpdateEventPeriod(idx: number, periodVal: number) {
    const ev = obtEvents.value[idx];
    if (!ev) return;
    ev.period = periodVal;

    const origReghrs = ev.origreghrs || ev.reghrs || 8;
    const origDays = ev.origdays || ev.days || 1;

    if (periodVal === 2) {
        // First Half
        ev.reghrs = origReghrs / 2;
        ev.days = origDays / 2;
        ev.ftime = ev.break ? String(ev.break).substring(0, 5) : (ev.origftime || ev.ftime);
        ev.etime = ev.ftime;
        ev.stime = ev.origstime || ev.stime;
    } else if (periodVal === 3) {
        // Second Half
        ev.reghrs = origReghrs / 2;
        ev.days = origDays / 2;
        ev.stime = ev.break ? String(ev.break).substring(0, 5) : '13:00';
        ev.ftime = ev.origftime || ev.ftime;
        ev.etime = ev.origetime || ev.etime;
    } else {
        // Whole Day
        ev.reghrs = origReghrs;
        ev.days = origDays;
        ev.stime = ev.origstime || ev.stime;
        ev.ftime = ev.origftime || ev.ftime;
        ev.etime = ev.origetime || ev.etime;
    }
}

async function generateObtSchedule() {
    if (!props.startDate) return;
    if (props.isManager && !props.currentEmployee) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingObt.value = true;
    showObtTable.value = true;
    try {
        const payload: any = {
            type: 'obt',
            date: { startDate: props.startDate, endDate: props.endDate || props.startDate },
        };
        if (props.isManager && props.currentEmployee) {
            payload.idacct = props.currentEmployee.id;
            payload.empid = props.currentEmployee.empid;
        }

        const res = props.isManager
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        obtEvents.value = (res.generated_events || []).map((ev: any) => {
            const rawDate = (ev.start || ev.date || '').split('T')[0].split(' ')[0];
            const parts = rawDate.split('-');
            const dayNum = parts.length === 3 ? parts[2].padStart(2, '0') : '';
            return {
                ...ev,
                date: rawDate,
                dayName: dayNameOf(rawDate),
                dayNumber: dayNum,
                origdays: ev.days || 1,
                origreghrs: ev.reghrs || 8,
                origstime: ev.stime,
                origftime: ev.ftime,
                origetime: ev.etime,
                period: 1,
            };
        });
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate trip schedule.');
    } finally {
        isGeneratingObt.value = false;
    }
}

watch(
    [obtTripType, obtEvents],
    () => {
        emit('update:data', {
            obt_type: obtTripType.value,
            events: obtEvents.value,
        });
        emit('update:valid', isFormValid.value);
    },
    { deep: true }
);

watch(
    () => props.startDate,
    (newVal) => {
        if (newVal) {
            generateObtSchedule();
        }
    }
);

onMounted(() => {
    if (props.startDate) {
        generateObtSchedule();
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
