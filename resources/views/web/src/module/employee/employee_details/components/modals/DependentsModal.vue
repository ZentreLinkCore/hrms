<template>
  <Modal :show="show" dialog-class="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-human-male-female-child text-amber-500"></i>
        Dependents List
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="p-6">
      <div v-if="!dependents || dependents.length === 0" class="text-center py-6 text-slate-400 text-xs">
        No registered dependents found for this employee.
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div
          v-for="(dep, idx) in dependents"
          :key="idx"
          class="p-4 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40"
        >
          <div class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
            <i class="mdi mdi-account-child-outline text-amber-500"></i>
            {{ dep.name }}
          </div>
          <div class="mt-2 text-xs text-slate-500 dark:text-slate-400 space-y-1">
            <div>Birthdate: <strong class="text-slate-700 dark:text-slate-300 font-mono">{{ dep.birthdate || 'N/A' }}</strong></div>
            <div>Age: <strong class="text-slate-700 dark:text-slate-300 font-mono">{{ dep.age }} years old</strong></div>
          </div>
        </div>
      </div>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
      >
        Close
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { DependentChild } from '../../types/employee_details.types';

defineProps<{
  show: boolean;
  dependents: DependentChild[];
}>();

defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();
</script>
