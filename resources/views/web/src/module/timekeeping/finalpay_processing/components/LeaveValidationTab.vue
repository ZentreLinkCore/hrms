<template>
  <div class="space-y-6">
    <!-- Unresolved Leaves Warning -->
    <div v-if="leaves.pendingRequests > 0" 
         class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl text-xs text-rose-700 dark:text-rose-400 flex gap-3">
      <i class="mdi mdi-alert-circle text-lg shrink-0 mt-0.5"></i>
      <div>
        <h4 class="font-extrabold uppercase tracking-wide">Pending Leave Applications Exist</h4>
        <p class="mt-1 text-[11px] opacity-90 leading-relaxed">
          The employee has **{{ leaves.pendingRequests }} pending leave applications**. These must be approved or cancelled by their manager before finalizing the final pay encashment calculations.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Leave Balances Directory -->
      <div class="bg-slate-50/50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 rounded-xl p-4">
        <h4 class="text-xs font-black uppercase text-slate-800 dark:text-white tracking-wider mb-3">Leave Balance Ledger</h4>
        <div class="space-y-3.5">
          <div v-for="lv in leaves.balances" :key="lv.code" class="flex items-center justify-between text-xs">
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full" 
                    :class="lv.eligible ? 'bg-blue-500' : 'bg-slate-400 dark:bg-slate-700'"></span>
              <div>
                <span class="font-bold text-slate-700 dark:text-slate-250">{{ lv.name }}</span>
                <span v-if="lv.eligible" class="ml-1.5 px-1 py-0.5 bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold text-[8px] rounded border border-blue-500/20 uppercase tracking-wide">
                  Encashable
                </span>
              </div>
            </div>
            <div class="text-right">
              <span class="font-black text-slate-900 dark:text-white">{{ lv.balance.toFixed(1) }} Credits</span>
            </div>
          </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-200/40 dark:border-slate-800/50 grid grid-cols-2 gap-4 text-[10px] uppercase font-bold text-slate-500">
          <div>
            <span>Approved Applications</span>
            <p class="text-xs font-black text-slate-800 dark:text-white mt-1">{{ leaves.approvedRequests }} Requests</p>
          </div>
          <div>
            <span>Pending Approvals</span>
            <p class="text-xs font-black mt-1" :class="leaves.pendingRequests > 0 ? 'text-rose-500' : 'text-slate-800 dark:text-white'">
              {{ leaves.pendingRequests }} Requests
            </p>
          </div>
        </div>
      </div>

      <!-- Encashable Credits Preview -->
      <div class="bg-white dark:bg-slate-800/40 border border-slate-200/50 dark:border-slate-800 rounded-xl p-4 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-xs font-black uppercase text-slate-800 dark:text-white tracking-wider">Encashable Credits Breakdown</h4>
            <span class="px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold text-[8px] tracking-wider uppercase">Verified</span>
          </div>

          <!-- Credits List -->
          <div class="space-y-3 text-xs text-slate-500 dark:text-slate-400 mb-4">
            <div v-for="item in preview.items" :key="item.code" class="p-3 bg-slate-50/50 dark:bg-slate-900/10 rounded-lg border border-slate-200/30 dark:border-slate-800">
              <div class="flex items-center justify-between font-bold text-slate-800 dark:text-white">
                <span>{{ item.name }}</span>
                <span class="text-blue-600 dark:text-blue-400">{{ item.credits.toFixed(1) }} Days</span>
              </div>
              <div class="flex items-center justify-between text-[10px] tracking-wide text-slate-400 mt-1">
                <span>Code: {{ item.code }}</span>
                <span>Type: Eligible for Cash Conversion</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Credits Card -->
        <div class="border-t border-dashed border-slate-200 dark:border-slate-800 pt-3.5 space-y-2 text-xs">
          <div class="bg-blue-500/5 dark:bg-blue-500/10 border border-blue-500/10 rounded-lg p-3 flex items-center justify-between">
            <span class="text-[9.5px] font-black uppercase text-blue-700 dark:text-blue-400 tracking-wider">Total Encashable Credits</span>
            <span class="font-black text-blue-600 dark:text-blue-400 text-sm">{{ preview.totalCredits.toFixed(1) }} Days</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { LeavesInfo } from "../types/types.finalpay_processing";

defineProps({
  leaves: {
    type: Object as () => LeavesInfo,
    required: true
  },
  preview: {
    type: Object as () => {
      totalCredits: number;
      totalGross: number;
      taxDeduction: number;
      netPayout: number;
      items: Array<{
        code: string;
        name: string;
        credits: number;
        dailyRate: number;
        grossAmount: number;
      }>;
    },
    required: true
  }
});
</script>
