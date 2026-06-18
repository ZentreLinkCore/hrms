<template>
    <div class="space-y-6">
        <!-- Contact -->
        <section class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center">
                    <i class="mdi mdi-phone text-teal-600 dark:text-teal-400 text-lg"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Contact Records</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Phone, email, and web presence</p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                <FormField label="Phone Number" :editable="canEdit" :display-value="data.cnumber" :error="errors.cnumber">
                    <input
                        v-if="canEdit"
                        :class="inputClass"
                        v-model="edit.cnumber"
                        placeholder="XXXX-XXX-XXXX"
                        @input="$emit('format-phone')"
                    />
                </FormField>

                <FormField label="Fax Number" :editable="canEdit" :display-value="data.fnumber" :error="errors.fnumber">
                    <input v-if="canEdit" :class="inputClass" v-model="edit.fnumber" placeholder="N/A" />
                </FormField>

                <FormField label="Corporate Email" :editable="canEdit" :display-value="data.email" :error="errors.email">
                    <input v-if="canEdit" :class="inputClass" v-model="edit.email" placeholder="email@company.com" />
                </FormField>

                <FormField label="Website URL" :editable="canEdit" :error="errors.website">
                    <template #display>
                        <a
                            v-if="data.website"
                            :href="data.website.startsWith('http') ? data.website : 'https://' + data.website"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-teal-600 dark:text-teal-400 hover:underline inline-flex items-center gap-1"
                        >
                            {{ data.website }}
                            <i class="mdi mdi-open-in-new text-xs"></i>
                        </a>
                        <span v-else>N/A</span>
                    </template>
                    <input v-if="canEdit" :class="inputClass" v-model="edit.website" placeholder="https://example.com" />
                </FormField>
            </div>
        </section>

        <!-- Government -->
        <section class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-9 h-9 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center">
                    <i class="mdi mdi-bank text-indigo-600 dark:text-indigo-400 text-lg"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Government Registrations</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">BIR, SSS, PhilHealth, and Pag-IBIG IDs</p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                <FormField label="TIN (BIR)" :editable="canEdit" :error="errors.idbir">
                    <template #display>{{ formatTin(data.idbir) || "N/A" }}</template>
                    <input
                        v-if="canEdit"
                        :class="inputClass"
                        v-model="edit.idbir"
                        placeholder="XXX-XXX-XXX-XXX"
                        @input="$emit('format-tin', $event)"
                    />
                </FormField>

                <FormField label="SSS ID" :editable="canEdit" :error="errors.idsss">
                    <template #display>{{ formatSss(data.idsss) || "N/A" }}</template>
                    <input
                        v-if="canEdit"
                        :class="inputClass"
                        v-model="edit.idsss"
                        placeholder="XX-XXXXXXX-X"
                        @input="$emit('format-sss', $event)"
                    />
                </FormField>

                <FormField label="PhilHealth Number" :editable="canEdit" :error="errors.idhealth">
                    <template #display>{{ formatPhilhealth(data.idhealth) || "N/A" }}</template>
                    <input
                        v-if="canEdit"
                        :class="inputClass"
                        v-model="edit.idhealth"
                        placeholder="XX-XXXXXXXXX-X"
                        @input="$emit('format-philhealth', $event)"
                    />
                </FormField>

                <FormField label="Pag-IBIG MID" :editable="canEdit" :error="errors.idibig">
                    <template #display>{{ formatPagibig(data.idibig) || "N/A" }}</template>
                    <input
                        v-if="canEdit"
                        :class="inputClass"
                        v-model="edit.idibig"
                        placeholder="XXXX-XXXX-XXXX"
                        @input="$emit('format-pagibig', $event)"
                    />
                </FormField>
            </div>
        </section>
    </div>
</template>

<script setup>
import FormField from "../FormField.vue";

defineProps({
    data: { type: Object, required: true },
    edit: { type: Object, required: true },
    errors: { type: Object, default: () => ({}) },
    canEdit: { type: Boolean, default: false },
    inputClass: { type: String, required: true },
    formatTin: { type: Function, required: true },
    formatSss: { type: Function, required: true },
    formatPhilhealth: { type: Function, required: true },
    formatPagibig: { type: Function, required: true },
});

defineEmits(["format-phone", "format-tin", "format-sss", "format-philhealth", "format-pagibig"]);
</script>
