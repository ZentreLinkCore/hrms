<template>
  <div class="overflow-x-auto min-w-full scrollbar-thin">
    <table class="min-w-full border-collapse text-left">
      <thead>
        <!-- Main Groups Row -->
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 text-[10px] md:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
          <th class="py-3 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employee</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employment Type</th>
          <th
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-sky-700 dark:text-sky-400 bg-sky-500/5"
            rowspan="2">Total NP Hours</th>
          <th
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-teal-700 dark:text-teal-400 bg-teal-500/5"
            rowspan="2">Total NP OT Hours</th>
          <th v-if="visibleNpColspan > 0"
            class="py-2 px-4 border-b border-slate-200 dark:border-slate-700 bg-sky-500/5 text-sky-700 dark:text-sky-400 text-center font-bold text-xs"
            :colspan="visibleNpColspan">Night Premium Breakdown (Hours)</th>
          <th v-if="visibleNpotColspan > 0"
            class="py-2 px-4 border-b border-slate-200 dark:border-slate-700 bg-teal-500/5 text-teal-700 dark:text-teal-400 text-center font-bold text-xs"
            :colspan="visibleNpotColspan">Night Premium OT Breakdown (Hours)</th>
          <th class="py-3 px-4" rowspan="2">Status</th>
        </tr>
        <!-- Sub-headers Row -->
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/20 text-[9px] md:text-[10px] font-bold text-slate-455 dark:text-slate-500 uppercase tracking-wider text-center">
          <!-- NP Breakdown -->
          <th v-if="isColVisible('np_npreg')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Night Premium">Reg</th>
          <th v-if="isColVisible('np_rd')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Rest Day Night Premium">RD</th>
          <th v-if="isColVisible('np_sh')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Night Premium">SH</th>
          <th v-if="isColVisible('np_shrd')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day Night Premium">SHRD</th>
          <th v-if="isColVisible('np_lh')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Night Premium">LH</th>
          <th v-if="isColVisible('np_lhrd')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day Night Premium">LHRD</th>
          <th v-if="isColVisible('np_lsh')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday Night Premium">LSH</th>
          <th v-if="isColVisible('np_lshrd')"
            class="py-2 px-2 bg-sky-500/5 border-r border-slate-200/50 dark:border-slate-800"
            title="Double Holiday Rest Day Night Premium">LSHRD</th>

          <!-- NPOT Breakdown -->
          <th v-if="isColVisible('npot_npot')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Night Premium OT">Reg</th>
          <th v-if="isColVisible('npot_rd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Rest Day Night Premium OT">RD</th>
          <th v-if="isColVisible('npot_sh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Night Premium OT">SH</th>
          <th v-if="isColVisible('npot_shrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day Night Premium OT">SHRD</th>
          <th v-if="isColVisible('npot_lh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Night Premium OT">LH</th>
          <th v-if="isColVisible('npot_lhrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day Night Premium OT">LHRD</th>
          <th v-if="isColVisible('npot_lsh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday Night Premium OT">LSH</th>
          <th v-if="isColVisible('npot_lshrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-200/50 dark:border-slate-800"
            title="Double Holiday Rest Day Night Premium OT">LSHRD</th>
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
                <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-455 truncate">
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

          <!-- Total NP Hours -->
          <td class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 font-bold"
            :class="getEmployeeNPHrs(emp) > 0 ? 'text-sky-655 dark:text-sky-400 bg-sky-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(getEmployeeNPHrs(emp)) }}
          </td>

          <!-- Total NP OT Hours -->
          <td class="py-3 px-4 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/50 font-bold"
            :class="getEmployeeNPOTHrs(emp) > 0 ? 'text-teal-605 dark:text-teal-400 bg-teal-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(getEmployeeNPOTHrs(emp)) }}
          </td>

          <!-- NP Breakdown details -->
          <td v-if="isColVisible('np_npreg')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_npreg) }}
          </td>
          <td v-if="isColVisible('np_rd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_rd) }}
          </td>
          <td v-if="isColVisible('np_sh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_sh) }}
          </td>
          <td v-if="isColVisible('np_shrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_shrd) }}
          </td>
          <td v-if="isColVisible('np_lh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_lh) }}
          </td>
          <td v-if="isColVisible('np_lhrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_lhrd) }}
          </td>
          <td v-if="isColVisible('np_lsh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_lsh) }}
          </td>
          <td v-if="isColVisible('np_lshrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/50 bg-sky-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.np_lshrd) }}
          </td>

          <!-- NPOT Breakdown details -->
          <td v-if="isColVisible('npot_npot')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_npot) }}
          </td>
          <td v-if="isColVisible('npot_rd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_rd) }}
          </td>
          <td v-if="isColVisible('npot_sh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_sh) }}
          </td>
          <td v-if="isColVisible('npot_shrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_shrd) }}
          </td>
          <td v-if="isColVisible('npot_lh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_lh) }}
          </td>
          <td v-if="isColVisible('npot_lhrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_lhrd) }}
          </td>
          <td v-if="isColVisible('npot_lsh')"
            class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-850 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_lsh) }}
          </td>
          <td v-if="isColVisible('npot_lshrd')"
            class="py-3 px-2 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/50 bg-teal-500/5/30 text-slate-700 dark:text-slate-350">
            {{ formatHours(emp.npot_lshrd) }}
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
          <td :colspan="totalVisibleColumns" class="py-12 text-center text-slate-455">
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

function getEmployeeNPHrs(emp) {
  return (emp.np_npreg || 0) + (emp.np_rd || 0) + (emp.np_sh || 0) + (emp.np_shrd || 0) + (emp.np_lh || 0) + (emp.np_lhrd || 0) + (emp.np_lsh || 0) + (emp.np_lshrd || 0);
}

function getEmployeeNPOTHrs(emp) {
  return (emp.npot_npot || 0) + (emp.npot_rd || 0) + (emp.npot_sh || 0) + (emp.npot_shrd || 0) + (emp.npot_lh || 0) + (emp.npot_lhrd || 0) + (emp.npot_lsh || 0) + (emp.npot_lshrd || 0);
}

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

const visibleNpColspan = computed(() => {
  let count = 0;
  const fields = ['np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const visibleNpotColspan = computed(() => {
  let count = 0;
  const fields = ['npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const totalVisibleColumns = computed(() => {
  let count = 5;
  count += visibleNpColspan.value;
  count += visibleNpotColspan.value;
  return count;
});
</script>

<style scoped></style>
