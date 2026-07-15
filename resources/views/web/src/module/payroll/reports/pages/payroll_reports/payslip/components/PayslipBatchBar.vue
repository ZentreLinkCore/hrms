<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
    
    <!-- Context Info -->
    <div>
      <h6 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
        Batch Operations
      </h6>
      <p class="text-slate-500 dark:text-slate-400 text-[11px] font-medium mt-0.5">
        Batch actions apply to all processed employees in the selected period.
        <span v-if="periodStatus === 0" class="text-amber-600 dark:text-amber-400 font-bold block mt-1">
          <i class="mdi mdi-alert-circle-outline"></i> Releasing is disabled because this period's payroll is currently in Draft.
        </span>
      </p>
    </div>

    <!-- Actions Buttons -->
    <div class="flex flex-wrap items-center gap-3">
      <!-- Batch Print -->
      <button
        type="button"
        @click="$emit('print')"
        :disabled="disabled"
        class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
      >
        <i class="mdi mdi-printer text-base"></i>
        <span>Print All</span>
      </button>

      <!-- Batch PDF Download -->
      <button
        type="button"
        @click="$emit('download')"
        :disabled="disabled"
        class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
      >
        <i class="mdi mdi-download text-base"></i>
        <span>Download All</span>
      </button>

      <!-- Batch Release to Employees -->
      <button 
        type="button" 
        @click="$emit('release')"
        :disabled="disabled || periodStatus !== 1 || isActionLoading"
        class="inline-flex items-center gap-1.5 px-4 py-2 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm shadow-cyan-500/10 disabled:from-slate-200 disabled:to-slate-200 dark:disabled:from-slate-700 dark:disabled:to-slate-700 disabled:text-slate-400 dark:disabled:text-slate-500 disabled:shadow-none disabled:cursor-not-allowed cursor-pointer"
      >
        <i v-if="!isActionLoading" class="mdi mdi-send-circle-outline text-base"></i>
        <i v-else class="mdi mdi-loading mdi-spin text-base"></i>
        <span>{{ isActionLoading ? 'Releasing...' : 'Release All Payslips' }}</span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps({
  periodStatus: {
    type: Number,
    required: true
  },
  disabled: {
    type: Boolean,
    default: false
  },
  isActionLoading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['print', 'download', 'release']);
</script>
