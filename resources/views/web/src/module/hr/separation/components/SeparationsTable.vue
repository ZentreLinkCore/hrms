<template>
    <div
        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Info bar -->
        <div
            class="px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-60"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Showing <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span> separations
                </p>
            </div>
            <span
                class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-account-arrow-right text-sm"></i> Separation Register
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="pl-6 pr-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Employee</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Type</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Timeline</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Clearance</th>
                        <th
                            class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Status</th>
                        <th
                            class="pl-4 pr-6 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr v-for="row in rows" :key="row.id"
                        class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <!-- Employee -->
                        <td class="pl-5 pr-4 py-3 whitespace-nowrap border-l-[3px]" :class="accentBorder(row.status)">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-400 to-cyan-600 flex items-center justify-center text-white text-[11px] font-black shadow shadow-teal-500/30 shrink-0">
                                    {{ initials(row.fullname) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{
                                        row.fullname }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                        <span class="font-mono">{{ row.empid }}</span> · {{ row.position }} · {{
                                        row.department }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <!-- Type -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide"
                                :class="typeBadge(row.separation_type)">
                                {{ row.separation_type }}
                            </span>
                        </td>

                        <!-- Timeline -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="text-[11px] leading-tight">
                                <p class="text-slate-600 dark:text-slate-300"><span
                                        class="text-slate-400 dark:text-slate-500">Last day:</span> <span
                                        class="font-semibold">{{ fmt(row.last_working_day) }}</span></p>
                                <p class="text-slate-600 dark:text-slate-300 mt-0.5"><span
                                        class="text-slate-400 dark:text-slate-500">Effective:</span> <span
                                        class="font-semibold">{{ fmt(row.effective_date) }}</span></p>
                            </div>
                        </td>

                        <!-- Clearance progress -->
                        <td class="px-4 py-3 whitespace-nowrap w-44">
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex-1 h-1.5 rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden min-w-[70px]">
                                    <div class="h-full rounded-full transition-all"
                                        :class="progress(row).done === progress(row).total ? 'bg-emerald-500' : 'bg-teal-500'"
                                        :style="{ width: `${progress(row).total ? (progress(row).done / progress(row).total) * 100 : 0}%` }">
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 tabular-nums">{{
                                    progress(row).done }}/{{ progress(row).total }}</span>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <StatusBadge :status="row.status" />
                        </td>

                        <!-- Actions -->
                        <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" title="Clearance" @click="$emit('clearance', row)"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-teal-50 dark:hover:bg-teal-950/60 hover:text-teal-600 dark:hover:text-teal-400 border border-slate-200/80 dark:border-slate-700/60 transition-all shadow-sm">
                                    <i class="mdi mdi-clipboard-check-outline text-sm"></i>
                                </button>
                                <button v-if="row.status === 'Filed'" type="button" title="Approve"
                                    @click="$emit('approve', row)"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 border border-slate-200/80 dark:border-slate-700/60 transition-all shadow-sm">
                                    <i class="mdi mdi-check-decagram-outline text-sm"></i>
                                </button>
                                <button type="button" title="Edit" @click="$emit('edit', row)"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-sky-50 dark:hover:bg-sky-950/60 hover:text-sky-600 dark:hover:text-sky-400 border border-slate-200/80 dark:border-slate-700/60 transition-all shadow-sm">
                                    <i class="mdi mdi-pencil text-sm"></i>
                                </button>
                                <button type="button" title="Cancel" @click="$emit('cancel', row)"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/60 transition-all shadow-sm">
                                    <i class="mdi mdi-close-circle-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty -->
                    <tr v-if="!rows?.length">
                        <td colspan="6" class="px-6 py-12 text-center">
                            <EmptyState title="No separations found"
                                description="Adjust your filters or file a new separation to get started."
                                icon="mdi mdi-account-off-outline" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
defineProps({
    rows: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});
defineEmits(["clearance", "approve", "edit", "cancel"]);

function initials(name) {
    return String(name).split(/\s+/).slice(0, 2).map((w) => w[0]?.toUpperCase() ?? "").join("");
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
const TYPE = {
    Resignation: "bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400",
    Termination: "bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400",
    Retirement: "bg-violet-100 text-violet-700 dark:bg-violet-900/30 dark:text-violet-400",
    "End of Contract": "bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400",
    AWOL: "bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300",
};
function typeBadge(t) { return TYPE[t] ?? TYPE.AWOL; }


function accentBorder(s) {
    return s === "Completed" || s === "Cleared" || s === "Endorsed" ? "border-l-teal-500" : s === "For Clearance" ? "border-l-amber-400" : "border-l-slate-300 dark:border-l-slate-600";
}
</script>
