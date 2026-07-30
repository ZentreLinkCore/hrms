<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden space-y-0">
    <!-- Loading Skeleton -->
    <TableSkeleton v-if="isLoading" :rows="8" :cols="12" />

    <!-- Data Table Content -->
    <div
      v-else-if="employees.length > 0"
      ref="scrollContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
            <th class="py-3.5 px-4">Employee Details</th>
            <th class="py-3.5 px-4 text-center">SSS NO.</th>
            <th class="py-3.5 px-4 text-right">MSC Basis (₱)</th>
            <th class="py-3.5 px-4 text-right">Regular EE (4.5%)</th>
            <th class="py-3.5 px-4 text-right">Regular ER (9.5%)</th>
            <th class="py-3.5 px-4 text-right">EC Share</th>
            <th class="py-3.5 px-4 text-right">WISP EE</th>
            <th class="py-3.5 px-4 text-right">WISP ER</th>
            <th class="py-3.5 px-4 text-right">Total EE Share</th>
            <th class="py-3.5 px-4 text-right">Total ER Share (+EC)</th>
            <th class="py-3.5 px-4 text-right">Grand Total SSS</th>
            <th class="py-3.5 px-4 text-center">Status</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
          <tr
            v-for="emp in employees"
            :key="emp.idacct"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
          >
            <!-- Employee Info -->
            <td class="py-3 px-4 min-w-[220px]">
              <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-600 to-teal-600 text-white font-black text-xs shadow-xs">
                  {{ emp.fullname.charAt(0) }}
                </div>
                <div class="min-w-0 flex flex-col justify-center gap-0.5">
                  <div class="flex items-center gap-1.5 truncate">
                    <span class="font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</span>
                  </div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    <span class="font-mono px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 font-semibold text-[10px]">{{ emp.empid }}</span>
                  </div>
                  <div v-if="emp.position" class="text-[11px] font-semibold text-slate-700 dark:text-slate-300 truncate mt-0.5">
                    {{ emp.position }}
                  </div>
                </div>
              </div>
            </td>

            <!-- SSS NO. Column -->
            <td class="py-3 px-4 font-mono">
              <div v-if="emp.gov_ids.sss_no" class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200 text-xs tracking-wider whitespace-nowrap">
                <i class="mdi mdi-card-account-details-outline text-cyan-600 dark:text-cyan-400 text-base shrink-0"></i>
                <span>{{ emp.gov_ids.sss_no }}</span>
              </div>
              <div v-else class="flex items-center gap-1 text-amber-600 dark:text-amber-400 font-bold text-xs whitespace-nowrap">
                <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
                <span>Missing SSS #</span>
              </div>
            </td>

            <!-- MSC Basis -->
            <td class="py-3 px-4 text-right font-mono font-semibold">{{ formatCurrency(emp.sss.msc) }}</td>

            <!-- Regular EE (4.5%) -->
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(emp.sss.ee) }}</td>

            <!-- Regular ER (9.5%) -->
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(emp.sss.er) }}</td>

            <!-- EC Share -->
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 font-bold">{{ formatCurrency(emp.sss.ec) }}</td>

            <!-- WISP EE -->
            <td class="py-3 px-4 text-right font-mono">
              <span v-if="emp.sss.wisp_ee > 0" class="text-purple-600 dark:text-purple-400 font-bold">{{ formatCurrency(emp.sss.wisp_ee) }}</span>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- WISP ER -->
            <td class="py-3 px-4 text-right font-mono">
              <span v-if="emp.sss.wisp_er > 0" class="text-purple-600 dark:text-purple-400 font-bold">{{ formatCurrency(emp.sss.wisp_er) }}</span>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Total EE Share -->
            <td class="py-3 px-4 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(emp.sss.ee + emp.sss.wisp_ee) }}
            </td>

            <!-- Total ER Share (+EC) -->
            <td class="py-3 px-4 text-right font-mono font-bold text-teal-600 dark:text-teal-400">
              {{ formatCurrency(emp.sss.er + emp.sss.wisp_er + emp.sss.ec) }}
            </td>

            <!-- Grand Total SSS -->
            <td class="py-3 px-4 text-right font-mono font-black text-emerald-600 dark:text-emerald-400 text-sm">
              {{ formatCurrency(emp.sss.total) }}
            </td>

            <!-- Status -->
            <td class="py-3 px-4 text-center">
              <StatusBadge status="active" />
            </td>
          </tr>
        </tbody>

        <!-- Sticky Footer Row for SSS Totals -->
        <tfoot class="border-t-2 border-slate-300 dark:border-slate-700 bg-slate-100/90 dark:bg-slate-900/90 font-black text-slate-900 dark:text-white">
          <tr>
            <td class="py-3 px-4 font-bold uppercase tracking-wider" colspan="2">Filtered SSS Result Totals</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(agencyTotals.sss?.msc || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(agencyTotals.sss?.ee || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(agencyTotals.sss?.er || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ formatCurrency(agencyTotals.sss?.ec || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-purple-600 dark:text-purple-400">{{ formatCurrency(agencyTotals.sss?.wisp_ee || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-purple-600 dark:text-purple-400">{{ formatCurrency(agencyTotals.sss?.wisp_er || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(agencyTotals.sss?.total_ee || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-teal-600 dark:text-teal-400">{{ formatCurrency(agencyTotals.sss?.total_er || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 text-sm">{{ formatCurrency(agencyTotals.sss?.total || 0) }}</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Empty State -->
    <div v-else class="p-8">
      <EmptyState
        title="No SSS Remittance Records Found"
        description="No SSS contribution records match your selected period or active department filter."
        icon="mdi-file-cancel-outline"
      >
        <template #actions>
          <button
            @click="$emit('resetFilters')"
            class="mt-3 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-refresh"></i>
            Reset Filters
          </button>
        </template>
      </EmptyState>
    </div>

    <!-- Pagination Footer -->
    <div
      v-if="employees.length > 0"
      class="border-t border-slate-200 dark:border-slate-700 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/40 flex justify-end"
    >
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';

// ── Drag-to-scroll ────────────────────────────────────────────────────────────
const scrollContainer = ref(null);
let isDragging  = false;
let startX      = 0;
let scrollLeft  = 0;

function startDrag(e) {
  if (!scrollContainer.value) return;
  isDragging = true;
  startX     = e.pageX - scrollContainer.value.offsetLeft;
  scrollLeft = scrollContainer.value.scrollLeft;

  window.addEventListener('mousemove', handleMouseMove);
  window.addEventListener('mouseup', stopDrag);
}

function handleMouseMove(e) {
  if (!isDragging || !scrollContainer.value) return;
  e.preventDefault();
  const x    = e.pageX - scrollContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5; // Drag speed multiplier
  scrollContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', handleMouseMove);
  window.removeEventListener('mouseup', stopDrag);
}

onBeforeUnmount(() => {
  stopDrag();
});

const props = defineProps({
  isLoading: { type: Boolean, default: false },
  employees: { type: Array, default: () => [] },
  summaryTotals: { type: Object, default: () => ({}) },
  agencyTotals: { type: Object, default: () => ({}) },
  totalItems: { type: Number, default: 0 },
  currentPage: { type: Number, default: 1 },
  itemsPerPage: { type: Number, default: 15 }
});

defineEmits(['page-changed', 'resetFilters']);

const totalPages = computed(() => Math.ceil(props.totalItems / props.itemsPerPage) || 1);

const paginationData = computed(() => {
  const from = props.totalItems === 0 ? 0 : (props.currentPage - 1) * props.itemsPerPage + 1;
  const to = Math.min(props.currentPage * props.itemsPerPage, props.totalItems);
  return {
    from,
    to,
    total: props.totalItems
  };
});
</script>
