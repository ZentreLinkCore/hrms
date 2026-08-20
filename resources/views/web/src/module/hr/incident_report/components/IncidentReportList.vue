<template>
    <div class="space-y-4">
        <!-- Error State with Retry (AC-31) -->
        <div
            v-if="error"
            class="p-6 bg-rose-50/80 dark:bg-rose-950/30 border border-rose-200/80 dark:border-rose-900/50 rounded-2xl text-center space-y-3"
        >
            <div class="w-12 h-12 rounded-xl bg-rose-100 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400 mx-auto flex items-center justify-center">
                <i class="mdi mdi-alert-circle-outline text-2xl"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-rose-900 dark:text-rose-200">Failed to Load Incident Reports</h3>
                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 max-w-md mx-auto">{{ error }}</p>
            </div>
            <button
                type="button"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition-all active:scale-95 cursor-pointer"
                @click="$emit('retry')"
            >
                <i class="mdi mdi-refresh text-sm"></i>
                <span>Retry Request</span>
            </button>
        </div>

        <!-- Loading skeleton -->
        <TableSkeleton v-else-if="isLoading" :columns="6" :rows="5" :has-avatar="true" />

        <template v-else>
            <!-- Desktop table -->
            <div class="hidden lg:block bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden">
                <!-- Table header strip -->
                <div class="px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Showing
                        <span class="font-semibold text-slate-800 dark:text-white">{{ from }}-{{ to }}</span>
                        of
                        <span class="font-semibold text-slate-800 dark:text-white">{{ total }}</span>
                        reports
                    </p>
                </div>

                <!-- Drag-to-scroll table container -->
                <div
                    ref="tableContainer"
                    class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
                    @mousedown="startDrag"
                >
                    <table class="w-full border-collapse min-w-240">
                        <thead>
                            <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">IR#</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Incident</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Severity</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Assignee</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Reported</th>
                                <th class="px-5 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            <tr
                                v-for="item in incidents"
                                :key="item.id || item.ir_number"
                                class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors cursor-pointer"
                                @click="$emit('select', item)"
                            >
                                <!-- IR Number -->
                                <td class="px-5 py-4">
                                    <code class="text-xs font-bold text-slate-600 dark:text-slate-300 font-mono whitespace-nowrap bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-md">
                                        {{ item.ir_number || item.id }}
                                    </code>
                                </td>

                                <!-- Incident info -->
                                <td class="px-5 py-4 max-w-md">
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0">
                                            <i :class="['mdi text-lg text-slate-500 dark:text-slate-400', categoryIcons[item.category] || 'mdi-clipboard-text-outline']"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors line-clamp-1">
                                                {{ item.title }}
                                            </p>
                                            <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex-wrap">
                                                <span>{{ item.category }}</span>
                                                <span class="text-slate-300 dark:text-slate-600">·</span>
                                                <span v-if="item.subject_fullname" class="font-medium text-slate-700 dark:text-slate-300">
                                                    {{ item.subject_fullname }} ({{ item.subject_unit || item.department || 'General' }})
                                                </span>
                                                <span v-else>{{ item.department || 'General' }}</span>
                                            </div>
                                            <p v-if="item.location" class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5 flex items-center gap-1">
                                                <i class="mdi mdi-map-marker-outline text-xs"></i>
                                                {{ item.location }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Severity badge -->
                                <td class="px-5 py-4">
                                    <span :class="['inline-flex px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider', severityStyles[item.severity] || severityStyles.medium]">
                                        {{ item.severity }}
                                    </span>
                                </td>

                                <!-- Status badge -->
                                <td class="px-5 py-4">
                                    <StatusBadge :status="item.status" :custom-label="formatStatus(item.status)" />
                                </td>

                                <!-- Assignee column (AC-21, AC-22) -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div v-if="item.assignee_fullname" class="flex items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                        <i class="mdi mdi-account-tie text-slate-400 text-sm"></i>
                                        <span>{{ item.assignee_fullname }}</span>
                                    </div>
                                    <span v-else class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500 italic">
                                        <i class="mdi mdi-account-off-outline text-xs"></i>
                                        Unassigned
                                    </span>
                                </td>

                                <!-- Date + reporter -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ formatDate(item.reported_at || item.reportedAt || item.created_at) }}</p>
                                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ item.reported_by || item.reportedBy || 'Unknown' }}</p>
                                </td>

                                <!-- View action -->
                                <td class="px-5 py-4 text-center">
                                    <button
                                        type="button"
                                        class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition-all cursor-pointer"
                                        @click.stop="$emit('select', item)"
                                    >
                                        <i class="mdi mdi-chevron-right text-xl"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Empty state row -->
                            <tr v-if="!incidents.length">
                                <td colspan="7" class="px-5 py-0">
                                    <EmptyState
                                        title="No Incident Reports Found"
                                        description="No incidents match your current search or filter criteria. Try resetting the filters."
                                        icon="mdi-clipboard-alert-outline"
                                        sub-icon="mdi-filter-outline"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile card list -->
            <div class="lg:hidden space-y-3">
                <article
                    v-for="item in incidents"
                    :key="item.id || item.ir_number"
                    class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-xs active:scale-[0.99] transition-transform cursor-pointer"
                    @click="$emit('select', item)"
                >
                    <div class="flex items-start justify-between gap-3 mb-2.5">
                        <code class="text-xs font-bold text-slate-500 dark:text-slate-400 font-mono">{{ item.ir_number || item.id }}</code>
                        <div class="flex gap-1.5 flex-wrap justify-end">
                            <span :class="['px-2 py-0.5 rounded text-[10px] font-bold uppercase', severityStyles[item.severity] || severityStyles.medium]">{{ item.severity }}</span>
                            <StatusBadge :status="item.status" :custom-label="formatStatus(item.status)" />
                        </div>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug mb-1">{{ item.title }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">
                        {{ item.category }} · {{ item.subject_fullname ? `${item.subject_fullname} (${item.department || 'General'})` : (item.department || 'General') }}
                    </p>
                    <div class="flex items-center justify-between text-[11px] text-slate-400 dark:text-slate-500 pt-2 border-t border-slate-100 dark:border-slate-700/60 mt-2">
                        <span>Assignee: <strong class="text-slate-600 dark:text-slate-300 font-semibold">{{ item.assignee_fullname || 'Unassigned' }}</strong></span>
                        <span>{{ formatDate(item.reported_at || item.reportedAt || item.created_at) }}</span>
                    </div>
                </article>

                <!-- Empty state for mobile -->
                <div v-if="!incidents.length">
                    <EmptyState
                        title="No Incident Reports Found"
                        description="No incidents match your current filters."
                        icon="mdi-clipboard-alert-outline"
                    />
                </div>
            </div>
        </template>
    </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import type { IncidentReportItem } from "../types/types.incident_report";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import { CATEGORY_ICONS, SEVERITY_STYLES } from "../utils/incident_report.utils";

defineProps({
    incidents: { type: Array as () => IncidentReportItem[], default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
    isLoading: { type: Boolean, default: false },
    error: { type: String as () => string | null, default: null },
    formatDate: { type: Function, required: true },
    formatStatus: { type: Function, required: true },
});

defineEmits(["select", "retry"]);

const categoryIcons = CATEGORY_ICONS;
const severityStyles = SEVERITY_STYLES;

// Drag-to-scroll logic
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
    if (!tableContainer.value) return;
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;

    const onMove = (e: MouseEvent) => {
        if (!isDragging || !tableContainer.value) return;
        const x = e.pageX - tableContainer.value.offsetLeft;
        tableContainer.value.scrollLeft = scrollLeft - (x - startX);
    };
    const onUp = () => {
        isDragging = false;
        window.removeEventListener("mousemove", onMove);
        window.removeEventListener("mouseup", onUp);
    };
    window.addEventListener("mousemove", onMove);
    window.addEventListener("mouseup", onUp);
}
</script>
