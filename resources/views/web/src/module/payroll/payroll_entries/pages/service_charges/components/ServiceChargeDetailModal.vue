<template>
  <Modal
    :show="show"
    dialogClass="max-w-6xl"
    @update:show="$emit('update:show', $event)"
  >
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
      <!-- Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-950 text-white flex items-center justify-between border-b border-slate-700">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400">
            <i class="mdi mdi-file-document-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold">Transaction Details</h3>
            <p class="text-xs text-slate-300">
              Cut Off:
              <span class="font-semibold text-white">{{ pool?.cut_off_start || '—' }}</span>
              to
              <span class="font-semibold text-white">{{ pool?.cut_off_end || '—' }}</span>
            </p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <!-- Summary tiles -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-700">
        <div>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider">Amount</p>
          <p class="text-base font-black text-slate-900 dark:text-white font-mono">{{ formatCurrency(pool?.amount || 0) }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider">Total Man Hours</p>
          <p class="text-base font-black text-slate-900 dark:text-white font-mono">{{ formatHours(pool?.total_man_hours || 0) }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider">Total Employees</p>
          <p class="text-base font-black text-slate-900 dark:text-white font-mono">{{ pool?.total_employees || 0 }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider">Total Net SC</p>
          <p class="text-base font-black text-cyan-600 dark:text-cyan-400 font-mono">{{ formatCurrency(pool?.total_net_sc || 0) }}</p>
        </div>
      </div>

      <!-- Body -->
      <div class="p-4 overflow-auto max-h-[calc(85vh-220px)]">
        <div v-if="isLoading" class="p-10 text-center text-slate-400">
          <i class="mdi mdi-loading mdi-spin text-3xl"></i>
          <div class="text-xs mt-2">Loading transaction details...</div>
        </div>

        <div v-else-if="rawEmployees.length > 0">
          <!-- Search input & Employee counter -->
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-3">
            <div class="relative flex-1 max-w-md">
              <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
              <input
                v-model="searchQuery"
                type="search"
                placeholder="Search employee name or ID..."
                class="w-full pl-9 pr-8 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all"
              />
              <button
                v-if="searchQuery"
                @click="searchQuery = ''"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
              >
                <i class="mdi mdi-close-circle text-sm"></i>
              </button>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400 font-medium self-end sm:self-center">
              Showing <span class="font-bold text-slate-800 dark:text-white">{{ filteredEmployees.length }}</span> of <span class="font-bold text-slate-800 dark:text-white">{{ rawEmployees.length }}</span> employees
            </div>
          </div>

          <!-- Table -->
          <div v-if="filteredEmployees.length > 0" class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
            <table class="w-full text-left border-collapse min-w-[1100px] text-xs">
              <thead>
                <tr class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
                  <th class="py-2.5 px-3 text-center">No.</th>
                  <th class="py-2.5 px-3">Employees</th>
                  <th class="py-2.5 px-3 text-right">Default Hours</th>
                  <th class="py-2.5 px-3 text-right">No. of Days</th>
                  <th class="py-2.5 px-3 text-right">Overtime Days</th>
                  <th class="py-2.5 px-3 text-right">Overtime Hours</th>
                  <th class="py-2.5 px-3 text-right text-emerald-600 dark:text-emerald-400">Add</th>
                  <th class="py-2.5 px-3 text-right">Absences Days</th>
                  <th class="py-2.5 px-3 text-right">Absences Hours</th>
                  <th class="py-2.5 px-3 text-right">Less</th>
                  <th class="py-2.5 px-3 text-right">Net Hours</th>
                  <th class="py-2.5 px-3 text-right">Share %</th>
                  <th class="py-2.5 px-3 text-right">Net SC / Employee</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr
                  v-for="emp in filteredEmployees"
                  :key="emp.idacct"
                  class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors"
                >
                  <td class="py-2.5 px-3 text-center text-slate-400 font-mono">{{ emp.no }}</td>
                  <td class="py-2.5 px-3">
                    <div class="font-semibold text-slate-900 dark:text-white">{{ emp.employee_name }}</div>
                    <div class="text-[10px] font-mono text-slate-400">{{ emp.empid }}</div>
                  </td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.default_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.no_of_days) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.overtime_days) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.overtime_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ formatHours(emp.add_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.absences_days) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatHours(emp.absences_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-rose-600 dark:text-rose-400">{{ formatHours(emp.less_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 dark:text-white">{{ formatHours(emp.net_hours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-600 dark:text-slate-300">{{ formatPercent(emp) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400">{{ formatCurrency(emp.net_sc_per_employee) }}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr class="border-t-2 border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800/80 font-bold">
                  <td class="py-2.5 px-3" colspan="10">Total ({{ filteredEmployees.length }} employees)</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-900 dark:text-white">{{ formatHours(totalNetHours) }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ totalSharePct }}</td>
                  <td class="py-2.5 px-3 text-right font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(filteredNetScTotal) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>

          <!-- Empty search results -->
          <EmptyState
            v-else
            title="No Matching Employees"
            description="No employee names or IDs matched your search query."
            icon="mdi-account-search-outline"
          />
        </div>

        <EmptyState
          v-else
          title="No Employee Records"
          description="This pool has no per-employee share rows."
          icon="mdi-account-off-outline"
        />
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { EmployeeShareDetail, ServiceChargePoolDetail } from '../types/types.service_charges';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  show: boolean;
  detail: ServiceChargePoolDetail | null;
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
}>();

const searchQuery = ref('');

const pool = computed(() => props.detail?.pool ?? null);
const rawEmployees = computed(() => props.detail?.employees ?? []);

const filteredEmployees = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return rawEmployees.value;
  return rawEmployees.value.filter((emp) =>
    (emp.employee_name && emp.employee_name.toLowerCase().includes(q)) ||
    (emp.empid && emp.empid.toLowerCase().includes(q))
  );
});

const totalNetHours = computed(() =>
  filteredEmployees.value.reduce((sum, e) => sum + (Number(e.net_hours) || 0), 0)
);

const filteredNetScTotal = computed(() =>
  filteredEmployees.value.reduce((sum, e) => sum + (Number(e.net_sc_per_employee) || 0), 0)
);

const totalSharePct = computed(() => {
  const poolAmt = pool.value?.amount || 0;
  const total = filteredEmployees.value.reduce((sum, e) => {
    if (typeof e.share_pct === 'number' && e.share_pct > 0) return sum + e.share_pct;
    const shareAmt = Number(e.net_sc_per_employee) || 0;
    if (poolAmt > 0 && shareAmt > 0) return sum + (shareAmt / poolAmt) * 100;
    const allNet = rawEmployees.value.reduce((s, emp) => s + (Number(emp.net_hours) || 0), 0);
    return allNet > 0 ? sum + ((Number(e.net_hours) || 0) / allNet) * 100 : sum;
  }, 0);
  return `${total.toFixed(2)}%`;
});

// Reset search on modal close
watch(() => props.show, (newVal) => {
  if (!newVal) searchQuery.value = '';
});

function formatHours(v: number): string {
  return Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatPercent(emp: EmployeeShareDetail): string {
  if (typeof emp.share_pct === 'number' && emp.share_pct > 0) {
    return `${emp.share_pct.toFixed(2)}%`;
  }
  const poolAmt = pool.value?.amount || 0;
  const shareAmt = Number(emp.net_sc_per_employee) || 0;
  if (poolAmt > 0 && shareAmt > 0) {
    return `${((shareAmt / poolAmt) * 100).toFixed(2)}%`;
  }
  const allNet = rawEmployees.value.reduce((sum, e) => sum + (Number(e.net_hours) || 0), 0);
  if (!allNet || allNet <= 0) return '0.00%';
  const pct = ((Number(emp.net_hours) || 0) / allNet) * 100;
  return `${pct.toFixed(2)}%`;
}
</script>
