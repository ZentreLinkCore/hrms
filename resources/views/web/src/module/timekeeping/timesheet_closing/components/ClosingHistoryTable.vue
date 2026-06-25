<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[300px]">
    <!-- Card Header -->
    <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-history text-lg text-teal-650"></i>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Lock & Unlock Audit Trails
        </h5>
      </div>
    </div>

    <!-- Audit Trails Table -->
    <div class="grow overflow-x-auto scrollbar-thin">
      <table v-if="history.length > 0" class="w-full text-left border-collapse select-none">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40">
            <th class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-44">Target Period</th>
            <th class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-28">Action</th>
            <th class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-40">User</th>
            <th class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider min-w-[200px]">Comments</th>
            <th class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-36">Timestamp</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
          <tr 
            v-for="log in history" 
            :key="log.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Period scope -->
            <td class="p-3 font-mono text-xs font-bold text-slate-750 dark:text-slate-200">
              {{ log.period_start }} ~ {{ log.period_end }}
            </td>

            <!-- Action Badge -->
            <td class="p-3 text-center">
              <span :class="getActionBadgeClass(log.action)">
                <i class="mdi text-[11px] mr-1" :class="log.action === 'Locked' ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
                <span>{{ log.action }}</span>
              </span>
            </td>

            <!-- Performed By -->
            <td class="p-3 text-xs font-semibold text-slate-800 dark:text-slate-250">
              {{ log.user }}
            </td>

            <!-- Reason / Comments -->
            <td class="p-3 text-xs font-semibold text-slate-600 dark:text-slate-350 leading-relaxed max-w-sm truncate" :title="log.comments">
              {{ log.comments || '-' }}
            </td>

            <!-- Timestamp -->
            <td class="p-3 text-center text-xs font-semibold text-slate-450 dark:text-slate-500 font-mono">
              {{ log.timestamp }}
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty state -->
      <div v-else class="grow flex flex-col items-center justify-center py-10 p-6 text-center select-none" style="min-height: 250px;">
        <i class="mdi mdi-text-box-search-outline text-2xl block mb-2 text-slate-350 dark:text-slate-650"></i>
        <h6 class="text-xs font-black text-slate-850 dark:text-slate-300 uppercase tracking-wider mb-1">
          No Audit History Available
        </h6>
        <p class="text-[11px] text-slate-500 dark:text-slate-450 font-semibold max-w-xs">
          No closing or unlocking logs have been registered for timesheet cutoff periods yet.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  history: {
    type: Array,
    required: true,
    default: () => []
  }
});

function getActionBadgeClass(action) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (action === 'Locked') {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}
</script>
