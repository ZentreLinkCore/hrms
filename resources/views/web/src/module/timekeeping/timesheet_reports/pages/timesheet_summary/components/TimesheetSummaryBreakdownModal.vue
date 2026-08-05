<template>
  <Modal :show="show" dialog-class="max-w-3xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="employee" class="flex flex-col max-h-[90vh] text-left">
      <!-- Fixed Header (Sticky Top) -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 shrink-0 bg-white dark:bg-slate-900 z-10">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 border border-teal-500/20 flex items-center justify-center">
            <i class="mdi mdi-clock-fast text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              Timesheet Calculation Drill-Down
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Detailed regular hours, attendance exceptions, leave breakdown, and overtime premiums
            </p>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Scrollable Body -->
      <div class="p-6 space-y-6 overflow-y-auto grow custom-scrollbar">
        <!-- Employee Header Summary Card -->
        <div class="bg-slate-50 dark:bg-slate-900/70 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3.5">
            <div v-if="hasCustomProfile(employee.profile)" class="w-11 h-11 rounded-xl shadow-md overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
              <img class="w-full h-full object-cover" :src="getProfileImage(employee.profile)" :alt="`${employee.fullname} profile`" />
            </div>
            <div v-else class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white font-black text-base flex items-center justify-center shadow-md shadow-teal-500/20 shrink-0">
              {{ getInitials(employee.fullname) }}
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-sm font-black text-slate-900 dark:text-white">
                  {{ employee.fullname }}
                </h4>
                <span class="font-mono text-[11px] font-bold text-teal-600 dark:text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded-md border border-teal-200/50">
                  {{ employee.empid }}
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ employee.position || 'Employee' }} — <span class="font-semibold text-slate-700 dark:text-slate-300">{{ employee.unit || 'General' }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <span
              v-if="employee.processing_status === 'Processed'"
              class="inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 px-3 py-1 text-xs font-bold text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
            >
              <i class="mdi mdi-check-circle-outline text-xs"></i>
              Processed
            </span>
            <span
              v-else-if="employee.processing_status === 'Locked'"
              class="inline-flex items-center gap-1 rounded-full bg-purple-50 dark:bg-purple-950/60 px-3 py-1 text-xs font-bold text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40"
            >
              <i class="mdi mdi-lock-outline text-xs"></i>
              Locked
            </span>
            <span
              v-else
              class="inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-950/60 px-3 py-1 text-xs font-bold text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
            >
              <i class="mdi mdi-clock-outline text-xs"></i>
              {{ employee.processing_status || 'Pending Cut-off' }}
            </span>
          </div>
        </div>

        <!-- Quick Metrics Grid (4 Cards) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Regular Hours</span>
            <span class="text-base font-black font-mono text-slate-900 dark:text-white mt-0.5 block">
              {{ formatHours(employee.reg_hrs) }} <span class="text-xs text-slate-400 font-normal">hrs</span>
            </span>
          </div>
          <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Worked Hours</span>
            <span class="text-base font-black font-mono text-teal-600 dark:text-teal-400 mt-0.5 block">
              {{ formatHours(employee.worked_hrs) }} <span class="text-xs text-slate-400 font-normal">hrs</span>
            </span>
          </div>
          <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Overtime Hours</span>
            <span class="text-base font-black font-mono text-purple-600 dark:text-purple-400 mt-0.5 block">
              {{ formatHours(employee.ot_hrs) }} <span class="text-xs text-slate-400 font-normal">hrs</span>
            </span>
          </div>
          <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Absents</span>
            <span class="text-base font-black font-mono text-rose-600 dark:text-rose-400 mt-0.5 block">
              {{ formatDays(employee.absents) }} <span class="text-xs text-slate-400 font-normal">days</span>
            </span>
          </div>
        </div>

        <!-- Main 2-Column Calculation Breakdown Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <!-- Left Column: Attendance & Leaves Section -->
          <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-4">
            <!-- Exceptions Section -->
            <div class="space-y-3">
              <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700">
                <div class="w-6 h-6 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                  <i class="mdi mdi-clock-alert-outline text-sm"></i>
                </div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Attendance Exceptions
                </h5>
              </div>

              <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Late Duration</span>
                  <span class="font-mono font-bold" :class="employee.late_hrs > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400'">
                    {{ formatHours(employee.late_hrs) }} hrs
                  </span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Undertime Duration</span>
                  <span class="font-mono font-bold" :class="employee.ut_hrs > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400'">
                    {{ formatHours(employee.ut_hrs) }} hrs
                  </span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Absences Total</span>
                  <span class="font-mono font-bold" :class="employee.absents > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
                    {{ formatDays(employee.absents) }} days
                  </span>
                </div>
                <div class="flex justify-between items-center py-1">
                  <span class="text-slate-500 dark:text-slate-400">Total Leaves Taken</span>
                  <span class="font-mono font-bold text-blue-600 dark:text-blue-400">
                    {{ formatDays(employee.leaves) }} days
                  </span>
                </div>
              </div>
            </div>

            <!-- Approved Leaves Breakdown Section -->
            <div class="pt-2 space-y-3 border-t border-slate-100 dark:border-slate-700">
              <div class="flex items-center gap-2 pb-2">
                <div class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                  <i class="mdi mdi-calendar-check text-sm"></i>
                </div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Approved Leave Types
                </h5>
              </div>

              <div v-if="employee.leave_breakdown && employee.leave_breakdown.length > 0" class="space-y-2 text-xs">
                <div
                  v-for="(lb, idx) in employee.leave_breakdown"
                  :key="idx"
                  class="flex justify-between items-center py-1.5 px-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700/60"
                >
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-slate-700 dark:text-slate-200">{{ lb.leave_alias || lb.leave_type }}</span>
                    <span
                      v-if="Number(lb.is_carryover) === 1"
                      class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-300/30"
                    >
                      Adjustment
                    </span>
                  </div>
                  <span class="font-mono font-bold text-blue-600 dark:text-blue-400">
                    {{ lb.days }} {{ Number(lb.days) === 1 ? 'day' : 'days' }}
                  </span>
                </div>
              </div>
              <p v-else class="text-xs text-slate-400 italic py-1">
                No leave applications recorded for this cutoff.
              </p>
            </div>
          </div>

          <!-- Right Column: Holiday & Overtime Premium Section -->
          <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-4">
            <!-- Overtime & Holiday Breakdown -->
            <div class="space-y-3">
              <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700">
                <div class="w-6 h-6 rounded-lg bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                  <i class="mdi mdi-clock-fast text-sm"></i>
                </div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Holiday & Overtime Hours
                </h5>
              </div>

              <div class="space-y-2 text-xs">
                <div v-if="employee.ot_reg > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Regular OT</span>
                  <span class="font-mono font-bold text-purple-600 dark:text-purple-400">{{ formatHours(employee.ot_reg) }} hrs</span>
                </div>
                <div v-if="employee.ot_rd > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Rest Day OT</span>
                  <span class="font-mono font-bold text-purple-600 dark:text-purple-400">{{ formatHours(employee.ot_rd) }} hrs</span>
                </div>
                <div v-if="employee.ot_sh > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Special Holiday OT</span>
                  <span class="font-mono font-bold text-purple-600 dark:text-purple-400">{{ formatHours(employee.ot_sh) }} hrs</span>
                </div>
                <div v-if="employee.ot_lh > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Regular Holiday OT</span>
                  <span class="font-mono font-bold text-purple-600 dark:text-purple-400">{{ formatHours(employee.ot_lh) }} hrs</span>
                </div>
                <div v-if="employee.h_sh > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Special Holiday Worked</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">{{ formatHours(employee.h_sh) }} hrs</span>
                </div>
                <div v-if="employee.h_lh > 0" class="flex justify-between items-center py-1">
                  <span class="text-slate-500 dark:text-slate-400">Regular Holiday Worked</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">{{ formatHours(employee.h_lh) }} hrs</span>
                </div>
                <div v-if="!hasOvertimeDetails" class="text-xs text-slate-400 italic py-1">
                  No overtime or holiday hours rendered for this cutoff.
                </div>
              </div>
            </div>

            <!-- Night Differential Breakdown -->
            <div class="pt-2 space-y-3 border-t border-slate-100 dark:border-slate-700">
              <div class="flex items-center gap-2 pb-2">
                <div class="w-6 h-6 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                  <i class="mdi mdi-weather-night text-sm"></i>
                </div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Night Differential & Night OT
                </h5>
              </div>

              <div class="space-y-2 text-xs">
                <div v-if="employee.np_npreg > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Regular Night Premium</span>
                  <span class="font-mono font-bold text-indigo-600 dark:text-indigo-400">{{ formatHours(employee.np_npreg) }} hrs</span>
                </div>
                <div v-if="employee.np_rd > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Rest Day Night Premium</span>
                  <span class="font-mono font-bold text-indigo-600 dark:text-indigo-400">{{ formatHours(employee.np_rd) }} hrs</span>
                </div>
                <div v-if="employee.npot_npot > 0" class="flex justify-between items-center py-1">
                  <span class="text-slate-500 dark:text-slate-400">Night Premium OT</span>
                  <span class="font-mono font-bold text-teal-600 dark:text-teal-400">{{ formatHours(employee.npot_npot) }} hrs</span>
                </div>
                <div v-if="!hasNightDiffDetails" class="text-xs text-slate-400 italic py-1">
                  No night differential hours accumulated.
                </div>
              </div>
            </div>

            <!-- Late Approved / Retro Adjustments Section -->
            <div class="pt-2 space-y-3 border-t border-slate-100 dark:border-slate-700">
              <div class="flex items-center gap-2 pb-2">
                <div class="w-6 h-6 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                  <i class="mdi mdi-clock-check-outline text-sm"></i>
                </div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Late Approvals / Retro Adjustments
                </h5>
              </div>

              <div v-if="hasAdjustmentDetails" class="space-y-2 text-xs">
                <div v-if="parseFloat(employee.adj_aa_reg) > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Attendance Adjustment (Worked Hrs)</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">+{{ formatHours(employee.adj_aa_reg) }} hrs</span>
                </div>
                <div v-if="parseFloat(employee.adj_ot_reg) > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Overtime Adjustment</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">+{{ formatHours(employee.adj_ot_reg) }} hrs</span>
                </div>
                <div v-if="parseFloat(employee.adj_np_reg) > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Night Diff Adjustment</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">+{{ formatHours(employee.adj_np_reg) }} hrs</span>
                </div>
                <div v-if="parseFloat(employee.adj_npot_reg) > 0" class="flex justify-between items-center py-1 border-b border-slate-50 dark:border-slate-800/40">
                  <span class="text-slate-500 dark:text-slate-400">Night OT Adjustment</span>
                  <span class="font-mono font-bold text-amber-600 dark:text-amber-400">+{{ formatHours(employee.adj_npot_reg) }} hrs</span>
                </div>
              </div>
              <p v-else class="text-xs text-slate-400 italic py-1">
                No carryover adjustments from prior cutoffs recorded.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Fixed Footer (Sticky Bottom) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3 shrink-0 bg-white dark:bg-slate-900">
        <button
          type="button"
          class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors shadow-sm cursor-pointer"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  show: boolean;
  employee: any;
  period?: any;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const formatHours = (val: any) => {
  if (val === undefined || val === null || val === '-') return '0.00';
  const num = parseFloat(val);
  return isNaN(num) ? '0.00' : num.toFixed(2);
};

const formatDays = (val: any) => {
  if (val === undefined || val === null || val === '-') return '0';
  const num = parseFloat(val);
  return isNaN(num) ? '0' : num.toString();
};

const hasOvertimeDetails = computed(() => {
  if (!props.employee) return false;
  const fields = ['ot_reg', 'ot_rd', 'ot_sh', 'ot_lh', 'h_sh', 'h_lh'];
  return fields.some(f => parseFloat(props.employee[f]) > 0);
});

const hasNightDiffDetails = computed(() => {
  if (!props.employee) return false;
  const fields = ['np_npreg', 'np_rd', 'np_sh', 'np_lh', 'npot_npot'];
  return fields.some(f => parseFloat(props.employee[f]) > 0);
});

const hasAdjustmentDetails = computed(() => {
  if (!props.employee) return false;
  const fields = [
    'adj_aa_reg', 'adj_aa_rd', 'adj_aa_sh', 'adj_aa_lh',
    'adj_ot_reg', 'adj_ot_rd', 'adj_ot_sh', 'adj_ot_lh',
    'adj_np_reg', 'adj_np_rd', 'adj_np_sh', 'adj_np_lh',
    'adj_npot_reg', 'adj_npot_rd', 'adj_npot_sh', 'adj_npot_lh'
  ];
  return fields.some(f => parseFloat(props.employee[f]) > 0);
});
</script>

<style scoped></style>
