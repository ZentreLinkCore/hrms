<template>
    <Modal :show="!!incident" dialogClass="max-w-3xl" @update:show="$emit('close')">
        <div v-if="incident">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="mdi mdi-clipboard-text-outline text-emerald-600 dark:text-emerald-400 text-xl"></i>
                        <span>{{ incident.ir_number || 'Incident Report' }}</span>
                    </h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ incident.title }}
                    </p>
                </div>
                <button
                    type="button"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto">
                <!-- Status & Severity Summary Card -->
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span :class="['px-2.5 py-1 rounded-lg text-xs font-black uppercase tracking-wider', severityStyles[incident.severity] || severityStyles.medium]">
                                {{ incident.severity }} Severity
                            </span>
                            <StatusBadge :status="incident.status" :custom-label="formatStatus(incident.status)" />
                            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1 rounded-lg border border-emerald-200/60 dark:border-emerald-800/40">
                                {{ incident.category }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Reported <strong>{{ formatDate(incident.reported_at || incident.created_at) }}</strong>
                            <span v-if="incident.reported_by"> by <strong class="text-slate-700 dark:text-slate-300">{{ incident.reported_by }}</strong></span>
                        </div>
                    </div>

                    <!-- Status Transition & Assignee Controls Bar -->
                    <div class="pt-3 border-t border-slate-200/60 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3">
                        <!-- Assignee Control -->
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Assignee:</span>
                            <select
                                v-model="selectedAssigneeId"
                                class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-emerald-500/10"
                            >
                                <option value="">Unassigned</option>
                                <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                    {{ emp.text }}
                                </option>
                            </select>
                            <button
                                v-if="selectedAssigneeId && selectedAssigneeId !== incident.idacct_assignee"
                                type="button"
                                :disabled="isSubmitting"
                                class="px-3 py-1 text-xs font-bold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white disabled:opacity-50 transition-all cursor-pointer"
                                @click="handleAssign"
                            >
                                Save Assignee
                            </button>
                        </div>

                        <!-- Status Change Buttons -->
                        <div v-if="availableTransitions.length" class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Update Status:</span>
                            <button
                                v-for="nextStatus in availableTransitions"
                                :key="nextStatus"
                                type="button"
                                :disabled="isSubmitting"
                                class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all cursor-pointer uppercase"
                                @click="promptTransition(nextStatus)"
                            >
                                → {{ nextStatus }}
                            </button>
                        </div>
                    </div>

                    <!-- Resolution prompt if transitioning to resolved -->
                    <div v-if="pendingStatus === 'resolved'" class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 rounded-xl space-y-2">
                        <label class="block text-xs font-bold text-emerald-800 dark:text-emerald-300">
                            Incident Resolution Summary <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            v-model="resolutionText"
                            rows="2"
                            required
                            placeholder="Detail the corrective actions taken, root cause resolution, and preventive measures…"
                            class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-900 border border-emerald-300 dark:border-emerald-700 rounded-lg text-slate-800 dark:text-slate-200"
                        ></textarea>
                        <div class="flex justify-end gap-2">
                            <button
                                type="button"
                                class="px-3 py-1 text-xs rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 cursor-pointer"
                                @click="pendingStatus = null"
                            >
                                Cancel
                            </button>
                            <button
                                type="button"
                                :disabled="!resolutionText.trim() || isSubmitting"
                                class="px-3.5 py-1 text-xs font-bold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white disabled:opacity-50 cursor-pointer"
                                @click="confirmTransition"
                            >
                                Resolve Incident
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Particulars Key-Value Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subject Employee</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-white mt-1">
                            {{ incident.subject_fullname || 'Site-wide / None' }}
                        </p>
                        <p v-if="incident.subject_empid" class="text-[11px] text-slate-500 font-mono">{{ incident.subject_empid }} · {{ incident.subject_position || 'Staff' }}</p>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Department / Unit</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-white mt-1">
                            {{ incident.subject_unit || incident.department || 'General' }}
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Location</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-white mt-1">
                            {{ incident.location || 'General Workplace' }}
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Occurred Date & Time</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-white mt-1">
                            {{ formatDate(incident.occurred_at || incident.reported_at) }}
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Investigating Officer</p>
                        <p class="text-xs font-bold text-slate-800 dark:text-white mt-1">
                            {{ incident.assignee_fullname || 'Unassigned' }}
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Current Status</p>
                        <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase mt-1">
                            {{ incident.status }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">
                        Incident Description & Notes
                    </h3>
                    <div class="p-3.5 rounded-xl bg-slate-50/90 dark:bg-slate-900/60 border border-slate-200/70 dark:border-slate-700/70 text-xs text-slate-700 dark:text-slate-200 whitespace-pre-wrap leading-relaxed">
                        {{ incident.description || "No full narrative description provided for this incident report." }}
                    </div>
                </div>

                <!-- Resolution summary if already resolved/closed -->
                <div v-if="incident.resolution" class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/70 dark:border-emerald-800/60 text-xs">
                    <h3 class="text-[11px] font-bold text-emerald-800 dark:text-emerald-300 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                        <i class="mdi mdi-check-decagram-outline"></i>
                        Closure & Resolution Narrative
                    </h3>
                    <p class="text-slate-700 dark:text-slate-300">{{ incident.resolution }}</p>
                    <p v-if="incident.resolved_at" class="text-[10px] text-emerald-600 dark:text-emerald-400 mt-1">
                        Resolved at {{ formatDate(incident.resolved_at) }}
                    </p>
                </div>

                <!-- Involved Parties / Witnesses list -->
                <div v-if="incident.parties && incident.parties.length">
                    <h3 class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">
                        Involved Parties & Witnesses ({{ incident.parties.length }})
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div
                            v-for="party in incident.parties"
                            :key="party.id || party.name"
                            class="p-2.5 rounded-xl bg-white dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700 flex items-center gap-2.5"
                        >
                            <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 flex items-center justify-center text-xs shrink-0 font-bold">
                                {{ party.role.charAt(0) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 dark:text-white truncate">
                                    {{ party.fullname || party.name }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ party.role }} <span v-if="party.unit">· {{ party.unit }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action & Investigation Trail (Child Component) -->
                <IncidentActionTrail
                    :actions="incident.actions || []"
                    :is-submitting="isSubmitting"
                    @log-action="$emit('log-action', $event)"
                />
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50/50 dark:bg-slate-800/40">
                <button
                    type="button"
                    class="px-4 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="$emit('close')"
                >
                    Close Dialog
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from "vue";
import Modal from "@/src/components/Modal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import IncidentActionTrail from "./IncidentActionTrail.vue";
import type { IncidentReportItem, FilterOption, IncidentStatus } from "../types/types.incident_report";
import { SEVERITY_STYLES, ALLOWED_TRANSITIONS } from "../utils/incident_report.utils";

const props = defineProps({
    incident: { type: Object as () => IncidentReportItem | null, default: null },
    isSubmitting: { type: Boolean, default: false },
    employees: { type: Array as () => FilterOption[], default: () => [] },
    formatDate: { type: Function, required: true },
    formatStatus: { type: Function, required: true },
});

const emit = defineEmits(["close", "assign", "transition", "log-action"]);

const severityStyles = SEVERITY_STYLES;
const selectedAssigneeId = ref<number | string>("");
const pendingStatus = ref<IncidentStatus | null>(null);
const resolutionText = ref("");

watch(
    () => props.incident,
    (inc) => {
        if (inc) {
            selectedAssigneeId.value = inc.idacct_assignee || "";
            pendingStatus.value = null;
            resolutionText.value = inc.resolution || "";
        }
    },
    { immediate: true }
);

const availableTransitions = computed(() => {
    if (!props.incident) return [];
    return ALLOWED_TRANSITIONS[props.incident.status] || [];
});

function handleAssign() {
    if (!props.incident || !selectedAssigneeId.value) return;
    emit("assign", { idacct: selectedAssigneeId.value });
}

function promptTransition(status: IncidentStatus) {
    if (status === "resolved") {
        pendingStatus.value = "resolved";
    } else {
        emit("transition", { status });
    }
}

function confirmTransition() {
    if (!pendingStatus.value) return;
    emit("transition", {
        status: pendingStatus.value,
        resolution: resolutionText.value.trim() || undefined,
    });
    pendingStatus.value = null;
}
</script>
