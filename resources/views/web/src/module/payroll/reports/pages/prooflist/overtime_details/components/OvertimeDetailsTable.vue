<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Table Container w/ Drag-to-Scroll Support -->
    <div
      ref="tableContainer"
      class="overflow-x-auto min-h-[420px] cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
      @mouseleave="stopDrag"
      @mouseup="stopDrag"
      @mousemove="onDrag"
    >
      <table class="w-full text-left border-collapse min-w-[1000px]">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 border-b border-slate-200/60 dark:border-slate-700">
            <th class="py-3.5 px-4 min-w-[200px]">Employee</th>
            <th class="py-3.5 px-4 min-w-[160px]">Department & Position</th>
            <th class="py-3.5 px-4 min-w-[120px] text-right">Rendered Hrs</th>
            <th class="py-3.5 px-4 min-w-[120px] text-right">Approved Hrs</th>
            <th class="py-3.5 px-4 min-w-[120px] text-right">Hourly Rate</th>
            <th class="py-3.5 px-4 min-w-[150px]">OT Types Rendered</th>
            <th class="py-3.5 px-4 min-w-[140px] text-right">Total OT Pay</th>
            <th class="py-3.5 px-4 min-w-[110px] text-center">Status</th>
            <th class="py-3.5 px-4 min-w-[100px] text-center">Action</th>
          </tr>
        </thead>

        <tbody v-if="!isLoading && records.length > 0" class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="rec in records"
            :key="rec.id"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Employee Info -->
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white font-black text-xs flex items-center justify-center shadow-sm shrink-0">
                  {{ rec.fullname.charAt(0) }}
                </div>
                <div>
                  <span class="font-bold text-slate-900 dark:text-white block hover:text-cyan-600 transition-colors">
                    {{ rec.fullname }}
                  </span>
                  <span class="font-mono text-[11px] font-semibold text-slate-400 block mt-0.5">
                    {{ rec.empid }}
                  </span>
                </div>
              </div>
            </td>

            <!-- Department & Position -->
            <td class="py-3.5 px-4">
              <span class="font-semibold text-slate-800 dark:text-slate-200 block">
                {{ rec.position }}
              </span>
              <span class="text-[11px] text-slate-400 block mt-0.5">
                {{ rec.department }}
              </span>
            </td>

            <!-- Rendered Hours -->
            <td class="py-3.5 px-4 text-right">
              <span class="font-mono font-bold text-slate-700 dark:text-slate-300">
                {{ rec.total_rendered_hours.toFixed(1) }} hrs
              </span>
            </td>

            <!-- Approved Hours -->
            <td class="py-3.5 px-4 text-right">
              <span class="font-mono font-black text-cyan-600 dark:text-cyan-400">
                {{ rec.total_approved_hours.toFixed(1) }} hrs
              </span>
            </td>

            <!-- Hourly Rate -->
            <td class="py-3.5 px-4 text-right">
              <span class="font-mono font-bold text-slate-700 dark:text-slate-300">
                {{ formatCurrency(rec.hourly_rate) }}
              </span>
            </td>

            <!-- OT Types Summary -->
            <td class="py-3.5 px-4">
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="(b, idx) in rec.breakdown"
                  :key="idx"
                  class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300"
                >
                  {{ getOtTypeShortLabel(b.ot_type) }}
                </span>
              </div>
            </td>

            <!-- Total OT Pay -->
            <td class="py-3.5 px-4 text-right">
              <span class="font-mono font-black text-sm text-slate-900 dark:text-white">
                {{ formatCurrency(rec.total_ot_pay) }}
              </span>
            </td>

            <!-- Status -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="rec.status === 'Processed' ? 'Active' : 'Draft'"
                :custom-label="rec.status"
              />
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center">
              <button
                type="button"
                class="px-2.5 py-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/50 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                title="View Itemized Breakdown"
                @click="$emit('viewDetail', rec)"
              >
                <i class="mdi mdi-eye-outline text-xs"></i>
                <span>Details</span>
              </button>
            </td>
          </tr>
        </tbody>

        <!-- Skeleton Loading State -->
        <tbody v-else-if="isLoading">
          <tr v-for="n in 5" :key="n" class="animate-pulse">
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-36"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-28"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-16 ml-auto"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-16 ml-auto"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-20 ml-auto"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-24"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-20 ml-auto"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-16 mx-auto"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-16 mx-auto"></div></td>
          </tr>
        </tbody>

        <!-- Summary Footer Row -->
        <tfoot v-if="!isLoading && records.length > 0" class="bg-slate-50/90 dark:bg-slate-900/60 border-t-2 border-slate-200 dark:border-slate-700 font-bold text-xs">
          <tr>
            <td colspan="2" class="py-3.5 px-4 text-slate-700 dark:text-slate-200 uppercase tracking-wider">
              Total Prooflist Summary
            </td>
            <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-700 dark:text-slate-300">
              {{ summary.total_rendered_hours.toFixed(1) }} hrs
            </td>
            <td class="py-3.5 px-4 text-right font-mono font-black text-cyan-600 dark:text-cyan-400">
              {{ summary.total_approved_hours.toFixed(1) }} hrs
            </td>
            <td></td>
            <td></td>
            <td class="py-3.5 px-4 text-right font-mono font-black text-sm text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(summary.total_ot_pay) }}
            </td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>

      <!-- Empty State -->
      <EmptyState
        v-if="!isLoading && records.length === 0"
        title="No Overtime Records Found"
        description="Try adjusting your search criteria or selecting a different pay period."
      />
    </div>

    <!-- Pagination Footer Component (Global Component) -->
    <div v-if="total > 0" class="px-4 py-3 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
      <Pagination
        :data="paginationData"
        :current-page="currentPage"
        :total-pages="totalPages"
        :is-loading="isLoading"
        :limit="3"
        @page-changed="$emit('update:currentPage', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import Pagination from '@/src/components/Pagination.vue';
import type { OvertimeItem, OvertimeSummary } from '../types/types.overtime_details';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  records: OvertimeItem[];
  summary: OvertimeSummary;
  total: number;
  isLoading: boolean;
  currentPage: number;
  perPage: number;
}>();

defineEmits<{
  (e: 'update:currentPage', page: number): void;
  (e: 'viewDetail', record: OvertimeItem): void;
}>();

// Compute totalPages and paginationData expected by global <Pagination> component
const totalPages = computed(() => Math.ceil((props.total || 0) / (props.perPage || 10)) || 1);

const paginationData = computed(() => {
  const from = (props.currentPage - 1) * props.perPage + 1;
  const to = Math.min(props.currentPage * props.perPage, props.total);
  return {
    from: props.total > 0 ? from : 0,
    to: props.total > 0 ? to : 0,
    total: props.total || 0,
  };
});

// Mouse Drag-to-Scroll State
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging = false;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function getOtTypeShortLabel(type: string): string {
  if (type.includes('125%') || type.includes('Regular Overtime')) return 'Reg OT (125%)';
  if (type.includes('130%') || type.includes('Rest Day')) return 'RD OT (130%)';
  if (type.includes('200%') || type.includes('Regular Holiday')) return 'Reg Hol OT (200%)';
  if (type.includes('Special Holiday')) return 'Spec Hol OT (130%)';
  return type;
}
</script>
