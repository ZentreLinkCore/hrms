<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <!-- Table Information Header Bar -->
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/75 dark:bg-slate-900/40 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-70"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Configured Approval Matrix Flows
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-[0.16em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-sitemap text-sm text-emerald-600 dark:text-emerald-400"></i>
                Hierarchy Routing
            </span>
        </div>

        <!-- Scrollable Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse min-w-[1000px] text-sm">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="pl-6 pr-4 py-3.5 text-left w-[180px]">Job Level</th>
                        <th class="px-4 py-3.5 text-left">Approver Flow Chain</th>
                        <th class="px-4 py-3.5 text-left w-[260px]">Positions Covered</th>
                        <th class="px-4 py-3.5 text-center w-[120px]">Status</th>
                        <th class="pl-4 pr-6 py-3.5 text-right w-[100px]">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    <tr
                        v-for="row in rows"
                        :key="row.id"
                        class="group hover:bg-emerald-50/40 dark:hover:bg-emerald-950/15 transition-colors duration-150"
                    >
                        <!-- Job Level -->
                        <td
                            class="pl-6 pr-4 py-4 whitespace-nowrap align-top border-l-[3px] transition-colors duration-200"
                            :class="row.status === 1 ? 'border-l-emerald-500' : 'border-l-rose-400'"
                        >
                            <div class="flex items-center gap-2.5">
                                <div class="w-9.5 h-9.5 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/25 shrink-0">
                                    <i class="mdi mdi-layers-outline text-white text-base"></i>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">{{ row.lvlname }}</span>
                            </div>
                        </td>

                        <!-- Approver Flow Chain -->
                        <td class="px-4 py-4 align-top">
                            <div v-if="row.approver_list?.length" class="flex flex-wrap items-start gap-1.5">
                                <template
                                    v-for="(approver, idx) in row.approver_list.slice().sort((a, b) => a.sort - b.sort)"
                                    :key="approver.id"
                                >
                                    <!-- Connector arrow between steps -->
                                    <div
                                        v-if="idx > 0"
                                        class="flex items-center self-center px-0.5 text-slate-300 dark:text-slate-600"
                                    >
                                        <i class="mdi mdi-chevron-right text-base"></i>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <!-- Approver card -->
                                        <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800/80 rounded-xl px-3 py-2 border border-slate-200/80 dark:border-slate-700/70 shadow-2xs min-w-0 max-w-[200px]">
                                            <!-- Step Sequence Badge -->
                                            <div
                                                class="w-5 h-5 rounded-full flex items-center justify-center text-[9px] font-black text-white shrink-0 shadow-2xs"
                                                :class="getSequenceBadgeClass(approver.sort)"
                                            >
                                                {{ approver.sort }}
                                            </div>

                                            <!-- Avatar -->
                                            <img
                                                :src="getProfileSrc(approver.account?.pic)"
                                                alt=""
                                                class="w-7 h-7 rounded-full ring-2 ring-white dark:ring-slate-700 object-cover shrink-0"
                                            />

                                            <!-- Details -->
                                            <div class="min-w-0">
                                                <p class="text-[9px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-wider leading-none mb-0.5">
                                                    Approver {{ approver.sort }}
                                                </p>
                                                <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate leading-tight">
                                                    {{ approver.account?.approver_name }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Sub-approver card -->
                                        <div
                                            v-for="sub in approver.approver_sub"
                                            :key="sub.id"
                                            class="flex items-center gap-1.5 bg-teal-50/70 dark:bg-teal-950/30 rounded-lg px-2.5 py-1 border border-teal-200/70 dark:border-teal-900/60 max-w-[200px] -mt-0.5 ml-2 shadow-2xs"
                                        >
                                            <i class="mdi mdi-account-switch-outline text-teal-600 dark:text-teal-400 text-xs shrink-0"></i>
                                            <img
                                                :src="getProfileSrc(sub.account?.pic)"
                                                alt=""
                                                class="w-5 h-5 rounded-full ring-1 ring-teal-300 dark:ring-teal-700 object-cover shrink-0"
                                            />
                                            <div class="min-w-0">
                                                <p class="text-[8px] font-black text-teal-700 dark:text-teal-400 uppercase tracking-wider leading-none mb-0.5">
                                                    Sub-Approver
                                                </p>
                                                <p class="text-[10px] font-semibold text-slate-700 dark:text-slate-300 truncate leading-tight">
                                                    {{ sub.account?.approver_name }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div v-else class="flex items-center gap-2 text-slate-400 dark:text-slate-500 py-1">
                                <i class="mdi mdi-account-off-outline text-base"></i>
                                <span class="text-xs italic">No approvers assigned to this level</span>
                            </div>
                        </td>

                        <!-- Positions -->
                        <td class="px-4 py-4 align-top">
                            <div v-if="row.positions?.length" class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="pos in row.positions"
                                    :key="pos.id"
                                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700 shadow-2xs"
                                >
                                    {{ pos.text }}
                                </span>
                            </div>
                            <div v-else class="flex items-center gap-2 text-slate-400 dark:text-slate-500 py-1">
                                <i class="mdi mdi-briefcase-off-outline text-base"></i>
                                <span class="text-xs italic">All positions in level</span>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-4 text-center align-top whitespace-nowrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-2xs"
                                :class="row.status === 1
                                    ? 'bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/80 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300'
                                    : 'bg-rose-50 dark:bg-rose-950/60 border border-rose-200/80 dark:border-rose-800/60 text-rose-700 dark:text-rose-300'
                                "
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full"
                                    :class="row.status === 1 ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"
                                ></span>
                                {{ row.status === 1 ? "Active" : "Inactive" }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="pl-4 pr-6 py-4 text-right align-top whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-all duration-150">
                                <button
                                    type="button"
                                    title="Edit Approver Setup"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('edit', row)"
                                >
                                    <i class="mdi mdi-pencil-outline text-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    title="Delete Approver Setup"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-rose-300 dark:hover:border-rose-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('delete', row.id)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!rows?.length">
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center max-w-sm mx-auto">
                                <div class="relative w-18 h-18 rounded-3xl bg-slate-100 dark:bg-slate-800/80 flex items-center justify-center mb-4 shadow-inner">
                                    <i class="mdi mdi-account-off-outline text-3xl text-slate-400 dark:text-slate-500"></i>
                                </div>
                                <h3 class="text-base font-black text-slate-800 dark:text-slate-200 tracking-tight">No Approver Matrix Configured</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                                    Add an approver setup to configure the multi-level decision routing for this business unit.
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
const SEQUENCE_CLASSES = [
    "bg-gradient-to-br from-emerald-500 to-teal-700",
    "bg-gradient-to-br from-teal-500 to-cyan-700",
    "bg-gradient-to-br from-amber-500 to-orange-600",
    "bg-gradient-to-br from-sky-500 to-blue-700",
    "bg-gradient-to-br from-violet-500 to-purple-700",
];

function getSequenceBadgeClass(sort) {
    const idx = (Number(sort) - 1) % SEQUENCE_CLASSES.length;
    return SEQUENCE_CLASSES[Math.max(0, idx)];
}

defineProps({
    rows: { type: Array, default: () => [] },
    getProfileSrc: { type: Function, required: true },
});

defineEmits(["edit", "delete"]);
</script>

