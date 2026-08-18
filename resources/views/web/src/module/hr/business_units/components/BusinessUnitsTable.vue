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
                    Showing
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
                    units
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-[0.16em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-view-list text-sm text-emerald-600 dark:text-emerald-400"></i>
                Units Directory
            </span>
        </div>

        <!-- Scrollable Table Body -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="pl-6 pr-4 py-3.5 text-left">Classification</th>
                        <th class="px-4 py-3.5 text-left">Unit Type</th>
                        <th class="px-4 py-3.5 text-left">Head of Unit</th>
                        <th class="px-4 py-3.5 text-left">Location Site</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="pl-4 pr-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    <tr
                        v-for="row in rows"
                        :key="row.unitid"
                        class="group hover:bg-emerald-50/40 dark:hover:bg-emerald-950/15 transition-colors duration-150"
                    >
                        <!-- Classification Name + Link to Approver Matrix -->
                        <td
                            class="pl-6 pr-4 py-3.5 whitespace-nowrap border-l-[3px] transition-colors duration-200"
                            :class="row.status === 1 ? 'border-l-emerald-500' : 'border-l-rose-400'"
                        >
                            <router-link
                                :to="'/hr/business-units/approver-matrix?classification=' + encodeURIComponent(row.name)"
                                class="inline-flex items-center gap-3 group/link"
                            >
                                <div class="relative w-9.5 h-9.5 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/25 group-hover/link:shadow-md group-hover/link:shadow-emerald-600/35 transition-all shrink-0">
                                    <i class="mdi mdi-sitemap text-white text-base"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover/link:text-emerald-600 dark:group-hover/link:text-emerald-400 transition-colors">
                                        {{ row.name }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 dark:text-slate-500 flex items-center gap-1 group-hover/link:text-emerald-600/80">
                                        <span>Approver Matrix</span>
                                        <i class="mdi mdi-arrow-right text-xs"></i>
                                    </span>
                                </div>
                            </router-link>
                        </td>

                        <!-- Unit Type -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span
                                v-if="row.type"
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide shadow-2xs"
                                :class="getTypeBadgeClass(row.type)"
                            >
                                {{ row.type }}
                            </span>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-xs font-mono">—</span>
                        </td>

                        <!-- Head of Unit -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div v-if="row.head" class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white text-[10px] font-black shadow-xs shrink-0">
                                    {{ getInitials(row.head) }}
                                </div>
                                <span class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 font-semibold">{{ row.head }}</span>
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-xs font-mono">—</span>
                        </td>

                        <!-- Location Site -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div v-if="row.location" class="flex items-center gap-1.5">
                                <i class="mdi mdi-map-marker text-emerald-600 dark:text-emerald-400 text-base shrink-0"></i>
                                <span class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 font-medium">{{ row.location }}</span>
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-xs font-mono">—</span>
                        </td>

                        <!-- Status Badge -->
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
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
                                {{ row.status === 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="pl-4 pr-6 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-all duration-150">
                                <button
                                    type="button"
                                    title="Edit Business Unit"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('edit', row)"
                                >
                                    <i class="mdi mdi-pencil-outline text-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    title="Delete Business Unit"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-rose-300 dark:hover:border-rose-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('delete', row.unitid)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-if="!rows?.length">
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center max-w-sm mx-auto">
                                <div class="relative w-18 h-18 rounded-3xl bg-slate-100 dark:bg-slate-800/80 flex items-center justify-center mb-4 shadow-inner">
                                    <i class="mdi mdi-domain-off text-3xl text-slate-400 dark:text-slate-500"></i>
                                </div>
                                <h3 class="text-base font-black text-slate-800 dark:text-slate-200 tracking-tight">No Business Units Found</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                                    No organizational units match your current search criteria. Try modifying your filter or add a new business unit.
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
const TYPE_COLORS = [
    "bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/50",
    "bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/50",
    "bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/50",
    "bg-amber-50 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/50",
    "bg-sky-50 dark:bg-sky-950/50 text-sky-700 dark:text-sky-300 border border-sky-200/60 dark:border-sky-800/50",
    "bg-violet-50 dark:bg-violet-950/50 text-violet-700 dark:text-violet-300 border border-violet-200/60 dark:border-violet-800/50",
];

function getTypeBadgeClass(type) {
    const hash = [...String(type)].reduce((acc, c) => acc + c.charCodeAt(0), 0);
    return TYPE_COLORS[hash % TYPE_COLORS.length];
}

function getInitials(name) {
    return String(name)
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase() ?? "")
        .join("");
}

defineProps({
    rows: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["edit", "delete"]);
</script>

