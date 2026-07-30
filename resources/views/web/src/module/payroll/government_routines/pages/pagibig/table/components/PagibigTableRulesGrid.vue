<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm space-y-4 p-5">
    <!-- Grid Toolbar Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400">
          <i class="mdi mdi-table-key text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pag-IBIG Contribution Schedule Rules</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">Configured statutory compensation brackets & contribution percentage parameters</p>
        </div>
      </div>

      <!-- Actions & Filters -->
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Search Input -->
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input
            type="text"
            :value="searchQuery"
            @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
            placeholder="Search rules..."
            class="pl-8 pr-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 text-xs font-medium text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 w-44 sm:w-56"
          />
        </div>

        <!-- Year Selector Datepicker -->
        <div class="w-36">
          <VDatePicker
            :value="selectedYear === 'all' ? '' : String(selectedYear)"
            @update:value="$emit('update:selectedYear', $event || 'all')"
            type="year"
            valueType="format"
            format="YYYY"
            placeholder="All Years"
            class="w-full"
            input-class="w-full h-8 px-3 text-xs font-bold font-mono rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:border-cyan-500 focus:outline-none cursor-pointer"
          />
        </div>

        <!-- Add New Rule Button -->
        <button
          type="button"
          @click="$emit('open-create')"
          class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white px-3.5 py-1.5 text-xs font-bold shadow-sm transition-all cursor-pointer"
        >
          <i class="mdi mdi-plus-circle-outline text-sm"></i>
          Add Rule Bracket
        </button>
      </div>
    </div>

    <!-- Table Container with Drag-to-Scroll Support -->
    <div
      ref="tableContainer"
      @mousedown="startDrag"
      @mouseleave="stopDrag"
      @mouseup="stopDrag"
      @mousemove="doDrag"
      class="overflow-x-auto rounded-xl border border-slate-200/60 dark:border-slate-700/80 cursor-grab active:cursor-grabbing"
    >
      <table class="w-full text-left border-collapse min-w-[950px]">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-900/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
            <th class="py-3.5 px-4 min-w-56">Bracket Description</th>
            <th class="py-3.5 px-4 text-center">Effective Year</th>
            <th class="py-3.5 px-4 text-center">Effective Date</th>
            <th class="py-3.5 px-4">Monthly Compensation Range</th>
            <th class="py-3.5 px-4 text-center">EE Rate</th>
            <th class="py-3.5 px-4 text-center">ER Rate</th>
            <th class="py-3.5 px-4 text-right">Max Basis Cap</th>
            <th class="py-3.5 px-4 text-right">Max EE / ER Share</th>
            <th class="py-3.5 px-4 text-center">Status</th>
            <th class="py-3.5 px-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="rule in rules"
            :key="rule.id"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Description -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <div class="flex items-center gap-1.5">
                <i class="mdi mdi-home-city text-cyan-600 dark:text-cyan-400 text-base shrink-0"></i>
                <span>{{ rule.description }}</span>
              </div>
              <p v-if="rule.notes" class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5">
                {{ rule.notes }}
              </p>
            </td>

            <!-- Effective Year Badge -->
            <td class="py-3.5 px-4 text-center">
              <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-mono font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                <i class="mdi mdi-calendar text-cyan-600 dark:text-cyan-400"></i>
                {{ rule.effective_year }}
              </span>
            </td>

            <!-- Effective Date -->
            <td class="py-3.5 px-4 text-center text-slate-600 dark:text-slate-300 font-mono">
              {{ rule.effective_date }}
            </td>

            <!-- Monthly Compensation Range -->
            <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              <span>₱{{ rule.monthly_compensation_from.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}</span>
              <span class="text-slate-400 font-normal mx-1">to</span>
              <span v-if="rule.monthly_compensation_to !== null">
                ₱{{ rule.monthly_compensation_to.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </span>
              <span v-else class="inline-flex items-center text-cyan-600 dark:text-cyan-400 font-sans text-[11px] font-semibold">
                No Upper Bound (Max Cap Applies)
              </span>
            </td>

            <!-- EE Rate -->
            <td class="py-3.5 px-4 text-center font-mono font-bold text-cyan-600 dark:text-cyan-400">
              {{ (rule.ee_rate * 100).toFixed(1) }}%
            </td>

            <!-- ER Rate -->
            <td class="py-3.5 px-4 text-center font-mono font-bold text-indigo-600 dark:text-indigo-400">
              {{ (rule.er_rate * 100).toFixed(1) }}%
            </td>

            <!-- Max Basis Cap -->
            <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900 dark:text-white">
              ₱{{ rule.max_monthly_compensation.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </td>

            <!-- Max EE / ER Share -->
            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
              ₱{{ rule.max_ee_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }} / ₱{{ rule.max_er_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </td>

            <!-- Status Badge -->
            <td class="py-3.5 px-4 text-center">
              <span
                :class="[
                  'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider',
                  rule.is_active
                    ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40'
                    : 'bg-slate-100 dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-700'
                ]"
              >
                <i :class="['mdi text-xs', rule.is_active ? 'mdi-check-circle-outline' : 'mdi-minus-circle-outline']"></i>
                {{ rule.is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <button
                  type="button"
                  @click="$emit('edit-rule', rule)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors cursor-pointer"
                  title="Edit Rule"
                >
                  <i class="mdi mdi-pencil text-base"></i>
                </button>
                <button
                  type="button"
                  @click="$emit('delete-rule', rule.id!)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors cursor-pointer"
                  title="Delete Rule"
                >
                  <i class="mdi mdi-trash-can-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>

          <!-- Empty State -->
          <tr v-if="rules.length === 0">
            <td colspan="10" class="py-12 text-center text-slate-400 dark:text-slate-500 text-xs">
              <i class="mdi mdi-table-off text-3xl block mb-2 opacity-60"></i>
              No Pag-IBIG contribution rules configured for {{ selectedYear }}.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';
import type { PagibigContributionRule } from '../types/types.pagibig_contribution';

defineProps<{
  rules: PagibigContributionRule[];
  searchQuery: string;
  selectedYear: number | string;
}>();

defineEmits(['update:searchQuery', 'update:selectedYear', 'open-create', 'edit-rule', 'delete-rule']);

// Table mouse drag-to-scroll functionality per UI standards
const tableContainer = ref<HTMLElement | null>(null);
const isDragging = ref(false);
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging.value = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging.value = false;
}

function doDrag(e: MouseEvent) {
  if (!isDragging.value || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}
</script>
