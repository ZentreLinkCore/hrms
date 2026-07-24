<template>
  <div class="flex flex-col gap-3 bg-slate-50/70 dark:bg-slate-800/40 p-4 rounded-xl border border-slate-200/80 dark:border-slate-700">
    <!-- Header & Controls Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-700">
      <!-- Search & Department Filter -->
      <div class="flex flex-1 items-center gap-2">
        <div class="relative flex-1">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search employee by name or ID..."
            class="w-full pl-9 pr-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 focus:outline-none"
          />
        </div>

        <!-- CSelect Department Filter -->
        <div class="w-48">
          <CSelect
            v-model="selectedDept"
            :options="departments.map(d => ({ value: d, label: d }))"
            placeholder="All Departments"
            clearable
          />
        </div>
      </div>

      <!-- Bulk Fixed Amount Control (if Mode === 'fixed') -->
      <div v-if="mode === 'fixed'" class="flex items-center gap-2 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700">
        <span class="text-xs font-medium text-slate-600 dark:text-slate-400 whitespace-nowrap">Fixed Amount:</span>
        <div class="relative w-40">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none z-10">₱</span>
          <InputNumber
            :modelValue="defaultFixedAmount"
            @input="onFixedAmountInput"
            inputId="bulk-fixed-amount"
            mode="decimal"
            locale="en-US"
            :minFractionDigits="2"
            :maxFractionDigits="2"
            :unstyled="true"
            placeholder="0.00"
            :pt="{ root: { class: 'w-full' } }"
            :inputClass="'w-full pl-7 pr-2 py-1.5 text-xs font-mono font-bold rounded border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 outline-none transition-all'"
          />
        </div>
      </div>
    </div>

    <!-- Select All / Deselect All Bar -->
    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
      <div class="flex items-center gap-3">
        <button
          type="button"
          @click="toggleSelectAll(true)"
          class="font-semibold text-cyan-600 dark:text-cyan-400 hover:underline flex items-center gap-1 cursor-pointer"
        >
          <i class="mdi mdi-checkbox-marked-outline"></i>
          Select All Visible
        </button>
        <span class="text-slate-300 dark:text-slate-600">|</span>
        <button
          type="button"
          @click="toggleSelectAll(false)"
          class="font-semibold text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 flex items-center gap-1 cursor-pointer"
        >
          <i class="mdi mdi-checkbox-blank-outline"></i>
          Deselect All
        </button>
      </div>

      <div class="font-medium">
        Selected: <span class="font-bold text-cyan-600 dark:text-cyan-400">{{ selectedCount }}</span> / {{ candidates.length }} employees
      </div>
    </div>

    <!-- Table of Employees -->
    <div class="max-h-75 overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
      <div v-if="isFetching" class="p-8 text-center text-slate-400">
        <i class="mdi mdi-loading mdi-spin text-2xl"></i>
        <div class="text-xs mt-2">Loading employee candidates...</div>
      </div>

      <table v-else-if="filteredList.length > 0" class="w-full text-left border-collapse text-xs">
        <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold border-b border-slate-200 dark:border-slate-700 z-10">
          <tr>
            <th class="p-2.5 text-center w-10">
              <input
                type="checkbox"
                :checked="isAllFilteredSelected"
                @change="toggleSelectAll(($event.target as HTMLInputElement).checked)"
                class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 dark:bg-slate-700 dark:border-slate-600 cursor-pointer"
              />
            </th>
            <th class="p-2.5">Emp ID & Name</th>
            <th class="p-2.5">Department / Position</th>
            <th class="p-2.5 text-right w-44">Amount (₱)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr
            v-for="emp in filteredList"
            :key="emp.empid"
            class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors"
            :class="{ 'bg-cyan-50/40 dark:bg-cyan-950/20': emp.selected }"
          >
            <!-- Checkbox -->
            <td class="p-2.5 text-center">
              <input
                type="checkbox"
                v-model="emp.selected"
                class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 dark:bg-slate-700 dark:border-slate-600 cursor-pointer"
              />
            </td>

            <!-- Emp Info -->
            <td class="p-2.5 cursor-pointer" @click="emp.selected = !emp.selected">
              <div class="font-semibold text-slate-900 dark:text-white">{{ emp.fullname }}</div>
              <div class="text-[11px] font-mono text-slate-400">{{ emp.empid }}</div>
            </td>

            <!-- Dept / Position -->
            <td class="p-2.5">
              <div class="text-slate-700 dark:text-slate-300 font-medium">{{ emp.department }}</div>
              <div class="text-[11px] text-slate-400">{{ emp.position }}</div>
            </td>

            <!-- Amount Input (PrimeVue InputNumber) -->
            <td class="p-2.5 text-right">
              <div class="relative inline-block w-36">
                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400 pointer-events-none z-10">₱</span>
                <InputNumber
                  v-model="emp.amount"
                  :inputId="`emp-amount-${emp.empid}`"
                  mode="decimal"
                  locale="en-US"
                  :minFractionDigits="2"
                  :maxFractionDigits="2"
                  :unstyled="true"
                  :disabled="!emp.selected || mode === 'fixed'"
                  placeholder="0.00"
                  :pt="{ root: { class: 'w-full' } }"
                  :inputClass="[
                    'w-full pl-6 pr-2 py-1.5 text-xs font-mono font-bold text-right rounded border outline-none transition-all',
                    !emp.selected || mode === 'fixed'
                      ? 'bg-slate-100 dark:bg-slate-800/40 border-slate-200 dark:border-slate-700/60 text-slate-400 cursor-not-allowed'
                      : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500'
                  ]"
                />
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-else class="p-6 text-center text-slate-400 text-xs">
        No employee matches your search filter.
      </div>
    </div>

    <!-- Summary Footer -->
    <div class="flex items-center justify-between px-3 py-2 bg-slate-900 text-white rounded-lg dark:bg-slate-950 text-xs shadow-inner">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-account-group-outline text-cyan-400 text-base"></i>
        <span>Recipients Selected: <strong class="text-cyan-400">{{ selectedCount }}</strong></span>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-slate-400">Total Run Amount:</span>
        <span class="font-mono text-base font-bold text-cyan-300">{{ formatCurrency(totalSelectedAmount) }}</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import type { BonusCandidate, BonusRunMode } from '../types/types.bonus_special';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  candidates: BonusCandidate[];
  mode: BonusRunMode;
  defaultFixedAmount: number;
  departments: string[];
  isFetching: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:defaultFixedAmount', val: number): void;
  (e: 'selectAll', val: boolean): void;
  (e: 'applyFixedAmount', val: number): void;
}>();

const searchQuery = ref('');
const selectedDept = ref('');

const filteredList = computed(() => {
  let list = props.candidates;
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase();
    list = list.filter((c) => c.fullname.toLowerCase().includes(q) || c.empid.toLowerCase().includes(q));
  }
  if (selectedDept.value) {
    list = list.filter((c) => c.department === selectedDept.value);
  }
  return list;
});

const selectedCount = computed(() => props.candidates.filter((c) => c.selected).length);

const totalSelectedAmount = computed(() =>
  props.candidates.filter((c) => c.selected).reduce((acc, c) => acc + (Number(c.amount) || 0), 0)
);

const isAllFilteredSelected = computed(() => {
  if (filteredList.value.length === 0) return false;
  return filteredList.value.every((c) => c.selected);
});

function toggleSelectAll(val: boolean) {
  filteredList.value.forEach((c) => {
    c.selected = val;
    if (val && props.mode === 'fixed' && !c.amount) {
      c.amount = props.defaultFixedAmount;
    }
  });
}

function onFixedAmountInput(e: any) {
  if (e.value === null || e.value === undefined) {
    // Ignore transient null value while user is clearing/editing text
    return;
  }
  const val = Number(e.value);
  if (!isNaN(val) && val >= 0) {
    emit('update:defaultFixedAmount', val);
    emit('applyFixedAmount', val);
  }
}
</script>
