<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Loading State -->
    <LoadingState :isVisible="isLoading" message="Retrieving final pay audit records..." />

    <!-- Header Banner -->
    <HeaderBanner
      portal="timekeeping"
      :breadcrumbs="breadcrumbs"
      title="Final Pay Timekeeping Audits"
      description="Audit attendance exceptions, verify leave conversion payouts, and sign off clearances for separated employees."
      iconClass="mdi-briefcase-account-outline"
    />

    <!-- Main Workspace Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
      <!-- Left Panel: Directory (4 Cols) -->
      <SeparatedEmployeeList
        class="xl:col-span-4"
        :employees="filteredEmployees"
        :selectedEmpid="selectedEmpid"
        v-model:searchQuery="searchQuery"
        v-model:filters="filters"
        :isLoading="isLoading"
        @select="selectEmployee"
      />

      <!-- Right Panel: Workspace (8 Cols) -->
      <div class="xl:col-span-8">
        <ValidationWorkspace
          v-if="activeEmployee"
          :employee="activeEmployee"
          :isDetailsLoading="isDetailsLoading"
          :leaveEncashmentDetails="leaveEncashmentDetails"
          :isChecklistComplete="checklistCompleteness"
          @checklistChanged="({ field, value }) => handleChecklistToggle(field, value)"
          @export="triggerExport"
          @action="openActionModal"
        />

        <!-- Empty selection state -->
        <div v-else class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-12 text-center shadow-sm">
          <i class="mdi mdi-account-card-details-outline text-5xl text-slate-350 dark:text-slate-650 block mb-4"></i>
          <h3 class="text-sm font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">No Employee Selected</h3>
          <p class="text-xs text-slate-400 max-w-sm mx-auto">Select a separated employee from the left directory to begin validation and audit checks.</p>
        </div>
      </div>
    </div>

    <!-- Evaluation Remarks Modal -->
    <WorkflowActionModal
      v-model:show="isActionModalOpen"
      :actionType="actionType"
      v-model:actionRemarks="actionRemarks"
      :isLoading="isActionLoading"
      @confirm="submitWorkflowAction"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useFinalpayProcessing } from "../composables/useFinalpayProcessing";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import SeparatedEmployeeList from "../components/SeparatedEmployeeList.vue";
import ValidationWorkspace from "../components/ValidationWorkspace.vue";
import WorkflowActionModal from "../components/WorkflowActionModal.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const {
  isLoading,
  isDetailsLoading,
  isActionLoading,
  activeEmployee,
  selectedEmpid,
  searchQuery,
  filters,
  isActionModalOpen,
  actionType,
  actionRemarks,
  filteredEmployees,
  leaveEncashmentDetails,
  selectEmployee,
  handleChecklistToggle,
  openActionModal,
  submitWorkflowAction,
  triggerExport
} = useFinalpayProcessing();

const breadcrumbs = [
  { label: "Timekeeper's Access" },
  { label: "Final Pay Processing" }
];

// Checklist completeness computed helper
const checklistCompleteness = computed(() => {
  if (!activeEmployee.value || !activeEmployee.value.checklist) return false;
  const c = activeEmployee.value.checklist;
  return (
    c.attendanceVerified &&
    c.leaveBalancesVerified &&
    c.missingLogsResolved &&
    c.payrollAdjustmentsReviewed &&
    c.readyForEndorsement
  );
});
</script>