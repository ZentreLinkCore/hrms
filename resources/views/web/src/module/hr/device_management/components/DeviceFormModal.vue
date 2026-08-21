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
                        <i :class="['mdi text-white text-lg', mode === 'create' ? 'mdi-cellphone-link' : 'mdi-pencil-outline']"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">
                            {{ mode === "create" ? "Register Biometric Device" : "Edit Biometric Device" }}
                        </h5>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
                            {{ mode === "create" ? "Add a new access control or attendance device to inventory" : "Update device location, serial number, or connectivity status" }}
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
                <!-- Location Input -->
                <div>
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-map-marker-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Location
                        <span class="text-rose-500">*</span>
                    </label>
                    <input
                        v-model="form.location"
                        type="text"
                        :class="[
                            'w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border rounded-xl text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-xs',
                            errors.location ? 'border-rose-300 dark:border-rose-700 ring-2 ring-rose-500/10' : 'border-slate-200 dark:border-slate-700'
                        ]"
                        placeholder="e.g. SUB Software Solutions Entrance"
                        required
                    />
                    <p v-if="errors.location" class="mt-1.5 text-xs text-rose-500 dark:text-rose-400 flex items-center gap-1">
                        <i class="mdi mdi-alert-circle-outline"></i>
                        <span>{{ errors.location[0] }}</span>
                    </p>
                </div>

                <!-- Serial No. Input -->
                <div>
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-barcode text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Serial Number
                        <span class="text-rose-500">*</span>
                    </label>
                    <input
                        v-model="form.serial_no"
                        type="text"
                        :class="[
                            'w-full font-mono px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border rounded-xl text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-xs',
                            errors.serial_no ? 'border-rose-300 dark:border-rose-700 ring-2 ring-rose-500/10' : 'border-slate-200 dark:border-slate-700'
                        ]"
                        placeholder="e.g. TEST123456789"
                        required
                    />
                    <p v-if="errors.serial_no" class="mt-1.5 text-xs text-rose-500 dark:text-rose-400 flex items-center gap-1">
                        <i class="mdi mdi-alert-circle-outline"></i>
                        <span>{{ errors.serial_no[0] }}</span>
                    </p>
                </div>

                <!-- Status Selector -->
                <div>
                    <label class="flex items-center gap-1.5 text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                        <i class="mdi mdi-wifi text-emerald-600 dark:text-emerald-400 text-sm"></i>
                        Connectivity Status
                        <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <button
                            type="button"
                            @click="form.status = 'online'"
                            :class="[
                                'flex items-center justify-center gap-2 px-4 py-3 rounded-xl border text-xs font-bold transition-all cursor-pointer shadow-2xs',
                                form.status === 'online'
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-700 text-emerald-700 dark:text-emerald-300 ring-2 ring-emerald-500/20'
                                    : 'bg-white dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/60'
                            ]"
                        >
                            <span class="w-2 h-2 rounded-full bg-emerald-500" :class="{ 'animate-pulse': form.status === 'online' }"></span>
                            <span>Online</span>
                        </button>

                        <button
                            type="button"
                            @click="form.status = 'offline'"
                            :class="[
                                'flex items-center justify-center gap-2 px-4 py-3 rounded-xl border text-xs font-bold transition-all cursor-pointer shadow-2xs',
                                form.status === 'offline'
                                    ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-300 dark:border-rose-700 text-rose-700 dark:text-rose-300 ring-2 ring-rose-500/20'
                                    : 'bg-white dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/60'
                            ]"
                        >
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Offline</span>
                        </button>
                    </div>
                    <p v-if="errors.status" class="mt-1.5 text-xs text-rose-500 dark:text-rose-400 flex items-center gap-1">
                        <i class="mdi mdi-alert-circle-outline"></i>
                        <span>{{ errors.status[0] }}</span>
                    </p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex justify-end gap-2.5 bg-slate-50/50 dark:bg-slate-900/40">
                <button
                    type="button"
                    class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="close"
                    :disabled="isSubmitting"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white shadow-xs shadow-emerald-600/25 transition-all duration-150 active:scale-95 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin text-base"></i>
                    <i v-else class="mdi mdi-content-save-outline"></i>
                    <span>{{ mode === "create" ? "Register Device" : "Update Device" }}</span>
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

defineProps({
    show: { type: Boolean, default: false },
    mode: { type: String, default: "create" },
    form: { type: Object, required: true },
    errors: { type: Object, default: () => ({}) },
    isSubmitting: { type: Boolean, default: false },
});

const emit = defineEmits(["update:show", "close", "submit"]);

function close() {
    emit("update:show", false);
    emit("close");
}
</script>
