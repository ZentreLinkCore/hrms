<template>
  <Modal 
    :show="isActive" 
    @update:show="$emit('close')"
    dialog-class="max-w-lg"
  >
    <div class="flex flex-col p-6 space-y-5">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calculator-variant text-xl" :class="{ 'animate-spin': !success }"></i>
        </div>
        <div>
          <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            Timesheet Calculation Run
          </h4>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            Recalculating and validating time entries in the background...
          </p>
        </div>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between items-center text-xs font-bold">
          <span class="text-slate-600 dark:text-slate-300">Status: {{ success ? 'Calculation Complete' : 'Calculating hours...' }}</span>
          <span class="text-blue-600 dark:text-blue-400 font-mono font-black">{{ progress }}%</span>
        </div>

        <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
          <div 
            class="h-full bg-gradient-to-r from-blue-600 to-indigo-500 rounded-full transition-all duration-300 ease-out"
            :style="{ width: `${progress}%` }"
          ></div>
        </div>
      </div>

      <div class="flex flex-col space-y-1.5">
        <label class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest">
          Console Logs
        </label>
        <div 
          ref="terminalRef"
          class="bg-slate-900 dark:bg-slate-950 text-slate-200 dark:text-slate-300 rounded-xl p-3 font-mono text-[11px] leading-relaxed h-44 overflow-y-auto select-text scrollbar-thin divide-y divide-slate-800/40"
        >
          <div 
            v-for="(log, index) in logs" 
            :key="index"
            class="py-1"
            :class="getLogColor(log)"
          >
            {{ log }}
          </div>
          <div ref="anchorRef"></div>
        </div>
      </div>

      <div 
        v-if="success" 
        class="flex flex-col items-center justify-center p-3 bg-blue-500/5 dark:bg-blue-500/10 rounded-xl border border-blue-500/10 dark:border-blue-500/20 text-center animate-bounce-short"
      >
        <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-lg mb-1.5 shadow-md shadow-blue-500/20">
          <i class="mdi mdi-check-bold"></i>
        </div>
        <h5 class="text-xs font-black text-blue-800 dark:text-blue-400 uppercase tracking-wider">
          All Timesheets Recalculated
        </h5>
        <p class="text-[10px] text-blue-600/90 dark:text-blue-400/80 mt-0.5">
          The roster has been refreshed and is ready for review or locking.
        </p>
      </div>

      <div class="flex justify-end pt-1">
        <button 
          type="button"
          class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer"
          :class="success 
            ? 'bg-blue-600 hover:bg-blue-700 text-white hover:shadow-md' 
            : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700'"
          @click="$emit('close')"
        >
          <span v-if="success">Close</span>
          <span v-else>Minimize to Background</span>
          <i class="mdi text-sm" :class="success ? 'mdi-close' : 'mdi-minus-box-outline'"></i>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch, nextTick } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  isActive: {
    type: Boolean,
    required: true
  },
  progress: {
    type: Number,
    required: true,
    default: 0
  },
  logs: {
    type: Array,
    required: true,
    default: () => []
  },
  success: {
    type: Boolean,
    required: true,
    default: false
  }
});

defineEmits(["close"]);

const terminalRef = ref(null);

// Watch logs to auto-scroll terminal container
watch(() => props.logs.length, () => {
  nextTick(() => {
    if (terminalRef.value) {
      terminalRef.value.scrollTop = terminalRef.value.scrollHeight;
    }
  });
});

function getLogColor(log) {
  if (log.includes("[SUCCESS]")) {
    return "text-emerald-400";
  }
  if (log.includes("[RUNNING]")) {
    return "text-blue-400";
  }
  if (log.includes("[SYSTEM]")) {
    return "text-teal-400 font-bold";
  }
  return "text-slate-300";
}
</script>

<style scoped>
@keyframes bounce-short {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-4px);
  }
}
.animate-bounce-short {
  animation: bounce-short 1.5s infinite ease-in-out;
}
</style>
