<template>
  <div class="space-y-6">
    <div class="p-4 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
        <div class="relative min-w-0">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
            <i class="mdi mdi-magnify text-lg"></i>
          </span>
          <input
            v-model="store.searchQuery.value"
            type="text"
            placeholder="Search employee or ID…"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors placeholder:text-slate-400 dark:placeholder:text-slate-500"
          />
        </div>

        <div>
          <CSelect
            v-model="store.selectedDepartment.value"
            :options="departmentOptions"
            placeholder="Select Department"
          />
        </div>

        <div>
          <CSelect
            v-model="store.selectedStatus.value"
            :options="store.statusOptions"
            placeholder="Select Status"
          />
        </div>
      </div>

      <button
        type="button"
        class="shrink-0 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 bg-slate-100 hover:bg-blue-50 dark:bg-slate-900/50 dark:hover:bg-blue-950/40 border border-slate-250/50 dark:border-slate-700 transition-all cursor-pointer"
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
      description="No records match your filters for the current cutoff."
      icon="mdi mdi-weather-night"
    />

    <div v-else class="space-y-4">
      <div
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
      >
        <div
          ref="tableContainerRef"
          class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
          @mousedown="startDrag"
        >
          <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
              <tr class="bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                <th class="px-6 py-4">Employee</th>
                <th class="px-6 py-4">Schedule</th>
                <th class="px-6 py-4">Punch In / Out</th>
                <th class="px-6 py-4">Night Hours</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Audit Record</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-200">
              <tr
                v-for="log in store.logs.value"
                :key="log.id"
                class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-all duration-150"
              >
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0 text-[10px]">
                      {{ getInitials(log.employeeName) }}
                    </div>
                    <div class="min-w-0">
                      <p class="font-extrabold text-slate-900 dark:text-white leading-tight">{{ log.employeeName }}</p>
                      <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ log.employeeId }} · {{ log.department }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-800 dark:text-slate-200">{{ log.schedule }}</td>
                <td class="px-6 py-4">
                  <p class="font-medium text-slate-800 dark:text-slate-200">{{ log.punchIn }}</p>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ log.punchOut }}</p>
                </td>
                <td class="px-6 py-4">
                  <p class="font-mono font-bold text-slate-900 dark:text-white">
                    {{ displayHours(log) }}<span class="text-slate-500 dark:text-slate-400 font-normal text-[10px] ml-1">hrs</span>
                  </p>
                  <p v-if="log.overrideHours != null" class="text-[10px] text-amber-600 dark:text-amber-400 font-medium mt-0.5">
                    Calc: {{ log.calculatedHours }}h
                  </p>
                </td>
                <td class="px-6 py-4">
                  <StatusBadge :status="badgeStatus(log.status)" :custom-label="statusLabel(log.status)" />
                </td>
                <td class="px-6 py-4 text-right">
                  <span
                    v-if="log.overrideHours != null || log.status === 'overridden'"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-semibold text-amber-700 bg-amber-50 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200/60 dark:border-amber-700/60"
                    :title="log.remarks || 'Manually adjusted record'"
                  >
                    <i class="mdi mdi-pencil-outline"></i>
                    <span>Adjusted</span>
                  </span>
                  <span
                    v-else-if="log.status === 'audited'"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-semibold text-emerald-700 bg-emerald-50 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-700/60"
                  >
                    <i class="mdi mdi-check-circle-outline"></i>
                    <span>Audited</span>
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-semibold text-blue-700 bg-blue-50 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200/60 dark:border-blue-700/60"
                  >
                    <i class="mdi mdi-clock-outline"></i>
                    <span>Auto-Detected</span>
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination footer -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
        <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
          <span>Rows per page:</span>
          <select
            :value="store.perPage.value"
            class="px-2.5 py-1 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-700 dark:text-slate-200 cursor-pointer focus:outline-hidden"
            @change="store.onPerPageChange($event.target.value)"
          >
            <option v-for="opt in store.perPageOptions.value" :key="opt" :value="opt">{{ opt }}</option>
          </select>
        </div>
        <Pagination
          :data="store.paginationData.value"
          :current-page="store.currentPage.value"
          :total-pages="store.lastPage.value"
          :limit="3"
          @page-changed="store.goToPage"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const props = defineProps({
  store: { type: Object, required: true }
});

const { getInitials } = useInitialProfile();
const tableContainerRef = ref(null);

const departmentOptions = computed(() => {
  return (props.store.departments.value || []).map((dept) => ({
    value: dept,
    label: dept === 'All' ? 'All Departments' : dept
  }));
});

function displayHours(log) {
  const h = log.overrideHours ?? log.calculatedHours;
  return typeof h === 'number' ? h.toFixed(2) : h;
}

function badgeStatus(status) {
  const map = {
    audited: 'success',
    pending: 'pending',
    overridden: 'warning'
  };
  return map[status] || status;
}

function statusLabel(status) {
  const map = {
    audited: 'Audited',
    pending: 'Pending',
    overridden: 'Manually Adjusted'
  };
  return map[status] || status;
}

function startDrag(e) {
  const container = tableContainerRef.value;
  if (!container) return;
  const startX = e.pageX - container.offsetLeft;
  const scrollLeft = container.scrollLeft;

  function onMouseMove(me) {
    const x = me.pageX - container.offsetLeft;
    const walk = (x - startX) * 1.5;
    container.scrollLeft = scrollLeft - walk;
  }

  function onMouseUp() {
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  }

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}
</script>
