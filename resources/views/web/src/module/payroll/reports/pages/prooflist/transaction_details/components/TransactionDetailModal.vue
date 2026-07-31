<template>
  <Modal :show="show" dialog-class="max-w-4xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="transaction" class="flex flex-col max-h-[90vh] text-left">
      <!-- Fixed Header (Sticky Top) -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 shrink-0 bg-white dark:bg-slate-900 z-10">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center">
            <i class="mdi mdi-file-document-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              Transaction Item Breakdown & Audit Log
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Detailed audit posting entries for this employee transaction record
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
        <!-- Employee & Transaction Header Summary Card -->
        <div class="bg-slate-50 dark:bg-slate-900/70 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white font-black text-base flex items-center justify-center shadow-md shadow-cyan-500/20">
              {{ transaction.fullname.charAt(0) }}
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-sm font-black text-slate-900 dark:text-white">
                  {{ transaction.fullname }}
                </h4>
                <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-200/60 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                  {{ transaction.empid }}
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ transaction.position }} — <span class="font-semibold text-slate-700 dark:text-slate-300">{{ transaction.department }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="text-right">
              <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Transaction Code</span>
              <span class="font-mono text-xs font-black text-cyan-600 dark:text-cyan-400">{{ transaction.transaction_code }}</span>
            </div>
            <StatusBadge :status="transaction.status === 'Processed' ? 'Active' : 'Draft'" :custom-label="transaction.status" />
          </div>
        </div>

        <!-- Key Details Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Transaction Class</span>
            <span class="font-bold text-xs text-slate-800 dark:text-white block mt-1 flex items-center gap-1.5">
              <i class="mdi mdi-tag-outline text-cyan-500"></i>
              {{ transaction.transaction_class }}
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Tax Treatment</span>
            <span class="font-bold text-xs block mt-1 flex items-center gap-1.5" :class="transaction.is_taxable ? 'text-purple-600 dark:text-purple-400' : 'text-slate-500'">
              <i class="mdi" :class="transaction.is_taxable ? 'mdi-file-percent-outline' : 'mdi-percent-outline'"></i>
              {{ transaction.is_taxable ? 'Taxable Income' : 'Non-Taxable' }}
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Effective Date</span>
            <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 block mt-1 flex items-center gap-1.5">
              <i class="mdi mdi-calendar-range text-slate-400"></i>
              {{ transaction.effective_date }}
            </span>
          </div>

          <div class="p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/70 dark:border-slate-700 shadow-sm bg-cyan-500/5">
            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Amount</span>
            <span class="font-mono text-sm font-black text-cyan-600 dark:text-cyan-400 block mt-1">
              {{ formatCurrency(transaction.amount) }}
            </span>
          </div>
        </div>

        <!-- Remarks Notification Card if present -->
        <div v-if="transaction.remarks" class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-800/40 text-xs flex items-start gap-2.5">
          <i class="mdi mdi-information-outline text-amber-600 dark:text-amber-400 text-base shrink-0 mt-0.5"></i>
          <div>
            <span class="font-bold text-amber-800 dark:text-amber-300 block">Transaction Remarks:</span>
            <p class="text-amber-700 dark:text-amber-400 mt-0.5">{{ transaction.remarks }}</p>
          </div>
        </div>

        <!-- Itemized Posting Breakdown Card -->
        <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800/90 shadow-sm p-4 space-y-4">
          <!-- Breakdown Card Header -->
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
            <div class="flex items-center gap-2.5">
              <div class="w-7 h-7 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold text-sm">
                <i class="mdi mdi-format-list-checks"></i>
              </div>
              <div>
                <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                  Itemized Posting Breakdown
                </h5>
                <p class="text-[11px] text-slate-400">
                  Child posting sub-entries and audit trail
                </p>
              </div>
            </div>

            <div class="flex items-center gap-2">
              <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-mono text-[11px] font-bold">
                {{ breakdownItems.length }} item(s)
              </span>
              <span class="px-2.5 py-1 rounded-full bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 font-mono text-[11px] font-black">
                Subtotal: {{ formatCurrency(totalBreakdownAmount) }}
              </span>
            </div>
          </div>

          <!-- Breakdown Items Table w/ Mouse Drag-to-Scroll Support -->
          <div
            v-if="breakdownItems.length > 0"
            ref="breakdownContainer"
            class="overflow-x-auto rounded-xl border border-slate-200/70 dark:border-slate-700 cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
            @mouseleave="stopDrag"
            @mouseup="stopDrag"
            @mousemove="onDrag"
          >
            <table class="w-full text-left text-xs border-collapse min-w-[700px]">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/60 text-[10px] font-black uppercase text-slate-400 tracking-wider border-b border-slate-200 dark:border-slate-700">
                  <th class="py-3 px-3.5">Posting Date</th>
                  <th class="py-3 px-3.5">Reference No.</th>
                  <th class="py-3 px-3.5 min-w-[180px]">Description</th>
                  <th class="py-3 px-3.5 text-right">Amount</th>
                  <th class="py-3 px-3.5">Entry Officer</th>
                  <th class="py-3 px-3.5 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr
                  v-for="b in breakdownItems"
                  :key="b.id"
                  class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors"
                >
                  <td class="py-3 px-3.5 whitespace-nowrap">
                    <span class="flex items-center gap-1.5 font-mono text-slate-600 dark:text-slate-300 font-medium">
                      <i class="mdi mdi-calendar-clock-outline text-slate-400 text-xs"></i>
                      {{ b.date }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 font-mono text-[11px] font-black">
                      <i class="mdi mdi-pound text-cyan-500 text-[10px]"></i>
                      {{ b.ref_no }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5">
                    <span class="text-slate-800 dark:text-slate-200 font-semibold block">
                      {{ b.description }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 text-right whitespace-nowrap">
                    <span class="font-mono text-sm font-black text-slate-900 dark:text-slate-100">
                      {{ formatCurrency(b.amount) }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-300 text-xs font-medium">
                      <i class="mdi mdi-account-check-outline text-slate-400"></i>
                      {{ b.entry_by || 'Payroll System' }}
                    </span>
                  </td>

                  <td class="py-3 px-3.5 text-center whitespace-nowrap">
                    <span
                      class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase"
                      :class="b.status === 'Posted'
                        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50'
                        : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50'"
                    >
                      <span class="w-1.5 h-1.5 rounded-full" :class="b.status === 'Posted' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                      {{ b.status }}
                    </span>
                  </td>
                </tr>
              </tbody>

              <!-- Table Summary Footer Row -->
              <tfoot class="bg-slate-50/80 dark:bg-slate-900/60 border-t-2 border-slate-200 dark:border-slate-700">
                <tr>
                  <td colspan="3" class="py-3 px-3.5 font-bold text-slate-700 dark:text-slate-300">
                    <div class="flex items-center gap-2">
                      <span>Total Posting Breakdown</span>
                      <span
                        v-if="isBalanced"
                        class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-bold border border-emerald-200 dark:border-emerald-800/60"
                      >
                        <i class="mdi mdi-check-decagram text-emerald-500"></i>
                        Balanced with Transaction Total
                      </span>
                    </div>
                  </td>
                  <td class="py-3 px-3.5 text-right font-mono font-black text-sm text-cyan-600 dark:text-cyan-400">
                    {{ formatCurrency(totalBreakdownAmount) }}
                  </td>
                  <td colspan="2"></td>
                </tr>
              </tfoot>
            </table>
          </div>

          <!-- Empty State -->
          <EmptyState
            v-else
            title="No Breakdown Items"
            description="No itemized child posting records generated for this transaction."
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
import { ref, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { TransactionItem } from '../types/types.transaction_details';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  show: boolean;
  transaction: TransactionItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const breakdownItems = computed(() => {
  return props.transaction?.breakdown || [];
});

const totalBreakdownAmount = computed(() => {
  return breakdownItems.value.reduce((sum, item) => sum + (Number(item.amount) || 0), 0);
});

const isBalanced = computed(() => {
  if (!props.transaction) return false;
  return Math.abs(totalBreakdownAmount.value - Number(props.transaction.amount)) < 0.01;
});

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
