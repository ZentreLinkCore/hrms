<template>
  <div class="space-y-6">
    <!-- Panel 1: Who's Clocked In -->
    <div class="card p-5">
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3 mb-4">
        <h4 class="text-xs font-bold tracking-tight text-slate-900 dark:text-white uppercase flex items-center gap-2">
          <span>Who's Clocked In</span>
          <span class="inline-flex px-1.5 py-0.2 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 rounded text-[10px] font-bold">
            {{ clockedInList.length }} Live
          </span>
        </h4>
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
        </span>
      </div>

      <!-- Employees list -->
      <div class="space-y-3.5">
        <div 
          v-for="emp in clockedInList" 
          :key="emp.id"
          class="flex items-center justify-between group hover:bg-slate-50 dark:hover:bg-slate-900/10 rounded transition-colors"
        >
          <div class="flex items-center gap-3">
            <img :src="emp.avatar" alt="" class="w-8 h-8 rounded object-cover border border-slate-200 dark:border-slate-800" />
            <div>
              <div class="text-xs font-bold text-slate-900 dark:text-white tracking-tight">{{ emp.name }}</div>
              <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ emp.role }}</div>
            </div>
          </div>
          
          <div class="text-right">
            <span class="text-[10px] font-mono text-slate-500 dark:text-slate-400">{{ emp.time }}</span>
            <span class="block text-[8px] text-emerald-600 dark:text-emerald-400 uppercase tracking-widest font-black mt-0.5">Active</span>
          </div>
        </div>

        <div v-if="clockedInList.length === 0" class="text-center py-6 text-slate-400 dark:text-slate-500 text-xs italic">
          No employees active on shift.
        </div>
      </div>
    </div>

    <!-- Panel 2: Urgent Alerts -->
    <div class="card p-5">
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3 mb-4">
        <h4 class="text-xs font-bold tracking-tight text-slate-900 dark:text-white uppercase flex items-center gap-2">
          <span>Urgent Alerts</span>
          <span class="inline-flex px-1.5 py-0.2 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20 rounded text-[10px] font-bold">
            {{ alertList.length }}
          </span>
        </h4>
        <i class="mdi mdi-alert-circle-outline text-rose-500 dark:text-rose-400 text-sm"></i>
      </div>

      <!-- Alerts List -->
      <div class="space-y-3">
        <div 
          v-for="alert in alertList" 
          :key="alert.id"
          class="p-3 border rounded-lg flex gap-3 transition-colors hover:bg-slate-50/50 dark:hover:bg-slate-900/20"
          :class="getAlertBorderClass(alert.severity)"
        >
          <img :src="alert.avatar" alt="" class="w-7 h-7 rounded object-cover shrink-0 border border-slate-200 dark:border-slate-800" />
          
          <div class="flex-grow min-w-0">
            <div class="flex items-center justify-between gap-1">
              <span class="text-[11px] font-bold text-slate-900 dark:text-white truncate">{{ alert.employeeName }}</span>
              <span class="text-[9px] text-slate-400 dark:text-slate-500 shrink-0 font-mono">{{ alert.time }}</span>
            </div>
            
            <p class="text-[10px] text-slate-700 dark:text-slate-300 mt-1 leading-normal">
              {{ alert.message }}
            </p>

            <div class="mt-2 flex items-center justify-between">
              <span 
                class="inline-block text-[8px] font-black uppercase tracking-wider"
                :class="alert.severity === 'critical' ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400'"
              >
                {{ alert.severity }}
              </span>
              <button 
                type="button" 
                class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 dark:hover:text-emerald-300 transition-colors"
                @click="resolveAlert(alert.id, alert.employeeName)"
              >
                Resolve
              </button>
            </div>
          </div>
        </div>

        <div v-if="alertList.length === 0" class="text-center py-6 text-slate-400 dark:text-slate-500 text-xs italic">
          No unresolved alerts. Roster is healthy!
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  clockedInList: {
    type: Array,
    required: true,
    default: () => []
  },
  alertList: {
    type: Array,
    required: true,
    default: () => []
  }
});

const emit = defineEmits(["resolveAlert", "toast"]);

function resolveAlert(id, name) {
  emit("resolveAlert", id);
  emit("toast", `Roster exception for ${name} flagged as resolved.`, "success");
}

function getAlertBorderClass(severity) {
  if (severity === "critical") {
    return "bg-rose-500/5 border-rose-500/25";
  }
  return "bg-amber-500/5 border-amber-500/20";
}
</script>
