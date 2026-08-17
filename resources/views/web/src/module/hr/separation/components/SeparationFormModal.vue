<template>
    <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-2xl">
        <form class="flex flex-col w-full max-h-[90vh]" @submit.prevent="$emit('submit')">
            <!-- Modal Header -->
            <div class="border-b border-slate-100 dark:border-slate-800/80 px-6 py-4.5 flex items-center justify-between shrink-0 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/30 border border-emerald-100 dark:border-emerald-800/40 flex items-center justify-center shadow-xs shrink-0">
                        <i :class="['mdi', mode === 'create' ? 'mdi-account-arrow-right-outline' : 'mdi-pencil-outline', 'text-emerald-600 dark:text-emerald-400 text-xl']"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">
                            {{ mode === "create" ? "File Employee Separation" : "Update Separation Record" }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            {{ mode === "create" ? "Initiate separation filing, set rendering dates, and begin clearance routing." : "Modify separation details and effective timeline." }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="$emit('close')"
                    aria-label="Close modal">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 md:p-7 overflow-y-auto flex-1 text-left">
                <SeparationFormFields :form="form" :input-class="inputClass" :employees="employees" :mode="mode" />
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-slate-100 dark:border-slate-800/80 px-6 py-4 flex items-center justify-end gap-3 shrink-0 bg-slate-50/60 dark:bg-slate-900/40">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="$emit('close')">
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white shadow-md shadow-emerald-500/20 hover:shadow-emerald-500/35 transition-all active:scale-[0.98] cursor-pointer">
                    <i class="mdi mdi-content-save-outline text-sm"></i>
                    <span>{{ mode === "create" ? "File Separation" : "Save Changes" }}</span>
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";
import SeparationFormFields from "./SeparationFormFields.vue";

defineProps({
    show: { type: Boolean, default: false },
    mode: { type: String, default: "create" },
    form: { type: Object, required: true },
    inputClass: { type: String, required: true },
    employees: { type: Array, default: () => [] },
});

defineEmits(["close", "submit"]);
</script>
