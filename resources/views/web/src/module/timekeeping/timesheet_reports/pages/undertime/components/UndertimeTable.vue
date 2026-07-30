<template>
  <div class="overflow-x-auto min-w-full scrollbar-thin">
    <table class="min-w-full border-collapse text-left">
      <thead>
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 text-[10px] md:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
          <th class="py-3 px-4 text-left border-r border-slate-200/50 dark:border-slate-800">Employee</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800">Employment Type</th>
          <th v-if="isColVisible('reg_hrs')" class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800">
            Regular Hours</th>
          <th v-if="isColVisible('worked_hrs')" class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800">
            Worked Hours</th>
          <th v-if="isColVisible('ut_hrs')"
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-orange-655 dark:text-orange-400 bg-orange-500/5">
            Undertime Hours</th>
          <th class="py-3 px-4">Status</th>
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
          <td class="py-3 px-4 border-r border-slate-100 dark:border-slate-800/30 text-slate-655 dark:text-slate-350">
            {{ emp.employee_type }}
          </td>

          <!-- Regular Hours -->
          <td v-if="isColVisible('reg_hrs')"
            class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.reg_hrs) }}
          </td>

          <!-- Worked Hours -->
          <td v-if="isColVisible('worked_hrs')"
            class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 text-slate-850 dark:text-slate-200">
            {{ formatHours(emp.worked_hrs) }}
          </td>

          <!-- Undertime Hours -->
          <td v-if="isColVisible('ut_hrs')"
            class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30"
            :class="emp.ut_hrs > 0 ? 'text-orange-600 dark:text-orange-400 font-bold bg-orange-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.ut_hrs) }}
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
          <td :colspan="3 + visibleColumnsCount" class="py-12 text-center text-slate-450">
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

const visibleColumnsCount = computed(() => {
  let count = 0;
  if (isColVisible('reg_hrs')) count++;
  if (isColVisible('worked_hrs')) count++;
  if (isColVisible('ut_hrs')) count++;
  return count;
});
</script>

<style scoped></style>
