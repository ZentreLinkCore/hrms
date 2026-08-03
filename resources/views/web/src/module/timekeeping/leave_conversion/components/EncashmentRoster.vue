<template>
  <div class="space-y-6">
    <!-- Filter & Roster Control Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-4">
      <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
        <!-- Search bar -->
        <div class="relative w-full lg:max-w-xs">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search employee, ID, or unit..."
            class="w-full pl-10 pr-4 py-2 border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40 text-slate-800 dark:text-slate-200 rounded-xl text-xs focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
          />
        </div>

        <!-- Filter Dropdowns & Primary Action Buttons -->
        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end">
          <div class="w-40">
            <CSelect
              v-model="filters.unit"
              :options="unitOptions"
              placeholder="All Units"
            />
          </div>
          <div class="w-36">
            <CSelect
              v-model="filters.status"
              :options="statusOptions"
              placeholder="All Status"
            />
          </div>
          <button
            @click="$emit('exportCsv')"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
          >
            <i class="mdi mdi-file-export-outline text-sm text-blue-600"></i>
            <span>Export Roster</span>
          </button>
          <button
            @click="$emit('batchProcess')"
            :disabled="selectedEmpIds.length === 0"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-xs inline-flex items-center gap-2 cursor-pointer"
          >
            <i class="mdi mdi-cash-check text-base"></i>
            <span>Batch Process Encashment</span>
          </button>
        </div>
      </div>

      <!-- Sticky Batch Toolbar -->
      <div 
        v-if="selectedEmpIds.length > 0"
        class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-3 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs"
      >
        <div class="flex items-center gap-2 font-bold text-blue-700 dark:text-blue-400">
          <i class="mdi mdi-checkbox-multiple-marked-circle text-base"></i>
          <span>{{ selectedEmpIds.length }} employee(s) selected for leave encashment</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
          <button
            @click="$emit('batchProcess')"
            class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs transition-colors cursor-pointer inline-flex items-center gap-1"
          >
            <i class="mdi mdi-cash-fast"></i> Process Selected Payouts
          </button>
          <button
            @click="$emit('clearSelection')"
            class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold rounded-lg text-xs cursor-pointer"
          >
            Clear Selection
          </button>
        </div>
      </div>
    </div>

    <!-- Encashment Roster Table (Mouse Drag-to-Scroll Container) -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-sm overflow-hidden">
      <div 
        ref="tableContainer"
        class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table class="w-full border-collapse text-left text-xs whitespace-nowrap">
          <thead>
            <tr class="bg-slate-50/70 dark:bg-slate-900/30 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200/60 dark:border-slate-700/60 uppercase tracking-wider text-[10px]">
              <th class="px-4 py-3.5 text-center w-10">
                <input
                  type="checkbox"
                  :checked="isAllSelected"
                  @change="$emit('toggleSelectAll')"
                  class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                />
              </th>
              <th class="px-5 py-3.5">Employee</th>
              <th class="px-5 py-3.5 text-right">VL Balance</th>
              <th class="px-5 py-3.5 text-right">SL Balance</th>
              <th class="px-5 py-3.5 text-right">Daily Rate</th>
              <th class="px-5 py-3.5 text-right">Encash Credits</th>
              <th class="px-5 py-3.5 text-right">Gross Amount</th>
              <th class="px-5 py-3.5 text-right">Tax (10%)</th>
              <th class="px-5 py-3.5 text-right">Net Payout</th>
              <th class="px-5 py-3.5 text-center">Status</th>
              <th class="px-5 py-3.5 text-right pr-6">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
            <tr 
              v-for="item in paginatedRoster" 
              :key="item.empid"
              class="hover:bg-slate-50/80 dark:hover:bg-slate-750/30 transition-colors"
              :class="{ 'bg-blue-500/5 dark:bg-blue-500/10': selectedEmpIds.includes(item.empid) }"
            >
              <!-- Checkbox -->
              <td class="px-4 py-3.5 text-center" @click.stop>
                <input
                  type="checkbox"
                  :checked="selectedEmpIds.includes(item.empid)"
                  @change="$emit('toggleSelect', item.empid)"
                  class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                />
              </td>

              <!-- Employee Info -->
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold flex items-center justify-center text-xs shrink-0">
                    {{ getInitials(item.fullname) }}
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-850 dark:text-white">{{ item.fullname }}</h4>
                    <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
                      {{ item.empid }} • {{ item.unit }}
                    </p>
                  </div>
                </div>
              </td>

              <!-- VL Balance -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-700 dark:text-slate-300 font-semibold">
                {{ (item.balances?.vacation || 0).toFixed(1) }} Days
              </td>

              <!-- SL Balance -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-700 dark:text-slate-300 font-semibold">
                {{ (item.balances?.sick || 0).toFixed(1) }} Days
              </td>

              <!-- Daily Rate -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-600 dark:text-slate-400">
                ₱{{ formatCurrency(item.dailyRate) }}
              </td>

              <!-- Convertible Credits -->
              <td class="px-5 py-3.5 text-right font-mono font-bold text-slate-900 dark:text-white">
                {{ item.creditsToConvert.toFixed(1) }} Days
              </td>

              <!-- Gross Amount -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-700 dark:text-slate-300">
                ₱{{ formatCurrency(item.grossAmount) }}
              </td>

              <!-- Tax Deduction -->
              <td class="px-5 py-3.5 text-right font-mono text-rose-500">
                - ₱{{ formatCurrency(item.deductions) }}
              </td>

              <!-- Net Payout -->
              <td class="px-5 py-3.5 text-right font-mono font-black text-blue-600 dark:text-blue-400">
                ₱{{ formatCurrency(item.netAmount) }}
              </td>

              <!-- Encashment Status -->
              <td class="px-5 py-3.5 text-center">
                <span 
                  class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 border"
                  :class="getStatusBadgeClass(item.status)"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                  {{ item.status }}
                </span>
              </td>

              <!-- Actions -->
              <td class="px-5 py-3.5 text-right pr-6" @click.stop>
                <div class="flex items-center justify-end gap-1.5">
                  <button 
                    @click="$emit('openAdjustModal', item)"
                    title="Adjust Convertible Credits"
                    class="p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-pencil-outline text-xs"></i>
                  </button>

                  <button 
                    v-if="item.status !== 'Processed'"
                    @click="$emit('processSingle', item)"
                    title="Process Encashment Payout"
                    class="p-1.5 rounded-lg border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-cash-check text-xs"></i>
                  </button>
                </div>
              </td>
            </tr>

            <tr v-if="paginatedRoster.length === 0">
              <td colspan="11" class="py-12 text-center text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-account-search-outline text-4xl opacity-30"></i>
                <p class="text-xs font-bold mt-2">No Employee Encashment Records Found</p>
                <p class="text-[10px] opacity-80 mt-0.5">Try adjusting your search criteria or unit filter.</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
        <div>
          Showing <span class="font-bold text-slate-800 dark:text-white">{{ paginatedRoster.length }}</span> of <span class="font-bold text-slate-800 dark:text-white">{{ roster.length }}</span> employees
        </div>
        <div class="flex items-center gap-2">
          <button 
            :disabled="currentPage === 1"
            @click="currentPage--"
            class="px-3 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-40 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700"
          >
            Previous
          </button>
          <span class="font-bold text-slate-700 dark:text-slate-300">Page {{ currentPage }} of {{ totalPages }}</span>
          <button 
            :disabled="currentPage >= totalPages"
            @click="currentPage++"
            class="px-3 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-40 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  roster: { type: Array, required: true },
  filters: { type: Object, required: true },
  selectedEmpIds: { type: Array, default: () => [] },
  isAllSelected: { type: Boolean, default: false }
});

defineEmits([
  'toggleSelectAll',
  'toggleSelect',
  'batchProcess',
  'clearSelection',
  'exportCsv',
  'openAdjustModal',
  'processSingle'
]);

const currentPage = ref(1);
const pageSize = ref(10);

const totalPages = computed(() => Math.ceil(props.roster.length / pageSize.value) || 1);

const paginatedRoster = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value;
  return props.roster.slice(start, start + pageSize.value);
});

const unitOptions = [
  { label: 'All Units', value: 'All' },
  { label: 'Operations & Payroll', value: 'Operations & Payroll' },
  { label: 'Human Resources', value: 'Human Resources' },
  { label: 'IT Engineering', value: 'IT Engineering' },
  { label: 'Accounting', value: 'Accounting' },
  { label: 'Field Operations', value: 'Field Operations' }
];

const statusOptions = [
  { label: 'All Statuses', value: 'All' },
  { label: 'Eligible', value: 'Eligible' },
  { label: 'Processed', value: 'Processed' },
  { label: 'On Hold', value: 'On Hold' }
];

// Drag to scroll
const tableContainer = ref(null);
let isMouseDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.closest('button')) return;
  isMouseDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', stopDrag);
}

function onMouseMove(e) {
  if (!isMouseDown) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isMouseDown = false;
  window.removeEventListener('mousemove', onMouseMove);
  window.removeEventListener('mouseup', stopDrag);
}

function getInitials(name) {
  if (!name) return '';
  return name.split(' ').map(n => n[0]).join('').slice(0, 2);
}

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return '0.00';
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function getStatusBadgeClass(status) {
  switch (status) {
    case 'Processed':
      return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20';
    case 'Eligible':
      return 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20';
    case 'On Hold':
      return 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20';
    default:
      return 'bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20';
  }
}
</script>
