<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden transition-all duration-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-800/80 border-b border-slate-200/60 dark:border-slate-700">
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            OT Code
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Description
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">
                            Rate Multiplier
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Transaction Class
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Chart of Account
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
                            Status
                        </th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs">
                    <!-- Loading Skeleton -->
                    <tr v-if="isLoading" v-for="i in 5" :key="'skel-' + i" class="animate-pulse">
                        <td class="px-6 py-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-16"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-44"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-12 ml-auto"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-28"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-32"></div></td>
                        <td class="px-6 py-4 text-center"><div class="h-5 bg-slate-200 dark:bg-slate-700 rounded-full w-16 mx-auto"></div></td>
                        <td class="px-6 py-4 text-center"><div class="h-6 bg-slate-200 dark:bg-slate-700 rounded w-16 mx-auto"></div></td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-else-if="items.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <EmptyState
                                title="No Overtime Rates Found"
                                message="There are no overtime rate records matching your search criteria."
                                icon="fa-clock"
                            />
                        </td>
                    </tr>

                    <!-- Table Data Rows -->
                    <tr
                        v-else
                        v-for="item in items"
                        :key="item.id || item.code"
                        class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150"
                    >
                        <!-- Code -->
                        <td class="px-6 py-4 font-mono font-bold text-cyan-600 dark:text-cyan-400">
                            {{ item.code }}
                        </td>

                        <!-- Description -->
                        <td class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">
                            {{ item.desc }}
                        </td>

                        <!-- Rate -->
                        <td class="px-6 py-4 font-mono font-bold text-slate-900 dark:text-white text-right">
                            {{ formatRate(item.rate) }}
                        </td>

                        <!-- Transaction Class -->
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-300">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 font-medium text-[11px]">
                                <i class="fa fa-tag text-[10px] text-cyan-500"></i>
                                {{ item.tclassdesc || item.tclass || 'N/A' }}
                            </span>
                        </td>

                        <!-- Chart of Account -->
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-300">
                            {{ item.coadesc || 'N/A' }}
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 text-center">
                            <StatusBadge :status="getStatusName(item)" />
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button
                                    @click="$emit('edit', item)"
                                    class="p-2 rounded-lg text-slate-400 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 transition-all cursor-pointer"
                                    title="Edit Overtime Rate"
                                >
                                    <i class="fa fa-pencil-alt text-xs"></i>
                                </button>
                                <button
                                    @click="$emit('delete', item.id)"
                                    class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30 transition-all cursor-pointer"
                                    title="Delete Overtime Rate"
                                >
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { OvertimeRateItem } from '../types/types.overtime_rates';

defineProps<{
    items: OvertimeRateItem[];
    isLoading: boolean;
}>();

defineEmits<{
    (e: 'edit', item: OvertimeRateItem): void;
    (e: 'delete', id: number): void;
}>();

function getStatusName(item: OvertimeRateItem): string {
    if (item.statname) return item.statname;
    return item.status === 1 ? 'Active' : 'Disabled';
}

function formatRate(rate: number | string): string {
    const num = typeof rate === 'string' ? parseFloat(rate) : rate;
    if (isNaN(num)) return String(rate);
    return num.toFixed(2) + 'x';
}
</script>
