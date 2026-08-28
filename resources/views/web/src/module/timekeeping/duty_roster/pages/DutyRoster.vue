<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
    <div class="max-w-[1600px] mx-auto w-full space-y-6">
      <!-- 1. Header (Breadcrumb + Banner + Toolbar/Filters) -->
      <DutyRosterHeader
        v-model:searchQuery="searchQuery"
        v-model:selectedDepartment="selectedDepartment"
        :selected-period="selectedPeriod"
        :periods-list="periodsList"
        :units-list="unitsList"
        @select-period="selectPeriod"
      />

      <!-- 2. Lock-Oriented Summary Stats Cards -->
      <DutyRosterLockStats :stats="lockStats" />

      <!-- 3. Unit Lock Control Panel -->
      <UnitLockPanel
        :units="lockStatusUnits"
        :selected-department="selectedDepartment"
        v-model:selectedUnitIds="selectedUnitIds"
        :active-period-label="activePeriodLabel"
        @lock-unit="openLockConfirm"
        @unlock-unit="openUnlockConfirm"
        @bulk-lock="openBulkLockConfirm"
        @clear-department-filter="selectedDepartment = ''"
      />

      <!-- 4. Read-Only Roster Schedule Grid -->
      <DutyRosterGrid
        :is-loading="isLoading"
        :employees="employees"
        :roster="roster"
        :active-period-days="activePeriodDays"
        :pagination="pagination"
        :is-locked-for-cell="isLockedForCell"
        @inspect-shift="openShiftDetails"
        @page-changed="currentPage = $event"
      />

      <!-- 5. Roster Lock Audit History Logs -->
      <RosterLockHistory :history="lockHistory" />
    </div>

    <!-- 6. Slide-out Schedule Inspector Drawer (Read-only) -->
    <DutyRosterDetails
      :is-open="isSidePanelOpen"
      :employee="selectedShiftEmployee"
      :date="selectedShiftDate"
      :details="selectedShiftDetails"
      @close="closeShiftDetails"
    />

    <!-- 7. Confirm Alert Dialog for Lock / Unlock -->
    <ConfirmAlert
      :show="confirmAlert.show"
      :type="confirmAlert.type"
      :title="confirmAlert.title"
      :message="confirmAlert.message"
      :confirm-text="confirmAlert.confirmText"
      :cancel-text="confirmAlert.cancelText"
      @update:show="confirmAlert.show = $event"
      @confirm="confirmAlert.onConfirm"
    />

    <!-- 8. Processing Loading State -->
    <LoadingState
      :is-visible="isProcessing"
      message="Processing Duty Roster Lock Action..."
    />

    <!-- 9. PrimeVue Toast Feedback -->
    <Toast position="top-right" />
  </div>
</template>

<script setup lang="ts">
import Toast from 'primevue/toast';
import LoadingState from '@/src/components/LoadingState.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';
import DutyRosterHeader from '../components/DutyRosterHeader.vue';
import DutyRosterLockStats from '../components/DutyRosterLockStats.vue';
import UnitLockPanel from '../components/UnitLockPanel.vue';
import DutyRosterGrid from '../components/DutyRosterGrid.vue';
import DutyRosterDetails from '../components/DutyRosterDetails.vue';
import RosterLockHistory from '../components/RosterLockHistory.vue';
import { useDutyRoster } from '../composables/useDutyRoster';

const {
  isLoading,
  isProcessing,
  employees,
  roster,
  pagination,
  currentPage,
  periodsList,
  selectedPeriod,
  viewMode,
  searchQuery,
  selectedDepartment,
  unitsList,
  lockStatusUnits,
  lockStats,
  lockHistory,
  selectedUnitIds,
  isSidePanelOpen,
  selectedShiftDetails,
  selectedShiftEmployee,
  selectedShiftDate,
  confirmAlert,
  activePeriodDays,
  activePeriodLabel,
  isLockedForCell,
  navigatePrev,
  navigateNext,
  navigateToday,
  selectPeriod,
  openLockConfirm,
  openUnlockConfirm,
  openBulkLockConfirm,
  openShiftDetails,
  closeShiftDetails
} = useDutyRoster();
</script>
