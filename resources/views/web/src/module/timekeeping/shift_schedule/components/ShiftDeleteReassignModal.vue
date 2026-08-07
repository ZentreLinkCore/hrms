<template>
  <Modal :show="isOpen" dialog-class="max-w-md" @update:show="onUpdateShow">
    <div class="p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
            <i class="mdi mdi-alert-outline text-lg"></i>
          </div>
          <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            Reassign Shift Template
          </h3>
        </div>
        <button
          type="button"
          class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
          @click="emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <div class="space-y-3 text-xs text-slate-600 dark:text-slate-300">
        <p class="font-semibold leading-relaxed">
          Shift template <strong class="text-slate-900 dark:text-white">{{ shiftName }}</strong> is currently assigned to <span class="px-2 py-0.5 rounded bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 font-bold font-mono">{{ linkedCount }}</span> employee(s).
        </p>
        <p class="text-slate-500 dark:text-slate-400">
          Please select a replacement shift template to reassign all affected employees before deleting this template.
        </p>
      </div>

      <div>
        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-1.5">
          Replacement Shift Template
        </label>
        <CSelect
          v-model="selectedReplacementId"
          :options="replacementOptions"
          placeholder="Select Replacement Shift"
          :searchable="true"
        />
      </div>

      <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-700 pt-4 mt-2">
        <button
          type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
          @click="emit('close')"
        >
          Cancel
        </button>
        <button
          type="button"
          class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-xl text-xs font-bold shadow-sm transition-all cursor-pointer inline-flex items-center gap-1.5 disabled:opacity-50"
          :disabled="!selectedReplacementId || isSubmitting"
          @click="handleConfirm"
        >
          <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
          <span>Reassign & Delete</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import CSelect from '@/src/components/select/CSelect.vue';

const props = defineProps<{
  isOpen: boolean;
  shiftToDelete: any;
  linkedCount: number;
  availableShifts: any[];
  isSubmitting?: boolean;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'confirm', replacementId: string | number): void;
}>();

const selectedReplacementId = ref<string>('');

const shiftName = computed(() => {
  return props.shiftToDelete?.name || props.shiftToDelete?.code || 'Shift Template';
});

const replacementOptions = computed(() => {
  const deleteId = String(props.shiftToDelete?.id || '');
  const deleteDbId = String(props.shiftToDelete?.db_id || '');

  const shiftsList = Array.isArray(props.availableShifts) ? props.availableShifts : [];

  return shiftsList
    .filter((s) => {
      const sId = String(s.id || '');
      const sDbId = String(s.db_id || '');
      const isSame = (sId && sId === deleteId) ||
                     (sDbId && sDbId === deleteDbId) ||
                     (sId && sId === deleteDbId) ||
                     (sDbId && sDbId === deleteId);
      return !isSame;
    })
    .map((s) => {
      const val = String(s.id || s.db_id || s.code);
      const name = s.name || s.type || s.code || 'Shift Template';
      const code = s.code || s.name || '';
      const timeStr = s.startTime && s.endTime ? ` [${s.startTime} - ${s.endTime}]` : '';
      const label = code && code !== name ? `${name} (${code})${timeStr}` : `${name}${timeStr}`;
      return {
        value: val,
        label: label,
      };
    });
});

watch(() => props.isOpen, (val) => {
  if (val) {
    selectedReplacementId.value = '';
  }
});

function onUpdateShow(val: boolean) {
  if (!val) {
    emit('close');
  }
}

function handleConfirm() {
  if (!selectedReplacementId.value) return;
  emit('confirm', selectedReplacementId.value);
}
</script>
