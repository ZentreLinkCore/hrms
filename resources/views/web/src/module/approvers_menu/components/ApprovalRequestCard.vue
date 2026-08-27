<template>
    <div
        class="group p-5 border-b border-slate-100 dark:border-slate-700/60 last:border-b-0 hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-all duration-200"
        :class="{ 'bg-teal-50/40 dark:bg-teal-950/20': item.selected }"
    >
        <div class="flex items-start gap-3 sm:gap-4">
            <!-- Checkbox / Lock -->
            <div class="pt-1 shrink-0 w-6 flex items-center justify-center">
                <template v-if="item.pay_period_status === 1">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-400" title="Locked Pay Period">
                        <i class="mdi mdi-lock text-sm"></i>
                    </span>
                </template>
                <template v-else-if="item.pending === 1">
                    <input
                        v-model="item.selected"
                        type="checkbox"
                        class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500/30 cursor-pointer"
                        @change="$emit('selection-change')"
                    />
                </template>
                <template v-else>
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-check text-sm"></i>
                    </span>
                </template>
            </div>

            <!-- Avatar + Content -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-col lg:flex-row lg:items-start gap-4">
                    <!-- Employee Profile Summary -->
                    <div class="flex items-center gap-3 lg:w-56 shrink-0">
                        <div class="relative">
                            <img
                                :src="avatarSrc(item.pic)"
                                :alt="item.name"
                                class="w-11 h-11 shrink-0 rounded-2xl object-cover ring-2 ring-slate-100 dark:ring-slate-700 shadow-sm"
                                @error="($event.target as HTMLImageElement).src = '/assets/images/profile/default.webp'"
                            />
                            <span
                                v-if="item.pending === 1"
                                class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full bg-amber-500 ring-2 ring-white dark:ring-slate-800"
                                title="Pending"
                            ></span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate">
                                {{ item.name }}
                            </p>
                            <p class="text-xs font-mono font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1">
                                <i class="mdi mdi-pound text-xs"></i>
                                {{ item.docnumber }}
                            </p>
                        </div>
                    </div>

                    <!-- Application Details -->
                    <div class="flex-1 min-w-0 space-y-2">
                        <!-- Raw Content list -->
                        <div v-if="item.content" class="text-xs text-slate-700 dark:text-slate-300 space-y-1 application-content" v-html="item.content"></div>

                        <!-- Filed By Info -->
                        <p v-if="item.filed_by_name || item.filed_by" class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                            <i class="mdi mdi-account-arrow-right-outline text-slate-400 text-sm"></i>
                            <span class="font-semibold text-slate-700 dark:text-slate-300">Filed by:</span>
                            <span>{{ item.filed_by_name || item.filed_by }}</span>
                        </p>

                        <!-- Reason / Remarks -->
                        <div v-if="item.remarks" class="p-2.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                            <span class="font-bold text-slate-700 dark:text-slate-200 mr-1.5">Reason:</span>
                            <span>{{ item.remarks }}</span>
                        </div>
                    </div>

                    <!-- Type Badge + Date -->
                    <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between lg:justify-start gap-2 lg:gap-1.5 shrink-0">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-black uppercase tracking-wide border shadow-xs"
                            :class="[meta.bg, meta.color, meta.border]"
                        >
                            <i class="mdi text-sm leading-none" :class="meta.icon"></i>
                            {{ item.type }}
                        </span>
                        <span class="text-xs text-slate-400 dark:text-slate-500 font-semibold flex items-center gap-1">
                            <i class="mdi mdi-calendar-blank-outline text-xs"></i>
                            {{ formatDate(item.date) }}
                        </span>
                    </div>
                </div>

                <!-- Actions Footer -->
                <div class="flex items-center justify-end gap-2 mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/60">
                    <template v-if="item.pay_period_status === 1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 border border-slate-200/60 dark:border-slate-600">
                            <i class="mdi mdi-lock text-sm"></i>
                            Locked Pay Period
                        </span>
                    </template>
                    <template v-else-if="item.pending === 1">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white dark:hover:bg-emerald-600 transition-all duration-200 active:scale-[0.97] cursor-pointer shadow-xs"
                            @click="$emit('approve', item)"
                        >
                            <i class="mdi mdi-check text-sm leading-none"></i>
                            Approve
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200/60 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 hover:bg-rose-600 hover:text-white dark:hover:bg-rose-600 transition-all duration-200 active:scale-[0.97] cursor-pointer shadow-xs"
                            @click="$emit('disapprove', item)"
                        >
                            <i class="mdi mdi-close text-sm leading-none"></i>
                            Disapprove
                        </button>
                    </template>
                    <template v-else>
                        <StatusBadge :status="item.status || item.message || 'Approved'" />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { formatDate, typeMeta, avatarSrc } from '../composables/useApprovers';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { ApprovalItem } from '../types/types.approvers_menu';

const props = defineProps<{
    item: ApprovalItem;
}>();

defineEmits<{
    (e: 'approve', item: ApprovalItem): void;
    (e: 'disapprove', item: ApprovalItem): void;
    (e: 'selection-change'): void;
}>();

const meta = computed(() => typeMeta(props.item.type));
</script>

<style>
.application-content ul {
    list-style-type: none;
    padding-left: 0;
    margin: 0;
}
.application-content li {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>
