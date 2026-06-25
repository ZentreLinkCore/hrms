<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">

        <!-- Scrollable table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse min-w-[1000px] text-sm">

                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="pl-6 pr-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-[180px]">Job Level</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Approver Flow</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider w-[260px]">Positions</th>
                        <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider w-[120px]">Status</th>
                        <th class="pl-4 pr-6 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-wider w-[100px]">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr v-for="row in rows" :key="row.id"
                        class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <!-- Job Level — left accent -->
                        <td class="pl-5 pr-4 py-3 whitespace-nowrap align-top border-l-[3px] transition-colors duration-300"
                            :class="row.status === 1 ? 'border-l-teal-500' : 'border-l-rose-400'">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center shadow shadow-indigo-500/30 shrink-0">
                                    <i class="mdi mdi-layers-outline text-white text-base"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ row.lvlname }}</span>
                            </div>
                        </td>

                        <!-- Approver Flow -->
                        <td class="px-4 py-3 align-top">
                            <div v-if="row.approver_list?.length" class="flex flex-wrap items-start gap-1">
                                <template
                                    v-for="(approver, idx) in row.approver_list.slice().sort((a, b) => a.sort - b.sort)"
                                    :key="approver.id">
                                    <!-- Connector arrow between approvers -->
                                    <div v-if="idx > 0"
                                        class="flex items-center self-center px-0.5 text-slate-300 dark:text-slate-600">
                                        <i class="mdi mdi-chevron-right text-base"></i>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <!-- Approver card -->
                                        <div
                                            class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl px-2.5 py-2 border border-slate-200/80 dark:border-slate-700/60 min-w-0 max-w-[180px]">
                                            <!-- Sequence badge -->
                                            <div class="w-5 h-5 rounded-full flex items-center justify-center text-[9px] font-black text-white shrink-0 shadow-sm"
                                                :class="getSequenceBadgeClass(approver.sort)">
                                                {{ approver.sort }}
                                            </div>

                                            <!-- Avatar -->
                                            <img :src="getProfileSrc(approver.account?.pic)" alt=""
                                                class="w-7 h-7 rounded-full ring-2 ring-white dark:ring-slate-700 object-cover shrink-0" />

                                            <!-- Name -->
                                            <div class="min-w-0">
                                                <p
                                                    class="text-[10px] font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-wider leading-none mb-0.5">
                                                    Approver {{ approver.sort }}
                                                </p>
                                                <p
                                                    class="text-xs font-semibold text-slate-700 dark:text-slate-300 truncate leading-tight">
                                                    {{ approver.account?.approver_name }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Sub-approver card -->
                                        <div v-for="sub in approver.approver_sub" :key="sub.id"
                                            class="flex items-center gap-1.5 bg-teal-50/50 dark:bg-teal-950/20 rounded-lg px-2 py-1 border border-teal-100 dark:border-teal-900/50 max-w-[180px] -mt-0.5 ml-2">
                                            <i
                                                class="mdi mdi-account-switch-outline text-teal-600 dark:text-teal-400 text-xs shrink-0"></i>
                                            <img :src="getProfileSrc(sub.account?.pic)" alt=""
                                                class="w-5 h-5 rounded-full ring-1 ring-teal-200 dark:ring-teal-800 object-cover shrink-0" />
                                            <div class="min-w-0">
                                                <p
                                                    class="text-[9px] font-black text-teal-600 dark:text-teal-400 uppercase tracking-wider leading-none mb-0.5">
                                                    Sub</p>
                                                <p
                                                    class="text-[10px] font-semibold text-slate-600 dark:text-slate-400 truncate leading-tight">
                                                    {{ sub.account?.approver_name }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div v-else class="flex items-center gap-2 text-slate-400 dark:text-slate-600">
                                <i class="mdi mdi-account-off-outline text-base"></i>
                                <span class="text-xs italic">No approver assigned</span>
                            </div>
                        </td>

                        <!-- Positions -->
                        <td class="px-4 py-3 align-top">
                            <div v-if="row.positions?.length" class="flex flex-wrap gap-1.5">
                                <span v-for="pos in row.positions" :key="pos.id"
                                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-50 dark:bg-indigo-900/25 text-indigo-700 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800/40">
                                    {{ pos.text }}
                                </span>
                            </div>
                            <div v-else class="flex items-center gap-2 text-slate-400 dark:text-slate-600">
                                <i class="mdi mdi-briefcase-off-outline text-base"></i>
                                <span class="text-xs italic">No positions listed</span>
                            </div>
                        </td>

                        <!-- Status -->
                        <td
                            class="px-4 py-3 text-center align-top">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest"
                                :class="row.status === 1
                                    ? 'bg-teal-500/10 text-teal-700 dark:bg-teal-500/15 dark:text-teal-400'
                                    : 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400'
                                    ">
                                <span class="w-1.5 h-1.5 rounded-full"
                                    :class="row.status === 1 ? 'bg-teal-500 animate-pulse' : 'bg-rose-400'"></span>
                                {{ row.status === 1 ? "Active" : "Inactive" }}
                            </span>
                        </td>

                        <!-- Actions — slide-in on hover -->
                        <td
                            class="pl-4 pr-6 py-3 text-right align-top">
                            <div
                                class="inline-flex items-center gap-1.5 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200">
                                <button type="button" title="Edit setup"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 hover:text-indigo-600 dark:hover:text-indigo-400 border border-transparent hover:border-indigo-200/80 dark:hover:border-indigo-800/60 transition-all"
                                    @click="$emit('edit', row)">
                                    <i class="mdi mdi-pencil text-sm"></i>
                                </button>
                                <button type="button" title="Delete"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-transparent hover:border-rose-200/80 dark:hover:border-rose-800/60 transition-all"
                                    @click="$emit('delete', row.id)">
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!rows?.length">
                        <td colspan="5" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <div
                                    class="relative w-20 h-20 rounded-3xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700/80 flex items-center justify-center mb-5 shadow-inner">
                                    <i
                                        class="mdi mdi-account-off-outline text-4xl text-slate-400 dark:text-slate-500"></i>
                                    <div
                                        class="absolute -top-1.5 -right-1.5 w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shadow">
                                        <i class="mdi mdi-close text-indigo-500 dark:text-indigo-400 text-sm"></i>
                                    </div>
                                </div>
                                <p class="text-base font-black text-slate-700 dark:text-slate-300 tracking-tight">No
                                    approver matrices found
                                </p>
                                <p class="text-sm text-slate-400 dark:text-slate-500 mt-1.5 max-w-xs leading-relaxed">
                                    Add an approver setup to configure the approval flow for this business unit.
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
    "bg-gradient-to-br from-teal-400 to-teal-600",
    "bg-gradient-to-br from-indigo-400 to-violet-600",
    "bg-gradient-to-br from-amber-400 to-orange-500",
    "bg-gradient-to-br from-sky-400 to-cyan-500",
    "bg-gradient-to-br from-rose-400 to-pink-600",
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
