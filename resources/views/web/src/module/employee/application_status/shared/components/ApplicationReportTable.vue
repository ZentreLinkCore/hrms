<template>
  <div class="relative rounded-2xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
    <!-- Top Loading Accent Bar -->
    <div v-if="isLoading" class="absolute top-0 left-0 right-0 h-1 bg-amber-500/20 overflow-hidden z-20">
      <div class="h-full bg-amber-600 dark:bg-amber-500 animate-pulse w-full"></div>
    </div>

    <!-- Wide Data Table with Drag-to-Scroll -->
    <div
      class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar-thin flex-1 transition-opacity duration-200"
      :class="{ 'opacity-50 pointer-events-none': isLoading }"
      @mousedown="$emit('start-drag', $event)"
    >
      <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 min-w-[750px]" id="printTable">
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 border-b border-slate-200/80 dark:border-slate-700/80">
          <tr>
            <th
              v-for="col in columns"
              :key="col.key"
              class="py-3.5 px-4"
              :class="col.align === 'center' ? 'text-center' : col.align === 'right' ? 'text-right' : 'text-left'"
              :style="{ width: col.width || 'auto' }"
            >
              {{ col.label }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <template v-if="records && records.length > 0">
            <tr
              v-for="(row, i) in records"
              :key="row.id || i"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150 group"
            >
              <td
                v-for="col in columns"
                :key="col.key"
                class="py-3.5 px-4 whitespace-nowrap"
                :class="col.align === 'center' ? 'text-center' : col.align === 'right' ? 'text-right' : 'text-left'"
              >
                <!-- Column Renderers -->

                <!-- 1. Document # Pill -->
                <template v-if="col.key === 'docnumber'">
                  <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-slate-700 px-2 py-1 text-[11px] font-bold font-mono text-amber-600 dark:text-amber-400">
                    <i class="mdi mdi-file-document-outline"></i>
                    {{ row.docnumber || 'DOC-' + (row.id || i + 1) }}
                  </span>
                </template>

                <!-- 2. Date Applied -->
                <template v-else-if="col.key === 'date'">
                  <div class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200">
                    <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                    <span>{{ row.date_formatted || row.date || '—' }}</span>
                  </div>
                </template>

                <!-- 3. Status Badge -->
                <template v-else-if="col.key === 'status'">
                  <span
                    class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                    :class="statusClass(row.status)"
                  >
                    {{ statusLabel(row.status) }}
                  </span>
                </template>

                <!-- 4. Old Shift -->
                <template v-else-if="col.key === 'old_shift_name' || col.key === 'old_shift'">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                    <i class="mdi mdi-clock-outline text-slate-400"></i>
                    {{ row.old_shift_name || row.old_shift || '—' }}
                  </span>
                </template>

                <!-- 5. New Shift / Assigned Shift -->
                <template v-else-if="col.key === 'new_shift_name' || col.key === 'new_shift' || col.key === 'shiftname' || col.key === 'shift_name'">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/50">
                    <i class="mdi mdi-clock-check-outline"></i>
                    {{ row.new_shift_name || row.new_shift || row.shiftname || row.shift_name || 'Regular Day Shift' }}
                  </span>
                </template>

                <!-- 6. Actions -->
                <template v-else-if="col.key === 'actions'">
                  <div class="flex items-center justify-end">
                    <button
                      @click="$emit('view-details', row)"
                      type="button"
                      class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/60 dark:border-amber-800/40 text-amber-700 dark:text-amber-400 text-xs font-semibold rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/60 transition-all cursor-pointer"
                    >
                      <i class="mdi mdi-eye-outline text-sm leading-none"></i>
                      <span>Details</span>
                    </button>
                  </div>
                </template>

                <!-- 5. Default Fallback -->
                <template v-else>
                  <span class="text-slate-700 dark:text-slate-300">
                    {{ (row as any)[col.key] || '—' }}
                  </span>
                </template>
              </td>
            </tr>
          </template>

          <!-- Empty State -->
          <tr v-else>
            <td :colspan="columns.length" class="py-16 text-center">
              <div class="flex flex-col items-center gap-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center shadow-inner text-slate-400">
                  <i class="mdi mdi-file-search-outline text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No application status records found</p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination Footer -->
    <div
      v-if="records && records.length > 0"
      class="flex flex-col sm:flex-row items-center justify-between gap-3 px-4 py-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20"
    >
      <span class="text-xs text-slate-500 dark:text-slate-400">
        Showing <strong class="text-slate-700 dark:text-slate-200">{{ from }}–{{ to }}</strong> of {{ totalItems }} entries
      </span>
      <div class="flex items-center gap-1.5">
        <button
          @click="$emit('page-changed', currentPage - 1)"
          :disabled="currentPage === 1"
          type="button"
          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs cursor-pointer"
        >
          <i class="mdi mdi-chevron-left text-base"></i>
        </button>
        <span class="px-3 text-xs font-bold text-slate-700 dark:text-slate-300">
          {{ currentPage }} / {{ lastPage || 1 }}
        </span>
        <button
          @click="$emit('page-changed', currentPage + 1)"
          :disabled="currentPage >= lastPage"
          type="button"
          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs cursor-pointer"
        >
          <i class="mdi mdi-chevron-right text-base"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TableColumnConfig, ApplicationStatusRecord } from '../types/types.application_status';

defineProps<{
  columns: TableColumnConfig[];
  records: ApplicationStatusRecord[];
  currentPage: number;
  totalItems: number;
  from: number;
  to: number;
  lastPage: number;
  isLoading: boolean;
}>();

defineEmits(['start-drag', 'view-details', 'page-changed']);

function statusLabel(status: number) {
  if (status == 1) return 'Approved';
  if (status == 2) return 'Disapproved';
  if (status == 3) return 'Cancelled';
  return 'Pending';
}

function statusClass(status: number) {
  if (status == 1) return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40';
  if (status == 2) return 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/40';
  if (status == 3) return 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600';
  return 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40';
}
</script>
