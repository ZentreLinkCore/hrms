<template>
    <Modal v-model:show="show" dialog-class="modal-dialog-centered max-w-lg">
        <form
            class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-2xl shadow-2xl overflow-hidden"
            @submit.prevent="$emit('submit')"
        >
            <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 to-cyan-600 flex items-center justify-center shadow shadow-sky-500/30">
                        <i :class="['mdi text-white text-lg', mode === 'create' ? 'mdi-briefcase-plus-outline' : 'mdi-pencil-outline']"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">
                            {{ mode === "create" ? "Create Position" : "Update Position" }}
                        </h5>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                            {{ mode === "create" ? "Add a new job role to the organization" : "Modify position details and status" }}
                        </p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0" @click="close" aria-label="Close">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>

            <div class="modal-body p-5 md:p-6 max-h-[70vh] overflow-y-auto space-y-4">
                <div>
                    <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-briefcase-outline text-slate-400 text-sm"></i>
                        Position Name
                    </label>
                    <input
                        v-model="form.position"
                        type="text"
                        :class="inputClass"
                        placeholder="Enter position name"
                    />
                </div>

                <div>
                    <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-domain text-slate-400 text-sm"></i>
                        Business Unit
                    </label>
                    <c-select
                        v-model="form.units"
                        :options="options.units"
                        placeholder="Select business unit"
                        searchable
                    />
                </div>

                <div v-if="mode === 'edit'">
                    <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-toggle-switch-outline text-slate-400 text-sm"></i>
                        Status
                    </label>
                    <c-select
                        v-model="form.status"
                        :options="statusOptions"
                        placeholder="Select status"
                    />
                </div>
            </div>

            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex justify-end gap-2">
                <button
                    type="button"
                    class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                    @click="close"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-sky-500 to-cyan-600 hover:from-sky-600 hover:to-cyan-700 text-white shadow-md shadow-sky-500/25 transition-all active:scale-[0.97]"
                >
                    <i class="mdi mdi-content-save-outline"></i>
                    {{ mode === "create" ? "Save Position" : "Update Position" }}
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const show = defineModel("show", { type: Boolean, default: false });

defineProps({
    mode: { type: String, default: "create" },
    form: { type: Object, required: true },
    options: { type: Object, required: true },
    inputClass: { type: String, required: true },
    statusOptions: { type: Array, default: () => [] },
});

const emit = defineEmits(["close", "submit"]);

function close() {
    show.value = false;
    emit("close");
}
</script>
