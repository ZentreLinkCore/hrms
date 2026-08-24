<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
    <button
      v-for="item in items"
      :key="item.tab"
      type="button"
      @click="$emit('update:modelValue', item.tab)"
      :class="[
        'relative flex flex-col items-center gap-2 p-3 rounded-2xl border text-center transition-all duration-200 cursor-pointer select-none',
        modelValue === item.tab
          ? 'bg-red-600 border-red-600 text-white shadow-md shadow-red-500/20'
          : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-red-300 dark:hover:border-red-800 hover:bg-red-50/40 dark:hover:bg-red-950/20'
      ]"
    >
      <div
        :class="[
          'w-10 h-10 rounded-xl flex items-center justify-center transition-colors shadow-2xs',
          modelValue === item.tab
            ? 'bg-white/20'
            : item.colorClass || 'bg-white dark:bg-slate-800'
        ]"
      >
        <i :class="['mdi text-xl', item.icon, modelValue === item.tab ? 'text-white' : item.iconColor || 'text-slate-500']"></i>
      </div>
      <span class="text-xs font-bold leading-tight truncate w-full">{{ item.label }}</span>
      <span
        v-if="modelValue === item.tab"
        class="absolute -bottom-px left-1/2 -translate-x-1/2 w-8 h-0.5 bg-white rounded-full"
      />
    </button>
  </div>
</template>

<script setup lang="ts">
interface NavItem {
  tab: string;
  label: string;
  icon: string;
  colorClass?: string;
  iconColor?: string;
}

defineProps<{
  modelValue: string;
  items: NavItem[];
}>();

defineEmits<{
  (e: 'update:modelValue', val: string): void;
}>();
</script>
