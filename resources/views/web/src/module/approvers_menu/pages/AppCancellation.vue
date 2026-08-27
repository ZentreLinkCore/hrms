<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 overflow-y-auto">

            <!-- Approvers Header with Metrics -->
            <ApproversHeader
                title="Application Cancellation"
                description="Review and process employee requests to cancel previously submitted or approved filings."
                page-title="Cancellation"
                show-back-link
                icon-class="mdi-cancel"
                :stats="stats"
                :stat-config="statConfig"
            >
                <template #actions>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold backdrop-blur-md border border-white/20 transition-all cursor-pointer"
                        :disabled="isLoading"
                        @click="refresh"
                    >
                        <i class="mdi mdi-refresh text-sm leading-none" :class="{ 'animate-spin': isLoading }"></i>
                        Refresh
                    </button>
                </template>
            </ApproversHeader>

            <!-- Cancellation Wide Table with Drag-to-Scroll & Pagination -->
            <CancellationTable
                v-model:search-query="searchQuery"
                v-model:entries-per-page="entriesPerPage"
                :items="paginatedItems"
                :is-loading="isLoading"
                :current-page="currentPage"
                :total-pages="totalPages"
                :pagination-data="paginationData"
                @approve="handleApprove"
                @disapprove="handleDisapprove"
                @page-changed="setPage"
            />
        </div>

        <!-- Confirm Modal -->
        <ApproveConfirmModal
            v-model:show="showApproveConfirm"
            :item-count="1"
            @confirm="confirmApprove"
        />
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import ApproversHeader from '../components/ApproversHeader.vue';
import CancellationTable from '../components/CancellationTable.vue';
import ApproveConfirmModal from '../components/ApproveConfirmModal.vue';
import { useCancellationApprovals } from '../composables/useCancellationApprovals';
import type { ApproverStatItem } from '../types/types.approvers_menu';

const {
    isLoading,
    searchQuery,
    entriesPerPage,
    currentPage,
    totalPages,
    paginatedItems,
    paginationData,
    stats,
    setPage,
    approveItem,
    refresh,
} = useCancellationApprovals();

const statConfig: ApproverStatItem[] = [
    {
        key: 'total',
        label: 'Total Requests',
        icon: 'mdi-file-document-multiple-outline',
        bg: 'bg-amber-50 dark:bg-amber-950/40',
        color: 'text-amber-600 dark:text-amber-400',
    },
    {
        key: 'pending',
        label: 'Pending Review',
        icon: 'mdi-clock-outline',
        bg: 'bg-rose-50 dark:bg-rose-950/40',
        color: 'text-rose-600 dark:text-rose-400',
    },
    {
        key: 'approved',
        label: 'Approved Cancellations',
        icon: 'mdi-check-circle-outline',
        bg: 'bg-emerald-50 dark:bg-emerald-950/40',
        color: 'text-emerald-600 dark:text-emerald-400',
    },
    {
        key: 'declined',
        label: 'Declined Requests',
        icon: 'mdi-close-circle-outline',
        bg: 'bg-slate-100 dark:bg-slate-800',
        color: 'text-slate-600 dark:text-slate-400',
    },
];

const showApproveConfirm = ref(false);
const pendingId = ref<number | null>(null);

function handleApprove(id: number) {
    pendingId.value = id;
    showApproveConfirm.value = true;
}

function handleDisapprove(id: number) {
    approveItem(id, 2);
}

async function confirmApprove() {
    if (pendingId.value) {
        await approveItem(pendingId.value, 1);
    }
    showApproveConfirm.value = false;
    pendingId.value = null;
}
</script>
