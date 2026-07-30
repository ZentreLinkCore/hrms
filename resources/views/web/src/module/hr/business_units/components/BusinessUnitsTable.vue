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
                    Showing
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
                    units
                </p>
            </div>
            <span
                class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-view-list text-sm"></i>
                Table View
            </span>
        </div>

        <!-- Scrollable table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] border-collapse text-sm">

                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="pl-6 pr-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Classification</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Type</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Head</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Location</th>
                        <th
                            class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Status</th>
                        <th
                            class="pl-4 pr-6 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr v-for="row in rows" :key="row.unitid"
                        class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <!-- Classification — left accent via border-l -->
                        <td class="pl-5 pr-4 py-3 whitespace-nowrap border-l-[3px] transition-colors duration-300"
                            :class="row.status === 1 ? 'border-l-teal-500' : 'border-l-rose-400'">
                            <router-link
                                :to="'/hr/business-units/approver-matrix?classification=' + encodeURIComponent(row.name)"
                                class="inline-flex items-center gap-3 group/link">
                                <div
                                    class="relative w-9 h-9 rounded-xl bg-gradient-to-br from-teal-400 to-cyan-600 flex items-center justify-center shadow shadow-teal-500/30 group-hover:shadow-teal-500/50 transition-shadow shrink-0">
                                    <i class="mdi mdi-sitemap text-white text-base"></i>
                                    <div
                                        class="absolute inset-0 rounded-xl bg-white/0 group-hover/link:bg-white/15 transition-colors">
                                    </div>
                                </div>
                                <span
                                    class="text-sm font-bold text-slate-800 dark:text-slate-100 group-hover/link:text-teal-600 dark:group-hover/link:text-teal-400 transition-colors">
                                    {{ row.name }}
                                </span>
                            </router-link>
                        </td>

                        <!-- Type -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span v-if="row.type"
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide"
                                :class="getTypeBadgeClass(row.type)">
                                {{ row.type }}
                            </span>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-sm">—</span>
                        </td>

                        <!-- Head -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div v-if="row.head" class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-full bg-gradient-to-br from-violet-400 to-indigo-500 flex items-center justify-center text-white text-[10px] font-black shadow-sm shrink-0">
                                    {{ getInitials(row.head) }}
                                </div>
                                <span class="text-sm text-slate-700 dark:text-slate-300 font-medium">{{ row.head
                                    }}</span>
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-sm">—</span>
                        </td>

                        <!-- Location -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div v-if="row.location" class="flex items-center gap-1.5">
                                <i class="mdi mdi-map-marker text-teal-400 dark:text-teal-500 text-base shrink-0"></i>
                                <span class="text-sm text-slate-600 dark:text-slate-400">{{ row.location }}</span>
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-sm">—</span>
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-3 text-center whitespace-nowrap">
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
                        <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
                            <div
                                class="inline-flex items-center gap-1.5 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200">
                                <button type="button" title="Edit"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-teal-50 dark:hover:bg-teal-950/60 hover:text-teal-600 dark:hover:text-teal-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-teal-200/80 dark:hover:border-teal-800/60 transition-all shadow-sm"
                                    @click="$emit('edit', row)">
                                    <i class="mdi mdi-pencil text-sm"></i>
                                </button>
                                <button type="button" title="Delete"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-rose-200/80 dark:hover:border-rose-800/60 transition-all shadow-sm"
                                    @click="$emit('delete', row.unitid)">
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!rows?.length">
                        <td colspan="6" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <div
                                    class="relative w-20 h-20 rounded-3xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700/80 flex items-center justify-center mb-5 shadow-inner">
                                    <i class="mdi mdi-domain-off text-4xl text-slate-400 dark:text-slate-500"></i>
                                    <div
                                        class="absolute -top-1.5 -right-1.5 w-7 h-7 rounded-full bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center shadow">
                                        <i class="mdi mdi-close text-rose-500 dark:text-rose-400 text-sm"></i>
                                    </div>
                                </div>
                                <p class="text-base font-black text-slate-700 dark:text-slate-300 tracking-tight">No
                                    business units found</p>
                                <p class="text-sm text-slate-400 dark:text-slate-500 mt-1.5 max-w-xs leading-relaxed">
                                    Try adjusting your filters or add a new unit to get started.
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
    "bg-violet-100 text-violet-700 dark:bg-violet-900/30 dark:text-violet-400",
    "bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400",
    "bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400",
    "bg-fuchsia-100 text-fuchsia-700 dark:bg-fuchsia-900/30 dark:text-fuchsia-400",
    "bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400",
    "bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400",
    "bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400",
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
