<template>
    <Modal :show="isOpen" dialogClass="max-w-2xl" @update:show="$emit('close')">
        <div>
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="mdi mdi-clipboard-plus-outline text-emerald-600 dark:text-emerald-400 text-xl"></i>
                        File Incident Report
                    </h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Log an official safety, security, or conduct incident in the HR system.
                    </p>
                </div>
                <button
                    type="button"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Modal Body (Form) -->
            <form @submit.prevent="$emit('submit')">
                <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    <!-- Incident Title -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                            Incident Title <span class="text-rose-500">*</span>
                        </label>
                        <input
                            :value="form.title"
                            type="text"
                            required
                            maxlength="255"
                            placeholder="e.g. Chemical spill in laboratory annex B"
                            :class="[inputClass, formErrors.title ? 'border-rose-400 focus:border-rose-500 ring-rose-500/10' : '']"
                            @input="updateField('title', ($event.target as HTMLInputElement).value)"
                        />
                        <p v-if="formErrors.title" class="text-[11px] text-rose-500 mt-1">{{ formErrors.title[0] }}</p>
                    </div>

                    <!-- Subject Employee (Optional for site-level incidents) -->
                    <div>
                        <label class="flex items-center justify-between text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                            <span>Subject Employee</span>
                            <span class="text-[10px] text-slate-400 font-normal lowercase">(optional for site-wide incidents)</span>
                        </label>
                        <select
                            :value="form.idacct || ''"
                            :class="[inputClass, formErrors.idacct ? 'border-rose-400' : '']"
                            @change="updateField('idacct', ($event.target as HTMLSelectElement).value || null)"
                        >
                            <option value="">None / Site-wide incident (No specific employee)</option>
                            <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                {{ emp.text }}
                            </option>
                        </select>
                        <p v-if="formErrors.idacct" class="text-[11px] text-rose-500 mt-1">{{ formErrors.idacct[0] }}</p>
                    </div>

                    <!-- Category & Severity Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select
                                :value="form.category"
                                required
                                :class="[inputClass, formErrors.category ? 'border-rose-400' : '']"
                                @change="updateField('category', ($event.target as HTMLSelectElement).value)"
                            >
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.text }}</option>
                            </select>
                            <p v-if="formErrors.category" class="text-[11px] text-rose-500 mt-1">{{ formErrors.category[0] }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                                Severity Level <span class="text-rose-500">*</span>
                            </label>
                            <select
                                :value="form.severity"
                                required
                                :class="[inputClass, formErrors.severity ? 'border-rose-400' : '']"
                                @change="updateField('severity', ($event.target as HTMLSelectElement).value)"
                            >
                                <option v-for="sev in severities" :key="sev.id" :value="sev.id">{{ sev.text }}</option>
                            </select>
                            <p v-if="formErrors.severity" class="text-[11px] text-rose-500 mt-1">{{ formErrors.severity[0] }}</p>
                        </div>
                    </div>

                    <!-- Occurred At & Location Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                                Date & Time Occurred <span class="text-[10px] text-slate-400 font-normal lowercase">(≤ now)</span>
                            </label>
                            <input
                                :value="form.occurred_at"
                                type="datetime-local"
                                :max="maxDateTime"
                                :class="[inputClass, formErrors.occurred_at ? 'border-rose-400' : '']"
                                @input="updateField('occurred_at', ($event.target as HTMLInputElement).value)"
                            />
                            <p v-if="formErrors.occurred_at" class="text-[11px] text-rose-500 mt-1">{{ formErrors.occurred_at[0] }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                                Location / Area
                            </label>
                            <input
                                :value="form.location"
                                type="text"
                                maxlength="255"
                                placeholder="e.g. Warehouse Bay 3, Floor 2 Pantry"
                                :class="[inputClass, formErrors.location ? 'border-rose-400' : '']"
                                @input="updateField('location', ($event.target as HTMLInputElement).value)"
                            />
                            <p v-if="formErrors.location" class="text-[11px] text-rose-500 mt-1">{{ formErrors.location[0] }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-1.5">
                            Incident Description
                        </label>
                        <textarea
                            :value="form.description"
                            rows="3"
                            maxlength="65535"
                            placeholder="Provide detailed facts: what happened, environmental conditions, immediate actions taken…"
                            :class="[inputClass, formErrors.description ? 'border-rose-400' : '']"
                            @input="updateField('description', ($event.target as HTMLTextAreaElement).value)"
                        ></textarea>
                        <p v-if="formErrors.description" class="text-[11px] text-rose-500 mt-1">{{ formErrors.description[0] }}</p>
                    </div>

                    <!-- Witnesses Repeater -->
                    <div class="p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200/60 dark:border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
                                <i class="mdi mdi-account-group-outline text-emerald-600"></i>
                                Involved Parties / Witnesses
                            </span>
                            <button
                                type="button"
                                class="text-xs font-bold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 flex items-center gap-1 cursor-pointer"
                                @click="addWitness"
                            >
                                <i class="mdi mdi-plus-circle-outline"></i>
                                <span>Add Witness</span>
                            </button>
                        </div>

                        <div v-if="witnessList.length" class="space-y-2">
                            <div
                                v-for="(w, idx) in witnessList"
                                :key="idx"
                                class="flex items-center gap-2 p-2 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700"
                            >
                                <input
                                    v-model="w.name"
                                    type="text"
                                    placeholder="Name or employee remarks"
                                    class="flex-1 px-2.5 py-1.5 text-xs bg-transparent border border-slate-200 dark:border-slate-700 rounded-md text-slate-700 dark:text-slate-200"
                                />
                                <button
                                    type="button"
                                    class="p-1.5 text-rose-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-md cursor-pointer"
                                    @click="removeWitness(idx)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-base"></i>
                                </button>
                            </div>
                        </div>
                        <p v-else class="text-[11px] text-slate-400 italic">No additional witnesses listed.</p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/40">
                    <button
                        type="button"
                        class="px-4 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                        @click="$emit('close')"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white shadow-xs transition-all active:scale-95 cursor-pointer"
                    >
                        <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
                        <i v-else class="mdi mdi-send-outline"></i>
                        <span>{{ isSubmitting ? "Filing Report…" : "File Report" }}</span>
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { computed, ref, watch } from "vue";
import Modal from "@/src/components/Modal.vue";
import type { FilterOption, IncidentForm } from "../types/types.incident_report";

const props = defineProps({
    isOpen: { type: Boolean, default: false },
    isSubmitting: { type: Boolean, default: false },
    form: { type: Object as () => IncidentForm, required: true },
    formErrors: { type: Object as () => Record<string, string[]>, default: () => ({}) },
    categories: { type: Array as () => FilterOption[], default: () => [] },
    severities: { type: Array as () => FilterOption[], default: () => [] },
    employees: { type: Array as () => FilterOption[], default: () => [] },
    inputClass: { type: String, default: "" },
});

const emit = defineEmits(["close", "submit", "update:form"]);

const maxDateTime = computed(() => {
    return new Date().toISOString().slice(0, 16);
});

const witnessList = ref<Array<{ name: string; remarks?: string }>>([]);

watch(
    () => props.isOpen,
    (open) => {
        if (open) {
            witnessList.value = (props.form.witnesses || []).map((w) => ({
                name: w.name || "",
                remarks: w.remarks || "",
            }));
        }
    }
);

function addWitness() {
    witnessList.value.push({ name: "" });
    syncWitnesses();
}

function removeWitness(idx: number) {
    witnessList.value.splice(idx, 1);
    syncWitnesses();
}

function syncWitnesses() {
    emit("update:form", {
        ...props.form,
        witnesses: witnessList.value.filter((w) => w.name.trim()),
    });
}

function updateField(key: keyof IncidentForm, value: any) {
    emit("update:form", {
        ...props.form,
        [key]: value,
    });
}
</script>
