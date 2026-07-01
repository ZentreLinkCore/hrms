<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/40 text-[10px] font-black uppercase text-slate-450 tracking-wider">
            <th class="py-4 px-6">Timestamp</th>
            <th class="py-4 px-4">Audit Module</th>
            <th class="py-4 px-4">Action & Description</th>
            <th class="py-4 px-4">Visual Value Diff</th>
            <th class="py-4 px-6 text-right">Performed By</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs font-semibold text-slate-700 dark:text-slate-200">
          <tr v-if="store.isLoading.value" class="animate-pulse">
            <td colspan="5" class="py-8 text-center text-slate-400">Loading audit records...</td>
          </tr>
          
          <tr v-else-if="store.dataList.value.data.length === 0">
            <td colspan="5" class="py-8 text-center text-slate-450">No transaction logs match current filters.</td>
          </tr>

          <tr v-else v-for="log in store.dataList.value.data" :key="log.id" class="hover:bg-slate-50/40 dark:hover:bg-slate-750/30 transition-colors">
            <!-- Timestamp (Date & Time) -->
            <td class="py-3.5 px-6">
              <div>
                <p class="font-bold text-slate-800 dark:text-slate-100 font-mono">{{ log.date }}</p>
                <p class="text-[10px] text-slate-450 font-medium font-mono mt-0.5">{{ log.time }}</p>
              </div>
            </td>

            <!-- Module Tag -->
            <td class="py-3.5 px-4">
              <span 
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase border select-none"
                :class="getModuleClasses(log.module)"
              >
                <span class="w-1.5 h-1.5 rounded-full" :class="getModuleDotClass(log.module)"></span>
                {{ log.module }}
              </span>
            </td>

            <!-- Description -->
            <td class="py-3.5 px-4 max-w-sm">
              <p class="text-slate-800 dark:text-slate-100 font-semibold leading-relaxed">
                {{ log.action }}
              </p>
            </td>

            <!-- Value Diff -->
            <td class="py-3.5 px-4">
              <div class="flex items-center flex-wrap gap-1.5">
                <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 dark:bg-rose-950/20 dark:text-rose-400 font-mono text-[10px] border border-rose-100/50 dark:border-rose-900/30 line-through">
                  {{ log.oldvalue }}
                </span>
                <i class="mdi mdi-arrow-right text-slate-400 text-sm"></i>
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 font-mono text-[10px] border border-emerald-100/50 dark:border-emerald-900/30">
                  {{ log.newvalue }}
                </span>
              </div>
            </td>

            <!-- Performed By -->
            <td class="py-3.5 px-6 text-right">
              <div class="flex items-center justify-end gap-2.5">
                <div class="text-right">
                  <p class="font-bold text-slate-800 dark:text-slate-100 leading-tight">{{ log.createdby }}</p>
                  <p class="text-[9px] font-black uppercase text-slate-400 tracking-wider mt-0.5">Timekeeper</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-350 font-bold flex items-center justify-center text-xs shrink-0 border border-slate-200/40 dark:border-slate-600">
                  {{ getInitials(log.createdby) }}
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

// Helper: Extract name initials
const getInitials = (name) => {
  if (!name) return "";
  const parts = name.split(" ");
  return parts.map(p => p[0]).slice(0, 2).join("").toUpperCase();
};

// Helper: Specific classes for each audited module category
const getModuleClasses = (mod) => {
  if (mod === "Timesheet Processing") {
    return "bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30";
  }
  if (mod === "Timesheet Adjustment") {
    return "bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30";
  }
  if (mod === "Leave Records") {
    return "bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30";
  }
  if (mod === "Timesheet Closing") {
    return "bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30";
  }
  if (mod === "Biometric Sync") {
    return "bg-purple-50 text-purple-700 border-purple-200/50 dark:bg-purple-950/20 dark:text-purple-400 dark:border-purple-900/30";
  }
  return "bg-slate-50 text-slate-700 border-slate-200/50 dark:bg-slate-800/40 dark:text-slate-400 dark:border-slate-700/30";
};

// Helper: dot classes
const getModuleDotClass = (mod) => {
  if (mod === "Timesheet Processing") return "bg-blue-500";
  if (mod === "Timesheet Adjustment") return "bg-amber-500";
  if (mod === "Leave Records") return "bg-emerald-500";
  if (mod === "Timesheet Closing") return "bg-rose-500";
  if (mod === "Biometric Sync") return "bg-purple-500";
  return "bg-slate-500";
};
</script>
