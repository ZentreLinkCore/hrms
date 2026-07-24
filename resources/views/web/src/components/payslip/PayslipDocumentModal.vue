<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialog-class="max-w-4xl">
    <div class="flex flex-col h-[80vh] max-h-[800px] min-h-[600px] rounded-2xl overflow-hidden bg-white dark:bg-slate-800">

      <!-- ── Toolbar ─────────────────────────────── -->
      <div
        class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-slate-50/50 dark:bg-slate-900/20 no-print">
        <div class="flex items-center gap-3">
          <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', toolbarIconBgClass]">
            <i :class="['mdi mdi-file-document-outline text-sm leading-none', toolbarIconClass]"></i>
          </div>
          <div>
            <p v-if="period && !loading" class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ period.label }}
            </p>
            <p v-else class="text-sm font-bold text-slate-800 dark:text-slate-100">Payslip Statement</p>
            <p v-if="period && !loading" class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">{{
              period.coverage }}</p>
            <p v-else class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">Loading statement...</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <!-- Print Button -->
          <button @click="handlePrint" :disabled="loading || !period"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-850 border border-slate-205 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-750 transition-all shadow-sm cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
            <i class="mdi mdi-printer-outline text-sm leading-none"></i>Print
          </button>

          <!-- PDF Download Button -->
          <button @click="handleDownloadPDF" :disabled="isDownloading || loading || !period"
            :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-white text-xs font-semibold rounded-lg transition-all shadow-sm active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer', pdfBtnClass]">
            <i v-if="!isDownloading" class="mdi mdi-download text-sm leading-none"></i>
            <i v-else class="mdi mdi-loading mdi-spin text-sm leading-none"></i>
            <span>{{ isDownloading ? 'Generating...' : 'PDF' }}</span>
          </button>

          <!-- Close Button -->
          <button @click="$emit('update:show', false)"
            class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-250 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all cursor-pointer">
            <i class="mdi mdi-close text-lg leading-none"></i>
          </button>
        </div>
      </div>

      <!-- ── Loading Spinner State (Fixed Full Height) ── -->
      <div v-if="loading || !period"
        class="grow flex-1 flex flex-col items-center justify-center text-center p-6 space-y-3">
        <div
          :class="['w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm border border-slate-200/60 dark:border-slate-700/60', toolbarIconBgClass]">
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

      <!-- ── Payslip Scrollable Wrapper ────────────────────── -->
      <div v-else id="payslip-print-area" class="flex-1 overflow-y-auto scrollbar">
        <PayslipDocument id="payslip-document-element" :period="period" :employee="employee" :company="company"
          :signatories="signatories" :accent="accent" :ytd="ytd" />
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

const emit = defineEmits(['update:show']);

const isDownloading = ref(false);

// Style adjustments depending on portal accent
const toolbarIconBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-50 dark:bg-emerald-900/30';
  return 'bg-cyan-50 dark:bg-cyan-900/30';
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

    // If the image is taller than page height, fit it
    let renderHeight = imgHeight;
    if (imgHeight > pH) {
      renderHeight = pH - 40; // add margin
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
  width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
  background: rgba(156, 163, 175, 0.3);
  border-radius: 10px;
}
</style>
