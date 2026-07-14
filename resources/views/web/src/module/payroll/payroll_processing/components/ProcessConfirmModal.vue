<template>
  <Modal
    :show="show"
    @update:show="$emit('cancel')"
    dialog-class="max-w-md"
  >
    <div class="flex flex-col p-6 space-y-5">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-cyan-550/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-outline text-xl"></i>
        </div>
        <div>
          <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            {{ title }}
          </h4>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            Please confirm before continuing.
          </p>
        </div>
      </div>

      <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700/60 p-4">
          <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">
          {{ message }}
        </p>

        <div
          v-if="count > 0"
          class="mt-3 flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200"
        >
          <i class="mdi mdi-account-multiple-outline text-cyan-600 dark:text-cyan-400"></i>
          <span>
            <span class="font-mono font-black text-cyan-600 dark:text-cyan-400">{{ count }}</span>
            employee{{ count === 1 ? '' : 's' }} will be processed.
          </span>
        </div>
      </div>

      <div class="flex justify-end gap-2 pt-1">
        <button
          type="button"
          class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-200"
          @click="$emit('cancel')"
        >
          <i class="mdi mdi-close text-sm"></i>
          <span>Cancel</span>
        </button>
        <button
          type="button"
          class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md flex items-center gap-1.5 cursor-pointer bg-cyan-600 hover:bg-cyan-700 text-white"
          @click="$emit('confirm')"
        >
          <i class="mdi mdi-check-bold text-sm"></i>
          <span>{{ confirmLabel }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

defineProps({
  show: {
    type: Boolean,
    required: true,
    default: false
  },
  title: {
    type: String,
    default: "Confirm Processing"
  },
  message: {
    type: String,
    default: "This will run payroll calculations and overwrite computed payslip details for this period."
  },
  count: {
    type: Number,
    default: 0
  },
  confirmLabel: {
    type: String,
    default: "Yes, Process"
  }
});

defineEmits(["confirm", "cancel"]);
</script>
