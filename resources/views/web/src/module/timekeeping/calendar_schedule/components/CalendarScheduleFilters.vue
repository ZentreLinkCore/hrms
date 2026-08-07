<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
      <!-- Search Input -->
      <div class="flex-1">
        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
          Search roster
        </label>
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input
            :value="searchQuery"
            @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
            type="text"
            placeholder="Search employee or role"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 py-2.5 pl-10 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none transition-all"
          />
          <button
            v-if="searchQuery"
            @click="$emit('update:searchQuery', '')"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
          >
            <i class="mdi mdi-close-circle text-sm"></i>
          </button>
        </div>
      </div>

      <!-- Department Filter CSelect Dropdown -->
      <div class="w-full lg:w-64">
        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
          Department
        </label>
        <CSelect
          :modelValue="selectedDepartment"
          :options="departmentSelectOptions"
          placeholder="Select Department"
          @update:modelValue="$emit('update:selectedDepartment', $event)"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { DepartmentOption } from '../types/types.calendar_schedule';
import CSelect from '@/src/components/select/CSelect.vue';

const props = defineProps<{
  searchQuery: string;
  selectedDepartment: string;
  departments: DepartmentOption[];
}>();

defineEmits<{
  (e: 'update:searchQuery', value: string): void;
  (e: 'update:selectedDepartment', value: string): void;
}>();

const departmentSelectOptions = computed(() => {
  return (props.departments || []).map((dept) => ({
    value: dept.value,
    label: dept.label,
  }));
});
</script>
