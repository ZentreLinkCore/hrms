<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-md">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
        <i class="mdi mdi-briefcase-check-outline text-blue-600 dark:text-blue-400"></i>
        Timekeeping Audit Remarks
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-655 dark:hover:text-slate-200 cursor-pointer">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="px-6 py-5 space-y-4 text-xs">
      <p class="text-slate-500 dark:text-slate-400 leading-normal">
        You are changing the timekeeping evaluation status to **{{ targetStatusLabel }}**. Please supply audit findings or correction notes.
      </p>

      <div>
        <label class="block text-[9.5px] font-black uppercase text-slate-500 dark:text-slate-450 tracking-wider mb-1.5">
          Evaluation Remarks / Correction Notes
        </label>
        <textarea
          v-model="localRemarks"
          rows="3"
          placeholder="Type verification notes or correction requirements here..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
        ></textarea>
      </div>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
      <button 
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
        :disabled="isLoading"
      >
        Cancel
      </button>
      <button 
        @click="$emit('confirm')"
        class="px-4 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors border border-blue-500 cursor-pointer disabled:opacity-50"
        :disabled="isLoading"
      >
        <span v-if="isLoading"><i class="mdi mdi-loading mdi-spin"></i> Processing...</span>
        <span v-else>Confirm Action</span>
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  actionType: {
    type: String,
    required: true
  },
  actionRemarks: {
    type: String,
    required: true
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:show", "update:actionRemarks", "confirm"]);

const localRemarks = computed({
  get: () => props.actionRemarks,
  set: (val) => emit("update:actionRemarks", val)
});

const targetStatusLabel = computed(() => {
  switch (props.actionType) {
    case "validate": return "Validated";
    case "return": return "Returned for Correction";
    case "endorse": return "Endorsed to Payroll";
    case "complete": return "Completed";
    default: return "";
  }
});
</script>
