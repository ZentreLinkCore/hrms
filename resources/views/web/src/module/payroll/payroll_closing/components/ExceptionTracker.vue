<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[300px]">
    <!-- Card Header -->
    <div
      class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-alert-circle-outline text-lg text-amber-500"></i>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Exception Validation Tracker
        </h5>
        <span v-if="paginationData.total > 0"
          class="bg-amber-100 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400 px-2 py-0.5 rounded-lg text-[9px] font-black font-mono uppercase">
          {{ paginationData.total }} Warnings
        </span>
        <span v-else
          class="bg-emerald-100 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 px-2 py-0.5 rounded-lg text-[9px] font-black font-mono uppercase">
          All Clear
        </span>
      </div>
    </div>

    <!-- Exceptions Table -->
    <div class="grow overflow-x-auto scrollbar-thin">
      <table v-if="paginationData.total > 0" class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40">
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider min-w-[200px]">
              Employee / Target</th>
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-36">
              Department</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-28">
              Issue Type</th>
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider min-w-[250px]">
              Issue Description</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-24">
              Resolve</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
          <tr v-for="(item, idx) in exceptions" :key="item.empid || idx"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
            <!-- Employee Column -->
            <td class="p-3">
              <div v-if="item.fullname" class="flex items-center gap-3">
                <div
                  class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-xs font-black text-slate-700 dark:text-slate-200 overflow-hidden shrink-0">
                  <span>{{ item.fullname.charAt(0) }}{{ item.fullname.split(' ')[1]?.charAt(0) || '' }}</span>
                </div>
                <div class="min-w-0">
                  <h6 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                    {{ item.fullname }}
                  </h6>
                  <span class="text-[10px] text-cyan-600 dark:text-cyan-400 font-bold uppercase tracking-wider">
                    {{ item.empid }} • {{ item.position }}
                  </span>
                </div>
              </div>
              <div v-else class="flex items-center gap-3">
                <div
                  class="w-8 h-8 rounded-lg bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 border border-rose-200/20 flex items-center justify-center text-xs shrink-0">
                  <i class="mdi mdi-alert-octagon-outline text-lg"></i>
                </div>
                <div class="min-w-0">
                  <h6 class="text-xs font-black text-rose-700 dark:text-rose-400 mb-0.5 uppercase tracking-wider">
                    Period Gate Blocker
                  </h6>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
                    System Level Exception
                  </span>
                </div>
              </div>
            </td>

            <!-- Department -->
            <td class="p-3 text-xs font-semibold text-slate-600 dark:text-slate-350">
              {{ item.unit || 'System' }}
            </td>

            <!-- Issue Type Badge -->
            <td class="p-3 text-center">
              <span :class="getIssueBadgeClass(item.issue_type)">
                {{ item.issue_type }}
              </span>
            </td>

            <!-- Description -->
            <td class="p-3 text-xs font-semibold text-slate-650 dark:text-slate-300 leading-relaxed">
              {{ item.description }}
            </td>

            <!-- Action button -->
            <td class="p-3 text-center">
              <button type="button"
                class="px-2.5 py-1.5 border border-slate-250 dark:border-slate-750 text-slate-650 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-[10px] font-black rounded-lg uppercase tracking-wider transition-colors cursor-pointer"
                @click="resolveException(item.resolve_link)">
                <span>Fix</span>
                <i class="mdi mdi-chevron-right ml-0.5"></i>
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty State: No exceptions -->
      <div v-if="paginationData.total === 0"
        class="grow flex flex-col items-center justify-center py-10 p-6 text-center" style="min-height: 250px;">
        <div
          class="w-12 h-12 bg-emerald-500/10 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center text-2xl mb-3 shadow-sm border border-emerald-250/20 dark:border-emerald-800/30">
          <i class="mdi mdi-checkbox-marked-circle-outline"></i>
        </div>
        <h6 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider mb-1">
          No Pending Exceptions
        </h6>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-sm font-semibold">
          All employee rates are configured, and roster processing is completed with normal net payslip values. This
          period is ready to lock.
        </p>
      </div>
    </div>

    <!-- Pagination Footer -->
    <div v-if="paginationData.total > 0"
      class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select v-model="perPage"
          class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer">
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
        </select>
      </div>

      <div class="flex-1 w-full sm:order-2 order-1">
        <center-pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages" :limit="3"
          @page-changed="(page) => emit('page-changed', page)" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const props = defineProps({
  exceptions: {
    type: Array,
    required: true,
    default: () => []
  },
  paginationData: {
    type: Object,
    default: () => ({ from: 0, to: 0, total: 0 })
  },
  currentPage: {
    type: Number,
    default: 1
  },
  totalPages: {
    type: Number,
    default: 1
  },
  perPage: {
    type: Number,
    default: 5
  }
});

const emit = defineEmits(['update:perPage', 'page-changed']);

const router = useRouter();

// Pagination is server-driven (see usePayrollClosing.ts) — this component only renders the
// already-paginated `exceptions` page and relays perPage/page changes back to the parent.
const perPage = computed({
  get: () => props.perPage,
  set: (size) => {
    emit('update:perPage', size);
    emit('page-changed', 1);
  }
});

function resolveException(route) {
  router.push(route);
}

function getIssueBadgeClass(type) {
  const base = "inline-flex items-center justify-center text-[9px] font-black uppercase px-2 py-0.5 rounded-md border ";
  switch (type) {
    case 'Timekeeping':
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
    case 'Unprocessed':
      return base + "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/25";
    case 'Pending Retro':
      return base + "bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-500/10 dark:text-orange-400 dark:border-orange-500/25";
    case 'No Rate':
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/25";
    case 'Negative Net':
    default:
      return base + "bg-red-50 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/25";
  }
}
</script>
