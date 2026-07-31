<template>
  <Modal :show="show" dialog-class="max-w-4xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="record" class="flex flex-col max-h-[90vh] text-left">
      <!-- Fixed Header (Sticky Top) -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 shrink-0 bg-white dark:bg-slate-900 z-10">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center">
            <i class="mdi mdi-clock-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              Overtime Application Audit Breakdown
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Itemized overtime entries, rendered vs approved hours, and rate multipliers
            </p>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Scrollable Body (modal-dialog-scrollable) -->
      <div class="p-6 space-y-6 overflow-y-auto grow custom-scrollbar">
        <!-- Employee Header Summary Card -->
        <div class="bg-slate-50 dark:bg-slate-900/70 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white font-black text-base flex items-center justify-center shadow-md shadow-cyan-500/20">
              {{ record.fullname.charAt(0) }}
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-sm font-black text-slate-900 dark:text-white">
                  {{ record.fullname }}
                </h4>
                <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-200/60 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                  {{ record.empid }}
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ record.position }} — <span class="font-semibold text-slate-700 dark:text-slate-300">{{ record.department }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="text-right">
              <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Hourly Rate</span>
              <span class="font-mono text-xs font-black text-cyan-600 dark:text-cyan-400">{{ formatCurrency(record.hourly_rate) }} / hr</span>
            </div>
            <StatusBadge :status="record.status === 'Processed' ? 'Active' : 'Draft'" :custom-label="record.status" />
          </div>
        </div>

        <!-- Key Overtime Stats Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Rendered</span>
            <span class="font-mono text-sm font-black text-slate-800 dark:text-white block mt-1">
              {{ record.total_rendered_hours.toFixed(1) }} hrs
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Approved Hours</span>
            <span class="font-mono text-sm font-black text-cyan-600 dark:text-cyan-400 block mt-1">
              {{ record.total_approved_hours.toFixed(1) }} hrs
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Base Hourly Rate</span>
            <span class="font-mono text-sm font-bold text-slate-700 dark:text-slate-300 block mt-1">
              {{ formatCurrency(record.hourly_rate) }}
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm bg-cyan-500/5">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Overtime Pay</span>
            <span class="font-mono text-sm font-black text-cyan-600 dark:text-cyan-400 block mt-1">
              {{ formatCurrency(record.total_ot_pay) }}
            </span>
          </div>
        </div>

        <!-- Itemized Posting Breakdown Card -->
        <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800/90 shadow-sm p-4 md:p-5 space-y-4">
          <!-- Breakdown Card Header -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-slate-100 dark:border-slate-700">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center font-bold text-base shrink-0">
                <i class="mdi mdi-format-list-checks"></i>
              </div>
              <div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Itemized Overtime Applications
                </h5>
                <p class="text-[11px] text-slate-400">
                  Logsheet overtime applications and manager approvals
                </p>
              </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
              <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-mono text-[11px] font-bold">
                {{ record.breakdown?.length || 0 }} entry(ies)
              </span>
              <span class="px-3 py-1 rounded-full bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 font-mono text-[11px] font-black">
                Subtotal: {{ formatCurrency(record.total_ot_pay) }}
              </span>
            </div>
          </div>

          <!-- Breakdown Items Table with Mouse Drag-to-Scroll Support -->
          <div
            v-if="record.breakdown && record.breakdown.length > 0"
            ref="breakdownContainer"
            class="overflow-x-auto rounded-xl border border-slate-200/70 dark:border-slate-700 cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
            @mouseleave="stopDrag"
            @mouseup="stopDrag"
            @mousemove="onDrag"
          >
            <table class="w-full text-left text-xs border-collapse min-w-[750px]">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/60 text-[10px] font-black uppercase text-slate-400 tracking-wider border-b border-slate-200 dark:border-slate-700">
                  <th class="py-3 px-3.5">OT Date</th>
                  <th class="py-3 px-3.5 min-w-[180px]">Overtime Type</th>
                  <th class="py-3 px-3.5">Time Interval</th>
                  <th class="py-3 px-3.5 text-right">Rendered / Approved</th>
                  <th class="py-3 px-3.5 text-right">Multiplier</th>
                  <th class="py-3 px-3.5 text-right">Computed Pay</th>
                  <th class="py-3 px-3.5">Approved By</th>
                  <th class="py-3 px-3.5 text-center">Status</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr
                  v-for="b in record.breakdown"
                  :key="b.id"
                  class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors"
                >
                  <td class="py-3 px-3.5 whitespace-nowrap font-mono text-slate-700 dark:text-slate-300 font-bold">
                    {{ b.date }}
                  </td>

                  <td class="py-3 px-3.5">
                    <span class="font-bold text-slate-800 dark:text-slate-200 block">
                      {{ b.ot_type }}
                    </span>
                    <span v-if="b.remarks" class="text-[11px] text-slate-400 block mt-0.5">
                      {{ b.remarks }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 whitespace-nowrap font-mono text-slate-600 dark:text-slate-400">
                    {{ b.start_time }} - {{ b.end_time }}
                  </td>

                  <td class="py-3 px-3.5 text-right whitespace-nowrap font-mono">
                    <span class="text-slate-400 line-through mr-1.5 text-[11px]">{{ b.rendered_hours }}h</span>
                    <span class="font-black text-cyan-600 dark:text-cyan-400">{{ b.approved_hours }}h</span>
                  </td>

                  <td class="py-3 px-3.5 text-right whitespace-nowrap font-mono font-bold text-slate-700 dark:text-slate-300">
                    {{ b.multiplier.toFixed(2) }}x
                  </td>

                  <td class="py-3 px-3.5 text-right whitespace-nowrap font-mono font-black text-slate-900 dark:text-slate-100">
                    {{ formatCurrency(b.ot_pay) }}
                  </td>

                  <td class="py-3 px-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300 text-xs font-medium">
                    <span class="inline-flex items-center gap-1.5">
                      <i class="mdi mdi-account-check-outline text-slate-400 text-sm"></i>
                      {{ b.approver || 'System Admin' }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 text-center whitespace-nowrap">
                    <span
                      class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"
                      :class="b.status === 'Approved'
                        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50'
                        : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50'"
                    >
                      <span class="w-1.5 h-1.5 rounded-full" :class="b.status === 'Approved' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                      {{ b.status }}
                    </span>
                  </td>
                </tr>
              </tbody>

              <!-- Table Footer -->
              <tfoot class="bg-slate-50/80 dark:bg-slate-900/60 border-t-2 border-slate-200 dark:border-slate-700">
                <tr>
                  <td colspan="5" class="py-3.5 px-3.5 font-bold text-slate-700 dark:text-slate-300">
                    <div class="flex items-center gap-2">
                      <span>Total Itemized Overtime Pay</span>
                      <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-bold border border-emerald-200 dark:border-emerald-800/60">
                        <i class="mdi mdi-check-decagram text-emerald-500"></i>
                        Balanced
                      </span>
                    </div>
                  </td>
                  <td class="py-3.5 px-3.5 text-right font-mono font-black text-sm text-cyan-600 dark:text-cyan-400">
                    {{ formatCurrency(record.total_ot_pay) }}
                  </td>
                  <td colspan="2"></td>
                </tr>
              </tfoot>
            </table>
          </div>

          <EmptyState
            v-else
            title="No Overtime Items"
            description="No itemized overtime application records found for this employee."
          />
        </div>
      </div>

      <!-- Fixed Footer (Sticky Bottom) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end shrink-0 bg-slate-50 dark:bg-slate-900/90 z-10">
        <button
          type="button"
          class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-colors cursor-pointer border border-slate-200/80 dark:border-slate-700"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { OvertimeItem } from '../types/types.overtime_details';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  show: boolean;
  record: OvertimeItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

// Mouse Drag-to-Scroll State
const breakdownContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!breakdownContainer.value) return;
  isDragging = true;
  startX = e.pageX - breakdownContainer.value.offsetLeft;
  scrollLeft = breakdownContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging = false;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !breakdownContainer.value) return;
  e.preventDefault();
  const x = e.pageX - breakdownContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  breakdownContainer.value.scrollLeft = scrollLeft - walk;
}
</script>
