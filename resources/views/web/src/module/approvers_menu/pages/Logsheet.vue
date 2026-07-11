<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-5 overflow-y-auto">

            <ApproversHeader
                title="Logsheet Approvals"
                description="Review and approve attendance log corrections from your team."
                page-title="Logsheet"
                show-back-link
                icon="mdi-clock-check-outline"
                icon-bg="bg-violet-50 dark:bg-violet-900/30"
                icon-color="text-violet-600 dark:text-violet-400"
                :stats="stats"
                :stat-config="statConfig"
            />

            <LogsheetApprovalTable
                v-model:search-query="searchQuery"
                v-model:entries-per-page="entriesPerPage"
                :items="filtered"
                :is-loading="isLoading"
                @view="openDetail"
                @approve="handleApprove"
                @disapprove="handleDisapprove"
            />
        </div>

        <LogsheetDetailModal
            v-model:show="showDetail"
            :item="selected"
            @approve="handleApproveFromModal"
            @disapprove="handleDisapproveFromModal"
        />

        <ApproveConfirmModal
            v-model:show="showApproveConfirm"
            :item-count="1"
            @confirm="confirmApprove"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import ApproversHeader from '../components/ApproversHeader.vue';
import LogsheetApprovalTable from '../components/LogsheetApprovalTable.vue';
import LogsheetDetailModal from '../components/LogsheetDetailModal.vue';
import ApproveConfirmModal from '../components/ApproveConfirmModal.vue';
import { useLogsheetApprovals } from '../composables/useLogsheetApprovals';

const {
    isLoading, searchQuery, entriesPerPage, filtered, stats,
    selected, showDetail, openDetail, approveItem,
} = useLogsheetApprovals();

const statConfig = [
    { key: 'total',    label: 'Total',      icon: 'mdi-file-document-multiple', bg: 'bg-violet-50 dark:bg-violet-900/40',   color: 'text-violet-600 dark:text-violet-400' },
    { key: 'pending',  label: 'Pending',    icon: 'mdi-clock-outline',          bg: 'bg-amber-50 dark:bg-amber-900/40',     color: 'text-amber-600 dark:text-amber-400' },
    { key: 'approved', label: 'Approved',   icon: 'mdi-check-circle-outline',   bg: 'bg-emerald-50 dark:bg-emerald-900/40', color: 'text-emerald-600 dark:text-emerald-400' },
    { key: 'declined', label: 'Disapproved', icon: 'mdi-close-circle-outline',  bg: 'bg-rose-50 dark:bg-rose-900/40',       color: 'text-rose-600 dark:text-rose-400' },
];

const showApproveConfirm = ref(false);
const pendingId = ref(null);

function handleApprove(id) {
    pendingId.value = id;
    showApproveConfirm.value = true;
}

function handleDisapprove(id) {
    approveItem(id, 2);
}

function handleApproveFromModal(id) {
    showDetail.value = false;
    handleApprove(id);
}

function handleDisapproveFromModal(id) {
    approveItem(id, 2);
    showDetail.value = false;
}

function confirmApprove() {
    if (pendingId.value) approveItem(pendingId.value, 1);
    showApproveConfirm.value = false;
    pendingId.value = null;
}
</script>
