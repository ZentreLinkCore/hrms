<template>
    <Modal v-model:show="show" dialog-class="modal-dialog-centered max-w-lg">
        <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-2xl shadow-2xl overflow-hidden">
            <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow shadow-emerald-500/30">
                        <i class="mdi mdi-upload text-white text-lg"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Upload Positions</h5>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">Import positions from Excel or CSV file</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0" @click="close" aria-label="Close">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <div class="modal-body p-5 md:p-6 max-h-[70vh] overflow-y-auto">
                <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-600 bg-slate-50/50 dark:bg-slate-800/30 p-4">
                    <input
                        type="file"
                        class="dropify"
                        data-max-file-size="10M"
                        data-allowed-file-extensions="xls xlsx csv"
                        @change="$emit('file-change', $event)"
                    />
                </div>
                <p class="mt-3 text-[11px] text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
                    <i class="mdi mdi-information-outline text-sm"></i>
                    Accepted formats: XLS, XLSX, CSV — max 10MB
                </p>
            </div>

            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex flex-wrap items-center justify-between gap-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800/60 hover:bg-emerald-100 dark:hover:bg-emerald-950/50 transition-all"
                    @click="$emit('download-template')"
                >
                    <i class="mdi mdi-download text-sm"></i>
                    Download Template
                </button>
                <div class="flex gap-2">
                    <button
                        type="button"
                        class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all disabled:opacity-40"
                        :disabled="!hasFile"
                        @click="$emit('preview')"
                    >
                        Preview
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-sky-500 to-cyan-600 hover:from-sky-600 hover:to-cyan-700 text-white shadow-md shadow-sky-500/25 transition-all disabled:opacity-40 active:scale-[0.97]"
                        :disabled="!hasFile"
                        @click="$emit('upload')"
                    >
                        <i class="mdi mdi-upload"></i>
                        Upload
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const show = defineModel("show", { type: Boolean, default: false });

defineProps({
    hasFile: { type: Boolean, default: false },
});

const emit = defineEmits(["close", "file-change", "preview", "upload", "download-template"]);

function close() {
    show.value = false;
    emit("close");
}
</script>
