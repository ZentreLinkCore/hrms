<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 overflow-y-auto">

            <!-- Approvers Header with Metrics -->
            <ApproversHeader
                title="Logsheet Approvals"
                description="Review and process attendance log corrections, biometric adjustments, and missed clock-ins."
                page-title="Logsheet"
                show-back-link
                icon-class="mdi-clock-check-outline"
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

            <!-- Logsheet Wide Table with Drag-to-Scroll & Pagination -->
            <LogsheetApprovalTable
                v-model:search-query="searchQuery"
                v-model:entries-per-page="entriesPerPage"
                :items="paginatedItems"
                :is-loading="isLoading"
                :current-page="currentPage"
                :total-pages="totalPages"
                :pagination-data="paginationData"
                @view="openDetail"
                @approve="handleApprove"
                @disapprove="handleDisapprove"
                @page-changed="setPage"
            />
        </div>

        <!-- Detail Modal -->
        <LogsheetDetailModal
            v-model:show="showDetail"
            :item="selected"
            @approve="handleApproveFromModal"
            @disapprove="handleDisapproveFromModal"
        />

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
import LogsheetApprovalTable from '../components/LogsheetApprovalTable.vue';
import LogsheetDetailModal from '../components/LogsheetDetailModal.vue';
import ApproveConfirmModal from '../components/ApproveConfirmModal.vue';
import { useLogsheetApprovals } from '../composables/useLogsheetApprovals';
import type { ApproverStatItem, LogsheetApprovalItem } from '../types/types.approvers_menu';

const {
    isLoading,
    searchQuery,
    entriesPerPage,
    currentPage,
    totalPages,
    paginatedItems,
    paginationData,
    stats,
    selected,
    showDetail,
    setPage,
    openDetail,
    approveItem,
    refresh,
} = useLogsheetApprovals();

const statConfig: ApproverStatItem[] = [
    {
        key: 'total',
        label: 'Total Logs',
        icon: 'mdi-file-document-multiple-outline',
        bg: 'bg-violet-50 dark:bg-violet-950/40',
        color: 'text-violet-600 dark:text-violet-400',
    },
    {
        key: 'pending',
        label: 'Pending Review',
        icon: 'mdi-clock-outline',
        bg: 'bg-amber-50 dark:bg-amber-950/40',
        color: 'text-amber-600 dark:text-amber-400',
    },
    {
        key: 'approved',
        label: 'Approved Logs',
        icon: 'mdi-check-circle-outline',
        bg: 'bg-emerald-50 dark:bg-emerald-950/40',
        color: 'text-emerald-600 dark:text-emerald-400',
    },
    {
        key: 'declined',
        label: 'Disapproved Logs',
        icon: 'mdi-close-circle-outline',
        bg: 'bg-rose-50 dark:bg-rose-950/40',
        color: 'text-rose-600 dark:text-rose-400',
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

function handleApproveFromModal(id: number) {
    showDetail.value = false;
    handleApprove(id);
}

function handleDisapproveFromModal(id: number) {
    approveItem(id, 2);
    showDetail.value = false;
}

async function confirmApprove() {
    if (pendingId.value) {
        await approveItem(pendingId.value, 1);
    }
    showApproveConfirm.value = false;
    pendingId.value = null;
}
</script>
