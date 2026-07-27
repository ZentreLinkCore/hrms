<template>
  <div class="w-full">
    <!-- Loading -->
    <TableSkeleton v-if="isLoading" :cols="6" :rows="4" />

    <!-- Table -->
    <div v-else-if="pools.length > 0" class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[760px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="py-3 px-4">Pay Period</th>
            <th class="py-3 px-4">Method</th>
            <th class="py-3 px-4 text-center">Headcount</th>
            <th class="py-3 px-4 text-right">Pool Amount</th>
            <th class="py-3 px-4 text-center">Status</th>
            <th class="py-3 px-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="pool in pools"
            :key="pool.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                <i class="mdi mdi-calendar-range text-slate-400"></i>
                {{ pool.payperiod_name }}
              </div>
              <div class="text-[11px] text-slate-400 mt-0.5">{{ pool.transtype_name }} · {{ pool.transtype_code }}</div>
            </td>

            <td class="py-3.5 px-4">
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-cyan-50 text-cyan-700 dark:bg-cyan-950/30 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800"
              >
                {{ pool.method }}
              </span>
            </td>

            <td class="py-3.5 px-4 text-center">
              <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 dark:bg-slate-700/60 rounded-lg font-bold">
                <i class="mdi mdi-account-group text-slate-400"></i>
                <span>{{ pool.headcount }}</span>
              </div>
            </td>

            <td class="py-3.5 px-4 text-right font-bold font-mono text-sm text-slate-900 dark:text-white">
              {{ formatCurrency(pool.pool_amount) }}
            </td>

            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(pool.status) === 1 ? 'Approved' : 'Draft'"
                :customLabel="Number(pool.status) === 1 ? 'Distributed' : 'Draft'"
              />
            </td>

            <td class="py-3.5 px-4 text-center">
              <div class="flex items-center justify-center gap-1">
                <!-- View transaction details -->
                <button
                  @click="$emit('view', pool)"
                  title="View Transaction Details"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-cyan-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>

                <!-- Delete -->
                <button
                  @click="$emit('delete', pool)"
                  title="Delete Pool"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-rose-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-trash-can-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      title="No Service Charge Pools"
      description="No distributed or draft service-charge pools match the current filters."
      icon="mdi-cash-remove"
    />
  </div>
</template>

<script setup lang="ts">
import type { ServiceChargePool } from '../types/types.service_charges';
import { formatCurrency } from '@/src/utils/currency';
import StatusBadge from '@/src/components/StatusBadge.vue';

defineProps<{
  pools: ServiceChargePool[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'view', pool: ServiceChargePool): void;
  (e: 'delete', pool: ServiceChargePool): void;
}>();
</script>
