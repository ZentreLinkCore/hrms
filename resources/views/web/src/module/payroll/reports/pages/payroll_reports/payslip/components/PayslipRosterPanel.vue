<template>
  <div class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden h-full min-h-[500px]">
    
    <!-- ── Sub-Header Banner ── -->
    <div class="p-4 border-b border-slate-200/70 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex items-center justify-between gap-4">
      <div class="flex items-center gap-2.5">
        <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
          Processed Roster
        </h5>
        <span class="bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 px-2.5 py-0.5 rounded-full text-[11px] font-black font-mono">
          {{ totalCount }} record(s)
        </span>
      </div>

      <!-- Period Status Indicator -->
      <span
        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider border"
        :class="periodStatus === 1
          ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
          : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'"
      >
        <span class="w-1.5 h-1.5 rounded-full" :class="periodStatus === 1 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
        {{ periodStatus === 1 ? 'Finalized' : 'Draft Period' }}
      </span>
    </div>

    <!-- ── Roster List Table ── -->
    <div class="grow relative flex flex-col min-h-0 overflow-y-auto">
      <!-- Loading skeleton -->
      <div v-if="isLoading" class="absolute inset-0 bg-white/60 dark:bg-slate-900/60 z-10 flex flex-col items-center justify-center p-6">
        <TableSkeleton :rows="5" :cols="4" />
      </div>

      <!-- Empty State -->
      <div v-if="!isLoading && employees.length === 0" class="grow flex items-center justify-center py-16">
        <EmptyState
          title="No Processed Payslips Found"
          description="We couldn't find any processed employee payslips matching your search or filter parameters."
          icon="mdi mdi-file-document-outline"
        />
      </div>

      <!-- Main Table -->
      <table v-if="employees.length > 0" class="min-w-full text-xs text-left">
        <thead class="sticky top-0 z-[1]">
          <tr class="bg-slate-100 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="px-4 py-3">Employee</th>
            <th class="px-4 py-3">Pay Group</th>
            <th class="px-4 py-3">Position & Department</th>
            <th class="px-4 py-3 text-right">Gross Earnings</th>
            <th class="px-4 py-3 text-right">Total Deductions</th>
            <th class="px-4 py-3 text-right">Net Pay</th>
            <th class="px-4 py-3 text-center">Release Status</th>
            <th class="px-4 py-3 text-center">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/40 bg-white dark:bg-slate-800">
          <tr
            v-for="emp in employees"
            :key="emp.empid"
            class="group hover:bg-cyan-50/50 dark:hover:bg-cyan-500/5 transition-colors"
          >
            <!-- Employee Identity with useInitialProfile avatar -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                  <img v-if="hasCustomProfile(emp.profile)" class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" alt="" />
                  <span v-else class="tracking-tight">
                    {{ getInitials(emp.fullname) }}
                  </span>
                </div>
                <div class="min-w-0">
                  <p class="font-black text-slate-900 dark:text-white truncate leading-tight">{{ emp.fullname }}</p>
                  <p class="text-[10px] text-cyan-600 dark:text-cyan-400 font-mono font-bold mt-0.5">{{ emp.empid }}</p>
                </div>
              </div>
            </td>

            <!-- Pay Group -->
            <td class="px-4 py-3">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                {{ emp.pay_group || 'General' }}
              </span>
            </td>

            <!-- Position & Department -->
            <td class="px-4 py-3">
              <p class="font-bold text-slate-800 dark:text-slate-200 truncate">{{ emp.position || 'Staff' }}</p>
              <p class="text-[10px] text-slate-400 font-medium truncate">{{ emp.unit || 'General' }}</p>
            </td>

            <!-- Gross Earnings -->
            <td class="px-4 py-3 text-right font-mono font-bold text-slate-750 dark:text-slate-200">
              {{ formatCurrency(emp.gross_pay || 0) }}
            </td>

            <!-- Total Deductions -->
            <td class="px-4 py-3 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
              - {{ formatCurrency(emp.total_deductions || 0) }}
            </td>

            <!-- Net Pay amount -->
            <td class="px-4 py-3 text-right">
              <span class="text-xs font-mono font-black text-cyan-700 dark:text-cyan-300">
                {{ formatCurrency(emp.net_pay) }}
              </span>
            </td>

            <!-- Released Status -->
            <td class="px-4 py-3 text-center">
              <span
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border"
                :class="emp.released
                  ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
                  : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'"
              >
                <span class="w-1.5 h-1.5 rounded-full" :class="emp.released ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                {{ emp.released ? 'Released' : 'Pending' }}
              </span>
            </td>

            <!-- Action Column -->
            <td class="px-4 py-3 text-center">
              <button
                type="button"
                @click="$emit('select', emp)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 text-xs font-bold transition-colors cursor-pointer"
                title="View Payslip Statement"
              >
                <i class="mdi mdi-eye-outline text-sm"></i>
                <span>View Statement</span>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ── Pagination Footer ── -->
    <div v-if="employees.length > 0" class="p-4 border-t border-slate-200/70 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/20 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
      <!-- Rows select drop -->
      <div class="flex items-center gap-2 text-xs shrink-0 sm:order-1 order-2">
        <span class="font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select
          :value="perPage"
          @change="$emit('update:perPage', Number(($event.target as HTMLSelectElement).value))"
          class="px-2.5 py-1 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-bold"
        >
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider ml-2">
          Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
        </span>
      </div>

      <!-- Dynamic standard Pagination component -->
      <div class="sm:order-2 order-1">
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
import Pagination from '@/src/components/Pagination.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps({
  employees: {
    type: Array as PropType<RosterEmployee[]>,
    required: true
  },
  totalCount: {
    type: Number,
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
  'update:perPage',
  'page-changed',
  'select'
]);
</script>
