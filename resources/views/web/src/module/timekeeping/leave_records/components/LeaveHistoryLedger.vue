<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="close">
    <div class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-history text-slate-700 dark:text-slate-300 text-xl"></i>
          <span>Leave Credit Ledger History</span>
        </h3>
        <button @click="close" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 space-y-5 max-h-[500px] overflow-y-auto">
        <!-- Target Employee Card with useInitialProfile avatar -->
        <div v-if="employee" class="bg-slate-50 dark:bg-slate-900/60 p-4 rounded-xl border border-slate-200/50 dark:border-slate-800 flex items-center gap-3">
          <div v-if="hasCustomProfile(employee.profile)" class="w-10 h-10 rounded-full shadow-xs overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
            <img class="w-full h-full object-cover" :src="getProfileImage(employee.profile)" :alt="`${employee.fullname} profile`" />
          </div>
          <div v-else class="w-10 h-10 rounded-full bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm shrink-0 uppercase">
            {{ getInitials(employee.fullname) }}
          </div>
          <div class="min-w-0">
            <span class="text-xs font-black text-slate-900 dark:text-white block truncate">{{ employee.fullname }}</span>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono block">{{ employee.empid }} • {{ employee.unit }}</span>
          </div>
        </div>

        <!-- Ledger Timeline logs -->
        <div v-if="history && history.length > 0" class="relative pl-6 border-l border-slate-200 dark:border-slate-700 space-y-6">
          <div 
            v-for="item in history" 
            :key="item.id" 
            class="relative"
          >
            <!-- Dot Indicator -->
            <div 
              class="absolute left-[-30px] top-1 w-4 h-4 rounded-full border-2 border-white dark:border-slate-800 flex items-center justify-center shadow-xs"
              :class="getIndicatorClass(item.type)"
            >
              <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
            </div>

            <!-- Card block -->
            <div class="bg-white dark:bg-slate-800/40 p-4 rounded-xl border border-slate-200/40 dark:border-slate-800/80 shadow-xs flex flex-col md:flex-row md:items-start justify-between gap-3">
              <div class="space-y-1 grow">
                <div class="flex items-center flex-wrap gap-2">
                  <span 
                    class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider"
                    :class="getBadgeClass(item.type)"
                  >
                    {{ item.type }}
                  </span>
                  <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 font-mono">{{ item.date }}</span>
                </div>
                
                <p class="text-xs text-slate-700 dark:text-slate-350 leading-relaxed font-semibold">
                  {{ item.remarks }}
                </p>

                <div class="text-[10px] text-slate-500 dark:text-slate-400">
                  Processed by: <span class="font-bold text-slate-700 dark:text-slate-200">{{ item.operator }}</span>
                </div>
              </div>

              <!-- Metrics -->
              <div class="flex flex-row md:flex-col items-center md:items-end gap-2 shrink-0 md:pl-2">
                <div 
                  class="font-mono text-xs font-black px-2 py-0.5 rounded"
                  :class="item.change >= 0 ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-950/20' : 'text-rose-600 bg-rose-50 dark:bg-rose-950/20'"
                >
                  {{ item.change >= 0 ? '+' : '' }}{{ item.change.toFixed(1) }} {{ item.leave_type }}
                </div>
                <div class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                  Bal: <span class="font-mono font-bold text-slate-800 dark:text-slate-100">{{ item.balance.toFixed(1) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty History state -->
        <div v-else class="py-6">
          <EmptyState 
            title="No ledger history found" 
            description="There are no balance modifications or leave credit allocations logged on file for this employee." 
          />
        </div>

        <!-- Modal Footer Actions -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end">
          <button 
            type="button" 
            @click="close"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all border border-slate-200 dark:border-slate-700 cursor-pointer"
          >
            Close Ledger
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from "@/src/components/Modal.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

defineProps({
  show: {
    type: Boolean,
    required: true
  },
  employee: {
    type: Object as () => Record<string, any> | null,
    default: null
  },
  history: {
    type: Array as () => any[],
    default: () => []
  }
});

const emit = defineEmits(["update:show"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

function close() {
  emit("update:show", false);
}

function getIndicatorClass(type: string) {
  switch (type) {
    case "Allocation":
      return "bg-blue-500";
    case "Availed":
      return "bg-emerald-500";
    case "Adjustment":
      return "bg-amber-500";
    default:
      return "bg-slate-400";
  }
}

function getBadgeClass(type: string) {
  switch (type) {
    case "Allocation":
      return "bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400";
    case "Availed":
      return "bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400";
    case "Adjustment":
      return "bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-450";
    default:
      return "bg-slate-100 text-slate-850 dark:bg-slate-900/30 dark:text-slate-400";
  }
}
</script>
