<template>
  <div class="space-y-4">
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex-1">
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Search shift</label>
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input
              v-model="store.searchQuery.value"
              type="text"
              placeholder="Search by code or name"
              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 py-2.5 pl-10 pr-3 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none"
            />
          </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3 flex-1">
          <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Status</label>
            <select v-model="store.selectedStatusFilter.value" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
              <option value="All">All</option>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
          <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Time band</label>
            <select v-model="store.selectedTimeBandFilter.value" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
              <option value="All">All</option>
              <option value="Day">Day</option>
              <option value="Evening">Evening</option>
              <option value="Night">Night</option>
              <option value="Rest">Rest</option>
            </select>
          </div>
          <div class="flex items-end gap-2">
            <button type="button" class="flex-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 px-3 py-2.5 text-sm font-semibold text-slate-600 dark:text-slate-300" @click="store.resetFilters">
              Reset
            </button>
            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-white dark:bg-slate-900/60">
              <button type="button" class="px-3 py-2 text-sm" :class="store.viewMode.value === 'table' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" @click="store.setViewMode('table')">
                <i class="mdi mdi-table"></i>
              </button>
              <button type="button" class="px-3 py-2 text-sm" :class="store.viewMode.value === 'grid' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" @click="store.setViewMode('grid')">
                <i class="mdi mdi-view-grid-outline"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="store.isLoading.value" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
      <TableSkeleton :columns="6" :rows="5" />
    </div>

    <div v-else-if="!store.shifts.value.length" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-8">
      <EmptyState title="No shift templates found" description="Try adjusting the search or filters to find an existing template." />
    </div>

    <div v-else>
      <div v-if="store.viewMode.value === 'table'" class="overflow-hidden rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
            <thead class="bg-slate-50 dark:bg-slate-900/40">
              <tr>
                <th class="px-4 py-3 text-left text-[10px] font-black uppercase tracking-widest text-slate-500">Shift</th>
                <th class="px-4 py-3 text-left text-[10px] font-black uppercase tracking-widest text-slate-500">Time window</th>
                <th class="px-4 py-3 text-left text-[10px] font-black uppercase tracking-widest text-slate-500">Regular / Break</th>
                <th class="px-4 py-3 text-left text-[10px] font-black uppercase tracking-widest text-slate-500">Employees</th>
                <th class="px-4 py-3 text-left text-[10px] font-black uppercase tracking-widest text-slate-500">Status</th>
                <th class="px-4 py-3 text-right text-[10px] font-black uppercase tracking-widest text-slate-500">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
              <tr v-for="shift in store.shifts.value" :key="shift.id" class="hover:bg-slate-50/80 dark:hover:bg-slate-900/20">
                <td class="px-4 py-4">
                  <div class="flex items-center gap-3">
                    <span class="h-3 w-3 rounded-full" :class="chipClass(shift.color)"></span>
                    <div>
                      <div class="font-semibold text-slate-900 dark:text-white">{{ shift.name }}</div>
                      <div class="text-xs text-slate-500">{{ shift.code }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-300">
                  <div>{{ shift.startTime }} – {{ shift.endTime }}</div>
                  <div v-if="isOvernight(shift)" class="mt-1 inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Overnight</div>
                </td>
                <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-300">
                  <div>{{ shift.regularHours }} hrs</div>
                  <div class="text-xs text-slate-500">Break {{ shift.breakMinutes || 0 }} min</div>
                </td>
                <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-300">{{ shift.assignedEmployees }}</td>
                <td class="px-4 py-4"><StatusBadge :status="shift.status" :custom-label="capitalize(shift.status)" /></td>
                <td class="px-4 py-4">
                  <div class="flex justify-end gap-2">
                    <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.openEditModal(shift)">
                      <i class="mdi mdi-pencil-outline"></i>
                    </button>
                    <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.toggleShiftStatus(shift)">
                      <i class="mdi mdi-power"></i>
                    </button>
                    <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.duplicateShift(shift)">
                      <i class="mdi mdi-content-copy"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <div v-for="shift in store.shifts.value" :key="shift.id" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="h-3 w-3 rounded-full" :class="chipClass(shift.color)"></span>
              <div>
                <div class="font-semibold text-slate-900 dark:text-white">{{ shift.name }}</div>
                <div class="text-xs text-slate-500">{{ shift.code }}</div>
              </div>
            </div>
            <StatusBadge :status="shift.status" :custom-label="capitalize(shift.status)" />
          </div>
          <div class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
            <div class="flex items-center justify-between"><span>Time</span><span>{{ shift.startTime }} – {{ shift.endTime }}</span></div>
            <div class="flex items-center justify-between"><span>Regular hours</span><span>{{ shift.regularHours }} hrs</span></div>
            <div class="flex items-center justify-between"><span>Break</span><span>{{ shift.breakMinutes || 0 }} min</span></div>
            <div class="flex items-center justify-between"><span>Employees</span><span>{{ shift.assignedEmployees }}</span></div>
          </div>
          <div class="mt-4 flex justify-end gap-2">
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.openEditModal(shift)">
              <i class="mdi mdi-pencil-outline"></i>
            </button>
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.toggleShiftStatus(shift)">
              <i class="mdi mdi-power"></i>
            </button>
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300" @click="store.duplicateShift(shift)">
              <i class="mdi mdi-content-copy"></i>
            </button>
          </div>
        </div>
      </div>

      <div v-if="store.pagination.value.last_page > 1" class="mt-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <Pagination :data="store.pagination.value" :current-page="store.currentPage.value" :total-pages="store.pagination.value.last_page" :limit="5" @page-changed="store.goToPage" />
      </div>
    </div>

    <button type="button" class="fixed bottom-6 right-6 flex h-14 w-14 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg shadow-blue-600/30 lg:hidden" @click="store.openAddModal">
      <i class="mdi mdi-plus text-2xl"></i>
    </button>
  </div>
</template>

<script setup>
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';

defineProps({
  store: { type: Object, required: true }
});

function chipClass(color) {
  const classes = {
    emerald: 'bg-emerald-500',
    blue: 'bg-blue-500',
    indigo: 'bg-indigo-500',
    slate: 'bg-slate-500',
    amber: 'bg-amber-500'
  };
  return classes[color] || 'bg-slate-400';
}

function isOvernight(shift) {
  return shift.endTime < shift.startTime;
}

function capitalize(value) {
  return String(value || '').charAt(0).toUpperCase() + String(value || '').slice(1);
}
</script>
