<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  employees: { type: Array, default: () => [] },
  selectedEmployee: { type: Object, default: null },
  modelValue: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue', 'selectEmployee']);

const isOpen = ref(false);
const inputRef = ref(null);

const displayValue = computed(() => {
  if (props.selectedEmployee) return props.selectedEmployee.fullname;
  return props.modelValue;
});

watch(
  () => props.selectedEmployee,
  (emp) => {
    if (emp) isOpen.value = false;
  }
);

const onInput = (e) => {
  emit('update:modelValue', e.target.value);
  isOpen.value = true;
  if (props.selectedEmployee) emit('selectEmployee', null);
};

const selectEmployee = (emp) => {
  emit('selectEmployee', emp);
  emit('update:modelValue', emp.fullname);
  isOpen.value = false;
};

const clearSelection = () => {
  emit('selectEmployee', null);
  emit('update:modelValue', '');
  inputRef.value?.focus();
};

const getInitials = (name) =>
  (name || '')
    .split(' ')
    .map((n) => n[0])
    .join('')
    .slice(0, 2)
    .toUpperCase();
</script>

<template>
  <div class="relative">
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
      <input
        ref="inputRef"
        :value="displayValue"
        type="text"
        placeholder="Search by name, ID, or department…"
        class="w-full pl-10 pr-10 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500 transition-all"
        @input="onInput"
        @focus="isOpen = true"
      />
      <button
        v-if="selectedEmployee"
        type="button"
        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600"
        @click="clearSelection"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Selected employee chip -->
    <div
      v-if="selectedEmployee"
      class="mt-2 flex items-center gap-3 p-3 rounded-xl bg-teal-50 dark:bg-teal-900/20 border border-teal-100 dark:border-teal-900/40"
    >
      <div class="w-9 h-9 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
        {{ getInitials(selectedEmployee.fullname) }}
      </div>
      <div class="min-w-0 flex-1">
        <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ selectedEmployee.fullname }}</p>
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ selectedEmployee.empid }} · {{ selectedEmployee.department }}</p>
      </div>
      <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-300">
        Selected
      </span>
    </div>

    <!-- Dropdown -->
    <div
      v-if="isOpen && !selectedEmployee && employees.length > 0"
      class="absolute z-20 mt-1 w-full max-h-56 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg"
    >
      <button
        v-for="emp in employees"
        :key="emp.id"
        type="button"
        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border-b border-slate-100 dark:border-slate-700/50 last:border-0"
        @click="selectEmployee(emp)"
      >
        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-[10px] font-bold shrink-0">
          {{ getInitials(emp.fullname) }}
        </div>
        <div class="min-w-0">
          <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ emp.fullname }}</p>
          <p class="text-xs text-slate-400">{{ emp.empid }} · {{ emp.department }}</p>
        </div>
      </button>
    </div>

    <p v-if="isOpen && !selectedEmployee && modelValue && employees.length === 0" class="mt-2 text-xs text-slate-400 px-1">
      No team members match your search.
    </p>
  </div>
</template>
