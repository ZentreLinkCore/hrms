<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-60"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Showing
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
                    positions
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-view-list text-sm"></i>
                Table View
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="pl-6 pr-4 py-3 text-left">
                            <span class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-[0.2em]">Position</span>
                        </th>
                        <th class="px-4 py-3 text-left">
                            <span class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-[0.2em]">Business Unit</span>
                        </th>
                        <th class="px-4 py-3 text-center">
                            <span class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-[0.2em]">Status</span>
                        </th>
                        <th class="pl-4 pr-6 py-3 text-right">
                            <span class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-[0.2em]">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr
                        v-for="row in rows"
                        :key="row.posid"
                        class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
                    >
                        <td
                            class="pl-5 pr-4 py-3 whitespace-nowrap border-l-[3px] transition-colors duration-300"
                            :class="row.status === 1 ? 'border-l-sky-500' : 'border-l-rose-400'"
                        >
                            <div class="inline-flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-cyan-600 flex items-center justify-center shadow shadow-sky-500/30 shrink-0">
                                    <i class="mdi mdi-briefcase-outline text-white text-base"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ row.position }}</span>
                            </div>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <div v-if="row.unitname" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 text-xs font-semibold text-slate-600 dark:text-slate-400">
                                <i class="mdi mdi-domain text-sky-400 dark:text-sky-500 text-sm"></i>
                                {{ row.unitname }}
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-sm">—</span>
                        </td>

                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest"
                                :class="
                                    row.status === 1
                                        ? 'bg-teal-500/10 text-teal-700 dark:bg-teal-500/15 dark:text-teal-400'
                                        : 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400'
                                "
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full"
                                    :class="row.status === 1 ? 'bg-teal-500 animate-pulse' : 'bg-rose-400'"
                                ></span>
                                {{ row.status === 1 ? "Active" : "Inactive" }}
                            </span>
                        </td>

                        <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200">
                                <button
                                    type="button"
                                    title="Edit"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-sky-50 dark:hover:bg-sky-950/60 hover:text-sky-600 dark:hover:text-sky-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-sky-200/80 dark:hover:border-sky-800/60 transition-all shadow-sm"
                                    @click="$emit('edit', row)"
                                >
                                    <i class="mdi mdi-pencil text-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    title="Delete"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-rose-200/80 dark:hover:border-rose-800/60 transition-all shadow-sm"
                                    @click="$emit('delete', row.posid)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="!rows?.length">
                        <td colspan="4" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <div class="relative w-20 h-20 rounded-3xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700/80 flex items-center justify-center mb-5 shadow-inner">
                                    <i class="mdi mdi-briefcase-off-outline text-4xl text-slate-400 dark:text-slate-500"></i>
                                    <div class="absolute -top-1.5 -right-1.5 w-7 h-7 rounded-full bg-sky-100 dark:bg-sky-900/50 flex items-center justify-center shadow">
                                        <i class="mdi mdi-close text-sky-500 dark:text-sky-400 text-sm"></i>
                                    </div>
                                </div>
                                <p class="text-base font-black text-slate-700 dark:text-slate-300 tracking-tight">No positions found</p>
                                <p class="text-sm text-slate-400 dark:text-slate-500 mt-1.5 max-w-xs leading-relaxed">
                                    Try adjusting your search or add a new position to get started.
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
defineProps({
    rows: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["edit", "delete"]);
</script>
