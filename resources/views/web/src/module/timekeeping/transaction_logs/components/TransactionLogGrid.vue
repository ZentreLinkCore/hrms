<template>
  <div>
    <div v-if="!logs || logs.length === 0" class="text-center py-8 text-slate-450 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
      No transaction logs match current filters.
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div 
        v-for="log in logs" 
        :key="log.id" 
        @click="store.openDetailModal(log)"
        class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-blue-500/50 dark:hover:border-blue-500/50 cursor-pointer"
        title="Click to view action details"
      >
        <!-- Top header row -->
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-2">
            <span
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase border select-none shrink-0"
              :class="actionBadgeClass(log.action_type)"
            >
              <i :class="actionIcon(log.action_type)" class="text-xs"></i>
              {{ log.action_type_str || actionTypeLabel(log.action_type) }}
            </span>
            <span class="text-[10px] font-mono font-bold text-slate-400 dark:text-slate-500">{{ log.date }} • {{ log.time }}</span>
          </div>
          
          <span 
            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase border select-none shrink-0"
            :class="getModuleClasses(log.module)"
          >
            {{ log.module }}
          </span>
        </div>

        <!-- Description -->
        <div class="my-4">
          <p class="text-xs font-bold text-slate-800 dark:text-white leading-relaxed">
            {{ log.action }}
          </p>
        </div>

        <!-- Executor details footer -->
        <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-[9px] font-black uppercase text-slate-400 tracking-wider">Executed By:</span>
          <div class="flex items-center gap-2">
            <div class="text-right">
              <p class="text-xs font-bold text-slate-800 dark:text-slate-200 leading-none">{{ log.createdby || 'Timekeeper' }}</p>
            </div>
            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-350 font-black flex items-center justify-center text-[10px] shrink-0 border border-slate-200/40 dark:border-slate-650">
              {{ getInitials(log.createdby) }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  store: {
    type: Object,
    required: true
  },
  data: {
    type: Array,
    default: () => []
  }
});

const logs = computed(() => {
  if (props.data && props.data.length > 0) return props.data;
  const list = props.store?.dataList;
  if (!list) return [];
  if (Array.isArray(list)) return list;
  if (Array.isArray(list.data)) return list.data;
  if (list.value && Array.isArray(list.value.data)) return list.value.data;
  return [];
});

const actionTypeLabel = (type) => {
  const t = Number(type);
  if (t === 0) return 'Insert';
  if (t === 1) return 'Update';
  if (t === 2) return 'Delete';
  return 'Log';
};

const actionBadgeClass = (type) => {
  const t = Number(type);
  if (t === 0) return 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/40';
  if (t === 1) return 'bg-amber-500/10 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 border-amber-200 dark:border-amber-800/40';
  if (t === 2) return 'bg-rose-500/10 text-rose-700 dark:bg-rose-500/20 dark:text-rose-400 border-rose-200 dark:border-rose-800/40';
  return 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700';
};

const actionIcon = (type) => {
  const t = Number(type);
  if (t === 0) return 'mdi mdi-plus-circle-outline';
  if (t === 1) return 'mdi mdi-pencil-outline';
  if (t === 2) return 'mdi mdi-delete-outline';
  return 'mdi mdi-information-outline';
};

// Helper: Extract initials
const getInitials = (name) => {
  if (!name) return "TK";
  const parts = name.split(" ");
  return parts.map(p => p[0]).slice(0, 2).join("").toUpperCase();
};

// Helper: Module colors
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
</script>
