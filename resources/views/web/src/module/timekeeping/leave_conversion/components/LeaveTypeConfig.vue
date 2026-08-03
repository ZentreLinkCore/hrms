<template>
  <div class="space-y-6">
    <!-- Top Stat Summary Cards for Leave Settings -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <!-- Stat 1: Total Leave Types -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total Leave Types</span>
          <div class="w-8 h-8 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
            <i class="mdi mdi-format-list-bulleted text-lg"></i>
          </div>
        </div>
        <div class="mt-3">
          <h3 class="text-xl font-black text-slate-800 dark:text-white font-mono">{{ leaveTypes.length }} Types</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Defined leave credit categories</p>
        </div>
      </div>

      <!-- Stat 2: Periodic Convertible -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Periodic Convertible</span>
          <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
            <i class="mdi mdi-cash-check text-lg"></i>
          </div>
        </div>
        <div class="mt-3">
          <h3 class="text-xl font-black text-emerald-600 dark:text-emerald-400 font-mono">
            {{ leaveTypes.filter(t => t.isConvertible).length }} Types
          </h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Eligible for annual encashment</p>
        </div>
      </div>

      <!-- Stat 3: Final Pay Encashment -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Final Pay Convertible</span>
          <div class="w-8 h-8 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
            <i class="mdi mdi-account-cash text-lg"></i>
          </div>
        </div>
        <div class="mt-3">
          <h3 class="text-xl font-black text-indigo-600 dark:text-indigo-400 font-mono">
            {{ leaveTypes.filter(t => t.isFinalPayConvertible).length }} Types
          </h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Eligible upon separation</p>
        </div>
      </div>

      <!-- Stat 4: Multiplier Standard -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Rate Multiplier</span>
          <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
            <i class="mdi mdi-calculator text-lg"></i>
          </div>
        </div>
        <div class="mt-3">
          <h3 class="text-xl font-black text-slate-800 dark:text-white font-mono">1.00x</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Standard daily rate factor</p>
        </div>
      </div>
    </div>

    <!-- Header Banner -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cog-sync-outline text-xl"></i>
        </div>
        <div>
          <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Leave Convertible Policy Rules</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Configure which leave types can be converted into cash payouts during periodic encashment and final pay processing.</p>
        </div>
      </div>
      <button 
        @click="showAuditLogs = !showAuditLogs"
        class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
      >
        <i class="mdi mdi-history text-blue-600"></i>
        <span>{{ showAuditLogs ? 'Hide Audit Log' : 'View Audit Log' }}</span>
      </button>
    </div>

    <!-- Main Config Grid + Optional Audit Log Drawer -->
    <div class="grid grid-cols-1" :class="{ 'lg:grid-cols-12 gap-6': showAuditLogs }">
      <!-- Leave Types Convertible Rules Table -->
      <div :class="showAuditLogs ? 'lg:col-span-8' : 'w-full'">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
              <thead>
                <tr class="bg-slate-50/70 dark:bg-slate-900/30 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200/60 dark:border-slate-700/60 uppercase tracking-wider text-[10px]">
                  <th class="px-5 py-3.5">Leave Type</th>
                  <th class="px-5 py-3.5 text-center">Periodic Encashment</th>
                  <th class="px-5 py-3.5 text-center">Final Pay Encashment</th>
                  <th class="px-5 py-3.5 text-center">Deduct Balance</th>
                  <th class="px-5 py-3.5 text-right">Multiplier</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                <tr 
                  v-for="leave in leaveTypes" 
                  :key="leave.id"
                  class="hover:bg-slate-50/50 dark:hover:bg-slate-750/30 transition-colors"
                >
                  <!-- Leave Name -->
                  <td class="px-5 py-4 font-bold text-slate-800 dark:text-slate-200">
                    <div class="flex items-center gap-2">
                      <span>{{ leave.name }}</span>
                      <span v-if="leave.alias" class="text-xs text-slate-400 font-mono">({{ leave.alias }})</span>
                      <span v-if="leave.isConvertible" class="px-1.5 py-0.5 text-[8px] font-black uppercase rounded bg-blue-500/10 text-blue-600 dark:text-blue-400">
                        Convertible
                      </span>
                    </div>
                  </td>

                  <!-- Periodic Encashment Switch -->
                  <td class="px-5 py-4 text-center">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input 
                        type="checkbox" 
                        :checked="leave.isConvertible" 
                        @change="handleToggle(leave.id, 'isConvertible', $event.target.checked)"
                        class="sr-only peer"
                      />
                      <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                  </td>

                  <!-- Final Pay Encashment Switch -->
                  <td class="px-5 py-4 text-center">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input 
                        type="checkbox" 
                        :checked="leave.isFinalPayConvertible" 
                        @change="handleToggle(leave.id, 'isFinalPayConvertible', $event.target.checked)"
                        class="sr-only peer"
                      />
                      <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                  </td>

                  <!-- Deduct Balance Switch -->
                  <td class="px-5 py-4 text-center">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input 
                        type="checkbox" 
                        :checked="leave.deductBalance" 
                        @change="handleToggle(leave.id, 'deductBalance', $event.target.checked)"
                        class="sr-only peer"
                      />
                      <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                  </td>

                  <!-- Multiplier -->
                  <td class="px-5 py-4 text-right font-mono font-bold text-slate-700 dark:text-slate-300">
                    {{ (leave.conversionRateMultiplier || 1.0).toFixed(2) }}x
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Audit Logs Side Panel -->
      <div v-if="showAuditLogs" class="lg:col-span-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
            <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-1.5">
              <i class="mdi mdi-shield-text-outline text-blue-600"></i>
              Config Audit Trail
            </h4>
            <span class="text-[10px] font-bold text-slate-400">{{ auditLogs.length }} logs</span>
          </div>

          <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
            <div 
              v-for="log in auditLogs" 
              :key="log.id"
              class="p-3 bg-slate-50/70 dark:bg-slate-900/40 rounded-xl border border-slate-200/40 dark:border-slate-800 text-[11px] space-y-1"
            >
              <div class="flex items-center justify-between">
                <span class="font-bold text-blue-600 dark:text-blue-400 uppercase text-[9px]">{{ log.leaveName || 'Leave Policy' }}</span>
                <span class="text-[9px] text-slate-400 font-mono">{{ log.timestamp }}</span>
              </div>
              <p class="text-slate-700 dark:text-slate-300">{{ log.action }}</p>
              <p class="text-[9px] text-slate-400 italic">By {{ log.user }}</p>
            </div>

            <div v-if="auditLogs.length === 0" class="text-center py-6 text-slate-400">
              <i class="mdi mdi-text-box-remove-outline text-3xl opacity-30"></i>
              <p class="text-xs mt-1">No audit log entries recorded.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
  leaveTypes: { type: Array, required: true },
  auditLogs: { type: Array, default: () => [] }
});

const emit = defineEmits(['configChanged']);
const showAuditLogs = ref(false);

function handleToggle(id, field, value) {
  emit('configChanged', { id, field, value });
}
</script>
