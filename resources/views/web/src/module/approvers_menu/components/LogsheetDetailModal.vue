<template>
    <Modal :show="show" dialog-class="max-w-lg" @update:show="$emit('update:show', $event)">
        <div v-if="item" class="flex flex-col max-h-[85vh] rounded-2xl overflow-hidden bg-white dark:bg-slate-800 shadow-2xl border border-slate-200/70 dark:border-slate-700/80">
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 dark:bg-violet-950/60 border border-violet-200/60 dark:border-violet-800/40 flex items-center justify-center text-violet-600 dark:text-violet-400">
                        <i class="mdi mdi-clock-check-outline text-xl leading-none"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                            Log Sheet Correction Details
                        </h3>
                        <p class="text-xs font-mono font-medium text-slate-400 dark:text-slate-500">
                            {{ item.docnumber }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all cursor-pointer"
                    @click="$emit('update:show', false)"
                >
                    <i class="mdi mdi-close text-lg leading-none"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <!-- Status Banner -->
                <div
                    class="flex items-center justify-between px-4 py-3 rounded-2xl border"
                    :class="statusBannerStyle"
                >
                    <div class="flex items-center gap-2.5">
                        <i class="mdi text-xl" :class="statusIconStyle"></i>
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">
                                {{ statusLabelText }}
                            </p>
                            <p class="text-[11px] opacity-80">
                                {{ item.pending === 1 ? 'Awaiting supervisor approval' : 'Processed attendance record' }}
                            </p>
                        </div>
                    </div>
                    <StatusBadge :status="statusValue" />
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">
                            Employee
                        </p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white">
                            {{ item.employee }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">
                            Log Date
                        </p>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">
                            {{ formatDate(item.date) }}
                        </p>
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-200/60 dark:border-slate-700/60">
                        <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
                            Actual Time Logs (In / Out)
                        </p>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                            <i class="mdi mdi-clock-outline text-violet-500"></i>
                            <span>{{ item.actuallogs }}</span>
                        </div>
                    </div>
                </div>

                <!-- Remarks / Reason Card -->
                <div class="p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
                    <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
                        Correction Reason / Remarks
                    </p>
                    <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                        {{ item.remarks || 'No remarks provided.' }}
                    </p>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-900/30 shrink-0">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs font-bold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-[0.97] cursor-pointer"
                    @click="$emit('update:show', false)"
                >
                    Close
                </button>

                <template v-if="Number(item.pending) === 1">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200/60 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-bold rounded-xl hover:bg-rose-600 hover:text-white dark:hover:bg-rose-600 transition-all active:scale-[0.97] cursor-pointer"
                        @click="$emit('disapprove', item.id)"
                    >
                        <i class="mdi mdi-close text-sm leading-none"></i>
                        Disapprove
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-500/20 transition-all active:scale-[0.97] cursor-pointer"
                        @click="$emit('approve', item.id)"
                    >
                        <i class="mdi mdi-check text-sm leading-none"></i>
                        Approve Log Sheet
                    </button>
                </template>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { formatDate } from '../composables/useApprovers';
import type { LogsheetApprovalItem } from '../types/types.approvers_menu';

const props = withDefaults(defineProps<{
    show?: boolean;
    item?: LogsheetApprovalItem | null;
}>(), {
    show: false,
    item: null,
});

defineEmits<{
    (e: 'update:show', val: boolean): void;
    (e: 'approve', id: number): void;
    (e: 'disapprove', id: number): void;
}>();

const statusValue = computed(() => {
    const s = Number(props.item?.status);
    if (s === 1) return 'Approved';
    if (s === 2) return 'Rejected';
    return 'Pending';
});

const statusLabelText = computed(() => {
    const s = Number(props.item?.status);
    if (s === 1) return 'Approved Record';
    if (s === 2) return 'Disapproved Record';
    return 'Pending Approval';
});

const statusBannerStyle = computed(() => {
    const s = Number(props.item?.status);
    if (s === 1) return 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-300 dark:border-emerald-800/40';
    if (s === 2) return 'bg-rose-50 text-rose-800 border-rose-200 dark:bg-rose-950/30 dark:text-rose-300 dark:border-rose-800/40';
    return 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/30 dark:text-amber-300 dark:border-amber-800/40';
});

const statusIconStyle = computed(() => {
    const s = Number(props.item?.status);
    if (s === 1) return 'mdi-check-decagram text-emerald-600 dark:text-emerald-400';
    if (s === 2) return 'mdi-close-octagon text-rose-600 dark:text-rose-400';
    return 'mdi-clock-alert-outline text-amber-600 dark:text-amber-400';
});
</script>
