<template>
    <Modal :show="show" dialog-class="modal-dialog-centered modal-lg max-w-3xl">
        <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-2xl shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/30">
                        <i class="mdi mdi-file-eye-outline text-white text-lg"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">File Preview</h5>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Review uploaded data before final import</p>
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
            <div class="modal-body p-5 max-h-[70vh] overflow-y-auto">
                <div v-if="fileType === 'image'" class="flex justify-center items-center">
                    <img :src="filePreview" alt="Preview" class="max-h-[500px] rounded-xl object-contain shadow-md" />
                </div>
                <div v-else-if="fileType === 'pdf'">
                    <iframe :src="filePreview" class="w-full h-[500px] rounded-xl border-0"></iframe>
                </div>
                <div v-else-if="fileType === 'csv'" class="max-h-[500px] overflow-auto rounded-xl border border-slate-200 dark:border-slate-700">
                    <table class="w-full border-separate border-spacing-0 min-w-[400px]">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0">
                                <th
                                    v-for="(header, index) in csvHeaders"
                                    :key="index"
                                    class="px-4 py-2.5 text-left text-[10px] font-black text-slate-600 dark:text-slate-300 uppercase tracking-wider whitespace-nowrap border-b border-slate-200 dark:border-slate-700"
                                >
                                    {{ header }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                            <tr
                                v-for="(row, index) in csvData"
                                :key="index"
                                class="odd:bg-white even:bg-slate-50/70 dark:odd:bg-slate-900 dark:even:bg-slate-800/30 hover:bg-emerald-50/40 dark:hover:bg-emerald-950/20 transition-colors"
                            >
                                <td
                                    v-for="(cell, cellIndex) in row"
                                    :key="cellIndex"
                                    class="px-4 py-2.5 text-xs text-slate-700 dark:text-slate-300 whitespace-nowrap"
                                >
                                    {{ cell }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="text-center py-12 text-slate-400 dark:text-slate-500">
                    <i class="mdi mdi-file-hidden text-4xl mb-3 block text-slate-300 dark:text-slate-600"></i>
                    <p class="text-sm">No preview available for this file type.</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex justify-end">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="close"
                >
                    Close
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

defineProps({
    show: { type: Boolean, default: false },
    fileType: { type: String, default: "" },
    filePreview: { type: String, default: "" },
    csvHeaders: { type: Array, default: () => [] },
    csvData: { type: Array, default: () => [] },
});

const emit = defineEmits(["update:show", "close"]);

function close() {
    emit("update:show", false);
    emit("close");
}
</script>
