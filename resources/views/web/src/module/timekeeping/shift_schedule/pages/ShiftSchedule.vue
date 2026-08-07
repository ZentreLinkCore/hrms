<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :isVisible="store.isLoading.value && !store.shifts.value.length" message="Loading Shift Schedule…" />

    <!-- Header Banner -->
    <ShiftScheduleHeader :store="store" />

    <!-- Metric KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="flex items-center gap-3.5 p-4 md:p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="w-11 h-11 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.activeShiftTemplates }}
          </p>
          <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate mt-0.5">
            Active Shift Templates
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 md:p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="w-11 h-11 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-weather-night text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.nightShiftTemplates }}
          </p>
          <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate mt-0.5">
            Night Shifts
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 md:p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.employeesOnDefaultSchedule }}
          </p>
          <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate mt-0.5">
            Employees Assigned
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 md:p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-weekend-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.restDayTemplates }}
          </p>
          <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate mt-0.5">
            Rest Day Templates
          </p>
        </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200 dark:border-slate-700">
      <nav class="flex gap-6 -mb-px">
        <button
          type="button"
          :class="[
            'pb-3 text-xs font-black uppercase tracking-wider transition-all duration-200 relative cursor-pointer',
            store.activeTab.value === 'templates'
              ? 'text-blue-600 dark:text-blue-400'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'
          ]"
          @click="store.activeTab.value = 'templates'"
        >
          Shift Templates
          <span
            v-if="store.activeTab.value === 'templates'"
            class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 dark:bg-blue-400 rounded-full"
          ></span>
        </button>

        <button
          type="button"
          :class="[
            'pb-3 text-xs font-black uppercase tracking-wider transition-all duration-200 relative cursor-pointer',
            store.activeTab.value === 'policies'
              ? 'text-blue-600 dark:text-blue-400'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'
          ]"
          @click="store.activeTab.value = 'policies'"
        >
          Schedule Policies
          <span
            v-if="store.activeTab.value === 'policies'"
            class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 dark:bg-blue-400 rounded-full"
          ></span>
        </button>
      </nav>
    </div>

    <!-- Tab Contents -->
    <ShiftTemplateList v-if="store.activeTab.value === 'templates'" :store="store" />
    <ShiftPolicySettings v-else :store="store" />

    <!-- Global Modal -->
    <ShiftTemplateModal
      :show="store.isModalOpen.value"
      :form="store.form"
      :shifts="store.shifts.value"
      :is-saving="store.isSaving.value"
      :is-editing="Boolean(store.selectedShift.value)"
      @update:show="(val) => { if (!val) store.closeModal(); }"
      @submit="store.submitShift"
    />

    <!-- Shift Delete Reassign Modal -->
    <ShiftDeleteReassignModal
      :is-open="store.isDeleteModalOpen.value"
      :shift-to-delete="store.shiftToDelete.value"
      :linked-count="store.linkedEmployeesCount.value"
      :available-shifts="store.allShifts.value"
      :is-submitting="store.isDeleting.value"
      @close="store.closeDeleteModal"
      @confirm="store.confirmReassignDelete"
    />

    <!-- Styled Delete Confirmation Alert Modal -->
    <ConfirmAlert
      :show="store.showDeleteConfirmModal.value"
      type="danger"
      title="Delete Shift Template"
      :message="'Are you sure you want to delete shift template \'' + (store.shiftPendingDelete.value?.name || store.shiftPendingDelete.value?.code || '') + '\'?'"
      confirmText="Delete Shift"
      @update:show="store.showDeleteConfirmModal.value = $event"
      @confirm="store.confirmInitialDelete"
    />
    <!-- 7-Day Weekly Pattern Modal -->
    <ShiftWeeklyPatternModal
      :is-open="store.isPatternModalOpen.value"
      :shift="store.selectedPatternShift.value"
      @close="store.closePatternModal"
    />
  </div>
</template>

<script setup lang="ts">
import LoadingState from '@/src/components/LoadingState.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';
import ShiftScheduleHeader from '../components/ShiftScheduleHeader.vue';
import ShiftTemplateList from '../components/ShiftTemplateList.vue';
import ShiftPolicySettings from '../components/ShiftPolicySettings.vue';
import ShiftTemplateModal from '../components/ShiftTemplateModal.vue';
import ShiftDeleteReassignModal from '../components/ShiftDeleteReassignModal.vue';
import ShiftWeeklyPatternModal from '../components/ShiftWeeklyPatternModal.vue';
import { useShiftSchedule } from '../composables/useShiftSchedule';

const store = useShiftSchedule();
</script>
