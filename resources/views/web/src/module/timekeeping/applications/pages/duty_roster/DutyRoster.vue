<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
    <div class="max-w-[1600px] mx-auto w-full space-y-6">
      <!-- 1. Header (breadcrumb + hero + toolbar) -->
      <DutyRosterHeader
        v-model:viewMode="viewMode"
        v-model:searchQuery="searchQuery"
        v-model:selectedDepartment="selectedDepartment"
        v-model:selectedShiftType="selectedShiftType"
        v-model:selectedStatus="selectedStatus"
        :active-date="activeDate"
        :active-period-days="activePeriodDays"
        @prev="navigatePrev"
        @next="navigateNext"
        @today="navigateToday"
        @add-schedule="openAddModal(null, '')"
        @export="exportRoster"
        @toast="triggerToast"
      />

      <!-- 2. Statistics Dashboard Cards -->
      <DutyRosterStats :metrics="metrics" />

      <!-- 3. Main Calendar/Grid Layout -->
      <DutyRosterGrid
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

    <!-- 4. Side Inspection Panel -->
    <DutyRosterDetails
      :is-open="isSidePanelOpen"
      :employee="selectedShiftEmployee"
      :date="selectedShiftDate"
      :details="selectedShiftDetails"
      :all-employees="employees"
      :active-period-days="activePeriodDays"
      @close="closeShiftDetails"
      @save-assignment="handleSaveShift"
      @delete-assignment="handleDeleteShift"
      @swap-shifts="handleDrop"
      @toast="triggerToast"
    />

    <!-- 5. Schedule Create Form Modal -->
    <Modal
      :show="isAddModalOpen"
      @update:show="isAddModalOpen = $event"
      dialogClass="max-w-md"
    >
      <div class="p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-3">
          <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            Assign Duty Shift
          </h3>
          <button
            type="button"
            class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
            @click="isAddModalOpen = false"
          >
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>

        <!-- Employee Select -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Target Employee</label>
          <CSelect
            v-model="editForm.employeeId"
            :options="employeeOptions"
            placeholder="Select Employee"
            :clearable="false"
          />
        </div>

        <!-- Date selector -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Duty Date</label>
          <VDatePicker
            v-model:value="editForm.date"
            format="YYYY-MM-DD"
            valueType="format"
            placeholder="Select Duty Date"
            style="width: 100% !important;"
            :input-class="'form-input-control'"
          />
        </div>

        <!-- Shift selector -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Assigned Shift</label>
          <CSelect
            v-model="editForm.shiftName"
            :options="shiftOptions"
            placeholder="Select Shift"
            :clearable="false"
          />
        </div>

        <!-- Location selection -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Site / Office Location</label>
          <CSelect
            v-model="editForm.location"
            :options="locationOptions"
            placeholder="Select Location"
            :clearable="false"
          />
        </div>

        <!-- Roster Notes -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Shift Notes / Handover Guidelines</label>
          <textarea
            v-model="editForm.notes"
            rows="2"
            placeholder="Assign specific notes or handover requirements..."
            class="form-textarea-control"
          ></textarea>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-700 pt-4 mt-2">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700"
            @click="isAddModalOpen = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-5 py-2 bg-teal-600 hover:bg-teal-500 text-white rounded-lg text-xs font-bold shadow-sm transition-colors"
            @click="handleSaveShift(editForm)"
          >
            Assign Schedule
          </button>
        </div>
      </div>
    </Modal>

    <!-- 6. Dynamic Toast Notification Popups container -->
    <div class="fixed bottom-5 right-5 z-9999 flex flex-col gap-2 max-w-sm w-full pointer-events-none">
      <div
        v-for="toast in notifications"
        :key="toast.id"
        class="toast-alert pointer-events-auto transform transition-all duration-300 animate-scale-in"
        :class="[
          toast.type === 'success' ? 'bg-white dark:bg-slate-800 border-emerald-500/30 text-emerald-700 dark:text-emerald-400 shadow-xl shadow-emerald-500/5' :
          toast.type === 'error' ? 'bg-white dark:bg-slate-800 border-rose-500/30 text-rose-700 dark:text-rose-400 shadow-xl shadow-rose-500/5' :
          'bg-white dark:bg-slate-800 border-teal-500/30 text-teal-700 dark:text-teal-400 shadow-xl shadow-teal-500/5'
        ]"
      >
        <i
          class="mdi text-base"
          :class="[
            toast.type === 'success' ? 'mdi-check-circle-outline' :
            toast.type === 'error' ? 'mdi-alert-circle-outline' :
            'mdi-information-outline'
          ]"
        ></i>
        <span>{{ toast.message }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useDutyRoster } from "./composables/useDutyRoster";
import DutyRosterHeader from "./components/DutyRosterHeader.vue";
import DutyRosterStats from "./components/DutyRosterStats.vue";
import DutyRosterGrid from "./components/DutyRosterGrid.vue";
import DutyRosterDetails from "./components/DutyRosterDetails.vue";
import Modal from "@/src/components/Modal.vue";
import CSelect from "@/src/components/select/CSelect.vue";
import VDatePicker from "vue-datepicker-next";

const {
  isLoading,
  isError,
  errorMessage,
  employees,
  roster,
  currentPage,
  pagination,
  metrics,
  activeDate,
  viewMode,
  activePeriodDays,
  searchQuery,
  selectedDepartment,
  selectedShiftType,
  selectedStatus,
  isSidePanelOpen,
  selectedShiftDetails,
  selectedShiftEmployee,
  selectedShiftDate,
  isAddModalOpen,
  editForm,
  notifications,
  triggerToast,
  navigateNext,
  navigatePrev,
  navigateToday,
  handleDragStart,
  handleDrop,
  openShiftDetails,
  closeShiftDetails,
  openAddModal,
  handleSaveShift,
  handleDeleteShift,
  exportRoster,
  shiftsList
} = useDutyRoster();

// Compute employees list in CSelect expected option structure
const employeeOptions = computed(() => {
  return employees.value.map((e) => ({
    value: e.id,
    label: `${e.name} (${e.id})`,
    image: e.avatar
  }));
});

// Compute dynamic shifts options fetched from backend database
const shiftOptions = computed(() => {
  return shiftsList.value.map((s) => {
    let iconClass = "mdi mdi-weather-sunny text-amber-500";
    const nameLower = s.name.toLowerCase();
    if (nameLower.includes("night")) {
      iconClass = "mdi mdi-weather-night text-indigo-500";
    } else if (nameLower.includes("rest")) {
      iconClass = "mdi mdi-calendar-blank text-slate-400";
    } else if (nameLower.includes("leave")) {
      iconClass = "mdi mdi-account-off text-rose-500";
    } else if (nameLower.includes("wfh") || nameLower.includes("home")) {
      iconClass = "mdi mdi-home-outline text-purple-500";
    }
    return {
      value: s.name,
      label: `${s.name} (${s.time})`,
      icon: iconClass
    };
  });
});

// Standard office sites dropdown options
const locationOptions = [
  { value: "Main Office", label: "Main Office", icon: "mdi mdi-office-building text-slate-400" },
  { value: "Warehouse A", label: "Warehouse A", icon: "mdi mdi-warehouse text-slate-400" },
  { value: "Remote", label: "Remote / Home Office", icon: "mdi mdi-home-outline text-slate-400" }
];
</script>

<style scoped>
.form-input-control {
  width: 100%;
  padding: 0.625rem 0.75rem;
  border-radius: 0.5rem;
  border: 1px solid rgb(226 232 240);
  background-color: rgb(248 250 252);
  font-size: 0.875rem;
  line-height: 1.25rem;
  margin-top: 0.25rem;
  outline: 2px solid transparent;
  outline-offset: 2px;
  transition: all 0.15s ease;
  cursor: pointer;
  color: rgb(51 65 85);
}
:global(.dark) .form-input-control {
  border-color: rgb(51 65 85);
  background-color: rgb(15 23 42);
  color: rgb(226 232 240);
}
.form-input-control:focus {
  border-color: rgb(20 184 166);
  box-shadow: 0 0 0 4px rgb(20 184 166 / 0.1);
}
.form-textarea-control {
  width: 100%;
  padding: 0.625rem 0.75rem;
  border-radius: 0.5rem;
  border: 1px solid rgb(226 232 240);
  background-color: rgb(248 250 252);
  font-size: 0.875rem;
  line-height: 1.25rem;
  margin-top: 0.25rem;
  outline: 2px solid transparent;
  outline-offset: 2px;
  transition: all 0.15s ease;
  color: rgb(51 65 85);
}
:global(.dark) .form-textarea-control {
  border-color: rgb(51 65 85);
  background-color: rgb(15 23 42);
  color: rgb(226 232 240);
}
.form-textarea-control:focus {
  border-color: rgb(20 184 166);
  box-shadow: 0 0 0 4px rgb(20 184 166 / 0.1);
}

.toast-alert {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.875rem;
  border-radius: 0.75rem;
  border-width: 1px;
  font-size: 0.75rem;
  font-weight: 800;
  transition: all 0.3s ease;
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.95) translateY(10px);
  }
  to {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}
.animate-scale-in {
  animation: scaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
