<template>
  <div class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden h-full min-h-[500px]">
    
    <!-- ── Header and Totals ── -->
    <div class="p-5 border-b border-slate-200/70 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-lg"></i>
        </div>
        <div>
          <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight">
            Processed Roster
          </h5>
          <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
            {{ totalCount }} employee{{ totalCount === 1 ? '' : 's' }} in this period
          </p>
        </div>
      </div>

      <!-- Period Status Indicator -->
      <span
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-black uppercase tracking-wide border"
        :class="periodStatus === 1
          ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
          : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'"
      >
        <span class="w-1.5 h-1.5 rounded-full" :class="periodStatus === 1 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
        {{ periodStatus === 1 ? 'Final' : 'Draft' }}
      </span>
    </div>

    <!-- ── Filter Controls ── -->
    <div class="px-5 py-3 border-b border-slate-200/70 dark:border-slate-700/60 flex flex-col sm:flex-row items-center gap-3">
      <!-- Search Input -->
      <div class="relative w-full sm:w-72">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          :value="searchQuery"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text"
          placeholder="Search name, ID, position..."
          class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
        />
      </div>

      <!-- Department Filter -->
      <div class="w-full sm:w-56 shrink-0">
        <c-select
          :value="selectedDepartment"
          @input="$emit('update:selectedDepartment', $event)"
          :options="departmentOptions"
          placeholder="All Departments"
          clearable
        />
      </div>
    </div>

    <!-- ── Roster List Table ── -->
    <div class="grow relative flex flex-col min-h-0 overflow-y-auto">
      <!-- Loading skeleton -->
      <div v-if="isLoading" class="absolute inset-0 bg-white/60 dark:bg-slate-900/60 z-10 flex flex-col items-center justify-center p-6">
        <TableSkeleton :rows="5" :cols="3" />
      </div>

      <!-- Empty State -->
      <div v-if="!isLoading && employees.length === 0" class="grow flex items-center justify-center py-16">
        <EmptyState
          title="No Processed Payroll"
          description="We couldn't find any processed employees matching your filters for this period."
          icon-class="mdi-file-document-outline"
        />
      </div>

      <!-- Main table -->
      <table v-if="employees.length > 0" class="min-w-full text-xs text-left">
        <thead class="sticky top-0 z-[1]">
          <tr class="bg-slate-100 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-black uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="px-4 py-3 text-[10px]">Employee</th>
            <th class="px-4 py-3 text-[10px]">Department</th>
            <th class="px-4 py-3 text-[10px] text-right">Net Pay</th>
            <th class="px-4 py-3 text-[10px] text-center">Status</th>
            <th class="px-2 py-3 w-8"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/40">
          <tr
            v-for="emp in employees"
            :key="emp.empid"
            @click="$emit('select', emp)"
            class="group hover:bg-cyan-50/50 dark:hover:bg-cyan-500/5 cursor-pointer transition-colors"
          >
            <!-- Employee Identity -->
            <td class="px-4 py-3.5">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-cyan-100 dark:bg-cyan-900/40 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-black text-[11px] shrink-0">
                  {{ emp.fullname ? emp.fullname.split(' ').map((n: string) => n[0]).join('').slice(0, 2).toUpperCase() : 'EE' }}
                </div>
                <div class="min-w-0">
                  <p class="font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</p>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ emp.empid }}</p>
                </div>
              </div>
            </td>

            <!-- Unit / Dept -->
            <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300 font-medium">
              {{ emp.unit }}
            </td>

            <!-- Net Pay amount -->
            <td class="px-4 py-3.5 text-right">
              <span class="text-sm font-black text-slate-900 dark:text-white tabular-nums">
                {{ formatCurrency(emp.net_pay) }}
              </span>
            </td>

            <!-- Released Status -->
            <td class="px-4 py-3.5 text-center">
              <span
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border"
                :class="emp.released
                  ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
                  : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'"
              >
                <span class="w-1.5 h-1.5 rounded-full" :class="emp.released ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                {{ emp.released ? 'Released' : 'Pending' }}
              </span>
            </td>

            <!-- View affordance -->
            <td class="px-2 py-3.5 text-right">
              <i class="mdi mdi-chevron-right text-base text-slate-300 dark:text-slate-600 group-hover:text-cyan-500 transition-colors"></i>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ── Pagination Footer ── -->
    <div v-if="employees.length > 0" class="p-4 border-t border-slate-200/70 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/20 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
      <!-- Rows select drop -->
      <div class="flex items-center gap-2 text-[10px] shrink-0 sm:order-1 order-2">
        <span class="font-semibold text-slate-500 dark:text-slate-400">Rows:</span>
        <select
          :value="perPage"
          @change="$emit('update:perPage', Number(($event.target as HTMLSelectElement).value))"
          class="px-2 py-0.5 border border-slate-200 dark:border-slate-700 rounded bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer"
        >
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
      </div>

      <!-- Dynamic standard Pagination component -->
      <div class="flex-1 w-full sm:order-2 order-1">
        <Pagination
          :data="paginationData"
          :current-page="currentPage"
          :total-pages="totalPages"
          :limit="3"
          :is-loading="isLoading"
          @page-changed="$emit('page-changed', $event)"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PropType } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { RosterEmployee } from '../types/types.payslip';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';

defineProps({
  employees: {
    type: Array as PropType<RosterEmployee[]>,
    required: true
  },
  totalCount: {
    type: Number,
    required: true
  },
  searchQuery: {
    type: String,
    required: true
  },
  selectedDepartment: {
    type: String,
    required: true
  },
  departmentOptions: {
    type: Array as PropType<Array<{ value: string; label: string }>>,
    required: true
  },
  isLoading: {
    type: Boolean,
    required: true
  },
  perPage: {
    type: Number,
    required: true
  },
  currentPage: {
    type: Number,
    required: true
  },
  totalPages: {
    type: Number,
    required: true
  },
  paginationData: {
    type: Object as PropType<{ from: number; to: number; total: number }>,
    required: true
  },
  periodStatus: {
    type: Number,
    required: true
  }
});

defineEmits([
  'update:searchQuery',
  'update:selectedDepartment',
  'update:perPage',
  'page-changed',
  'select'
]);
</script>
