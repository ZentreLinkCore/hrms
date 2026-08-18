<template>
    <Modal :show="show" dialogClass="max-w-2xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
        <div v-if="leave" class="flex flex-col h-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header (Fixed / Pinned) -->
            <div class="shrink-0 px-6 py-4.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/80 flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200/60 dark:border-teal-900/40 flex items-center justify-center text-teal-600 dark:text-teal-400 text-xl font-bold shrink-0 shadow-2xs">
                        <i class="mdi mdi-hospital-box-outline"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-black text-slate-900 dark:text-white font-mono truncate">
                                {{ leave.docnumber }}
                            </h3>
                            <StatusBadge
                                :status="mapStatusType(leave.status)"
                                :custom-label="leave.status_name"
                            />
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                            Medical leave record and approval matrix details
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-xl hover:bg-slate-200/60 dark:hover:bg-slate-800 cursor-pointer shrink-0"
                    aria-label="Close modal"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Modal Body (Scrollable - modal-dialog-scrollable) -->
            <div class="flex-1 overflow-y-auto p-6 space-y-6 scrollbar-thin">
                <!-- Specification Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Leave Category</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-1">{{ leave.leavetype }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Duration & Day Type</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-1">
                            {{ leave.days }} day(s) &bull; {{ leave.dy_type }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Inclusive Date</p>
                        <p class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 mt-1">{{ leave.date_formatted }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Shift Schedule</p>
                        <p class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 mt-1">
                            {{ leave.lvstart || '08:00 AM' }} - {{ leave.lvend || '05:00 PM' }}
                        </p>
                    </div>
                </div>

                <!-- Reason / Medical Remarks -->
                <div class="space-y-2">
                    <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Reason & Medical Remarks</p>
                    <div class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                        <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-medium" v-html="leave.remarks || 'No reason specified'"></p>
                    </div>
                </div>

                <!-- Supporting Documents / Medical Cert -->
                <div class="space-y-2">
                    <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Medical Certificate / Attachment</p>
                    <div class="p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center text-lg shrink-0">
                                <i class="mdi mdi-file-document-outline"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                                    {{ leave.file ? leave.file : 'No Attachment Provided' }}
                                </p>
                                <p class="text-[10px] text-slate-400 mt-0.5">
                                    {{ leave.file ? 'Physician diagnosis / Medical cert file' : 'No medical certificate uploaded' }}
                                </p>
                            </div>
                        </div>

                        <a
                            v-if="leave.file"
                            :href="'/storage/' + leave.file"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 dark:bg-teal-950/40 hover:bg-teal-100 text-teal-700 dark:text-teal-300 text-xs font-bold transition-colors shrink-0"
                        >
                            <i class="mdi mdi-eye-outline"></i>
                            <span>View Cert</span>
                        </a>
                    </div>
                </div>

                <!-- Approval Matrix & History -->
                <div class="space-y-3">
                    <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Approval Matrix & History</p>
                    <div class="rounded-2xl border border-slate-200/70 dark:border-slate-700 overflow-hidden divide-y divide-slate-100 dark:divide-slate-700/60">
                        <div
                            v-for="(approver, index) in leave.approvers"
                            :key="index"
                            class="flex items-center justify-between gap-3 p-4 bg-white dark:bg-slate-800 hover:bg-slate-50/50 dark:hover:bg-slate-750 transition-colors"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-xl bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0">
                                    {{ approver.order }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                                        {{ approver.approver_name }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">
                                        {{ approver.role || 'Designated Approver' }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <StatusBadge
                                    :status="mapStatusType(approver.status)"
                                    :custom-label="approver.status"
                                />
                                <p v-if="approver.date_approve" class="text-[9px] text-slate-400 font-mono mt-0.5">
                                    {{ formatDateTime(approver.date_approve, "MMM d, yyyy h:mm a") }}
                                </p>
                            </div>
                        </div>

                        <div
                            v-if="!leave.approvers || leave.approvers.length === 0"
                            class="p-6 text-center text-xs text-slate-400"
                        >
                            No approvers assigned to this leave category.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer (Fixed / Pinned) -->
            <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/80 flex items-center justify-end gap-3">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all shadow-2xs cursor-pointer"
                    @click="$emit('print')"
                >
                    <i class="mdi mdi-printer text-slate-400 text-sm"></i>
                    <span>Print Details</span>
                </button>
                <button
                    type="button"
                    class="px-5 py-2 text-xs font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white transition-all shadow-2xs cursor-pointer active:scale-98"
                    @click="$emit('close')"
                >
                    Close
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

defineProps({
    show: { type: Boolean, default: false },
    leave: { type: Object, default: null },
    formatDateTime: { type: Function, required: true },
});

defineEmits(["close", "print"]);

const mapStatusType = (status) => {
    const s = String(status).toLowerCase();
    if (s === "0" || s === "pending") return "pending";
    if (s === "1" || s === "approved") return "approved";
    if (s === "2" || s === "disapproved" || s === "rejected") return "rejected";
    if (s === "3" || s === "canceled" || s === "cancelled") return "cancelled";
    return "pending";
};
</script>
