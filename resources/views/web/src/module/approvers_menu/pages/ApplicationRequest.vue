<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 overflow-y-auto">

            <!-- Approvers Header with Metrics -->
            <ApproversHeader
                title="Applications Request"
                description="Review and process pending timekeeping applications submitted by your team members."
                page-title="Applications Request"
                show-back-link
                icon-class="mdi-clipboard-check-outline"
                :stats="stats"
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

            <!-- Approvals Filter & Action Toolbar -->
            <ApprovalsToolbar
                v-model:search-query="searchQuery"
                :filter="filter"
                :filter-options="filterOptions"
                :select-all="selectAll"
                :count-checked="countChecked"
                :period-label="periodLabel"
                @update:filter="setFilter"
                @toggle-all="toggleAll"
                @bulk-approve="openApproveConfirm('bulk')"
                @bulk-disapprove="openDisapprove('bulk')"
            />

            <!-- Approval Request List Container -->
            <ApprovalRequestList
                :items="filteredData"
                :is-loading="isLoading"
                @approve="openApproveConfirm('single', $event)"
                @disapprove="openDisapprove('single', $event)"
                @selection-change="checkIfAllSelected"
            />
        </div>

        <!-- Modals -->
        <ApproveConfirmModal
            v-model:show="showApproveConfirm"
            :item-count="pendingActionItems.length"
            @confirm="confirmApprove"
        />

        <DisapproveModal
            v-model:show="showDisapproveModal"
            v-model:reason="disapproveReason"
            :item-count="pendingActionItems.length"
            @confirm="confirmDisapprove"
        />
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import ApproversHeader from '../components/ApproversHeader.vue';
import ApprovalsToolbar from '../components/ApprovalsToolbar.vue';
import ApprovalRequestList from '../components/ApprovalRequestList.vue';
import ApproveConfirmModal from '../components/ApproveConfirmModal.vue';
import DisapproveModal from '../components/DisapproveModal.vue';
import { useApplicationRequest } from '../composables/useApplicationRequest';
import { useCutoffPeriod } from '../composables/useApprovers';
import type { ApprovalItem } from '../types/types.approvers_menu';

const {
    isLoading,
    filter,
    selectAll,
    searchQuery,
    filteredData,
    stats,
    countChecked,
    filterOptions,
    toggleAll,
    checkIfAllSelected,
    setFilter,
    refresh,
    approveItems,
    pendingApprovals,
    selectablePending,
} = useApplicationRequest();

const { period } = useCutoffPeriod();

const periodLabel = computed(() => {
    const p = pendingApprovals.value.period ?? period.value;
    if (!p?.period_start) return '';
    try {
        const start = new Date(`${p.period_start}T00:00:00`).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        const end = new Date(`${p.period_end}T00:00:00`).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        return `${start} – ${end}`;
    } catch {
        return '';
    }
});

const showApproveConfirm = ref(false);
const showDisapproveModal = ref(false);
const disapproveReason = ref('');
const pendingActionItems = ref<ApprovalItem[]>([]);

function openApproveConfirm(mode: 'bulk' | 'single', item: ApprovalItem | null = null) {
    pendingActionItems.value = mode === 'bulk'
        ? selectablePending.value.filter((r) => r.selected)
        : (item ? [item] : []);
    showApproveConfirm.value = true;
}

function openDisapprove(mode: 'bulk' | 'single', item: ApprovalItem | null = null) {
    pendingActionItems.value = mode === 'bulk'
        ? selectablePending.value.filter((r) => r.selected)
        : (item ? [item] : []);
    disapproveReason.value = '';
    showDisapproveModal.value = true;
}

async function confirmApprove() {
    await approveItems(pendingActionItems.value, 1);
    showApproveConfirm.value = false;
    pendingActionItems.value = [];
}

async function confirmDisapprove() {
    if (!disapproveReason.value.trim()) return;
    await approveItems(pendingActionItems.value, 2, disapproveReason.value);
    showDisapproveModal.value = false;
    disapproveReason.value = '';
    pendingActionItems.value = [];
}

onMounted(() => {
    refresh();
});
</script>
