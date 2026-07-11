<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full border-collapse min-w-[1000px] text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase font-black">
                        <th class="px-6 py-3 text-left w-44">Created at</th>
                        <th class="px-6 py-3 text-left w-40">Module</th>
                        <th class="px-6 py-3 text-left">Description</th>
                        <th class="px-6 py-3 text-center w-32">Action Type</th>
                        <th class="px-6 py-3 text-center w-20">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr
                        v-for="row in data"
                        :key="row.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors group"
                    >
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono">
                            {{ formatDateTime(row.created_at) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="['inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold uppercase', moduleBadge(row.module)]">
                                {{ row.module || 'System' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 max-w-[400px]">
                            <p class="text-slate-900 dark:text-white font-medium" v-html="highlight(row.action)"></p>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span :class="['inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border', badgeClass(row.action_type)]">
                                {{ actionLabel(row.action_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-950/30 transition-all cursor-pointer"
                                @click="$emit('select', row)"
                            >
                                <i class="mdi mdi-eye-outline text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!data || data.length === 0">
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="mdi mdi-database-minus-outline text-3xl text-slate-300 dark:text-slate-600"></i>
                                <span>No transaction logs found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { actionTypeClass, actionTypeLabel, moduleBadgeClass } from '../utils/transaction_logs.utils';

defineProps({
    data: { type: Array, default: () => [] },
    formatDateTime: { type: Function, required: true },
    highlight: { type: Function, required: true },
});

defineEmits(["select"]);

const badgeClass = actionTypeClass;
const actionLabel = actionTypeLabel;
const moduleBadge = moduleBadgeClass;
</script>
