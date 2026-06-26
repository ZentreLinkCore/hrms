<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
        <div class="p-3 md:p-4 border-b border-slate-100 dark:border-slate-700/60">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 font-medium whitespace-nowrap">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 transition-all outline-none"
                        @change="$emit('update:entriesPerPage', $event.target.value)"
                    >
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                    <span class="text-xs text-slate-500 font-medium whitespace-nowrap">entries</span>
                </div>
                <div class="relative flex-1 max-w-sm">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="search"
                        placeholder="Search log sheets..."
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 transition-all outline-none"
                        @input="$emit('update:searchQuery', $event.target.value)"
                    />
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
                        <th v-for="col in columns" :key="col" class="px-4 py-3 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 text-left whitespace-nowrap">
                            {{ col }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="isLoading" v-for="n in 4" :key="n" class="border-b border-slate-50 dark:border-slate-700/40 animate-pulse">
                        <td v-for="i in columns.length" :key="i" class="px-4 py-3.5">
                            <div class="h-3.5 bg-slate-100 dark:bg-slate-700 rounded-lg" :style="{ width: `${60 + (i * 20) % 60}px` }"></div>
                        </td>
                    </tr>
                    <template v-else-if="items.length">
                        <tr
                            v-for="row in items"
                            :key="row.id"
                            class="border-b border-slate-50 dark:border-slate-700/40 hover:bg-slate-50/60 dark:hover:bg-slate-700/20 transition-colors"
                        >
                            <td class="px-4 py-3.5 text-sm font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">{{ row.docnumber }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-600 dark:text-slate-300">{{ row.employee }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ row.date }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-600 dark:text-slate-300 font-mono text-xs">{{ row.actuallogs }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ row.remarks }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase" :class="statusClass(row.status)">
                                    {{ statusLabel(row.status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-violet-50 dark:bg-violet-900/30 border border-violet-100 dark:border-violet-800/50 text-violet-600 dark:text-violet-400 text-[10px] font-semibold rounded-lg hover:bg-violet-100 transition-all"
                                        @click="$emit('view', row)"
                                    >
                                        <i class="mdi mdi-eye-outline text-sm leading-none"></i>View
                                    </button>
                                    <template v-if="row.pending === 1">
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-100 dark:border-emerald-800/50 text-emerald-600 dark:text-emerald-400 text-[10px] font-semibold rounded-lg hover:bg-emerald-100 transition-all"
                                            @click="$emit('approve', row.id)"
                                        >
                                            <i class="mdi mdi-check text-sm leading-none"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 dark:bg-rose-900/30 border border-rose-100 dark:border-rose-800/50 text-rose-600 dark:text-rose-400 text-[10px] font-semibold rounded-lg hover:bg-rose-100 transition-all"
                                            @click="$emit('disapprove', row.id)"
                                        >
                                            <i class="mdi mdi-close text-sm leading-none"></i>
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td :colspan="columns.length" class="py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center shadow-inner">
                                    <i class="mdi mdi-clock-check-outline text-slate-400 text-2xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No log sheet approvals found</p>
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
    items:          { type: Array, default: () => [] },
    isLoading:      { type: Boolean, default: false },
    searchQuery:    { type: String, default: '' },
    entriesPerPage: { type: String, default: '10' },
});

defineEmits(['update:searchQuery', 'update:entriesPerPage', 'view', 'approve', 'disapprove']);

const columns = ['Doc No.', 'Employee', 'Date', 'Time Logs', 'Reason', 'Status', 'Actions'];

const statusLabel = (s) => (s === 1 ? 'Approved' : s === 2 ? 'Disapproved' : 'Pending');
const statusClass = (s) =>
    s === 1
        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
        : s === 2
            ? 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400'
            : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400';
</script>
