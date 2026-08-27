<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Attendance Watchlist</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Subordinates with highest tardiness / absences</p>
      </div>

      <router-link
        to="/manager/management-reports/tardiness"
        class="text-xs font-bold text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 transition-colors"
      >
        View All &rarr;
      </router-link>
    </div>

    <!-- Body -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-85">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-3.5 p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60">
          <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-28 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-6 w-16 bg-slate-200 dark:bg-slate-700 rounded-lg shrink-0"></div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="displayedViolators.length === 0" class="py-6">
        <EmptyState
          title="All Members Compliant"
          description="All team members are maintaining excellent attendance with zero punctuality flags."
          icon="mdi mdi-shield-check-outline"
        />
      </div>

      <!-- Watchlist Items -->
      <div
        v-else
        v-for="(violator, idx) in displayedViolators"
        :key="violator.emp_id || violator.id || idx"
        class="p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-red-200 dark:hover:border-red-800/60 hover:bg-slate-50/80 dark:hover:bg-slate-800/80 transition-all duration-200 group flex items-center justify-between gap-3"
      >
        <div class="flex items-center gap-3.5 min-w-0">
          <!-- Rank & Avatar Block -->
          <div class="relative shrink-0">
            <img
              v-if="violator.profile"
              :src="violator.profile"
              :alt="violator.name"
              class="w-10 h-10 rounded-xl object-cover shadow-2xs border border-slate-200 dark:border-slate-700"
            />
            <div
              v-else
              :class="[
                'w-10 h-10 rounded-xl flex items-center justify-center font-bold text-xs shadow-2xs text-white font-mono',
                violator.avatar_bg || 'bg-slate-700'
              ]"
            >
              {{ getInitials(violator.name) }}
            </div>

            <!-- Rank Badge -->
            <span
              :class="[
                'absolute -top-1.5 -left-1.5 w-4.5 h-4.5 rounded-full text-[9px] font-extrabold flex items-center justify-center text-white shadow-2xs ring-2 ring-white dark:ring-slate-800',
                idx === 0 ? 'bg-rose-600' : idx === 1 ? 'bg-amber-500' : 'bg-slate-500'
              ]"
            >
              {{ idx + 1 }}
            </span>
          </div>

          <!-- Employee Details -->
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <p class="text-xs font-bold text-slate-900 dark:text-white truncate group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors">
                {{ violator.name }}
              </p>
              <span
                v-if="violator.emp_id"
                class="px-1.5 py-0.5 rounded text-[9px] font-mono font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200/60 dark:border-slate-700 shrink-0"
              >
                {{ violator.emp_id }}
              </span>
            </div>
            <p class="text-[11px] text-slate-400 dark:text-slate-500 truncate mt-0.5">
              {{ violator.rank || violator.department || 'Team Member' }}
            </p>
          </div>
        </div>

        <!-- Metric Badges -->
        <div class="flex items-center gap-1.5 shrink-0">
          <div class="text-right">
            <span
              class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60 font-mono"
            >
              {{ violator.lates ?? violator.late_count ?? 0 }} lates
            </span>
            <span
              v-if="violator.mins"
              class="block text-[10px] font-mono text-slate-400 dark:text-slate-500 mt-0.5 text-right"
            >
              {{ violator.mins }} mins
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';

const props = defineProps<{
  violators?: Array<Record<string, any>>;
  loading?: boolean;
}>();

const displayedViolators = computed(() => {
  const list = Array.isArray(props.violators) ? props.violators : [];
  return list.slice(0, 5);
});

const getInitials = (name?: string) => {
  if (!name) return '??';
  const parts = name.split(' ').filter(Boolean);
  if (parts.length >= 2) {
    return `${parts[0][0]}${parts[parts.length - 1][0]}`.toUpperCase();
  }
  return name.slice(0, 2).toUpperCase();
};
</script>
