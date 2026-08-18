<template>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
            v-for="row in data"
            :key="row.id"
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col hover:shadow-md transition-shadow group overflow-hidden"
        >
            <!-- Card Header -->
            <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between gap-3">
                <span :class="['inline-flex px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider', moduleBadge(row.module)]">
                    {{ row.module || 'System' }}
                </span>
                <span :class="['inline-flex px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border', badgeClass(row.action_type)]">
                    {{ actionLabel(row.action_type) }}
                </span>
            </div>

            <!-- Card Body -->
            <div class="p-4 flex-1 flex flex-col justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-start gap-2.5">
                        <i class="mdi mdi-text-box-search-outline text-slate-400 text-lg mt-0.5 shrink-0"></i>
                        <p class="text-xs text-slate-800 dark:text-slate-200 leading-relaxed font-semibold" v-html="highlight(row.action)"></p>
                    </div>
                </div>

                <div class="text-[10px] text-slate-400 font-mono flex items-center gap-1.5 mt-2 bg-slate-50 dark:bg-slate-900/30 p-2 rounded-lg border border-slate-100 dark:border-slate-800">
                    <i class="mdi mdi-desktop-classic text-xs text-slate-400"></i>
                    <span>IP: {{ row.ip_address || '—' }}</span>
                </div>
            </div>

            <!-- Card Footer -->
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/20 dark:bg-slate-900/10 flex items-center justify-between gap-3 mt-auto">
                <div class="flex items-center gap-2 min-w-0">
                    <!-- User Avatar -->
                    <div class="relative shrink-0">
                        <div
                            v-if="hasCustomProfile(row.profile || row.pic || row.avatar || row.createdby_profile)"
                            class="w-7 h-7 rounded-full ring-2 ring-white dark:ring-slate-700 shadow-2xs overflow-hidden"
                        >
                            <img
                                class="w-full h-full object-cover"
                                :src="getProfileImage(row.profile || row.pic || row.avatar || row.createdby_profile)"
                                :alt="row.createdby || 'Profile'"
                            />
                        </div>
                        <div
                            v-else
                            class="w-7 h-7 rounded-full bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-[10px] shrink-0 shadow-2xs"
                        >
                            {{ getInitials(row.createdby) || 'SY' }}
                        </div>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate leading-tight">
                            {{ row.createdby || 'Unknown' }}
                        </p>
                        <p class="text-[9px] text-slate-400 font-mono mt-0.5">
                            {{ formatDateTime(row.created_at, "MMM d, yyyy h:mm a") }}
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-[10px] font-bold shadow-sm transition-all hover:scale-105 active:scale-95 cursor-pointer shrink-0"
                    @click="$emit('select', row)"
                >
                    Details
                </button>
            </div>
        </div>

        <div v-if="!data || data.length === 0" class="col-span-full py-16 text-center text-sm text-slate-500 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700">
            <i class="mdi mdi-database-minus-outline text-3xl text-slate-300 mb-2 block"></i>
            No transaction logs found matching the filters.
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
</script>
