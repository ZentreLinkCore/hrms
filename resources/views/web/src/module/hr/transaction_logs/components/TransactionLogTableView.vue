<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full border-collapse min-w-[1000px] text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase font-black">
                        <th class="px-6 py-3.5 text-left w-52">Performed By</th>
                        <th class="px-4 py-3.5 text-left w-36">Action Type</th>
                        <th class="px-4 py-3.5 text-left w-40">Audit Module</th>
                        <th class="px-4 py-3.5 text-left">Action & Description</th>
                        <th class="px-6 py-3.5 text-right w-44">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr
                        v-for="row in data"
                        :key="row.id"
                        @click="$emit('select', row)"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors cursor-pointer group"
                        title="Click to view action details"
                    >
                        <!-- Performed By (First) -->
                        <td class="px-6 py-4 text-left whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="relative flex-shrink-0">
                                    <div
                                        v-if="hasCustomProfile(row.profile || row.pic || row.avatar)"
                                        class="w-8 h-8 rounded-full ring-2 ring-white dark:ring-slate-700 shadow-2xs overflow-hidden"
                                    >
                                        <img
                                            class="w-full h-full object-cover"
                                            :src="getProfileImage(row.profile || row.pic || row.avatar)"
                                            :alt="row.createdby || 'Profile'"
                                        />
                                    </div>
                                    <div
                                        v-else
                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs"
                                    >
                                        {{ getInitials(row.createdby) || 'SY' }}
                                    </div>
                                </div>
                                <div class="text-left min-w-0">
                                    <p class="font-bold text-slate-800 dark:text-slate-200 leading-tight truncate">{{ row.createdby || 'System' }}</p>
                                    <p class="text-[9px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-0.5">HR Officer</p>
                                </div>
                            </div>
                        </td>

                        <!-- Action Type -->
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span :class="['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border', badgeClass(row.action_type)]">
                                <i :class="actionIcon(row.action_type)" class="text-xs"></i>
                                {{ actionLabel(row.action_type) }}
                            </span>
                        </td>

                        <!-- Audit Module -->
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span :class="['inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase', moduleBadge(row.module)]">
                                {{ row.module || 'System' }}
                            </span>
                        </td>

                        <!-- Action & Description -->
                        <td class="px-4 py-4 max-w-[400px]">
                            <p class="text-slate-900 dark:text-white font-medium leading-relaxed" v-html="highlight(row.action)"></p>
                        </td>

                        <!-- Timestamp (Last) -->
                        <td class="px-6 py-4 text-right whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono text-xs">
                            {{ formatDateTime(row.created_at) }}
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
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import { actionTypeClass, actionTypeLabel, moduleBadgeClass } from '../utils/transaction_logs.utils';

defineProps({
    data: { type: Array, default: () => [] },
    formatDateTime: { type: Function, required: true },
    highlight: { type: Function, required: true },
});

defineEmits(["select"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const badgeClass = actionTypeClass;
const actionLabel = actionTypeLabel;
const moduleBadge = moduleBadgeClass;

const actionIcon = (type) => {
    const t = Number(type);
    if (t === 0) return 'mdi mdi-plus-circle-outline';
    if (t === 1) return 'mdi mdi-pencil-outline';
    if (t === 2) return 'mdi mdi-delete-outline';
    return 'mdi mdi-information-outline';
};
</script>
