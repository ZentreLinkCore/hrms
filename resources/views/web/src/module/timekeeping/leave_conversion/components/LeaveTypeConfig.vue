<template>
  <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Left Column: Leave Configurations Table (8 Cols) -->
    <div class="xl:col-span-8 space-y-6">
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
        <div class="mb-4">
          <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Leave Type Rules Directory</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-400 mt-0.5">Define payroll rules, balance deduction logic, and cash conversion parameters per leave credit type.</p>
        </div>

        <!-- Table View -->
        <div class="border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-xs">
              <thead>
                <tr class="bg-slate-50/60 dark:bg-slate-900/20 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[10px]">
                  <th class="px-4 py-3.5 w-1/3">Leave Type</th>
                  <th class="px-3 py-3.5 text-center">Paid</th>
                  <th class="px-3 py-3.5 text-center">Unpaid</th>
                  <th class="px-3 py-3.5 text-center">Deduct Bal</th>
                  <th class="px-3 py-3.5 text-center">Cash Convert</th>
                  <th class="px-3 py-3.5 text-center">Final Pay</th>
                  <th class="px-3 py-3.5 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                <tr 
                  v-for="lt in leaveTypes" 
                  :key="lt.id" 
                  class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors duration-150"
                >
                  <!-- Name & Description -->
                  <td class="px-4 py-3.5">
                    <div class="flex items-start gap-2.5">
                      <div class="w-7 h-7 rounded-lg text-slate-550 dark:text-slate-350 bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="mdi text-base" :class="lt.icon"></i>
                      </div>
                      <div>
                        <h4 class="font-bold text-slate-800 dark:text-white">{{ lt.name }}</h4>
                        <p class="text-[10px] text-slate-450 dark:text-slate-500 leading-normal mt-0.5">{{ lt.description }}</p>
                      </div>
                    </div>
                  </td>

                  <!-- Paid Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        title="Marking as Paid disables payroll salary deductions when leave is taken."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.isPaid" 
                          @change="toggleConfig(lt.id, 'isPaid', !lt.isPaid)"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-teal-650"></div>
                      </label>
                    </div>
                  </td>

                  <!-- Unpaid Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        title="Marking as Unpaid (LWOP) triggers automated daily rate salary deduction during payroll cycles."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.isUnpaid" 
                          @change="toggleConfig(lt.id, 'isUnpaid', !lt.isUnpaid)"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                      </label>
                    </div>
                  </td>

                  <!-- Deduct Balance Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        title="Controls whether taking this leave reduces the employee's remaining leave credits."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.deductBalance" 
                          @change="toggleConfig(lt.id, 'deductBalance', !lt.deductBalance)"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-amber-600"></div>
                      </label>
                    </div>
                  </td>

                  <!-- Eligible for Conversion Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        :class="{ 'opacity-30 cursor-not-allowed': lt.isUnpaid }"
                        title="Allows employees to encash unused credits into cash at year-end."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.isConvertible" 
                          :disabled="lt.isUnpaid"
                          @change="toggleConfig(lt.id, 'isConvertible', !lt.isConvertible)"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-teal-650"></div>
                      </label>
                    </div>
                  </td>

                  <!-- Eligible for Final Pay Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        :class="{ 'opacity-30 cursor-not-allowed': lt.isUnpaid }"
                        title="Includes this leave's remaining balance in final pay encashment calculations."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.isFinalPayConvertible" 
                          :disabled="lt.isUnpaid"
                          @change="toggleConfig(lt.id, 'isFinalPayConvertible', !lt.isFinalPayConvertible)"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-pink-600"></div>
                      </label>
                    </div>
                  </td>

                  <!-- Active/Inactive Status Toggle -->
                  <td class="px-3 py-3.5 text-center">
                    <div class="flex justify-center items-center">
                      <label 
                        class="relative inline-flex items-center cursor-pointer"
                        title="Disable this leave type from future employee applications."
                      >
                        <input 
                          type="checkbox" 
                          :checked="lt.status === 'Active'" 
                          @change="toggleConfig(lt.id, 'status', lt.status === 'Active' ? 'Inactive' : 'Active')"
                          class="sr-only peer"
                        />
                        <div class="w-8 h-4 bg-slate-200 peer-focus:outline-none dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-600 peer-checked:bg-emerald-500"></div>
                      </label>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Quick Guidelines Info -->
      <div class="bg-linear-to-br from-teal-500/3 to-slate-500/2 dark:from-teal-500/5 dark:to-slate-900/10 border border-slate-200/50 dark:border-slate-800/80 rounded-2xl p-5 shadow-xs flex gap-3 text-xs">
        <i class="mdi mdi-information-outline text-teal-600 dark:text-teal-400 text-lg"></i>
        <div>
          <h4 class="font-bold text-slate-800 dark:text-white uppercase tracking-wider">Payroll Processing Impact</h4>
          <p class="text-slate-500 dark:text-slate-400 leading-relaxed mt-1">
            Configurations set here are live. **LWOP (Leave Without Pay)** configurations automatically map to salary deduction routines in the payroll engine based on the employee's daily rate. All approved **Cash Conversions** map directly to the year-end cutoff bonuses file.
          </p>
        </div>
      </div>
    </div>

    <!-- Right Column: Configurations Audit Trail (4 Cols) -->
    <div class="xl:col-span-4">
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm h-full flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100 dark:border-slate-800">
            <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Rule Modifications Log</h3>
            <span class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-900 text-slate-455 font-extrabold text-[8px] tracking-wider uppercase">Audit Trail</span>
          </div>

          <!-- Audit Logs List -->
          <div class="space-y-4 max-h-[460px] overflow-y-auto pr-1 scrollbar">
            <div 
              v-for="log in auditLogs" 
              :key="log.id"
              class="relative pl-4 border-l-2 border-slate-200 dark:border-slate-700 text-[11px]"
            >
              <div class="absolute w-2 h-2 rounded-full bg-teal-500 left-[-5px] top-[3px]"></div>
              <div class="font-extrabold text-slate-800 dark:text-slate-200 uppercase tracking-wide">
                {{ log.leaveTypeName }}
              </div>
              <p class="text-slate-655 dark:text-slate-400 italic mt-0.5">"{{ log.action }}"</p>
              <div class="flex items-center justify-between text-[9px] text-slate-450 dark:text-slate-500 mt-1">
                <span>By {{ log.user }}</span>
                <span>{{ formatTimestamp(log.timestamp) }}</span>
              </div>
            </div>

            <!-- Empty audit trail state -->
            <div v-if="auditLogs.length === 0" class="text-center py-12 text-slate-455">
              <i class="mdi mdi-shield-history text-3xl opacity-35"></i>
              <p class="font-bold mt-1 uppercase text-[10px] tracking-wider">No modifications recorded</p>
            </div>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 text-[9px] text-slate-450 uppercase font-black tracking-wider flex items-center gap-1.5">
          <i class="mdi mdi-shield-check text-xs text-emerald-500"></i>
          <span>Secure configuration logs</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  leaveTypes: {
    type: Array,
    required: true
  },
  auditLogs: {
    type: Array,
    required: true
  }
});

const emit = defineEmits(["configChanged"]);

function toggleConfig(id, field, value) {
  emit("configChanged", { id, field, value });
}

function formatTimestamp(ts) {
  if (!ts) return "-";
  return new Date(ts.replace(/-/g, '/')).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit"
  });
}
</script>

<style scoped>
/* Custom scrollbar for audit trail panel */
.scrollbar::-webkit-scrollbar {
  width: 4px;
}
.scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
[data-bs-theme="dark"] .scrollbar::-webkit-scrollbar-thumb {
  background: #334155;
}
</style>
