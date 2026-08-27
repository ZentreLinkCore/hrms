<template>
  <div v-if="cards.length" class="mt-3 grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-for="leave in cards" :key="leave.name"
      class="flex flex-col items-center bg-slate-50 dark:bg-slate-950/70 p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-800 text-center shadow-xs">
      <span class="text-[9.5px] text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">{{ leave.name }}</span>
      <!-- Radial chart -->
      <div class="relative w-11 h-11 flex items-center justify-center my-1.5">
        <svg class="w-full h-full transform -rotate-90">
          <circle cx="22" cy="22" r="18" stroke="currentColor" class="text-slate-200 dark:text-slate-800"
            stroke-width="3" fill="transparent" />
          <circle cx="22" cy="22" r="18" stroke="currentColor" :class="leave.color" stroke-width="3"
            fill="transparent" :stroke-dasharray="2 * Math.PI * 18"
            :stroke-dashoffset="2 * Math.PI * 18 * (1 - leave.value / leave.total)" />
        </svg>
        <span class="absolute text-[10px] font-black text-slate-800 dark:text-slate-100">{{ leave.value }}</span>
      </div>
      <span class="text-[9px] text-slate-500 dark:text-slate-400 font-semibold">{{ leave.value }}/{{ leave.total }} days</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const LEAVE_CARD_COLORS = {
  'Vacation Leave': 'text-cyan-500',
  'Sick Leave': 'text-indigo-500',
  'Emergency Leave': 'text-blue-500'
};

const props = defineProps({
  data: { type: Object, default: null }
});

const cards = computed(() => {
  const data = props.data;
  if (!data || typeof data !== 'object' || Array.isArray(data)) return [];

  return Object.entries(data)
    .filter(([, v]) => v && typeof v === 'object' && 'balance' in v)
    .map(([name, v]) => {
      const total = Number(v.entitle) || 0;
      return {
        name: name.replace(/\s*Leave$/i, ''),
        value: Number(v.balance) || 0,
        total: total > 0 ? total : (Number(v.balance) || 1),
        color: LEAVE_CARD_COLORS[name] || 'text-slate-400'
      };
    });
});
</script>
