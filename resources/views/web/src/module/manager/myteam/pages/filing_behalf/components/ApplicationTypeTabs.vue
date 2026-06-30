<script setup>
defineProps({
  modelValue: { type: String, required: true },
  items: { type: Array, required: true },
});

defineEmits(['update:modelValue']);
</script>

<template>
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
    <button
      v-for="item in items"
      :key="item.tab"
      type="button"
      @click="$emit('update:modelValue', item.tab)"
      :class="[
        'relative flex flex-col items-center gap-2 p-3 rounded-xl border text-center transition-all duration-200',
        modelValue === item.tab
          ? 'bg-teal-600 border-teal-600 text-white shadow-md shadow-teal-500/20'
          : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:border-teal-300 dark:hover:border-teal-700 hover:bg-teal-50/50 dark:hover:bg-teal-900/10'
      ]"
    >
      <div
        :class="[
          'w-10 h-10 rounded-lg flex items-center justify-center transition-colors',
          modelValue === item.tab
            ? 'bg-white/20'
            : item.colorClass || 'bg-slate-100 dark:bg-slate-700'
        ]"
      >
        <i :class="['mdi text-xl', item.icon, modelValue === item.tab ? 'text-white' : item.iconColor || 'text-slate-500']"></i>
      </div>
      <span class="text-xs font-semibold leading-tight">{{ item.label }}</span>
      <span
        v-if="modelValue === item.tab"
        class="absolute -bottom-px left-1/2 -translate-x-1/2 w-8 h-0.5 bg-white rounded-full"
      />
    </button>
  </div>
</template>
