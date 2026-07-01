<template>
  <Modal :show="show" dialog-class="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Override Night Hours</h3>
        <p v-if="log" class="text-xs text-slate-500 mt-0.5">{{ log.employeeName }} · {{ log.employeeId }}</p>
      </div>
      <button type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800" @click="$emit('update:show', false)">
        <i class="mdi mdi-close text-2xl"></i>
      </button>
    </div>

    <div class="px-6 py-6 space-y-5">
      <div v-if="log" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 text-xs">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-wider">Calculated</p>
            <p class="font-mono font-bold text-slate-900 dark:text-white mt-0.5">{{ log.calculatedHours }} hrs</p>
          </div>
          <div>
            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-wider">Punch window</p>
            <p class="font-medium text-slate-700 dark:text-slate-300 mt-0.5">{{ log.punchIn }} → {{ log.punchOut }}</p>
          </div>
        </div>
      </div>

      <div>
        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Override Night Hours <span class="text-rose-500">*</span></label>
        <input
          :value="form.overrideHours"
          type="number"
          min="0"
          max="24"
          step="0.01"
          placeholder="e.g. 8.00"
          class="w-full px-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
          @input="$emit('update:overrideHours', $event.target.value)"
        />
      </div>

      <div>
        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Reason / Remarks <span class="text-rose-500">*</span></label>
        <textarea
          :value="form.remarks"
          rows="3"
          placeholder="Explain why the biometric calculation is being overridden…"
          class="w-full px-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200 resize-none"
          @input="$emit('update:remarks', $event.target.value)"
        ></textarea>
      </div>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        class="px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg border border-transparent dark:border-slate-700"
        @click="$emit('update:show', false)"
      >
        Cancel
      </button>
      <button
        type="button"
        class="px-4 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-500 rounded-lg shadow-sm disabled:opacity-60"
        :disabled="isLoading"
        @click="$emit('submit')"
      >
        <i v-if="isLoading" class="mdi mdi-loading mdi-spin mr-1"></i>
        Save Override
      </button>
    </div>
  </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

defineProps({
  show: { type: Boolean, required: true },
  log: { type: Object, default: null },
  form: { type: Object, required: true },
  isLoading: { type: Boolean, default: false }
});

defineEmits(['update:show', 'update:overrideHours', 'update:remarks', 'submit']);
</script>
