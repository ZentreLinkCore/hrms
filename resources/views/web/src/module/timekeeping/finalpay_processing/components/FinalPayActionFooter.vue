<template>
  <div class="sticky bottom-4 z-40 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 shadow-lg flex items-center justify-between gap-4 flex-wrap">
    <!-- Info Details -->
    <div class="text-xs flex items-center gap-6">
      <div>
        <span class="text-slate-400 dark:text-slate-500 block uppercase font-bold text-[8.5px] tracking-wide">Total Encashable Credits</span>
        <span class="text-base font-black text-blue-600 dark:text-blue-400">
          {{ totalCredits.toFixed(1) }} Days
        </span>
      </div>
      <div class="h-8 w-px bg-slate-200 dark:bg-slate-700"></div>
      <div>
        <span class="text-slate-400 dark:text-slate-500 block uppercase font-bold text-[8.5px] tracking-wide">LWOP Deductions</span>
        <span class="text-base font-black text-rose-500 dark:text-rose-400">
          {{ lwopDays.toFixed(1) }} Days
        </span>
      </div>
    </div>

    <!-- Action buttons depending on state -->
    <div class="flex gap-3 items-center">
      <!-- Export xlsx -->
      <button 
        @click="$emit('export')"
        class="px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500/40"
      >
        <i class="mdi mdi-file-excel text-blue-600 dark:text-blue-400 text-sm"></i> Export Data
      </button>

      <!-- State: Draft / Under Review / Returned -->
      <template v-if="status === 'Draft' || status === 'Under Review' || status === 'Returned for Correction'">
        <button 
          @click="$emit('action', 'return')"
          class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-rose-500 flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-rose-500/40"
        >
          <i class="mdi mdi-close-circle-outline"></i> Return File
        </button>
        <button 
          @click="$emit('action', 'validate')"
          class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-blue-500 shadow-sm flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed"
          :disabled="!isChecklistComplete"
          :title="!isChecklistComplete ? 'Complete all checklist items to Validate' : ''"
        >
          <i class="mdi mdi-shield-check-outline"></i> Validate File
        </button>
      </template>

      <!-- State: Validated -->
      <template v-else-if="status === 'Validated'">
        <button 
          @click="$emit('action', 'return')"
          class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-rose-500 flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-rose-500/40"
        >
          <i class="mdi mdi-close-circle-outline"></i> Return File
        </button>
        <button 
          @click="$emit('action', 'endorse')"
          class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-indigo-500 shadow-sm flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-indigo-500/40"
        >
          <i class="mdi mdi-send-check"></i> Endorse to Payroll
        </button>
      </template>

      <!-- State: Endorsed to Payroll -->
      <template v-else-if="status === 'Endorsed to Payroll'">
        <button 
          @click="$emit('action', 'complete')"
          class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-emerald-500 shadow-sm flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-emerald-500/40"
        >
          <i class="mdi mdi-check-decagram-outline"></i> Complete Process
        </button>
      </template>

      <!-- State: Completed -->
      <template v-else-if="status === 'Completed'">
        <span class="px-4 py-2 bg-emerald-500/10 text-emerald-600 dark:text-emerald-450 border border-emerald-500/20 rounded-xl text-xs font-bold inline-flex items-center gap-1">
          <i class="mdi mdi-shield-check"></i> Processing Completed
        </span>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps({
  status: {
    type: String,
    required: true
  },
  totalCredits: {
    type: Number,
    default: 0
  },
  lwopDays: {
    type: Number,
    default: 0
  },
  isChecklistComplete: {
    type: Boolean,
    default: false
  }
});

defineEmits(["export", "action"]);
</script>
