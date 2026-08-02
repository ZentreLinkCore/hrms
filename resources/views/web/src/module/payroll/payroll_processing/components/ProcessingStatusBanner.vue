<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-2xl border border-cyan-200/60 dark:border-cyan-800/40 shadow-sm p-4 flex items-center gap-4">
    <div
      class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
      <i class="mdi mdi-calculator-variant text-xl animate-spin"></i>
    </div>
    <div class="min-w-0 grow">
      <div class="flex items-center justify-between gap-2">
        <p class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider truncate">
          {{ label }} running in background
        </p>
        <span class="text-xs font-black text-cyan-600 dark:text-cyan-400 font-mono shrink-0">{{ progress }}%</span>
      </div>
      <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden mt-1.5">
        <div class="h-full bg-linear-to-r from-cyan-600 to-teal-500 rounded-full transition-all duration-300"
          :style="{ width: `${progress}%` }"></div>
      </div>
    </div>
    <button type="button" @click="$emit('view')"
      class="shrink-0 px-3.5 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-bold transition-all shadow-sm hover:shadow-md flex items-center gap-1.5 cursor-pointer">
      <i class="mdi mdi-eye-outline text-sm"></i>
      <span>View</span>
    </button>
  </div>
</template>

<script setup>
defineProps({
  label: {
    type: String,
    default: 'Payroll processing'
  },
  progress: {
    type: Number,
    default: 0
  }
});

defineEmits(['view']);
</script>
