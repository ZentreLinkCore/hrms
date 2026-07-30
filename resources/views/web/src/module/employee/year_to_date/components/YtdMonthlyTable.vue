<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">

    <!-- Table Header Toolbar -->
    <div
      class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Pay Period Breakdown</h3>
        <span
          class="text-[10px] font-black uppercase bg-slate-100 dark:bg-slate-700 px-2 py-0.5 rounded-full text-slate-500 dark:text-slate-400">
          {{ records.length }} records
        </span>
      </div>

      <!-- Search filter -->
      <div class="relative w-full sm:max-w-xs">
        <input type="text" :value="searchQuery" @input="$emit('update:searchQuery', $event.target.value)"
          placeholder="Search by month, gross, net..."
          class="w-full pl-9 pr-4 py-2 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-650 transition-all text-slate-700 dark:text-slate-200 placeholder-slate-400" />
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <i class="mdi mdi-magnify text-base"></i>
        </div>
      </div>
    </div>

    <!-- Table Container -->
    <div class="overflow-x-auto">
      <table id="ytdMonthlyTable" class="w-full border-collapse text-left">
        <thead>
          <tr
            class="border-b border-slate-250 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 text-[10px] uppercase font-bold text-slate-450 dark:text-slate-500 tracking-wider">

            <th @click="$emit('toggle-sort', 'monthIndex')"
              class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-350 transition-colors">
              <div class="flex items-center gap-1">
                <span>Month</span>
                <i class="mdi text-xs" :class="getSortIcon('monthIndex')"></i>
              </div>
            </th>

            <th @click="$emit('toggle-sort', 'gross')"
              class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-350 transition-colors text-right">
              <div class="flex items-center justify-end gap-1">
                <span>Gross Earnings</span>
                <i class="mdi text-xs" :class="getSortIcon('gross')"></i>
              </div>
            </th>

            <th class="px-6 py-4 text-right">Allowances</th>
            <th class="px-6 py-4 text-right">Bonuses</th>
            <th class="px-6 py-4 text-right">Tax Withheld</th>
            <th class="px-6 py-4 text-right">SSS/Phil/Pag</th>
            <th class="px-6 py-4 text-right">Loans</th>

            <th @click="$emit('toggle-sort', 'net')"
              class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-350 transition-colors text-right">
              <div class="flex items-center justify-end gap-1">
                <span>Net Pay</span>
                <i class="mdi text-xs" :class="getSortIcon('net')"></i>
              </div>
            </th>

            <th class="px-6 py-4 text-center">Status</th>
            <th class="px-4 py-4 text-center">Breakdown</th>
          </tr>
        </thead>
        <tbody
          class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs font-semibold text-slate-700 dark:text-slate-300">
          <template v-for="row in records" :key="row.month">
            <tr class="hover:bg-slate-50/40 dark:hover:bg-slate-800/20 transition-colors">

              <!-- Month -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="font-extrabold text-slate-800 dark:text-slate-200 block">{{ row.month }}</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">Year to Date</span>
              </td>

              <!-- Gross Pay -->
              <td class="px-6 py-4 text-right font-bold whitespace-nowrap">
                ₱{{ fmt(row.gross) }}
              </td>

              <!-- Allowances -->
              <td class="px-6 py-4 text-right text-slate-500 whitespace-nowrap">
                ₱{{ fmt(row.allowances) }}
              </td>

              <!-- Bonuses -->
              <td class="px-6 py-4 text-right text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                ₱{{ fmt(row.bonuses) }}
              </td>

              <!-- Taxes -->
              <td class="px-6 py-4 text-right text-rose-500 whitespace-nowrap">
                ₱{{ fmt(row.tax) }}
              </td>

              <!-- Gov contributions -->
              <td class="px-6 py-4 text-right text-slate-500 whitespace-nowrap">
                ₱{{ fmt(row.sss + row.philhealth + row.pagibig) }}
              </td>

              <!-- Loans -->
              <td class="px-6 py-4 text-right text-rose-500 whitespace-nowrap">
                ₱{{ fmt(row.loans) }}
              </td>

              <!-- Net Pay (highlighted) -->
              <td class="px-6 py-4 text-right font-black text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                ₱{{ fmt(row.net) }}
              </td>

              <!-- Status -->
              <td class="px-6 py-4 text-center whitespace-nowrap">
                <span
                  class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-450 border border-emerald-500/10">
                  {{ row.status }}
                </span>
              </td>

              <!-- Expansion trigger button -->
              <td class="px-4 py-4 text-center whitespace-nowrap">
                <button @click="toggleRow(row.month)"
                  class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors cursor-pointer border-none bg-transparent">
                  <i class="mdi text-base"
                    :class="expandedMonth === row.month ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
                </button>
              </td>
            </tr>

            <!-- Expanded Breakdown Details Row -->
            <tr v-if="expandedMonth === row.month" class="bg-slate-50/20 dark:bg-slate-900/10">
              <td colspan="10" class="px-8 py-4 border-t border-b border-slate-200/50 dark:border-slate-700/60">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">

                  <!-- Basic & Allowances List -->
                  <div class="space-y-1">
                    <p class="font-extrabold text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                      Earnings Details</p>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>Basic Pay:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.basic) }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>Allowances:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.allowances) }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                      <span>Bonus Pay:</span>
                      <span class="font-bold text-emerald-600 dark:text-emerald-450">₱{{ fmt(row.bonuses) }}</span>
                    </div>
                  </div>

                  <!-- Government Contributions Breakdown -->
                  <div class="space-y-1">
                    <p class="font-extrabold text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                      Government Contributions</p>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>SSS Contribution:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.sss) }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>PhilHealth:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.philhealth) }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                      <span>Pag-IBIG Fund:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.pagibig) }}</span>
                    </div>
                  </div>

                  <!-- Taxes & Net Calc -->
                  <div class="space-y-1">
                    <p class="font-extrabold text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">Net
                      Formula Summary</p>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>Gross Salary:</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ fmt(row.gross) }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800">
                      <span>Total Deducted:</span>
                      <span class="font-bold text-rose-500">- ₱{{ fmt(row.deductions) }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                      <span>Net Cash Released:</span>
                      <span class="font-black text-emerald-600 dark:text-emerald-450">₱{{ fmt(row.net) }}</span>
                    </div>
                  </div>

                </div>
              </td>
            </tr>
          </template>

          <!-- Empty Search State -->
          <tr v-if="records.length === 0">
            <td colspan="10" class="py-12 text-center text-slate-400 font-semibold italic">
              No matching monthly payroll records found.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { fmt } from '../composables/useYearToDate';

const props = defineProps({
  records: {
    type: Array,
    required: true
  },
  searchQuery: {
    type: String,
    required: true
  },
  sortBy: {
    type: String,
    required: true
  },
  sortDesc: {
    type: Boolean,
    required: true
  }
});

defineEmits(['update:searchQuery', 'toggle-sort']);

const expandedMonth = ref(null);

function toggleRow(monthName) {
  if (expandedMonth.value === monthName) {
    expandedMonth.value = null;
  } else {
    expandedMonth.value = monthName;
  }
}

function getSortIcon(field) {
  if (props.sortBy !== field) return "mdi-arrow-down-up opacity-20";
  return props.sortDesc ? "mdi-arrow-down text-indigo-500 font-bold" : "mdi-arrow-up text-indigo-500 font-bold";
}
</script>
