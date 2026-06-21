<template>
  <transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="opacity-0 scale-95"
    enter-to-class="opacity-100 scale-100"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="opacity-100 scale-100"
    leave-to-class="opacity-0 scale-95"
  >
    <div 
      v-if="isActive" 
      class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/70 backdrop-blur-sm"
    >
      <div 
        class="bg-white dark:bg-slate-800 rounded-2xl max-w-lg w-full border border-slate-200/80 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col p-6 space-y-5"
        @click.stop
      >
        <!-- Modal Title -->
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-calculator-variant text-xl" :class="{ 'animate-spin': !success }"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Timesheet Calculation Run
            </h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              Generating and computing time entries...
            </p>
          </div>
        </div>

        <!-- Progress Metrics & Bar -->
        <div class="space-y-2">
          <div class="flex justify-between items-center text-xs font-bold">
            <span class="text-slate-555 dark:text-slate-350">Status: {{ success ? 'Calculation Complete' : 'Calculating hours...' }}</span>
            <span class="text-teal-600 dark:text-teal-400 font-mono font-black">{{ progress }}%</span>
          </div>

          <!-- Outer Bar -->
          <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
            <div 
              class="h-full bg-gradient-to-r from-teal-500 to-emerald-450 rounded-full transition-all duration-300 ease-out"
              :style="{ width: `${progress}%` }"
            ></div>
          </div>
        </div>

        <!-- Terminal Logs Panel -->
        <div class="flex flex-col space-y-1.5">
          <label class="text-[10px] font-black text-slate-400 dark:text-slate-550 uppercase tracking-widest">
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
            <!-- Auto Scroll Anchor -->
            <div ref="anchorRef"></div>
          </div>
        </div>

        <!-- Completion Panel -->
        <div 
          v-if="success" 
          class="flex flex-col items-center justify-center p-3 bg-emerald-500/5 dark:bg-emerald-500/10 rounded-xl border border-emerald-500/10 dark:border-emerald-500/20 text-center animate-bounce-short"
        >
          <div class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center text-lg mb-1.5 shadow-md shadow-emerald-500/20">
            <i class="mdi mdi-check-bold"></i>
          </div>
          <h5 class="text-xs font-black text-emerald-800 dark:text-emerald-400 uppercase tracking-wider">
            All Timesheets Recalculated
          </h5>
          <p class="text-[10px] text-emerald-600/90 dark:text-emerald-400/80 mt-0.5">
            Hourly entries and application linkages are successfully locked in.
          </p>
        </div>

        <!-- Footer Control Buttons -->
        <div class="flex justify-end pt-1">
          <button 
            type="button"
            class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer"
            :class="success 
              ? 'bg-teal-650 hover:bg-teal-700 text-white hover:shadow-md' 
              : 'bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-400 cursor-not-allowed opacity-50'"
            :disabled="!success"
            @click="$emit('close')"
          >
            <span>Close</span>
            <i class="mdi mdi-close text-sm"></i>
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, watch, nextTick } from "vue";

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
