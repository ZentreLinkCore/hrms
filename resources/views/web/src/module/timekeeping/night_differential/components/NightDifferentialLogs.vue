<template>
  <div class="space-y-6">
    <div class="p-4 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
        <div class="relative min-w-0">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <i class="mdi mdi-magnify text-lg"></i>
          </span>
          <input
            v-model="store.searchQuery.value"
            type="text"
            placeholder="Search employee or ID…"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          />
        </div>

        <div>
          <select
            v-model="store.selectedDepartment.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option v-for="dept in store.departments.value" :key="dept" :value="dept">{{ dept === 'All' ? 'All Departments' : dept }}</option>
          </select>
        </div>

        <div>
          <select
            v-model="store.selectedStatus.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option v-for="opt in store.statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
          </select>
        </div>
      </div>

      <button
        type="button"
        class="shrink-0 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-450 bg-slate-100 hover:bg-blue-50 dark:bg-slate-900/50 dark:hover:bg-blue-950/20 border border-slate-250/50 dark:border-slate-800 transition-all cursor-pointer"
        @click="store.resetFilters"
      >
        <i class="mdi mdi-refresh text-sm"></i>
        <span>Reset</span>
      </button>
    </div>

    <TableSkeleton v-if="store.isLoading.value" :columns="6" :rows="5" :hasAvatar="true" />

    <EmptyState
      v-else-if="!store.logs.value.length"
      title="No Night Shift Logs"
      description="No records match your filters for the current cutoff. Adjust filters or run a period recalculation."
      icon="mdi mdi-weather-night"
    />

    <div
      v-else
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
          <thead>
            <tr class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Employee</th>
              <th class="px-6 py-4">Schedule</th>
              <th class="px-6 py-4">Punch In / Out</th>
              <th class="px-6 py-4">Night Hours</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr
              v-for="log in store.logs.value"
              :key="log.id"
              class="hover:bg-slate-50/40 dark:hover:bg-slate-850/20 transition-all duration-150"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0 text-[10px]">
                    {{ log.employeeName?.split(' ').map((n) => n[0]).join('').slice(0, 2) }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-extrabold text-slate-950 dark:text-white leading-tight">{{ log.employeeName }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">{{ log.employeeId }} · {{ log.department }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap font-medium">{{ log.schedule }}</td>
              <td class="px-6 py-4">
                <p class="font-medium text-slate-800 dark:text-slate-200">{{ log.punchIn }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ log.punchOut }}</p>
              </td>
              <td class="px-6 py-4">
                <p class="font-mono font-bold text-slate-900 dark:text-white">
                  {{ displayHours(log) }}<span class="text-slate-400 font-normal text-[10px] ml-1">hrs</span>
                </p>
                <p v-if="log.overrideHours != null" class="text-[10px] text-amber-600 dark:text-amber-400 mt-0.5">
                  Calc: {{ log.calculatedHours }}h
                </p>
              </td>
              <td class="px-6 py-4">
                <StatusBadge :status="badgeStatus(log.status)" :custom-label="statusLabel(log.status)" />
              </td>
              <td class="px-6 py-4 text-right">
                <button
                  type="button"
                  class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30 hover:bg-blue-100 dark:hover:bg-blue-900/40 border border-blue-200/50 dark:border-blue-800/50 transition-colors cursor-pointer"
                  @click="store.openOverrideModal(log)"
                >
                  <i class="mdi mdi-pencil-outline text-sm"></i>
                  Override
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';

defineProps({
  store: { type: Object, required: true }
});

function displayHours(log) {
  const h = log.overrideHours ?? log.calculatedHours;
  return typeof h === 'number' ? h.toFixed(2) : h;
}

function badgeStatus(status) {
  const map = {
    audited: 'success',
    pending: 'pending',
    overridden: 'warning',
    recalculating: 'processing'
  };
  return map[status] || status;
}

function statusLabel(status) {
  const map = {
    audited: 'Audited',
    pending: 'Pending',
    overridden: 'Overridden',
    recalculating: 'Recalculating'
  };
  return map[status] || status;
}
</script>
