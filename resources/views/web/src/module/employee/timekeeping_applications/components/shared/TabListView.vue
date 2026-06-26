<template>
    <!-- Toolbar (search + add button) is handled by ApplicationModal — fixed outside transition -->
    <!-- Pagination is also handled by ApplicationModal — fixed outside transition -->
    <!-- This component only renders the list items or empty state -->

    <div>
        <!-- Delayed skeleton: only shows after 300ms of loading to avoid flash on quick tab switches -->
        <div v-if="showSkeleton" class="divide-y divide-slate-50 dark:divide-slate-700/40 animate-pulse">
            <div v-for="(row, i) in skeletonRows" :key="i" class="flex items-center gap-4 px-4 py-3.5">
                <div class="w-2.5 h-2.5 rounded-full shrink-0" :class="row.dotColor"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-lg" :style="{ width: row.titleWidth }"></div>
                    <div class="h-2.5 bg-slate-100 dark:bg-slate-700/60 rounded-lg" :style="{ width: row.subtitleWidth }"></div>
                </div>
                <div class="text-right shrink-0 space-y-1.5">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-lg ml-auto" :style="{ width: row.dateWidth }"></div>
                    <div class="h-2.5 bg-slate-100 dark:bg-slate-700/60 rounded-lg ml-auto" style="width: 28px"></div>
                </div>
            </div>
        </div>

        <!-- Content: list items or empty state (shown when not loading) -->
        <template v-else-if="!isLoading">
            <!-- Items list -->
            <div v-if="filteredItems.length > 0" class="divide-y divide-slate-50 dark:divide-slate-700/40">
                <button v-for="(item, i) in filteredItems" :key="i"
                    @click="$emit('application-selected', item)"
                    class="w-full flex items-center gap-4 px-4 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors text-left group">
                    <!-- Status dot -->
                    <span class="w-2.5 h-2.5 rounded-full shrink-0"
                        :class="{ 'bg-emerald-500': item.status == 1, 'bg-rose-500': item.status == 2, 'bg-amber-500': item.status == 0 }"></span>
                    <!-- Text -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-bold text-slate-800 dark:text-slate-100">
                                {{ statusLabel(item.status) }}
                            </span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-black uppercase"
                                :class="{ 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400': item.status == 1, 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400': item.status == 2, 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400': item.status == 0 }">
                                {{ statusLabel(item.status) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                            {{ approverLabel(item.status) }}: <span class="font-semibold">{{ item.approver || 'N/A' }}</span>
                        </p>
                    </div>
                    <!-- Date -->
                    <div class="text-right shrink-0">
                        <p class="text-sm font-black text-slate-700 dark:text-slate-200">{{ format(item.date, 'd') }}</p>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase">{{ format(item.date, 'MMM') }}</p>
                    </div>
                    <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600 text-base leading-none opacity-0 group-hover:opacity-100 transition-opacity shrink-0"></i>
                </button>
            </div>

            <!-- Empty state -->
            <div v-else class="flex flex-col items-center justify-center py-20 text-center px-8">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center mb-4 shadow-inner">
                    <i class="text-slate-400 dark:text-slate-500 text-3xl leading-none" :class="emptyIcon"></i>
                </div>
                <p class="text-sm font-bold text-slate-500 dark:text-slate-400">No {{ tabTitle }} applications</p>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Click <strong>Add Request</strong> to file a new one.</p>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import { format } from 'date-fns';

const props = defineProps({
    appView: { type: Object, default: () => ({ data: [], from: 0, to: 0, total: 0, current_page: 1, last_page: 1 }) },
    isLoading: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Application' },
    tabType: { type: String, default: 'cs' },
    searchQuery: { type: String, default: '' },
});
defineEmits(['application-selected']);

// ── Delayed skeleton ──────────────────────────────────────────────
// Only show skeleton after 300ms of loading — prevents flash on quick tab switches.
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

onBeforeUnmount(() => clearTimeout(skeletonTimer));

// ── Skeleton rows: vary widths + dot colors to look like real items ──
const skeletonRows = [
    { dotColor: 'bg-amber-200 dark:bg-amber-800/60', titleWidth: '64px', subtitleWidth: '148px', dateWidth: '20px' },
    { dotColor: 'bg-emerald-200 dark:bg-emerald-800/60', titleWidth: '80px', subtitleWidth: '120px', dateWidth: '24px' },
    { dotColor: 'bg-amber-200 dark:bg-amber-800/60', titleWidth: '56px', subtitleWidth: '136px', dateWidth: '20px' },
    { dotColor: 'bg-rose-200 dark:bg-rose-800/60', titleWidth: '80px', subtitleWidth: '160px', dateWidth: '24px' },
];

// ── Helpers ───────────────────────────────────────────────────────
const statusLabel = (s) => s == 1 ? 'Approved' : s == 2 ? 'Disapproved' : 'Pending';
const approverLabel = (s) => s == 2 ? 'Disapproved By' : s == 1 ? 'Approved By' : 'Approver';

const emptyIcon = computed(() => ({
    cs: 'mdi mdi-swap-horizontal',
    aa: 'mdi mdi-clock-alert-outline',
    ot: 'mdi mdi-account-clock-outline',
    obt: 'mdi mdi-briefcase-outline',
    leave: 'mdi mdi-calendar-minus',
}[props.tabType] || 'mdi mdi-file-document-outline'));

const filteredItems = computed(() => {
    const data = props.appView.data || [];
    if (!props.searchQuery) return data;
    const q = props.searchQuery.toLowerCase();
    return data.filter(item =>
        statusLabel(item.status).toLowerCase().includes(q) ||
        item.approver?.toLowerCase().includes(q)
    );
});
</script>
