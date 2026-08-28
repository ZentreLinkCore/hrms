<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
    <!-- 1. Units Locked -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center gap-3.5 transition-all hover:shadow-md">
      <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/50 flex items-center justify-center shrink-0 text-blue-600 dark:text-blue-400">
        <i class="mdi mdi-lock text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none font-mono">
          {{ stats.unitsLocked }}
        </p>
        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-1 truncate">
          Units Locked
        </p>
      </div>
    </div>

    <!-- 2. Units Open -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center gap-3.5 transition-all hover:shadow-md">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200/60 dark:border-emerald-800/50 flex items-center justify-center shrink-0 text-emerald-600 dark:text-emerald-400">
        <i class="mdi mdi-lock-open-variant text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none font-mono">
          {{ stats.unitsOpen }}
        </p>
        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-1 truncate">
          Units Open
        </p>
      </div>
    </div>

    <!-- 3. Employees Covered -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center gap-3.5 transition-all hover:shadow-md">
      <div class="w-11 h-11 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 border border-cyan-200/60 dark:border-cyan-800/50 flex items-center justify-center shrink-0 text-cyan-600 dark:text-cyan-400">
        <i class="mdi mdi-account-group text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none font-mono">
          {{ stats.employeesCovered }}
        </p>
        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-1 truncate">
          Staff Covered
        </p>
      </div>
    </div>

    <!-- 4. Pending Approval -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center gap-3.5 transition-all hover:shadow-md"
      :class="stats.pendingApproval > 0 ? 'border-amber-200/80 dark:border-amber-800/40 ring-1 ring-amber-500/10' : ''">
      <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200/60 dark:border-amber-800/50 flex items-center justify-center shrink-0 text-amber-600 dark:text-amber-400">
        <i class="mdi mdi-clock-alert-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none font-mono"
          :class="stats.pendingApproval > 0 ? 'text-amber-600 dark:text-amber-400' : ''">
          {{ stats.pendingApproval }}
        </p>
        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-1 truncate">
          Pending Matrix
        </p>
      </div>
    </div>

    <!-- 5. Unsubmitted Drafts -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center gap-3.5 transition-all hover:shadow-md">
      <div class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-700/50 border border-slate-200/60 dark:border-slate-600/50 flex items-center justify-center shrink-0 text-slate-600 dark:text-slate-300">
        <i class="mdi mdi-file-document-edit-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none font-mono">
          {{ stats.unsubmittedDrafts }}
        </p>
        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-1 truncate">
          Draft Rosters
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { RosterLockStats } from '../types/types.duty_roster';

defineProps<{
  stats: RosterLockStats;
}>();
</script>
