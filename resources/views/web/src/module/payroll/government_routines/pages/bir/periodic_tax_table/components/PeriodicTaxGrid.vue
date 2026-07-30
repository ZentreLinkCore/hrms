<template>
  <div class="space-y-4">
    <!-- Toolbar / Search Controls -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search & Filters -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1 max-w-xl">
          <!-- Search Input -->
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              :value="searchQuery"
              @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
              type="text"
              placeholder="Search bracket, rate, or amount..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="searchQuery"
              @click="$emit('update:searchQuery', '')"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Status Filter (CSelect global) -->
          <div>
            <CSelect
              :modelValue="statusFilter"
              @update:modelValue="$emit('update:statusFilter', $event)"
              :options="statusOptions"
              placeholder="All Statuses"
              :clearable="true"
            />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- Test Tax Calculator Sandbox -->
          <button
            @click="$emit('openCalculator')"
            class="inline-flex items-center gap-1.5 rounded-xl border border-purple-200 dark:border-purple-800 bg-purple-50 dark:bg-purple-950/60 px-4 py-2 text-xs font-bold text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/80 transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-calculator-variant text-base"></i>
            <span>Test Tax Calculator</span>
          </button>

          <!-- Add Bracket Button -->
          <button
            @click="$emit('openCreate')"
            class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Bracket</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Data Table Container -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <!-- Loading Skeleton -->
      <TableSkeleton v-if="isLoading" :rows="6" :cols="8" />

      <!-- Data Table Content with Mouse Drag-to-Scroll -->
      <div
        v-else-if="bracketsList.length > 0"
        ref="tableContainer"
        class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr
              class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider"
            >
              <th class="py-3.5 px-4 text-center w-16">Step</th>
              <th class="py-3.5 px-4 text-right">Taxable Comp From</th>
              <th class="py-3.5 px-4 text-right">Taxable Comp To</th>
              <th class="py-3.5 px-4 text-right">Fixed Tax Amount</th>
              <th class="py-3.5 px-4 text-center">Tax Rate (%)</th>
              <th class="py-3.5 px-4 text-right">Excess Over Amount</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-center">Actions</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
            <tr
              v-for="(bracket, index) in bracketsList"
              :key="bracket.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
            >
              <!-- Step / Bracket # -->
              <td class="py-3.5 px-4 text-center">
                <span
                  class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono font-bold text-xs"
                >
                  {{ index + 1 }}
                </span>
              </td>

              <!-- Taxable Comp From -->
              <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white font-bold">
                {{ formatCurrency(bracket.taxable_compensation_from) }}
              </td>

              <!-- Taxable Comp To -->
              <td class="py-3.5 px-4 text-right font-mono font-bold">
                <span v-if="bracket.taxable_compensation_to !== null" class="text-slate-900 dark:text-white">
                  {{ formatCurrency(bracket.taxable_compensation_to) }}
                </span>
                <span
                  v-else
                  class="inline-flex items-center gap-1 rounded-md bg-purple-50 dark:bg-purple-950/60 px-2 py-0.5 text-[11px] font-black uppercase text-purple-700 dark:text-purple-300 border border-purple-200/60 dark:border-purple-800/40"
                >
                  <i class="mdi mdi-arrow-up-bold"></i> And Above
                </span>
              </td>

              <!-- Fixed Tax Amount -->
              <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                {{ formatCurrency(bracket.fixed_tax_amount) }}
              </td>

              <!-- Tax Rate (%) -->
              <td class="py-3.5 px-4 text-center">
                <span
                  class="inline-flex items-center px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200/60 dark:border-cyan-800/40 text-cyan-800 dark:text-cyan-200 font-bold font-mono"
                >
                  {{ Number(bracket.tax_rate_percent).toFixed(2) }}%
                </span>
              </td>

              <!-- Excess Over Amount -->
              <td class="py-3.5 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
                {{ formatCurrency(bracket.excess_over_amount) }}
              </td>

              <!-- Status Badge -->
              <td class="py-3.5 px-4 text-center">
                <StatusBadge :status="bracket.is_active ? 'active' : 'inactive'" />
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button
                    @click="$emit('edit', bracket)"
                    title="Edit Tax Bracket"
                    class="rounded-lg p-1.5 text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-pencil-outline text-base"></i>
                  </button>

                  <button
                    @click="$emit('delete', bracket.id)"
                    title="Delete Tax Bracket"
                    class="rounded-lg p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Zero Data / Empty State -->
      <div v-else class="p-8">
        <EmptyState
          title="No Periodic Tax Brackets Found"
          description="No BIR tax bracket rules match your search parameters for this frequency schedule."
          icon="mdi-cash-remove"
        >
          <template #actions>
            <button
              @click="$emit('reset')"
              class="mt-3 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
            >
              <i class="mdi mdi-refresh"></i>
              Reset Filters
            </button>
          </template>
        </EmptyState>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { BirPeriodicTaxBracket } from '../types/bir_periodic_tax_table.types';

defineProps<{
  bracketsList: BirPeriodicTaxBracket[];
  isLoading: boolean;
  searchQuery: string;
  statusFilter: string;
  formatCurrency: (val: number | null | undefined) => string;
}>();

defineEmits<{
  (e: 'update:searchQuery', val: string): void;
  (e: 'update:statusFilter', val: string): void;
  (e: 'openCreate'): void;
  (e: 'openCalculator'): void;
  (e: 'edit', bracket: BirPeriodicTaxBracket): void;
  (e: 'delete', id: number): void;
  (e: 'reset'): void;
}>();

const statusOptions = [
  { value: 'all', label: 'All Statuses' },
  { value: 'active', label: 'Active Only' },
  { value: 'inactive', label: 'Disabled Only' },
];

// Mouse Drag-to-Scroll table handler
const tableContainer = ref<HTMLElement | null>(null);
let isMouseDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isMouseDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  const onMouseMove = (ev: MouseEvent) => {
    if (!isMouseDown || !tableContainer.value) return;
    ev.preventDefault();
    const x = ev.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    isMouseDown = false;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}
</script>
