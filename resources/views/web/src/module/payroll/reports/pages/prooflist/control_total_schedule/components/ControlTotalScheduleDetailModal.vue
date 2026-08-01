<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-5xl"
    @update:show="$emit('close')"
  >
    <div v-if="department" class="space-y-6">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <div>
          <div class="flex items-center gap-2">
            <h3 class="text-base font-black text-slate-900 dark:text-white">
              Department Schedule Breakdown
            </h3>
            <span v-if="periodName" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-cyan-50 dark:bg-cyan-950/80 border border-cyan-200 dark:border-cyan-800 text-[11px] font-bold text-cyan-700 dark:text-cyan-300">
              <i class="mdi mdi-calendar-range text-xs"></i>
              {{ periodName }}
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5">
            {{ department.department_code }} — {{ department.department_name }}
          </p>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="px-6 space-y-6">
        <!-- Department Summary Header Banner -->
        <div
          class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 flex flex-col md:flex-row md:items-center justify-between gap-4"
        >
          <div class="flex items-center gap-3.5">
            <!-- Department Head Avatar -->
            <div class="relative shrink-0">
              <template v-if="hasCustomProfile(department.department_head.profile_img)">
                <img
                  :src="getProfileImage(department.department_head.profile_img)"
                  :alt="department.department_head.name"
                  class="w-12 h-12 rounded-xl object-cover border-2 border-cyan-500/30 shadow-xs"
                />
              </template>
              <template v-else>
                <div
                  class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-600 to-teal-700 text-white font-black text-sm flex items-center justify-center border-2 border-cyan-500/30 shadow-xs"
                >
                  {{ getInitials(department.department_head.name) }}
                </div>
              </template>
            </div>

            <div>
              <div class="flex items-center gap-2">
                <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-md bg-cyan-100 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300">
                  {{ department.department_code }}
                </span>
                <h4 class="text-sm font-black text-slate-900 dark:text-white">
                  {{ department.department_name }}
                </h4>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-1.5">
                <i class="mdi mdi-account-tie text-slate-400"></i>
                Dept Head: <span class="font-medium text-slate-700 dark:text-slate-200">{{ department.department_head.name }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-6 divide-x divide-slate-200 dark:divide-slate-700 shrink-0">
            <div class="px-2">
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Headcount</span>
              <span class="text-base font-black font-mono text-slate-900 dark:text-white">{{ department.headcount }} Staff</span>
            </div>
            <div class="pl-6">
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Dept Net Pay</span>
              <span class="text-base font-black font-mono text-emerald-600 dark:text-emerald-400">
                {{ formatCurrency(department.net_pay) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Employee Schedule Table -->
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700 overflow-hidden shadow-xs">
          <div class="p-3 bg-slate-100/70 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700 flex items-center justify-between">
            <span class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">
              Employee Payroll Line Items ({{ employees.length }})
            </span>
            <span class="text-[11px] font-mono text-slate-500">
              Bank: {{ department.bank_payout > 0 ? formatCurrency(department.bank_payout) : '₱0.00' }} | Cash: {{ department.cash_payout > 0 ? formatCurrency(department.cash_payout) : '₱0.00' }}
            </span>
          </div>

          <div v-if="isLoading" class="p-12 text-center">
            <div class="w-8 h-8 mx-auto rounded-full border-3 border-cyan-500/20 border-t-cyan-500 animate-spin mb-2"></div>
            <p class="text-xs font-semibold text-slate-400">Loading department employee records...</p>
          </div>

          <div v-else-if="employees.length === 0" class="p-8 text-center text-slate-400 text-xs">
            No employee breakdown records found.
          </div>

          <div v-else class="overflow-x-auto max-h-[380px]">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[10px] sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
                <tr>
                  <th class="py-2.5 px-3">Employee</th>
                  <th class="py-2.5 px-3">Position</th>
                  <th class="py-2.5 px-3 text-right">Basic Pay</th>
                  <th class="py-2.5 px-3 text-right">OT Pay</th>
                  <th class="py-2.5 px-3 text-right">Gross Pay</th>
                  <th class="py-2.5 px-3 text-right">Total Deductions</th>
                  <th class="py-2.5 px-3 text-right">Net Pay</th>
                  <th class="py-2.5 px-3 text-center">Payout</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-slate-700 dark:text-slate-250">
                <tr
                  v-for="emp in employees"
                  :key="emp.id"
                  class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
                >
                  <td class="py-2.5 px-3 whitespace-nowrap">
                    <div class="flex items-center gap-2.5">
                      <template v-if="hasCustomProfile(emp.profile_img)">
                        <img
                          :src="getProfileImage(emp.profile_img)"
                          :alt="emp.full_name"
                          class="w-7 h-7 rounded-lg object-cover border border-slate-200 dark:border-slate-700 shrink-0"
                        />
                      </template>
                      <template v-else>
                        <div
                          class="w-7 h-7 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-[10px] font-black flex items-center justify-center shrink-0"
                        >
                          {{ getInitials(emp.full_name) }}
                        </div>
                      </template>

                      <div>
                        <p class="font-bold text-slate-900 dark:text-white leading-tight">
                          {{ emp.full_name }}
                        </p>
                        <p class="font-mono text-[10px] text-slate-400">
                          {{ emp.empid }}
                        </p>
                      </div>
                    </div>
                  </td>

                  <td class="py-2.5 px-3 text-slate-500 dark:text-slate-400 font-medium">
                    {{ emp.position }}
                  </td>

                  <td class="py-2.5 px-3 text-right font-mono font-medium">
                    {{ formatCurrency(emp.basic_pay) }}
                  </td>

                  <td class="py-2.5 px-3 text-right font-mono text-cyan-600 dark:text-cyan-400 font-medium">
                    {{ formatCurrency(emp.ot_pay) }}
                  </td>

                  <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 dark:text-white">
                    {{ formatCurrency(emp.gross_pay) }}
                  </td>

                  <td class="py-2.5 px-3 text-right font-mono text-rose-600 dark:text-rose-450">
                    -{{ formatCurrency(emp.total_deductions) }}
                  </td>

                  <td class="py-2.5 px-3 text-right font-mono font-black text-emerald-600 dark:text-emerald-400">
                    {{ formatCurrency(emp.net_pay) }}
                  </td>

                  <td class="py-2.5 px-3 text-center">
                    <span
                      :class="[
                        'inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold font-mono',
                        emp.payout_method === 'Bank Transfer'
                          ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800'
                          : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800'
                      ]"
                    >
                      <i :class="['mdi', emp.payout_method === 'Bank Transfer' ? 'mdi-bank-outline' : 'mdi-cash-multiple']"></i>
                      {{ emp.payout_method }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import { formatCurrency } from '@/src/utils/currency';
import type {
  ControlTotalScheduleItem,
  DepartmentDetailItem,
} from '../types/control_total_schedule.types';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps<{
  isOpen: boolean;
  department: ControlTotalScheduleItem | null;
  employees: DepartmentDetailItem[];
  isLoading?: boolean;
  periodName?: string;
}>();

defineEmits(['close']);
</script>
