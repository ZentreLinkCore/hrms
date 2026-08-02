<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialog-class="max-w-4xl">
    <div class="flex flex-col max-h-[85vh] rounded-2xl overflow-hidden bg-white dark:bg-slate-900 shadow-2xl">

      <!-- ── Modal Top Header Toolbar ────────────────────────────── -->
      <div class="flex items-center justify-between px-6 py-3.5 border-b border-slate-100 dark:border-slate-800 shrink-0 bg-slate-50/80 dark:bg-slate-900/60 no-print">
        <div class="flex items-center gap-3">
          <div :class="['w-9 h-9 rounded-xl flex items-center justify-center shrink-0 shadow-xs', toolbarIconBgClass]">
            <i :class="['mdi mdi-file-document-outline text-lg leading-none', toolbarIconClass]"></i>
          </div>
          <div>
            <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Employee Payslip Statement
            </h4>
            <p v-if="period && !loading" class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold mt-0.5">
              {{ period.coverage }} &bull; {{ employee?.fullname || 'Employee' }}
            </p>
            <p v-else class="text-[11px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">
              Loading statement...
            </p>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <!-- Print Button -->
          <button
            @click="handlePrint"
            :disabled="loading || !period"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-xs cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
          >
            <i class="mdi mdi-printer text-sm"></i>
            <span>Print</span>
          </button>

          <!-- PDF Download Button -->
          <button
            @click="handleDownloadPDF"
            :disabled="isDownloading || loading || !period"
            :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-white text-xs font-bold rounded-xl transition-all shadow-xs active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer', pdfBtnClass]"
          >
            <i v-if="!isDownloading" class="mdi mdi-download text-sm"></i>
            <i v-else class="mdi mdi-loading mdi-spin text-sm"></i>
            <span>{{ isDownloading ? 'Generating...' : 'PDF' }}</span>
          </button>

          <!-- Close Button -->
          <button
            @click="$emit('update:show', false)"
            class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
          >
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>
      </div>

      <!-- ── Loading State ── -->
      <div v-if="loading || !period" class="grow flex-1 flex flex-col items-center justify-center text-center p-12 space-y-3 min-h-[450px]">
        <div :class="['w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm border border-slate-200/60 dark:border-slate-700/60', toolbarIconBgClass]">
          <i :class="['mdi mdi-loading mdi-spin text-2xl', toolbarIconClass]"></i>
        </div>
        <div class="space-y-1">
          <p class="text-sm font-black text-slate-800 dark:text-slate-100 uppercase tracking-wider">
            Fetching Payslip Statement
          </p>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-xs">
            Please wait while we load the employee compensation and breakdown details...
          </p>
        </div>
      </div>

      <!-- ── Direct Document Container (No nested card wrappers) ── -->
      <div v-else id="payslip-print-area" class="flex-1 overflow-y-auto scrollbar">
        <PayslipDocument
          id="payslip-document-element"
          :period="period"
          :employee="employee"
          :company="company"
          :signatories="signatories"
          :accent="accent"
          :ytd="ytd"
        />
      </div>

    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { PropType } from 'vue';
import html2canvas from 'html2canvas';
import jsPDF from 'jspdf';
import Modal from '@/src/components/Modal.vue';
import PayslipDocument from './PayslipDocument.vue';
import type { PayslipPeriod, PayslipYearSummary } from '../../module/employee/payslip/types/types.payslip';

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  loading: {
    type: Boolean,
    default: false
  },
  period: {
    type: Object as PropType<PayslipPeriod>,
    default: null
  },
  employee: {
    type: Object as PropType<any>,
    default: () => ({})
  },
  company: {
    type: Object as PropType<any>,
    default: () => ({})
  },
  signatories: {
    type: Array as PropType<any[]>,
    default: () => []
  },
  accent: {
    type: String as PropType<'cyan' | 'emerald'>,
    default: 'cyan'
  },
  ytd: {
    type: Object as PropType<PayslipYearSummary | null>,
    default: null
  }
});

defineEmits(['update:show']);

const isDownloading = ref(false);

const toolbarIconBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400';
  return 'bg-cyan-500/10 text-cyan-600 dark:text-cyan-400';
});

const toolbarIconClass = computed(() => {
  if (props.accent === 'emerald') return 'text-emerald-600 dark:text-emerald-400';
  return 'text-cyan-600 dark:text-cyan-400';
});

const pdfBtnClass = computed(() => {
  if (props.accent === 'emerald') {
    return 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-500/20';
  }
  return 'bg-cyan-600 hover:bg-cyan-700 shadow-cyan-500/20';
});

const handlePrint = () => {
  window.print();
};

const handleDownloadPDF = async () => {
  const el = document.getElementById('payslip-document-element');
  if (!el) return;
  isDownloading.value = true;

  try {
    const canvas = await html2canvas(el, {
      scale: 2,
      useCORS: true,
      backgroundColor: '#ffffff'
    });

    const imgData = canvas.toDataURL('image/png');
    const pdf = new jsPDF('p', 'pt', 'a4');
    const pW = pdf.internal.pageSize.getWidth();
    const pH = pdf.internal.pageSize.getHeight();
    const imgWidth = pW;
    const imgHeight = (canvas.height * pW) / canvas.width;

    let renderHeight = imgHeight;
    if (imgHeight > pH) {
      renderHeight = pH - 40;
    }

    pdf.addImage(imgData, 'PNG', 0, 10, imgWidth, renderHeight);

    const empid = props.employee?.empid || 'EMP';
    const periodLabel = props.period?.label ? props.period.label.replace(/\s+/g, '-') : 'Period';
    pdf.save(`Payslip-${periodLabel}-${empid}.pdf`);
  } catch (err) {
    console.error('Failed to generate PDF:', err);
  } finally {
    isDownloading.value = false;
  }
};
</script>

<style scoped>
.scrollbar {
  scrollbar-width: thin;
  scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
}

.scrollbar::-webkit-scrollbar {
  width: 5px;
}

.scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
  background: rgba(156, 163, 175, 0.3);
  border-radius: 10px;
}
</style>
