<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Info & Header Bar -->
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/40 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Showing <span class="font-bold text-slate-800 dark:text-slate-100">{{ from }}–{{ to }}</span>
                    of <span class="font-bold text-slate-800 dark:text-slate-100">{{ total }}</span> separations
                </p>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-table-headers-eye text-sm text-emerald-600 dark:text-emerald-400"></i>
                <span class="hidden sm:inline">Separation Register</span>
            </div>
        </div>

        <!-- Mouse Drag-to-Scroll Container -->
        <div
            ref="tableContainer"
            class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag">
            <table class="w-full min-w-[1020px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80">
                        <th class="pl-6 pr-4 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Employee
                        </th>
                        <th class="px-4 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Separation Type
                        </th>
                        <th class="px-4 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Timeline
                        </th>
                        <th class="px-4 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Clearance Progress
                        </th>
                        <th class="px-4 py-3.5 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Workflow Status
                        </th>
                        <th class="pl-4 pr-6 py-3.5 text-right text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    <tr
                        v-for="row in rows"
                        :key="row.id"
                        class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">

                        <!-- Employee Info -->
                        <td class="pl-5 pr-4 py-3.5 whitespace-nowrap border-l-[3px]" :class="accentBorder(row.status)">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white text-xs font-black shadow-sm shadow-emerald-500/20 shrink-0">
                                    {{ initials(row.fullname) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                        {{ row.fullname }}
                                    </p>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="font-mono text-[11px] font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/70 px-1.5 py-0.5 rounded flex items-center gap-1 shrink-0">
                                            <i class="mdi mdi-card-account-details-outline text-slate-400"></i>
                                            {{ row.empid }}
                                        </span>
                                        <span class="text-slate-300 dark:text-slate-600">·</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-[200px]">
                                            {{ row.position || "—" }}
                                        </span>
                                        <span class="text-slate-300 dark:text-slate-600">·</span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500 truncate max-w-[150px]">
                                            {{ row.department || "—" }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Separation Type -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold tracking-wide"
                                :class="typeBadge(row.separation_type)">
                                <i :class="['mdi', typeIcon(row.separation_type), 'text-xs']"></i>
                                {{ row.separation_type }}
                            </span>
                        </td>

                        <!-- Timeline -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div class="text-xs space-y-1">
                                <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
                                    <i class="mdi mdi-calendar-end text-slate-400 text-xs"></i>
                                    <span class="text-slate-400 dark:text-slate-500 text-[11px]">Last Day:</span>
                                    <span class="font-semibold">{{ fmt(row.last_working_day) }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
                                    <i class="mdi mdi-calendar-check text-emerald-500 text-xs"></i>
                                    <span class="text-slate-400 dark:text-slate-500 text-[11px]">Effective:</span>
                                    <span class="font-bold text-slate-800 dark:text-slate-100">{{ fmt(row.effective_date) }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Clearance Progress -->
                        <td class="px-4 py-3.5 whitespace-nowrap w-48">
                            <button
                                type="button"
                                class="w-full text-left group/btn p-1.5 -m-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-all cursor-pointer"
                                title="Click to view or sign clearance"
                                @click="$emit('clearance', row)">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 group-hover/btn:text-emerald-600 dark:group-hover/btn:text-emerald-400 transition-colors">
                                        Exit Clearance
                                    </span>
                                    <span
                                        class="text-[10px] font-black px-1.5 py-0.5 rounded tabular-nums"
                                        :class="progress(row).done === progress(row).total && progress(row).total > 0
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                            : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300'">
                                        {{ progress(row).done }}/{{ progress(row).total }} Signed
                                    </span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700/80 overflow-hidden">
                                    <div
                                        class="h-full rounded-full transition-all duration-300"
                                        :class="progress(row).done === progress(row).total && progress(row).total > 0 ? 'bg-emerald-500' : 'bg-amber-500'"
                                        :style="{ width: `${progress(row).total ? (progress(row).done / progress(row).total) * 100 : 0}%` }">
                                    </div>
                                </div>
                            </button>
                        </td>

                        <!-- Status Badge -->
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border transition-all"
                                :class="statusBadgeClass(row.status)">
                                <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(row.status)"></span>
                                {{ row.status }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="pl-4 pr-6 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- Exit Clearance Board -->
                                <button
                                    type="button"
                                    title="Exit Clearance Board"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-200 dark:hover:border-emerald-800 border border-slate-200/80 dark:border-slate-700/60 transition-all hover:scale-105 shadow-2xs cursor-pointer"
                                    @click="$emit('clearance', row)">
                                    <i class="mdi mdi-clipboard-check-outline text-sm"></i>
                                </button>

                                <!-- Approve (Only if Filed) -->
                                <button
                                    v-if="row.status === 'Filed'"
                                    type="button"
                                    title="Approve Separation & Start Clearance"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-teal-50 dark:hover:bg-teal-950/60 hover:text-teal-600 dark:hover:text-teal-400 hover:border-teal-200 dark:hover:border-teal-800 border border-slate-200/80 dark:border-slate-700/60 transition-all hover:scale-105 shadow-2xs cursor-pointer"
                                    @click="$emit('approve', row)">
                                    <i class="mdi mdi-check-decagram-outline text-sm"></i>
                                </button>

                                <!-- Edit -->
                                <button
                                    type="button"
                                    title="Edit Separation Details"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-sky-50 dark:hover:bg-sky-950/60 hover:text-sky-600 dark:hover:text-sky-400 hover:border-sky-200 dark:hover:border-sky-800 border border-slate-200/80 dark:border-slate-700/60 transition-all hover:scale-105 shadow-2xs cursor-pointer"
                                    @click="$emit('edit', row)">
                                    <i class="mdi mdi-pencil-outline text-sm"></i>
                                </button>

                                <!-- Cancel / Delete -->
                                <button
                                    type="button"
                                    title="Cancel Separation"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 hover:border-rose-200 dark:hover:border-rose-800 border border-slate-200/80 dark:border-slate-700/60 transition-all hover:scale-105 shadow-2xs cursor-pointer"
                                    @click="$emit('cancel', row)">
                                    <i class="mdi mdi-close-circle-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-if="!rows?.length">
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-100 dark:border-emerald-900/30 flex items-center justify-center mb-3">
                                    <i class="mdi mdi-account-off-outline text-3xl text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                <h3 class="text-sm font-black text-slate-800 dark:text-slate-200">No separation records found</h3>
                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm">
                                    Try adjusting your search criteria, filter options, or file a new employee separation.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onUnmounted } from "vue";

defineProps({
    rows: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["clearance", "approve", "edit", "cancel"]);

// Mouse Drag-to-Scroll implementation
const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
    if (!tableContainer.value) return;
    const target = e.target;
    if (target.closest("button") || target.closest("a") || target.closest("input") || target.closest("select")) return;

    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;

    window.addEventListener("mousemove", onDragging);
    window.addEventListener("mouseup", stopDrag);
}

function onDragging(e) {
    if (!isDragging || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
    isDragging = false;
    window.removeEventListener("mousemove", onDragging);
    window.removeEventListener("mouseup", stopDrag);
}

onUnmounted(() => {
    stopDrag();
});

function initials(name) {
    return String(name || "").split(/\s+/).slice(0, 2).map((w) => w[0]?.toUpperCase() ?? "").join("");
}

function fmt(d) {
    if (!d) return "—";
    return new Date(d).toLocaleDateString(undefined, { month: "short", day: "numeric", year: "numeric" });
}

function progress(row) {
    const total = row.clearance?.length ?? 0;
    const done = row.clearance?.filter((c) => c.status !== "Pending").length ?? 0;
    return { done, total };
}

const TYPE_STYLES = {
    Resignation: {
        badge: "bg-sky-50 text-sky-700 border-sky-200/60 dark:bg-sky-950/40 dark:text-sky-300 dark:border-sky-800/40 border",
        icon: "mdi-file-document-edit-outline"
    },
    Termination: {
        badge: "bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800/40 border",
        icon: "mdi-alert-octagon-outline"
    },
    Retirement: {
        badge: "bg-indigo-50 text-indigo-700 border-indigo-200/60 dark:bg-indigo-950/40 dark:text-indigo-300 dark:border-indigo-800/40 border",
        icon: "mdi-palm-tree"
    },
    "End of Contract": {
        badge: "bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/40 border",
        icon: "mdi-timer-sand-complete"
    },
    AWOL: {
        badge: "bg-slate-100 text-slate-700 border-slate-300/60 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700 border",
        icon: "mdi-account-question-outline"
    },
};

function typeBadge(t) {
    return TYPE_STYLES[t]?.badge ?? TYPE_STYLES.AWOL.badge;
}

function typeIcon(t) {
    return TYPE_STYLES[t]?.icon ?? "mdi-tag-outline";
}

const STATUS_CONFIG = {
    Filed: {
        badge: "bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/30 dark:text-amber-300 dark:border-amber-800/40",
        dot: "bg-amber-500",
        border: "border-l-amber-400",
    },
    Approved: {
        badge: "bg-sky-50 text-sky-700 border-sky-200/60 dark:bg-sky-950/30 dark:text-sky-300 dark:border-sky-800/40",
        dot: "bg-sky-500",
        border: "border-l-sky-500",
    },
    "For Clearance": {
        badge: "bg-violet-50 text-violet-700 border-violet-200/60 dark:bg-violet-950/30 dark:text-violet-300 dark:border-violet-800/40",
        dot: "bg-violet-500 animate-pulse",
        border: "border-l-violet-400",
    },
    Cleared: {
        badge: "bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/30 dark:text-emerald-300 dark:border-emerald-800/40",
        dot: "bg-emerald-500",
        border: "border-l-emerald-500",
    },
    Endorsed: {
        badge: "bg-teal-50 text-teal-700 border-teal-200/60 dark:bg-teal-950/30 dark:text-teal-300 dark:border-teal-800/40",
        dot: "bg-teal-500",
        border: "border-l-teal-500",
    },
    Completed: {
        badge: "bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/30 dark:text-emerald-300 dark:border-emerald-800/40",
        dot: "bg-emerald-500",
        border: "border-l-emerald-500",
    },
};

function statusBadgeClass(s) {
    return STATUS_CONFIG[s]?.badge ?? "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300";
}

function statusDotClass(s) {
    return STATUS_CONFIG[s]?.dot ?? "bg-slate-400";
}

function accentBorder(s) {
    return STATUS_CONFIG[s]?.border ?? "border-l-slate-300 dark:border-l-slate-600";
}
</script>
