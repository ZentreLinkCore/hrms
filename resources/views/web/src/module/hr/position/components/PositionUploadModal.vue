<template>
    <Modal :show="show" dialog-class="modal-dialog-centered max-w-lg">
        <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-2xl shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/30">
                        <i class="mdi mdi-upload text-white text-lg"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Upload Positions</h5>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Import bulk positions from Excel (.xlsx, .xls) or CSV</p>
                    </div>
                </div>
                <button
                    type="button"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0 cursor-pointer"
                    @click="close"
                    aria-label="Close"
                >
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-5 md:p-6 max-h-[70vh] overflow-y-auto">
                <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4">
                    <input
                        type="file"
                        class="dropify"
                        data-max-file-size="10M"
                        data-allowed-file-extensions="xls xlsx csv"
                        @change="$emit('file-change', $event)"
                    />
                </div>
                <div class="mt-3.5 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <i class="mdi mdi-information-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                    <span>Accepted formats: <strong class="text-slate-700 dark:text-slate-300">XLSX, XLS, CSV</strong> (max 10MB)</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex flex-wrap items-center justify-between gap-2.5">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/60 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-all cursor-pointer shadow-2xs"
                    @click="$emit('download-template')"
                >
                    <i class="mdi mdi-download text-sm"></i>
                    <span>Download Template</span>
                </button>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all disabled:opacity-40 disabled:pointer-events-none cursor-pointer"
                        :disabled="!hasFile"
                        @click="$emit('preview')"
                    >
                        Preview
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-4.5 py-2 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white shadow-xs shadow-emerald-600/25 transition-all duration-150 active:scale-95 disabled:opacity-40 disabled:pointer-events-none cursor-pointer"
                        :disabled="!hasFile"
                        @click="$emit('upload')"
                    >
                        <i class="mdi mdi-upload"></i>
                        <span>Upload File</span>
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

defineProps({
    show: { type: Boolean, default: false },
    hasFile: { type: Boolean, default: false },
});

const emit = defineEmits(["update:show", "close", "file-change", "preview", "upload", "download-template"]);

function close() {
    emit("update:show", false);
    emit("close");
}
</script>
