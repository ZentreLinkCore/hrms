<template>
  <div class="overflow-x-auto min-w-full scrollbar-thin">
    <table class="min-w-full border-collapse text-left">
      <thead>
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 text-[10px] md:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
          <th class="py-3 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employee</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employment Type</th>
          <th
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-purple-700 dark:text-purple-400 bg-purple-500/5"
            rowspan="2">Total OT Hours</th>
          <th v-if="visibleOtColspan > 0"
            class="py-2.5 px-4 border-b border-slate-200 dark:border-slate-700 bg-purple-500/5 text-purple-700 dark:text-purple-400 text-center font-bold text-xs"
            :colspan="visibleOtColspan">Overtime Breakdown (Hours)</th>
          <th class="py-3 px-4 border-l border-slate-200/50 dark:border-slate-800" rowspan="2">Status</th>
        </tr>
        <tr v-if="visibleOtColspan > 0"
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/20 text-[9px] md:text-[10px] font-bold text-slate-455 dark:text-slate-500 uppercase tracking-wider text-center">
          <th v-if="isColVisible('ot_reg')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Regular OT">Reg
          </th>
          <th v-if="isColVisible('ot_rd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Rest Day OT">RD
          </th>
          <th v-if="isColVisible('ot_sh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday OT">SH</th>
          <th v-if="isColVisible('ot_shrd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day OT">SHRD</th>
          <th v-if="isColVisible('ot_lh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday OT">LH</th>
          <th v-if="isColVisible('ot_lhrd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day OT">LHRD</th>
          <th v-if="isColVisible('ot_lsh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday OT">LSH</th>
          <th v-if="isColVisible('ot_lshrd')" class="py-2 px-2 bg-purple-500/5" title="Double Holiday Rest Day OT">LSHRD
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 text-xs">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-800/25 transition-colors group">
          <!-- Employee details column -->
          <td
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 sticky left-0 bg-white dark:bg-slate-800 z-10">
            <div class="flex items-center gap-2.5">
              <div
                class="w-8 h-8 rounded-xl bg-gradient-to-tr from-slate-150 to-slate-200 dark:from-slate-800 dark:to-slate-700 flex items-center justify-center font-bold text-slate-700 dark:text-slate-250 uppercase shadow-sm border border-slate-200/40 dark:border-slate-650 shrink-0">
                {{ emp.fullname.charAt(0) }}
              </div>
              <div class="min-w-0">
                <p
                  class="font-bold text-slate-855 dark:text-slate-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors truncate">
                  {{ emp.fullname }}
                </p>
                <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-450 truncate">
                  <span class="text-blue-600 dark:text-blue-400 font-semibold">{{ emp.empid }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span class="max-w-[120px] truncate">{{ emp.position }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span class="max-w-[100px] truncate">{{ emp.unit }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Employment Type -->
          <td class="py-3 px-4 border-r border-slate-100 dark:border-slate-800/30 text-slate-650 dark:text-slate-350">
            {{ emp.employee_type }}
          </td>

          <!-- Total OT Hours -->
          <td class="py-3 px-4 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/50"
            :class="emp.ot_hrs > 0 ? 'text-purple-650 dark:text-purple-400 font-bold bg-purple-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.ot_hrs) }}
          </td>

          <!-- Regular OT -->
          <td v-if="isColVisible('ot_reg')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_reg) }}
          </td>

          <!-- Rest Day OT -->
          <td v-if="isColVisible('ot_rd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_rd) }}
          </td>

          <!-- Special Holiday OT -->
          <td v-if="isColVisible('ot_sh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_sh) }}
          </td>

          <!-- Special Holiday Rest Day OT -->
          <td v-if="isColVisible('ot_shrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_shrd) }}
          </td>

          <!-- Regular Holiday OT -->
          <td v-if="isColVisible('ot_lh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_lh) }}
          </td>

          <!-- Regular Holiday Rest Day OT -->
          <td v-if="isColVisible('ot_lhrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_lhrd) }}
          </td>

          <!-- Double Holiday OT -->
          <td v-if="isColVisible('ot_lsh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_lsh) }}
          </td>

          <!-- Double Holiday Rest Day OT -->
          <td v-if="isColVisible('ot_lshrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/50 bg-purple-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.ot_lshrd) }}
          </td>

          <!-- Status badge -->
          <td class="py-3 px-4 text-center">
            <span
              class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1 shadow-sm"
              :class="emp.processing_status === 'Locked'
                ? 'bg-slate-100 text-slate-605 dark:bg-slate-900 dark:text-slate-455 border border-slate-200 dark:border-slate-700/60'
                : 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-500/20'">
              <i :class="emp.processing_status === 'Locked' ? 'mdi mdi-lock' : 'mdi mdi-lock-open-variant'"
                class="text-xs"></i>
              <span>{{ emp.processing_status }}</span>
            </span>
          </td>
        </tr>

        <!-- Empty State -->
        <tr v-if="employees.length === 0">
          <td :colspan="totalVisibleColumns" class="py-12 text-center text-slate-450">
            <div class="flex flex-col items-center gap-2">
              <i class="mdi mdi-account-question-outline text-4xl text-slate-300"></i>
              <span class="text-sm font-semibold">No records matches active filters</span>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  employees: {
    type: Array,
    required: true
  }
});

function formatHours(val) {
  if (!val || val === 0) return "-";
  return val.toFixed(2);
}

const isColVisible = (field) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => {
    const val = parseFloat(emp[field]);
    return !isNaN(val) && val > 0;
  });
};

const visibleOtColspan = computed(() => {
  let count = 0;
  const fields = ['ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const totalVisibleColumns = computed(() => {
  // Employee (1) + EmpType (1) + Total OT (1) + Status (1) = 4
  let count = 4;
  count += visibleOtColspan.value;
  return count;
});
</script>

<style scoped></style>
