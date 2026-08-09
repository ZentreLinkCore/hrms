<template>
    <div class="flex flex-col h-full">

        <!-- Skeleton loading state -->
        <div v-if="isLoading" class="p-5 space-y-5 animate-pulse">
            <div class="h-24 rounded-2xl bg-slate-100 dark:bg-slate-800/60"></div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                <div v-for="n in 6" :key="n" class="h-16 rounded-xl bg-slate-100 dark:bg-slate-800/60"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="h-16 rounded-xl bg-slate-100 dark:bg-slate-800/60"></div>
                <div class="h-16 rounded-xl bg-slate-100 dark:bg-slate-800/60"></div>
            </div>
        </div>

        <template v-else>
            <div class="flex-1 overflow-y-auto scrollbar p-5 space-y-5">
                <!-- Status Hero -->
                <div class="rounded-2xl border p-5" :class="statusTheme.card">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 shadow-sm" :class="statusTheme.iconBg">
                            <i class="mdi text-2xl leading-none" :class="[statusTheme.icon, statusTheme.iconText]"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-black uppercase tracking-wider" :class="statusTheme.text">
                                {{ statusLabel(eventDetails.status) }}
                            </p>
                            <p class="text-xs mt-0.5" :class="statusTheme.subtext">{{ statusDescription(eventDetails.status) }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-1">Doc Number</p>
                            <p class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white/70 dark:bg-slate-900/50 text-xs font-mono font-bold text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-slate-700/60">
                                <i class="mdi mdi-pound text-[10px]"></i>{{ eventDetails.docnumber || '—' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Field Cards -->
                <div>
                    <h4 class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2.5">Application Details</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        <div v-for="field in visibleFields" :key="field.label"
                            class="p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/40">
                            <div class="flex items-center gap-1.5 mb-1">
                                <i class="mdi text-teal-500 dark:text-teal-400 text-sm leading-none" :class="field.icon"></i>
                                <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider truncate">{{ field.label }}</p>
                            </div>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200 truncate">{{ field.value || '—' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Approver / Decision -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900/40 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-500 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-account-check-outline text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">
                                {{ approverLabel(eventDetails.status) }}
                            </p>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200 truncate">{{ eventDetails.approver || '—' }}</p>
                        </div>
                    </div>

                    <div v-if="eventDetails.status != 0 && (eventDetails.date_approve || eventDetails.cancel_at)"
                        class="p-3.5 rounded-xl border flex items-center gap-3"
                        :class="eventDetails.status == 1
                            ? 'border-emerald-200/70 dark:border-emerald-900/50 bg-emerald-50/50 dark:bg-emerald-950/20'
                            : 'border-rose-200/70 dark:border-rose-900/50 bg-rose-50/50 dark:bg-rose-950/20'">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                            :class="eventDetails.status == 1 ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400' : 'bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400'">
                            <i class="mdi text-lg" :class="eventDetails.status == 1 ? 'mdi-calendar-check' : 'mdi-calendar-remove'"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wider mb-0.5"
                                :class="eventDetails.status == 1 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'">
                                Date {{ eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}
                            </p>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200 truncate">
                                {{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at || '—' }}
                            </p>
                        </div>
                    </div>
                    <div v-else class="p-3.5 rounded-xl border border-dashed border-slate-200 dark:border-slate-800 flex items-center gap-3 text-slate-400 dark:text-slate-500">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-timer-sand text-lg"></i>
                        </div>
                        <p class="text-xs font-semibold">Awaiting manager decision</p>
                    </div>
                </div>

                <!-- Remarks -->
                <div v-if="eventDetails.remarks" class="relative p-4 pl-11 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                    <i class="mdi mdi-format-quote-open absolute top-3.5 left-3.5 text-slate-300 dark:text-slate-700 text-lg leading-none"></i>
                    <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">Remarks</p>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">{{ eventDetails.remarks }}</p>
                </div>
            </div>

            <!-- Sticky Cancel Action (pending only) -->
            <div v-if="eventDetails.status == 0" class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80 shrink-0">
                <button @click="$emit('cancel-application', tabType)"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/50 text-rose-600 dark:text-rose-400 text-xs font-bold rounded-xl hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-all active:scale-[0.98]">
                    <i class="mdi mdi-trash-can-outline text-sm leading-none"></i>
                    Cancel This Application
                </button>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    eventDetails: { type: Object, default: () => ({}) },
    isLoading: { type: Boolean, default: false },
    tabType: { type: String, default: 'cs' },
});
defineEmits(['cancel-application']);

const statusLabel = (s) => s == 1 ? 'Approved' : s == 2 ? 'Disapproved' : 'Pending';
const approverLabel = (s) => s == 2 ? 'Disapproved By' : s == 1 ? 'Approved By' : 'Approver';
const statusDescription = (s) => {
    if (s == 1) return 'This application has been approved.';
    if (s == 2) return 'This application was not approved.';
    return 'Waiting for manager review.';
};

const STATUS_THEME = {
    approved: {
        card: 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-700/50',
        iconBg: 'bg-emerald-100 dark:bg-emerald-900/40',
        icon: 'mdi-check-circle',
        iconText: 'text-emerald-600 dark:text-emerald-400',
        text: 'text-emerald-700 dark:text-emerald-400',
        subtext: 'text-emerald-600 dark:text-emerald-500',
    },
    declined: {
        card: 'bg-rose-50 border-rose-200 dark:bg-rose-900/20 dark:border-rose-700/50',
        iconBg: 'bg-rose-100 dark:bg-rose-900/40',
        icon: 'mdi-close-circle',
        iconText: 'text-rose-600 dark:text-rose-400',
        text: 'text-rose-700 dark:text-rose-400',
        subtext: 'text-rose-600 dark:text-rose-500',
    },
    pending: {
        card: 'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-700/50',
        iconBg: 'bg-amber-100 dark:bg-amber-900/40',
        icon: 'mdi-clock-outline',
        iconText: 'text-amber-600 dark:text-amber-400',
        text: 'text-amber-700 dark:text-amber-400',
        subtext: 'text-amber-600 dark:text-amber-500',
    },
};

const statusTheme = computed(() => {
    if (props.eventDetails.status == 1) return STATUS_THEME.approved;
    if (props.eventDetails.status == 2) return STATUS_THEME.declined;
    return STATUS_THEME.pending;
});

// Field map per tab type (excludes remarks & approver — shown separately)
const FIELD_MAP = {
    cs: [
        { label: 'Date', key: 'date', icon: 'mdi-calendar-blank' },
        { label: 'Old Shift', key: 'old_shift', icon: 'mdi-clock-outline' },
        { label: 'New Shift', key: 'new_shift', icon: 'mdi-swap-horizontal' },
    ],
    aa: [
        { label: 'Date', key: 'date', icon: 'mdi-calendar-blank' },
        { label: 'Time In', key: 'timein', icon: 'mdi-login' },
        { label: 'Time Out', key: 'timeout', icon: 'mdi-logout' },
        { label: 'Hours', key: 'hrs', icon: 'mdi-clock-check-outline' },
    ],
    ot: [
        { label: 'Date', key: 'date', icon: 'mdi-calendar-blank' },
        { label: 'Start Time', key: 'stime', icon: 'mdi-clock-start' },
        { label: 'End Time', key: 'etime', icon: 'mdi-clock-end' },
        { label: 'Plan Hours', key: 'planhrs', icon: 'mdi-clock-plus-outline' },
    ],
    obt: [
        { label: 'Date', key: 'date', icon: 'mdi-calendar-blank' },
        { label: 'OBT Type', key: 'obt_type', icon: 'mdi-briefcase-outline' },
        { label: 'Hours', key: 'hrs', icon: 'mdi-clock-check-outline' },
    ],
    leave: [
        { label: 'Date', key: 'date', icon: 'mdi-calendar-blank' },
        { label: 'Shift', key: 'shift', icon: 'mdi-white-balance-sunny' },
        { label: 'From', key: 'stime', icon: 'mdi-clock-start' },
        { label: 'To', key: 'etime', icon: 'mdi-clock-end' },
        { label: 'Hours', key: 'hrs', icon: 'mdi-clock-check-outline' },
    ],
};

const visibleFields = computed(() =>
    (FIELD_MAP[props.tabType] || FIELD_MAP.cs).map(f => ({
        label: f.label,
        icon: f.icon,
        value: props.eventDetails[f.key],
    }))
);
</script>

<style scoped>
.scrollbar { scrollbar-width: thin; scrollbar-color: rgba(99,102,241,0.2) transparent; }
.scrollbar::-webkit-scrollbar { width: 4px; }
.scrollbar::-webkit-scrollbar-track { background: transparent; }
.scrollbar::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.2); border-radius: 10px; }
</style>
