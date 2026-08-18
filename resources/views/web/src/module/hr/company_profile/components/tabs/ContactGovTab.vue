<template>
    <div class="space-y-6">
        <!-- 1. Government Statutory & Tax Compliance Card -->
        <section class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                    <i class="mdi mdi-shield-check text-emerald-600 dark:text-emerald-400 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Government Statutory &amp; Tax Compliance
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Official employer IDs for BIR, SSS, PhilHealth, and Pag-IBIG remittances
                    </p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <FormField label="BIR Tax Identification (TIN)" :editable="canEdit" :error="errors?.idbir">
                    <template #display>
                        <span v-if="data.idbir" class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                            {{ formatTin(data.idbir) }}
                        </span>
                        <span v-else class="text-slate-400 text-xs italic">Not registered</span>
                    </template>
                    <input
                        v-if="canEdit"
                        v-model="edit.idbir"
                        :class="inputClass"
                        placeholder="XXX-XXX-XXX-XXX"
                        @input="$emit('format-tin', $event)"
                    />
                </FormField>

                <FormField
                    label="Revenue District Office (RDO)"
                    :editable="canEdit"
                    :display-value="data.rdo"
                    :error="errors?.rdo"
                >
                    <input
                        v-if="canEdit"
                        v-model="edit.rdo"
                        :class="inputClass"
                        placeholder="e.g. 080 - Mandaue City"
                    />
                </FormField>

                <FormField label="Social Security System (SSS)" :editable="canEdit" :error="errors?.idsss">
                    <template #display>
                        <span v-if="data.idsss" class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                            {{ formatSss(data.idsss) }}
                        </span>
                        <span v-else class="text-slate-400 text-xs italic">Not registered</span>
                    </template>
                    <input
                        v-if="canEdit"
                        v-model="edit.idsss"
                        :class="inputClass"
                        placeholder="XX-XXXXXXX-X"
                        @input="$emit('format-sss', $event)"
                    />
                </FormField>

                <FormField label="PhilHealth Employer No. (PEN)" :editable="canEdit" :error="errors?.idhealth">
                    <template #display>
                        <span v-if="data.idhealth" class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                            {{ formatPhilhealth(data.idhealth) }}
                        </span>
                        <span v-else class="text-slate-400 text-xs italic">Not registered</span>
                    </template>
                    <input
                        v-if="canEdit"
                        v-model="edit.idhealth"
                        :class="inputClass"
                        placeholder="XX-XXXXXXXXX-X"
                        @input="$emit('format-philhealth', $event)"
                    />
                </FormField>

                <FormField label="Pag-IBIG Employer ID (MID)" :editable="canEdit" :error="errors?.idibig">
                    <template #display>
                        <span v-if="data.idibig" class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                            {{ formatPagibig(data.idibig) }}
                        </span>
                        <span v-else class="text-slate-400 text-xs italic">Not registered</span>
                    </template>
                    <input
                        v-if="canEdit"
                        v-model="edit.idibig"
                        :class="inputClass"
                        placeholder="XXXX-XXXX-XXXX"
                        @input="$emit('format-pagibig', $event)"
                    />
                </FormField>
            </div>
        </section>

        <!-- 2. Employer & Authorized Signatory Setup Card -->
        <section class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/60 border border-teal-200/60 dark:border-teal-800/40 flex items-center justify-center">
                    <i class="mdi mdi-account-tie text-teal-600 dark:text-teal-400 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Authorized Employer Signatory
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Designated corporate officers for signing government returns and certificates
                    </p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                <FormField
                    label="Authorized Signatory Name"
                    :editable="canEdit"
                    :display-value="data.employername"
                    :error="errors?.employername"
                >
                    <input
                        v-if="canEdit"
                        v-model="edit.employername"
                        :class="inputClass"
                        placeholder="e.g. Juan Dela Cruz"
                    />
                </FormField>

                <FormField
                    label="Signatory Official Title / Position"
                    :editable="canEdit"
                    :display-value="data.signatory_position"
                    :error="errors?.signatory_position"
                >
                    <input
                        v-if="canEdit"
                        v-model="edit.signatory_position"
                        :class="inputClass"
                        placeholder="e.g. Managing Director / CEO"
                    />
                </FormField>
            </div>
        </section>

        <!-- 3. Corporate Communications & Web Presence Card -->
        <section class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700/60 border border-slate-200/60 dark:border-slate-600/40 flex items-center justify-center">
                    <i class="mdi mdi-phone text-slate-600 dark:text-slate-300 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Corporate Communications
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Official contact channels, telephone lines, facsimile, and digital website
                    </p>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                <FormField label="Contact Phone Number" :editable="canEdit" :display-value="data.cnumber" :error="errors?.cnumber">
                    <input
                        v-if="canEdit"
                        v-model="edit.cnumber"
                        :class="inputClass"
                        placeholder="XXXX-XXX-XXXX"
                        @input="$emit('format-phone')"
                    />
                </FormField>

                <FormField label="Fax Number" :editable="canEdit" :display-value="data.fnumber" :error="errors?.fnumber">
                    <input v-if="canEdit" v-model="edit.fnumber" :class="inputClass" placeholder="N/A" />
                </FormField>

                <FormField label="Corporate Email Address" :editable="canEdit" :display-value="data.email" :error="errors?.email">
                    <input v-if="canEdit" v-model="edit.email" :class="inputClass" placeholder="contact@company.com" />
                </FormField>

                <FormField label="Official Website URL" :editable="canEdit" :error="errors?.website">
                    <template #display>
                        <a
                            v-if="data.website && data.website !== 'N/A'"
                            :href="data.website.startsWith('http') ? data.website : 'https://' + data.website"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-emerald-600 dark:text-emerald-400 hover:underline inline-flex items-center gap-1.5 font-semibold text-xs truncate"
                        >
                            <span class="truncate">{{ data.website }}</span>
                            <i class="mdi mdi-open-in-new text-xs shrink-0"></i>
                        </a>
                        <span v-else class="text-slate-400 text-xs italic">Not registered</span>
                    </template>
                    <input v-if="canEdit" v-model="edit.website" :class="inputClass" placeholder="https://example.com" />
                </FormField>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import FormField from "../FormField.vue";

defineProps<{
    data: Record<string, any>;
    edit: Record<string, any>;
    errors?: Record<string, string>;
    canEdit?: boolean;
    inputClass: string;
    formatTin: (tin?: string) => string;
    formatSss: (sss?: string) => string;
    formatPhilhealth: (philhealth?: string) => string;
    formatPagibig: (pagibig?: string) => string;
}>();

defineEmits<{
    (e: "format-phone"): void;
    (e: "format-tin", event: Event): void;
    (e: "format-sss", event: Event): void;
    (e: "format-philhealth", event: Event): void;
    (e: "format-pagibig", event: Event): void;
}>();
</script>
