<template>
  <!-- Slide-over panel overlay -->
  <Teleport to="body">
    <Transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="show"
        class="fixed inset-0 z-50 flex justify-end bg-black/40 backdrop-blur-[2px] print:hidden"
        @click.self="$emit('close')"
      >
        <Transition
          enter-active-class="transition-transform duration-300 ease-out"
          enter-from-class="translate-x-full"
          enter-to-class="translate-x-0"
          leave-active-class="transition-transform duration-200 ease-in"
          leave-from-class="translate-x-0"
          leave-to-class="translate-x-full"
        >
          <div
            v-if="show"
            class="relative flex flex-col w-full max-w-4xl h-full bg-white dark:bg-slate-900 shadow-2xl overflow-hidden"
          >
            <!-- Panel Header -->
            <div class="flex items-center justify-between px-5 py-3 bg-gradient-to-r from-cyan-700 to-sky-600 text-white shrink-0">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-white/15 flex items-center justify-center">
                  <i class="mdi mdi-file-certificate-outline text-lg"></i>
                </div>
                <div>
                  <h2 class="text-sm font-black uppercase tracking-wider">BIR Form 2316</h2>
                  <p class="text-[10px] text-cyan-100/80 font-semibold">Certificate of Compensation Payment / Tax Withheld — Sep 2021 ENCS</p>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <button
                  type="button"
                  class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition-all cursor-pointer"
                  @click="printCertificate"
                >
                  <i class="mdi mdi-printer-outline text-base"></i>
                  Print / PDF
                </button>
                <button
                  type="button"
                  class="w-8 h-8 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-colors cursor-pointer"
                  @click="$emit('close')"
                >
                  <i class="mdi mdi-close text-base"></i>
                </button>
              </div>
            </div>

            <!-- Loading -->
            <div v-if="isLoading || isFetchingPdf" class="flex-1 flex flex-col items-center justify-center gap-4">
              <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
              <span class="text-xs font-bold text-slate-500 uppercase tracking-widest animate-pulse">Loading Certificate...</span>
            </div>

            <!-- Error -->
            <div v-else-if="fetchError" class="flex-1 flex flex-col items-center justify-center gap-3 px-8 text-center">
              <i class="mdi mdi-alert-circle-outline text-4xl text-rose-500"></i>
              <p class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ fetchError }}</p>
            </div>

            <!-- ============================================================
                 OFFICIAL BIR FORM 2316 — server-rendered vector PDF (FPDI/FPDF),
                 embedded directly. The backend imports the real BIR PDF template
                 as a background and draws the computed certificate data on top
                 at exact coordinates — see GenerateBir2316PdfHandler.

                 Fetched via the authenticated `http` instance (not a raw <iframe src>
                 network URL) because this app authenticates with a Bearer token
                 attached by an axios interceptor, not a session cookie — a plain
                 iframe navigation never carries that header, so the endpoint would
                 always 401/500. Instead we fetch the PDF as a blob ourselves and
                 point the iframe at a local blob: URL.
                 ============================================================ -->
            <div v-else-if="blobUrl" class="flex-1 bg-gray-200 dark:bg-gray-800">
              <iframe
                :src="blobUrl"
                title="BIR Form 2316 Certificate"
                class="w-full h-full border-0 bg-white"
              ></iframe>
            </div>

            <!-- No data fallback -->
            <div v-else class="flex-1 flex items-center justify-center">
              <p class="text-sm text-slate-500">No certificate data available.</p>
            </div>

          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { ref, watch, onBeforeUnmount } from 'vue';
import http from '@/app/axios/axiosInstance';

const props = defineProps<{
  show: boolean;
  empid?: string;
  year?: number;
  isLoading?: boolean;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const blobUrl = ref<string | null>(null);
const isFetchingPdf = ref(false);
const fetchError = ref<string | null>(null);

function revokeBlobUrl() {
  if (blobUrl.value) {
    URL.revokeObjectURL(blobUrl.value);
    blobUrl.value = null;
  }
}

async function loadPdf() {
  revokeBlobUrl();
  fetchError.value = null;

  if (!props.empid || !props.year) return;

  isFetchingPdf.value = true;
  try {
    const response = await http.get('api/payroll/payroll-reports/bir-2316/pdf', {
      params: { empid: props.empid, year: props.year },
      responseType: 'blob',
    });
    blobUrl.value = URL.createObjectURL(response.data);
  } catch (err: any) {
    // The shared axios response interceptor (axiosApiErrors) already rewrote this into
    // `{ status, original, validation, message }` before we see it, and since it can't
    // parse a Blob body synchronously, its own `message` is a generic fallback (e.g.
    // "Invalid request."). The real backend message (e.g. "No finalized BIR 2316 record
    // for...") is only readable off `err.original` — the untouched AxiosError.
    let message = 'Failed to load the certificate PDF.';
    const errBlob = err?.original?.response?.data;
    if (errBlob instanceof Blob) {
      try {
        const text = await errBlob.text();
        message = JSON.parse(text)?.message ?? message;
      } catch {
        message = err?.message ?? message;
      }
    } else {
      message = err?.message ?? message;
    }
    fetchError.value = message;
    console.error('[BirForm2316] Failed to load certificate PDF', err);
  } finally {
    isFetchingPdf.value = false;
  }
}

watch(
  () => [props.show, props.empid, props.year],
  ([show]) => {
    if (show) {
      loadPdf();
    } else {
      revokeBlobUrl();
    }
  },
  { immediate: true }
);

onBeforeUnmount(revokeBlobUrl);

function printCertificate() {
  // The body is an <iframe> showing the server-rendered PDF via the browser's native
  // PDF viewer — window.print() here would print the outer panel shell, not the PDF.
  // Opening the blob URL directly lets the user use the native viewer's own print/download.
  if (blobUrl.value) {
    window.open(blobUrl.value, '_blank');
  }
}
</script>
