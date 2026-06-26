<template>
    <div class="flex flex-col h-full">
        <!-- Sub-header: Back + Cancel -->
        <div
            class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-white dark:bg-slate-800 sticky top-0 z-10">
            <button @click="$emit('back-to-list', tabType)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                <i class="mdi mdi-arrow-left text-sm leading-none"></i>
                Back to List
            </button>
            <button v-if="eventDetails.status == 0" @click="$emit('cancel-application', tabType)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800/50 text-rose-600 dark:text-rose-400 text-xs font-semibold rounded-xl hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-all">
                <i class="mdi mdi-trash-can-outline text-sm leading-none"></i>
                Cancel Request
            </button>
        </div>

        <!-- Detail body -->
        <div class="flex-1 overflow-y-auto scrollbar p-5">

            <!-- Skeleton loading state -->
            <div v-if="isLoading" class="space-y-5 animate-pulse">
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-700/60 h-16"></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-5">
                    <div v-for="n in 6" :key="n" class="space-y-2">
                        <div class="h-2.5 bg-slate-100 dark:bg-slate-700/60 rounded-lg w-16"></div>
                        <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-lg w-28"></div>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 dark:border-slate-700/60 grid grid-cols-2 gap-4">
                    <div class="space-y-2"><div class="h-2.5 bg-slate-100 dark:bg-slate-700/60 rounded-lg w-16"></div><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-lg w-24"></div></div>
                    <div class="space-y-2"><div class="h-2.5 bg-slate-100 dark:bg-slate-700/60 rounded-lg w-20"></div><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-lg w-28"></div></div>
                </div>
            </div>

            <div v-else class="space-y-5">
                <!-- Status banner -->
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl border"
                    :class="{
                        'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-700/50': eventDetails.status == 1,
                        'bg-rose-50 border-rose-200 dark:bg-rose-900/20 dark:border-rose-700/50': eventDetails.status == 2,
                        'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-700/50': eventDetails.status == 0 || eventDetails.status == null,
                    }">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                        :class="{
                            'bg-emerald-100 dark:bg-emerald-900/40': eventDetails.status == 1,
                            'bg-rose-100 dark:bg-rose-900/40': eventDetails.status == 2,
                            'bg-amber-100 dark:bg-amber-900/40': eventDetails.status == 0 || eventDetails.status == null,
                        }">
                        <i class="mdi text-xl leading-none"
                            :class="{
                                'mdi-check-circle text-emerald-600 dark:text-emerald-400': eventDetails.status == 1,
                                'mdi-close-circle text-rose-600 dark:text-rose-400': eventDetails.status == 2,
                                'mdi-clock-outline text-amber-600 dark:text-amber-400': eventDetails.status == 0 || eventDetails.status == null,
                            }"></i>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider"
                            :class="{
                                'text-emerald-700 dark:text-emerald-400': eventDetails.status == 1,
                                'text-rose-700 dark:text-rose-400': eventDetails.status == 2,
                                'text-amber-700 dark:text-amber-400': eventDetails.status == 0 || eventDetails.status == null,
                            }">
                            {{ statusLabel(eventDetails.status) }}
                        </p>
                        <p class="text-[10px] mt-0.5"
                            :class="{
                                'text-emerald-600 dark:text-emerald-500': eventDetails.status == 1,
                                'text-rose-600 dark:text-rose-500': eventDetails.status == 2,
                                'text-amber-600 dark:text-amber-500': eventDetails.status == 0 || eventDetails.status == null,
                            }">
                            {{ statusDescription(eventDetails.status) }}
                        </p>
                    </div>
                    <div class="ml-auto text-right">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-0.5">Doc Number</p>
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ eventDetails.docnumber || '—' }}</p>
                    </div>
                </div>

                <!-- Fields grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                    <div v-for="field in visibleFields" :key="field.label">
                        <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">
                            {{ field.label }}
                        </p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                            {{ field.value || '—' }}
                        </p>
                    </div>
                </div>

                <!-- Approver section -->
                <div class="pt-4 border-t border-slate-100 dark:border-slate-700/60">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">
                                {{ approverLabel(eventDetails.status) }}
                            </p>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ eventDetails.approver || '—' }}
                            </p>
                        </div>
                        <div v-if="eventDetails.status != 0 && (eventDetails.date_approve || eventDetails.cancel_at)">
                            <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">
                                Date {{ eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}
                            </p>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at || '—' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Remarks section -->
                <div v-if="eventDetails.remarks"
                    class="p-3.5 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">Remarks</p>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ eventDetails.remarks }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    eventDetails: { type: Object, default: () => ({}) },
    isLoading: { type: Boolean, default: false },
    tabType: { type: String, default: 'cs' },
});
defineEmits(['back-to-list', 'cancel-application']);

const statusLabel = (s) => s == 1 ? 'Approved' : s == 2 ? 'Disapproved' : 'Pending';
const approverLabel = (s) => s == 2 ? 'Disapproved By' : s == 1 ? 'Approved By' : 'Approver';
const statusDescription = (s) => {
    if (s == 1) return 'This application has been approved.';
    if (s == 2) return 'This application was not approved.';
    return 'Waiting for manager review.';
};

// Field map per tab type (excludes remarks & approver — shown separately)
const FIELD_MAP = {
    cs: [
        { label: 'Date', key: 'date' },
        { label: 'Old Shift', key: 'old_shift' },
        { label: 'New Shift', key: 'new_shift' },
    ],
    aa: [
        { label: 'Date', key: 'date' },
        { label: 'Time In', key: 'timein' },
        { label: 'Time Out', key: 'timeout' },
        { label: 'Hours', key: 'hrs' },
    ],
    ot: [
        { label: 'Date', key: 'date' },
        { label: 'Start Time', key: 'stime' },
        { label: 'End Time', key: 'etime' },
        { label: 'Plan Hours', key: 'planhrs' },
    ],
    obt: [
        { label: 'Date', key: 'date' },
        { label: 'OBT Type', key: 'obt_type' },
        { label: 'Hours', key: 'hrs' },
    ],
    leave: [
        { label: 'Date', key: 'date' },
        { label: 'Shift', key: 'shift' },
        { label: 'From', key: 'stime' },
        { label: 'To', key: 'etime' },
        { label: 'Hours', key: 'hrs' },
    ],
};

const visibleFields = computed(() =>
    (FIELD_MAP[props.tabType] || FIELD_MAP.cs).map(f => ({
        label: f.label,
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
