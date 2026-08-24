<template>
  <div class="relative" ref="containerRef">
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
        <i class="mdi mdi-account-search text-lg"></i>
      </div>
      <input
        ref="inputRef"
        :value="displayValue"
        type="text"
        placeholder="Search by name, ID, or unit…"
        class="w-full pl-10 pr-10 py-2.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all shadow-xs"
        @input="onInput"
        @focus="isOpen = true"
      />
      <button
        v-if="selectedEmployee || modelValue"
        type="button"
        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        @click="clearSelection"
        title="Clear selection"
      >
        <i class="mdi mdi-close-circle text-base"></i>
      </button>
    </div>

    <!-- Selected Employee Chip -->
    <div
      v-if="selectedEmployee"
      class="mt-2.5 flex items-center gap-3 p-3 rounded-xl bg-red-50/80 dark:bg-red-950/20 border border-red-200/60 dark:border-red-900/40 shadow-2xs"
    >
      <div
        class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center text-xs font-black shrink-0 shadow-xs overflow-hidden"
      >
        <img
          v-if="hasCustomProfile(selectedEmployee.profile)"
          :src="getProfileImage(selectedEmployee.profile)"
          :alt="selectedEmployee.fullname"
          class="w-full h-full object-cover"
        />
        <span v-else>{{ getInitials(selectedEmployee.fullname) }}</span>
      </div>
      <div class="min-w-0 flex-1">
        <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ selectedEmployee.fullname }}</p>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-medium truncate mt-0.5">
          <span class="font-mono font-bold text-red-600 dark:text-red-400">{{ selectedEmployee.empid }}</span>
          <span v-if="selectedEmployee.position"> • {{ selectedEmployee.position }}</span>
          <span v-if="selectedEmployee.unit"> • {{ selectedEmployee.unit }}</span>
        </p>
      </div>
      <span class="shrink-0 px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300">
        Selected
      </span>
    </div>

    <!-- Dropdown List -->
    <div
      v-if="isOpen && !selectedEmployee && employees.length > 0"
      class="absolute z-30 mt-1.5 w-full max-h-60 overflow-y-auto rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-xl scrollbar-thin divide-y divide-slate-100 dark:divide-slate-700/60"
    >
      <button
        v-for="emp in employees"
        :key="emp.id || emp.empid"
        type="button"
        class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
        @click="selectEmployee(emp)"
      >
        <div
          class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-[10px] font-bold shrink-0 shadow-2xs overflow-hidden"
        >
          <img
            v-if="hasCustomProfile(emp.profile)"
            :src="getProfileImage(emp.profile)"
            :alt="emp.fullname"
            class="w-full h-full object-cover"
          />
          <span v-else>{{ getInitials(emp.fullname) }}</span>
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</p>
          <p class="text-[10px] text-slate-400 font-medium truncate">
            <span class="font-mono text-slate-500 dark:text-slate-400">{{ emp.empid }}</span>
            <span v-if="emp.position"> • {{ emp.position }}</span>
            <span v-if="emp.unit"> • {{ emp.unit }}</span>
          </p>
        </div>
      </button>
    </div>

    <p
      v-if="isOpen && !selectedEmployee && modelValue && employees.length === 0"
      class="mt-2 text-xs text-slate-400 px-1"
    >
      No team members match your search.
    </p>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { onClickOutside } from '@vueuse/core';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { EmployeeListItem } from '../../../types/types.myteam';

const props = withDefaults(
  defineProps<{
    employees?: EmployeeListItem[];
    selectedEmployee?: EmployeeListItem | null;
    modelValue?: string;
  }>(),
  {
    employees: () => [],
    selectedEmployee: null,
    modelValue: '',
  }
);

const emit = defineEmits<{
  (e: 'update:modelValue', val: string): void;
  (e: 'selectEmployee', emp: EmployeeListItem | null): void;
}>();

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const isOpen = ref(false);
const inputRef = ref<HTMLInputElement | null>(null);
const containerRef = ref<HTMLElement | null>(null);

onClickOutside(containerRef, () => {
  isOpen.value = false;
});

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

function onInput(e: Event) {
  const val = (e.target as HTMLInputElement).value;
  emit('update:modelValue', val);
  isOpen.value = true;
  if (props.selectedEmployee) emit('selectEmployee', null);
}

function selectEmployee(emp: EmployeeListItem) {
  emit('selectEmployee', emp);
  emit('update:modelValue', emp.fullname);
  isOpen.value = false;
}

function clearSelection() {
  emit('selectEmployee', null);
  emit('update:modelValue', '');
  inputRef.value?.focus();
}
</script>
