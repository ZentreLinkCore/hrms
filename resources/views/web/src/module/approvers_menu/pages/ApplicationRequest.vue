<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-5 overflow-y-auto">

            <ApproversHeader
                title="Applications Request"
                description="Review and approve pending timekeeping applications from your team."
                page-title="Applications Request"
                show-back-link
                icon="mdi-clipboard-check-outline"
                icon-bg="bg-teal-50 dark:bg-teal-900/30"
                icon-color="text-teal-600 dark:text-teal-400"
                :stats="stats"
            />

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

            <ApprovalRequestList
                :items="filteredData"
                :is-loading="isLoading"
                @approve="openApproveConfirm('single', $event)"
                @disapprove="openDisapprove('single', $event)"
                @selection-change="checkIfAllSelected"
            />
        </div>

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

<script setup>
import { ref, computed, onMounted } from 'vue';
import ApproversHeader from '../components/ApproversHeader.vue';
import ApprovalsToolbar from '../components/ApprovalsToolbar.vue';
import ApprovalRequestList from '../components/ApprovalRequestList.vue';
import ApproveConfirmModal from '../components/ApproveConfirmModal.vue';
import DisapproveModal from '../components/DisapproveModal.vue';
import { useApplicationRequest } from '../composables/useApplicationRequest';
import { useCutoffPeriod } from '../composables/useApprovers';

const {
    isLoading, filter, selectAll, searchQuery, filteredData, stats, countChecked,
    filterOptions, toggleAll, checkIfAllSelected, setFilter, refresh, approveItems,
    pendingApprovals, selectablePending,
} = useApplicationRequest();

const { period } = useCutoffPeriod();

const periodLabel = computed(() => {
    const p = pendingApprovals.value.period ?? period.value;
    if (!p?.period_start) return '';
    const start = new Date(`${p.period_start}T00:00:00`).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    const end = new Date(`${p.period_end}T00:00:00`).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    return `${start} – ${end}`;
});

const showApproveConfirm = ref(false);
const showDisapproveModal = ref(false);
const disapproveReason = ref('');
const pendingActionItems = ref([]);

function openApproveConfirm(mode, item = null) {
    pendingActionItems.value = mode === 'bulk'
        ? selectablePending.value.filter((r) => r.selected)
        : [item];
    showApproveConfirm.value = true;
}

function openDisapprove(mode, item = null) {
    pendingActionItems.value = mode === 'bulk'
        ? selectablePending.value.filter((r) => r.selected)
        : [item];
    disapproveReason.value = '';
    showDisapproveModal.value = true;
}

function confirmApprove() {
    approveItems(pendingActionItems.value, 1);
    showApproveConfirm.value = false;
    pendingActionItems.value = [];
}

function confirmDisapprove() {
    if (!disapproveReason.value.trim()) return;
    approveItems(pendingActionItems.value, 2, disapproveReason.value);
    showDisapproveModal.value = false;
    disapproveReason.value = '';
    pendingActionItems.value = [];
}

onMounted(() => refresh());
</script>
