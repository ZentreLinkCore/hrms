<template>
    <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-2xl">
        <form
            class="flex flex-col w-full max-h-[90vh]"
            @submit.prevent="$emit('submit')"
        >
            <!-- Header -->
            <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4.5 flex items-center justify-between shrink-0 bg-slate-50/50 dark:bg-slate-900/40">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/40 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shadow-2xs">
                        <i :class="['mdi', mode === 'create' ? 'mdi-domain-plus' : 'mdi-pencil-outline', 'text-emerald-600 dark:text-emerald-400 text-xl']"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-black text-slate-900 dark:text-white tracking-tight">
                            {{ mode === "create" ? "Create Business Unit" : "Update Business Unit" }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ mode === "create" ? "Add a new organizational unit or branch" : "Modify existing unit details and assignment" }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0 cursor-pointer"
                    @click="$emit('close')"
                    aria-label="Close"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto flex-1 text-left">
                <BusinessUnitFormFields
                    :form="form"
                    :options="options"
                    :input-class="inputClass"
                    :status-options="statusOptions"
                />
            </div>

            <!-- Footer -->
            <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-end gap-2.5 shrink-0 bg-slate-50/60 dark:bg-slate-900/30">
                <button
                    type="button"
                    class="px-4.5 py-2 text-xs font-bold rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-all cursor-pointer"
                    @click="$emit('close')"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-sm shadow-emerald-600/25 transition-all cursor-pointer active:scale-98"
                >
                    <i class="mdi mdi-content-save-outline text-base"></i>
                    <span>{{ mode === "create" ? "Save Unit" : "Update Unit" }}</span>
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

