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
        :departments-list="departmentsList"
        :employees="employees"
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
      dialog-class="max-w-md overflow-hidden flex flex-col max-h-[90vh] rounded-2xl"
      @update:show="isAddModalOpen = $event"
    >
      <div class="p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-3">
          <div>
            <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Quick Shift Assignment
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold mt-0.5">
              Assign a shift to a team member for the selected date.
            </p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
            @click="isAddModalOpen = false"
          >
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>

        <!-- Target Date Info -->
        <div class="text-xs font-bold text-slate-600 dark:text-slate-300 bg-rose-50/50 dark:bg-rose-950/20 p-3 rounded-xl border border-rose-200/50 dark:border-rose-900/30 flex items-center gap-2">
          <i class="mdi mdi-calendar text-rose-600 dark:text-rose-400 text-sm"></i>
          <span>Target Date:</span>
          <span class="text-rose-700 dark:text-rose-300 font-black">{{ editForm.date }}</span>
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
            class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none dark:text-white transition-colors"
          ></textarea>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-700 pt-4 mt-2">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all active:scale-95 cursor-pointer"
            @click="isAddModalOpen = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="flex items-center gap-1.5 px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-black shadow-md hover:shadow-lg transition-all active:scale-95 cursor-pointer"
            @click="handleSaveShift(editForm)"
          >
            <i class="mdi mdi-plus text-sm"></i>
            <span>Assign Shift</span>
          </button>
        </div>
      </div>
    </Modal>

    <!-- 6. Notifications Toast Container (Top Center - clear of Chatbot drawer and FAB) -->
    <div class="fixed top-6 left-1/2 -translate-x-1/2 z-99999 flex flex-col items-center gap-2.5 max-w-md w-full pointer-events-none px-4">
      <TransitionGroup
        enter-active-class="transform ease-out duration-300 transition"
        enter-from-class="translate-y-[-16px] opacity-0 scale-95"
        enter-to-class="translate-y-0 opacity-100 scale-100"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
      >
        <div
          v-for="toast in notifications"
          :key="toast.id"
          class="toast-alert pointer-events-auto transform shadow-xl backdrop-blur-md"
          :class="[
            toast.type === 'success' ? 'bg-white/95 dark:bg-slate-800/95 border border-emerald-500/40 text-emerald-700 dark:text-emerald-300' :
            toast.type === 'error' ? 'bg-white/95 dark:bg-slate-800/95 border border-rose-500/40 text-rose-700 dark:text-rose-300' :
            'bg-white/95 dark:bg-slate-800/95 border border-teal-500/40 text-teal-700 dark:text-teal-300'
          ]"
        >
          <div
            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
            :class="[
              toast.type === 'success' ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400' :
              toast.type === 'error' ? 'bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400' :
              'bg-teal-100 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400'
            ]"
          >
            <i
              class="mdi text-base leading-none"
              :class="[
                toast.type === 'success' ? 'mdi-check-circle' :
                toast.type === 'error' ? 'mdi-alert-circle' :
                'mdi-information'
              ]"
            ></i>
          </div>
          <span class="text-xs font-bold leading-snug tracking-tight text-slate-800 dark:text-slate-100">{{ toast.message }}</span>
        </div>
      </TransitionGroup>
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
  departmentsList,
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
    label: `${s.name} (${s.time})`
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