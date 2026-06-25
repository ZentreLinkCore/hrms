<template>
    <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-2xl">
        <form
            class="flex flex-col w-full max-h-[90vh]"
            @submit.prevent="$emit('submit')"
        >
            <!-- Header -->
            <div class="border-b border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shadow-sm">
                        <i :class="['mdi', mode === 'create' ? 'mdi-domain-plus' : 'mdi-pencil-outline', 'text-teal-600 dark:text-teal-400', 'text-lg']"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">
                            {{ mode === "create" ? "Create Business Unit" : "Update Business Unit" }}
                        </h2>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0" @click="$emit('close')" aria-label="Close">
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-5 md:p-6 overflow-y-auto flex-1 text-left">
                <BusinessUnitFormFields
                    :form="form"
                    :options="options"
                    :input-class="inputClass"
                    :status-options="statusOptions"
                />
            </div>

            <!-- Footer -->
            <div class="border-t border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-end gap-2 shrink-0 bg-slate-50/50 dark:bg-slate-900/10">
                <button
                    type="button"
                    class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                    @click="$emit('close')"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all active:scale-95"
                >
                    <i class="mdi mdi-content-save-outline"></i>
                    {{ mode === "create" ? "Save Unit" : "Update Unit" }}
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";
import BusinessUnitFormFields from "./BusinessUnitFormFields.vue";

defineProps({
    show: { type: Boolean, default: false },
    mode: { type: String, default: "create" },
    form: { type: Object, required: true },
    options: { type: Object, required: true },
    inputClass: { type: String, required: true },
    statusOptions: { type: Array, default: () => [] },
});

defineEmits(["close", "submit"]);
</script>
