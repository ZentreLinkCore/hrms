<template>
    <Modal :show="show" dialog-class="modal-dialog-centered max-w-lg">
        <form
            class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-2xl shadow-2xl overflow-hidden"
            @submit.prevent="$emit('submit')"
        >
            <!-- Modal Header -->
            <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/30">
                        <i :class="['mdi text-white text-lg', mode === 'create' ? 'mdi-briefcase-plus-outline' : 'mdi-pencil-outline']"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">
                            {{ mode === "create" ? "Create Job Position" : "Update Job Position" }}
                        </h5>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
                            {{ mode === "create" ? "Add a new position title to the organization" : "Modify position title, business unit, or status" }}
                        </p>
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
            <div class="modal-body p-5 md:p-6 max-h-[70vh] overflow-y-auto space-y-4">
                <!-- Position Title Input -->
                <div>
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-briefcase-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Position Title
                        <span class="text-rose-500">*</span>
                    </label>
                    <input
                        v-model="form.position"
                        type="text"
                        :class="inputClass"
                        placeholder="e.g. Senior Software Engineer"
                        required
                    />
                </div>

                <!-- Business Unit Select -->
                <div>
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-domain text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Business Unit
                        <span class="text-rose-500">*</span>
                    </label>
                    <c-select
                        v-model="form.units"
                        :options="options.units"
                        placeholder="Select business unit"
                        searchable
                    />
                </div>

                <!-- Status (Edit Mode) -->
                <div v-if="mode === 'edit'">
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-toggle-switch-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Status
                    </label>
                    <c-select
                        v-model="form.status"
                        :options="statusOptions"
                        placeholder="Select status"
                    />
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex justify-end gap-2.5">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="close"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white shadow-xs shadow-emerald-600/25 transition-all duration-150 active:scale-95 cursor-pointer"
                >
                    <i class="mdi mdi-content-save-outline"></i>
                    <span>{{ mode === "create" ? "Save Position" : "Update Position" }}</span>
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
    show: { type: Boolean, default: false },
    mode: { type: String, default: "create" },
    form: { type: Object, required: true },
    options: { type: Object, required: true },
    inputClass: { type: String, required: true },
    statusOptions: { type: Array, default: () => [] },
});

const emit = defineEmits(["update:show", "close", "submit"]);

function close() {
    emit("update:show", false);
    emit("close");
}
</script>
