<template>
  <div class="overflow-x-auto border border-slate-100 dark:border-slate-800 rounded-xl">
    <table class="w-full text-left text-xs min-w-[1000px]">
      <!-- Table Header -->
      <thead class="bg-slate-50/80 dark:bg-slate-800/80 text-slate-400 dark:text-slate-500 uppercase font-black tracking-wider border-b border-slate-100 dark:border-slate-800 select-none">
        <tr>
          <th scope="col" class="py-3.5 px-6 w-52">Performed By</th>
          <th scope="col" class="py-3.5 px-4 w-36">Action Type</th>
          <th scope="col" class="py-3.5 px-4 w-44">Audit Module</th>
          <th scope="col" class="py-3.5 px-4">Action & Description</th>
          <th scope="col" class="py-3.5 px-6 text-right w-44">Timestamp</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60 bg-white dark:bg-slate-900">
        <!-- Empty State -->
        <tr v-if="!logs || logs.length === 0">
          <td colspan="5" class="py-16 text-center text-slate-400 dark:text-slate-500">
            <i class="mdi mdi-text-box-search-outline text-3xl mb-2 block"></i>
            No transaction logs found matching your filter criteria.
          </td>
        </tr>

        <!-- Log Rows -->
        <tr
          v-else
          v-for="log in logs"
          :key="log.id"
          @click="store.openDetailModal(log)"
          class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors cursor-pointer group"
          title="Click to view action details"
        >
          <!-- Performed By (First) -->
          <td class="py-4 px-6 text-left whitespace-nowrap">
            <div class="flex items-center gap-2.5">
              <div class="w-7 h-7 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 flex items-center justify-center font-bold text-[10px] uppercase shrink-0 border border-blue-200 dark:border-blue-800">
                {{ getInitials(log.createdby) }}
              </div>
              <div class="text-left min-w-0">
                <p class="font-bold text-slate-800 dark:text-slate-200 leading-tight truncate">{{ log.createdby || 'Timekeeper' }}</p>
                <p class="text-[9px] font-black uppercase text-slate-400 tracking-wider mt-0.5">Timekeeper</p>
              </div>
            </div>
          </td>

          <!-- Action Type -->
          <td class="py-4 px-4 whitespace-nowrap">
            <span
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border"
              :class="getActionTypeClasses(log.action_type)"
            >
              <i :class="getActionTypeIcon(log.action_type)" class="text-xs"></i>
              {{ log.action_type_str || getActionTypeLabel(log.action_type) }}
            </span>
          </td>

          <!-- Audit Module -->
          <td class="py-4 px-4 whitespace-nowrap">
            <span
              class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold border"
              :class="getModuleClasses(log.module)"
            >
              <span class="w-1.5 h-1.5 rounded-full" :class="getModuleDotClass(log.module)"></span>
              {{ log.module || 'System' }}
            </span>
          </td>

          <!-- Action & Description -->
          <td class="py-4 px-4 max-w-[400px]">
            <p class="text-slate-800 dark:text-slate-200 font-medium leading-relaxed" v-html="log.action"></p>
          </td>

          <!-- Timestamp (Last) -->
          <td class="py-4 px-6 text-right whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono text-xs">
            {{ formatAuditDateTime(log.created_at || (log.date + ' ' + log.time)) }}
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { formatAuditDateTime } from "@/src/module/hr/transaction_logs/utils/transaction_logs.utils";

const props = defineProps({
  store: {
    type: Object,
    required: true,
  },
  data: {
    type: Array,
    default: () => [],
  },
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

const getActionTypeClasses = (type) => {
  const t = Number(type);
  if (t === 0) {
    return "bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/40";
  }
  if (t === 1) {
    return "bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/40";
  }
  if (t === 2) {
    return "bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/40";
  }
  return "bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700";
};

const getActionTypeIcon = (type) => {
  const t = Number(type);
  if (t === 0) return "mdi mdi-plus-circle-outline";
  if (t === 1) return "mdi mdi-pencil-outline";
  if (t === 2) return "mdi mdi-delete-outline";
  return "mdi mdi-information-outline";
};

const getActionTypeLabel = (type) => {
  const t = Number(type);
  if (t === 0) return "Insert";
  if (t === 1) return "Update";
  if (t === 2) return "Delete";
  return "Log";
};

const getInitials = (name) => {
  if (!name) return "TK";
  const parts = name.split(" ");
  return parts.map(p => p[0]).slice(0, 2).join("").toUpperCase();
};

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

const getModuleDotClass = (mod) => {
  if (mod === "Timesheet Processing") return "bg-blue-500";
  if (mod === "Timesheet Adjustment") return "bg-amber-500";
  if (mod === "Leave Records") return "bg-emerald-500";
  if (mod === "Timesheet Closing") return "bg-rose-500";
  if (mod === "Biometric Sync") return "bg-purple-500";
  return "bg-slate-500";
};
</script>
