<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 flex flex-col h-full shadow-xs">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/80">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Department Snapshot</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Headcount & active role capacity by unit</p>
      </div>
      <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 font-mono">
        {{ safeDepartments.length }} Units
      </span>
    </div>

    <!-- Content Area -->
    <div class="flex-1 mt-4">
      <!-- Empty State Guard (AC-15) -->
      <div v-if="safeDepartments.length === 0" class="py-4">
        <EmptyState
          title="No Departments Configured"
          description="There are no active organizational units or departments registered in the master list."
          icon="mdi mdi-domain"
        />
      </div>

      <!-- Department Distribution List -->
      <div v-else class="space-y-3">
        <div
          v-for="dept in safeDepartments"
          :key="dept.id || dept.name"
          class="p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-emerald-200 dark:hover:border-emerald-800 transition-colors group"
        >
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
              {{ dept.name }}
            </span>
            <div class="flex items-center gap-2">
              <span class="text-sm font-bold text-slate-900 dark:text-white font-mono">
                {{ dept.headcount }}
              </span>
              <span
                v-if="dept.openRoles && dept.openRoles > 0"
                class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400"
                title="Active position slots in this unit"
              >
                +{{ dept.openRoles }} slots
              </span>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="h-2 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
            <div
              class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-500"
              :style="{ width: `${computeWidthPercentage(dept.headcount)}%` }"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { Department } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    departments?: Department[];
  }>(),
  {
    departments: () => []
  }
);

const safeDepartments = computed(() => {
  return Array.isArray(props.departments) ? props.departments : [];
});

const maxHeadcount = computed(() => {
  if (safeDepartments.value.length === 0) return 1;
  const counts = safeDepartments.value.map((d) => Number(d.headcount) || 0);
  const max = Math.max(...counts);
  return max > 0 ? max : 1;
});

function computeWidthPercentage(headcount: number): number {
  const count = Number(headcount) || 0;
  return Math.min(100, Math.max(8, Math.round((count / maxHeadcount.value) * 100)));
}
</script>
