<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show && leave"
                class="fixed inset-0 z-50 flex justify-end bg-slate-900/40 backdrop-blur-sm"
                @click.self="$emit('close')"
            >
                <transition
                    appear
                    enter-active-class="transition duration-250 ease-out"
                    enter-from-class="translate-x-full"
                    enter-to-class="translate-x-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="translate-x-0"
                    leave-to-class="translate-x-full"
                >
                    <aside
                        v-if="show && leave"
                        class="w-full sm:max-w-xl h-full bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-700 shadow-2xl flex flex-col"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="sick-leave-detail-title"
                    >
                        <div class="shrink-0 px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Document</p>
                                    <h2 id="sick-leave-detail-title" class="text-lg font-black text-slate-900 dark:text-white mt-0.5">
                                        {{ leave.docnumber }}
                                    </h2>
                                    <span
                                        :class="[
                                            'inline-flex mt-2 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border',
                                            statusClass(leave.status),
                                        ]"
                                    >
                                        {{ leave.status_name }}
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0"
                                    aria-label="Close"
                                    @click="$emit('close')"
                                >
                                    <i class="mdi mdi-close text-xl"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto p-5 space-y-5">
                            <!-- Uniform detail grid — labels align, values align -->
                            <section class="grid grid-cols-2 gap-x-4 gap-y-4">
                                <DetailField label="Leave category" :value="leave.leavetype" class="col-span-2 sm:col-span-1" />
                                <DetailField label="Day type" :value="`${leave.dy_type} (${leave.days} day${leave.days > 1 ? 's' : ''})`" class="col-span-2 sm:col-span-1" />
                                <DetailField label="Application date" :value="leave.date_formatted" mono />
                                <DetailField
                                    label="Submitted"
                                    :value="leave.created_at ? formatDateTime(leave.created_at) : 'N/A'"
                                    mono
                                />
                                <DetailField label="Shift start" :value="leave.lvstart || '—'" mono />
                                <DetailField label="Shift end" :value="leave.lvend || '—'" mono />
                            </section>

                            <section class="rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-800/40 p-4">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Reason / remarks</p>
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed" v-html="leave.remarks || 'No reason specified'"></p>
                            </section>

                            <section class="grid grid-cols-2 gap-4">
                                <DetailField label="Attachment">
                                    <template #value>
                                        <span v-if="!leave.file" class="text-sm text-slate-400">None</span>
                                        <a
                                            v-else
                                            :href="'/storage/' + leave.file"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600 dark:text-teal-400 hover:underline"
                                        >
                                            <i class="mdi mdi-paperclip"></i>
                                            View attachment
                                        </a>
                                    </template>
                                </DetailField>
                                <DetailField
                                    v-if="leave.date_approve_formatted"
                                    label="Date approved"
                                    :value="leave.date_approve_formatted"
                                    mono
                                />
                            </section>

                            <section>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">Approval flow</p>
                                <div class="rounded-xl border border-slate-100 dark:border-slate-800 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800">
                                    <div
                                        v-for="(approver, index) in leave.approvers"
                                        :key="index"
                                        class="flex items-center justify-between gap-3 px-4 py-3 bg-white dark:bg-slate-900"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 text-[10px] font-bold text-slate-500 flex items-center justify-center shrink-0">
                                                {{ approver.order }}
                                            </span>
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300 truncate">
                                                {{ approver.approver_name }}
                                            </span>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p :class="['text-xs font-bold', approverClass(approver.status)]">{{ approver.status }}</p>
                                            <p v-if="approver.date_approve" class="text-[10px] text-slate-400 font-mono mt-0.5">
                                                {{ formatDateTime(approver.date_approve, "MMM d, yyyy") }}
                                            </p>
                                        </div>
                                    </div>
                                    <div
                                        v-if="!leave.approvers?.length"
                                        class="px-4 py-6 text-center text-sm text-slate-400"
                                    >
                                        No approvers assigned
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="shrink-0 flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 transition-all"
                                @click="$emit('print')"
                            >
                                <i class="mdi mdi-printer text-slate-400"></i>
                                Print
                            </button>
                            <button
                                type="button"
                                class="px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all"
                                @click="$emit('close')"
                            >
                                Close
                            </button>
                        </div>
                    </aside>
                </transition>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
import DetailField from "./SickLeaveDetailField.vue";
import { approverStatusClass, leaveStatusClass } from '../utils/sick_leave_monitoring.utils';

defineProps({
    show: { type: Boolean, default: false },
    leave: { type: Object, default: null },
    formatDateTime: { type: Function, required: true },
});

defineEmits(["close", "print"]);

const statusClass = leaveStatusClass;
const approverClass = approverStatusClass;
</script>
