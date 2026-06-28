<template>
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20 flex items-center justify-between">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">
                Pending Requests
            </h2>
            <span
                v-if="!isLoading"
                class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 text-[10px] font-black rounded-full"
            >
                {{ items.length }}
            </span>
        </div>

        <div v-if="showSkeleton" class="divide-y divide-slate-50 dark:divide-slate-700/40 animate-pulse">
            <div v-for="n in 4" :key="n" class="flex items-start gap-3 px-4 py-4">
                <div class="w-4 h-4 bg-slate-100 dark:bg-slate-700 rounded mt-1"></div>
                <div class="w-9 h-9 shrink-0 bg-slate-100 dark:bg-slate-700 rounded-full"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-3.5 bg-slate-100 dark:bg-slate-700 rounded-lg w-32"></div>
                    <div class="h-3 bg-slate-100 dark:bg-slate-700 rounded-lg w-full max-w-md"></div>
                    <div class="h-3 bg-slate-100 dark:bg-slate-700 rounded-lg w-48"></div>
                </div>
            </div>
        </div>

        <div
            v-else-if="!isLoading && !items.length"
            class="flex flex-col items-center justify-center py-16 px-6 text-center"
        >
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center mb-4 shadow-inner">
                <i class="mdi mdi-inbox-outline text-slate-400 dark:text-slate-500 text-3xl"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 mb-1">No Pending Approvals</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-xs">
                There are currently no application requests awaiting your approval for this period.
            </p>
        </div>

        <div v-else>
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

<script setup>
import { ref, watch } from 'vue';
import ApprovalRequestCard from './ApprovalRequestCard.vue';

const props = defineProps({
    items:     { type: Array, default: () => [] },
    isLoading: { type: Boolean, default: false },
});

defineEmits(['approve', 'disapprove', 'selection-change']);

const showSkeleton = ref(false);
let skeletonTimer = null;

watch(() => props.isLoading, (loading) => {
    if (loading) {
        skeletonTimer = setTimeout(() => {
            if (props.isLoading) showSkeleton.value = true;
        }, 300);
    } else {
        clearTimeout(skeletonTimer);
        showSkeleton.value = false;
    }
}, { immediate: true });
</script>
