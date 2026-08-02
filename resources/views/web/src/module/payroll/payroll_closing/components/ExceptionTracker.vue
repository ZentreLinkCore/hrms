<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[350px]">
    
    <!-- ── Card Header ── -->
    <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-base shrink-0">
          <i class="mdi mdi-alert-circle-outline"></i>
        </div>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Exception Validation Tracker
        </h5>
        <span
          v-if="paginationData.total > 0"
          class="bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60 px-2.5 py-0.5 rounded-full text-[10px] font-black font-mono uppercase"
        >
          {{ paginationData.total }} Warnings
        </span>
        <span
          v-else
          class="bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60 px-2.5 py-0.5 rounded-full text-[10px] font-black font-mono uppercase"
        >
          All Clear
        </span>
      </div>
    </div>

    <!-- ── Exceptions Table Body ── -->
    <div class="grow overflow-x-auto relative flex flex-col min-h-0">
      <!-- Empty State -->
      <div v-if="paginationData.total === 0" class="grow flex items-center justify-center py-12">
        <EmptyState
          title="No Pending Exceptions"
          description="All employee rates are configured, and roster processing is completed with normal net payslip values. This period is ready to lock."
          icon="mdi mdi-checkbox-marked-circle-outline"
        />
      </div>

      <!-- Main Exceptions Table -->
      <table v-if="paginationData.total > 0" class="w-full text-xs text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="p-3 min-w-[200px]">Employee / Target</th>
            <th class="p-3 w-36">Department</th>
            <th class="p-3 text-center w-28">Issue Type</th>
            <th class="p-3 min-w-[220px]">Issue Description</th>
            <th class="p-3 text-center w-24">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/40 bg-white dark:bg-slate-800">
          <tr
            v-for="(item, idx) in exceptions"
            :key="item.empid || idx"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Employee Column with useInitialProfile -->
            <td class="p-3">
              <div v-if="item.fullname" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-[10px] font-black text-white overflow-hidden shadow-sm shrink-0">
                  <img v-if="hasCustomProfile(item.profile)" class="w-full h-full object-cover" :src="getProfileImage(item.profile)" alt="" />
                  <span v-else class="tracking-tight">{{ getInitials(item.fullname) }}</span>
                </div>
                <div class="min-w-0">
                  <h6 class="text-xs font-black text-slate-900 dark:text-white truncate leading-tight">
                    {{ item.fullname }}
                  </h6>
                  <span class="text-[10px] text-cyan-600 dark:text-cyan-400 font-mono font-bold">
                    {{ item.empid }} &bull; {{ item.position || 'Staff' }}
                  </span>
                </div>
              </div>
              <div v-else class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-rose-500/10 text-rose-600 border border-rose-200/40 flex items-center justify-center text-base shrink-0">
                  <i class="mdi mdi-alert-octagon-outline"></i>
                </div>
                <div class="min-w-0">
                  <h6 class="text-xs font-black text-rose-700 dark:text-rose-400 leading-tight">
                    Period Gate Blocker
                  </h6>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold">
                    System Level Exception
                  </span>
                </div>
              </div>
            </td>

            <!-- Department -->
            <td class="p-3 text-slate-600 dark:text-slate-300 font-semibold">
              {{ item.unit || 'System' }}
            </td>

            <!-- Issue Type Badge -->
            <td class="p-3 text-center">
              <span :class="getIssueBadgeClass(item.issue_type)">
                {{ item.issue_type }}
              </span>
            </td>

            <!-- Description -->
            <td class="p-3 font-medium text-slate-600 dark:text-slate-300 leading-relaxed">
              {{ item.description }}
            </td>

            <!-- Action Button -->
            <td class="p-3 text-center">
              <button
                v-if="item.resolve_link && !item.resolve_link.startsWith('/timekeeping') && item.issue_type !== 'Timekeeping'"
                type="button"
                class="inline-flex items-center gap-1 px-2.5 py-1 bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 text-xs font-bold rounded-lg transition-colors cursor-pointer"
                @click="resolveException(item.resolve_link)"
              >
                <span>Fix</span>
                <i class="mdi mdi-chevron-right text-sm"></i>
              </button>
              <span v-else class="text-xs font-bold text-slate-400 dark:text-slate-500 font-mono">
                &mdash;
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ── Pagination Footer ── -->
    <div
      v-if="paginationData.total > 0"
      class="p-4 border-t border-slate-200/70 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/20 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0"
    >
      <div class="flex items-center gap-2 text-xs shrink-0 sm:order-1 order-2">
        <span class="font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select
          v-model="perPage"
          class="px-2.5 py-1 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-bold"
        >
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
        </select>
        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider ml-2">
          Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
        </span>
      </div>

      <div class="sm:order-2 order-1">
        <Pagination
          :data="paginationData"
          :current-page="currentPage"
          :total-pages="totalPages"
          :limit="3"
          @page-changed="(page) => emit('page-changed', page)"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useRouter } from "vue-router";
import EmptyState from "@/src/components/EmptyState.vue";
import Pagination from "@/src/components/Pagination.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  exceptions: {
    type: Array as () => any[],
    required: true,
    default: () => []
  },
  paginationData: {
    type: Object as () => { from: number; to: number; total: number },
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

const perPage = computed({
  get: () => props.perPage,
  set: (size) => {
    emit('update:perPage', size);
    emit('page-changed', 1);
  }
});

function resolveException(route: string) {
  if (!route) return;
  // Block cross-portal navigation to timekeeping routes from payroll portal
  if (route.startsWith('/timekeeping') || route.includes('timekeeping')) {
    return;
  }
  router.push(route);
}

function getIssueBadgeClass(type: string) {
  const base = "inline-flex items-center justify-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  switch (type) {
    case 'Timekeeping':
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30";
    case 'Unprocessed':
      return base + "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/15 dark:text-purple-300 dark:border-purple-500/30";
    case 'Pending Retro':
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30";
    case 'No Rate':
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30";
    case 'Negative Net':
    default:
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30";
  }
}
</script>
