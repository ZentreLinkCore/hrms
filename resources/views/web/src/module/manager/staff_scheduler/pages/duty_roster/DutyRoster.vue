<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
    <div class="max-w-[1600px] mx-auto w-full space-y-6">
      
      <!-- 1. Header (Breadcrumb, Search & Filters Toolbar) -->
      <StaffSchedulerHeader
        v-model:viewMode="viewMode"
        v-model:searchQuery="searchQuery"
        v-model:selectedDepartment="selectedDepartment"
        v-model:selectedShiftType="selectedShiftType"
        :active-date="activeDate"
        :active-period-days="activePeriodDays"
        :active-period-label="activePeriodLabel"
        :shifts-list="shiftsList"
        @prev="navigatePrev"
        @next="navigateNext"
        @today="navigateToday"
        @export="exportRoster"
        @publish="publishRoster"
      />

      <!-- 2. Statistics Summary Widgets -->
      <StaffSchedulerStats :metrics="metrics" />

      <!-- 3. Roster Grid Table -->
      <StaffSchedulerGrid
        :is-loading="isLoading"
        :is-error="isError"
        :error-message="errorMessage"
        :employees="employees"
        :roster="roster"
        :active-period-days="activePeriodDays"
        :pagination="pagination"
        @drag-start="handleDragStart"
        @drop-shift="handleDrop"
        @inspect-shift="openShiftDetails"
        @add-shift-at="openAddModal"
        @refetch="navigateToday"
        @page-changed="currentPage = $event"
      />
    </div>

    <!-- 4. Schedule Inspector Panel (Slide drawer details) -->
    <StaffSchedulerDetails
      :is-open="isSidePanelOpen"
      :employee="selectedShiftEmployee"
      :date="selectedShiftDate"
      :details="selectedShiftDetails"
      :shifts-list="shiftsList"
      :locations-list="locationOptions"
      @close="closeShiftDetails"
      @save-assignment="handleSaveShift"
      @delete-assignment="handleDeleteShift"
    />

    <!-- 5. Quick Schedule Assignment Modal -->
    <Modal
      :show="isAddModalOpen"
      @update:show="isAddModalOpen = $event"
      dialogClass="max-w-md overflow-hidden flex flex-col max-h-[90vh]"
    >
      <div class="p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-3">
          <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            Quick Shift Assignment
          </h3>
          <button
            type="button"
            class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700/80 flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
            @click="isAddModalOpen = false"
          >
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>

        <!-- Target Date Info -->
        <div class="text-xs font-bold text-slate-500 dark:text-slate-400 bg-slate-55 dark:bg-slate-900/30 p-2.5 rounded-lg border border-slate-200/40">
          Selected Date: <span class="text-teal-600 dark:text-teal-400 font-extrabold">{{ editForm.date }}</span>
        </div>

        <!-- Employee Selector -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Target Team Member</label>
          <CSelect
            v-model="editForm.employeeId"
            :options="employeeOptions"
            placeholder="Select Employee"
            :clearable="false"
          />
        </div>

        <!-- Shift Selector -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Assigned Shift</label>
          <CSelect
            v-model="editForm.shiftName"
            :options="shiftOptions"
            placeholder="Select Shift"
            :clearable="false"
          />
        </div>

        <!-- Location Selector -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Work Location / Site</label>
          <CSelect
            v-model="editForm.location"
            :options="locOptions"
            placeholder="Select Location"
            :clearable="false"
          />
        </div>

        <!-- Notes -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Schedule Notes</label>
          <textarea
            v-model="editForm.notes"
            rows="3"
            placeholder="Add handover requirements or shift instructions..."
            class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-teal-500 dark:focus:border-teal-600 focus:outline-none dark:text-white"
          ></textarea>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-700 pt-4 mt-2">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700"
            @click="isAddModalOpen = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-5 py-2 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold shadow-sm transition-colors"
            @click="handleSaveShift(editForm)"
          >
            Assign Shift
          </button>
        </div>
      </div>
    </Modal>

    <!-- 6. Notifications Toast Container -->
    <div class="fixed bottom-5 right-5 z-9999 flex flex-col gap-2 max-w-sm w-full pointer-events-none">
      <div
        v-for="toast in notifications"
        :key="toast.id"
        class="toast-alert pointer-events-auto transform transition-all duration-300 animate-scale-in"
        :class="[
          toast.type === 'success' ? 'bg-white dark:bg-slate-800 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 shadow-xl shadow-emerald-500/5' :
          toast.type === 'error' ? 'bg-white dark:bg-slate-800 border border-rose-500/30 text-rose-700 dark:text-rose-400 shadow-xl shadow-rose-500/5' :
          'bg-white dark:bg-slate-800 border border-teal-500/30 text-teal-700 dark:text-teal-400 shadow-xl shadow-teal-500/5'
        ]"
      >
        <i
          class="mdi text-base"
          :class="[
            toast.type === 'success' ? 'mdi-check-circle-outline text-emerald-500' :
            toast.type === 'error' ? 'mdi-alert-circle-outline text-rose-500' :
            'mdi-information-outline text-teal-500'
          ]"
        ></i>
        <span class="text-xs font-bold dark:text-slate-200">{{ toast.message }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useStaffScheduler } from "../../composables/useStaffScheduler";
import StaffSchedulerHeader from "../../components/StaffSchedulerHeader.vue";
import StaffSchedulerStats from "../../components/StaffSchedulerStats.vue";
import StaffSchedulerGrid from "../../components/StaffSchedulerGrid.vue";
import StaffSchedulerDetails from "../../components/StaffSchedulerDetails.vue";
import Modal from "@/src/components/Modal.vue";

const {
  isLoading,
  isError,
  errorMessage,
  employees,
  roster,
  shiftsList,
  locationOptions,
  metrics,
  activeDate,
  viewMode,
  currentPage,
  pagination,
  searchQuery,
  selectedDepartment,
  selectedShiftType,
  isSidePanelOpen,
  selectedShiftDetails,
  selectedShiftEmployee,
  selectedShiftDate,
  isAddModalOpen,
  editForm,
  notifications,
  activePeriodDays,
  activePeriodLabel,
  triggerToast,
  navigateNext,
  navigatePrev,
  navigateToday,
  openAddModal,
  openShiftDetails,
  closeShiftDetails,
  handleSaveShift,
  handleDeleteShift,
  handleDragStart,
  handleDrop,
  publishRoster,
  exportRoster
} = useStaffScheduler();

// Format employees array for CSelect
const employeeOptions = computed(() => {
  return employees.value.map((e) => ({
    value: e.id,
    label: `${e.name} (${e.id})`
  }));
});

// Format shifts options for CSelect
const shiftOptions = computed(() => {
  return shiftsList.value.map((s) => ({
    value: s.name,
    label: `${s.name} (${s.timeRange})`
  }));
});

// Format locations options for CSelect
const locOptions = computed(() => {
  return locationOptions.value.map((l) => ({
    value: l.name,
    label: l.name
  }));
});
</script>

<style scoped>
.toast-alert {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.25rem;
  border-radius: 1rem;
  border-width: 1px;
  background-color: white;
}
</style>