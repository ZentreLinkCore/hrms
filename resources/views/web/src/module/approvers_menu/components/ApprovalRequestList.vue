<template>
    <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl shadow-xs overflow-hidden transition-all">
        <!-- List Header -->
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-2.5 h-2.5 rounded-full bg-teal-500 ring-4 ring-teal-500/10"></div>
                <h2 class="text-xs font-black uppercase tracking-widest text-slate-700 dark:text-slate-200">
                    Application Filings
                </h2>
            </div>
            <span
                v-if="!isLoading"
                class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-2.5 bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/40 text-xs font-black rounded-full shadow-xs"
            >
                {{ items.length }} {{ items.length === 1 ? 'Request' : 'Requests' }}
            </span>
        </div>

        <!-- Skeleton Loader -->
        <div v-if="isLoading" class="divide-y divide-slate-100 dark:divide-slate-700/60 animate-pulse">
            <div v-for="n in 3" :key="n" class="flex items-start gap-4 p-5">
                <div class="w-5 h-5 bg-slate-200 dark:bg-slate-700 rounded-md mt-1 shrink-0"></div>
                <div class="w-11 h-11 bg-slate-200 dark:bg-slate-700 rounded-2xl shrink-0"></div>
                <div class="flex-1 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-md w-36"></div>
                        <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-md w-24"></div>
                    </div>
                    <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-3/4"></div>
                    <div class="h-3 bg-slate-200 dark:bg-slate-700/60 rounded-md w-1/2"></div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="!items.length" class="py-6">
            <EmptyState
                title="No Pending Approvals"
                description="There are currently no application requests awaiting your approval for this selection."
                icon="mdi-clipboard-text-search-outline"
                sub-icon="mdi-check-decagram"
            />
        </div>

        <!-- Requests List -->
        <div v-else class="divide-y divide-slate-100 dark:divide-slate-700/60">
            <ApprovalRequestCard
                v-for="item in items"
                :key="item.id"
                :item="item"
                @approve="$emit('approve', $event)"
                @disapprove="$emit('disapprove', $event)"
                @selection-change="$emit('selection-change')"
            />
        </div>
    </div>
</template>

<script setup lang="ts">
import ApprovalRequestCard from './ApprovalRequestCard.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { ApprovalItem } from '../types/types.approvers_menu';

withDefaults(defineProps<{
    items?: ApprovalItem[];
    isLoading?: boolean;
}>(), {
    items: () => [],
    isLoading: false,
});

defineEmits<{
    (e: 'approve', item: ApprovalItem): void;
    (e: 'disapprove', item: ApprovalItem): void;
    (e: 'selection-change'): void;
}>();
</script>
