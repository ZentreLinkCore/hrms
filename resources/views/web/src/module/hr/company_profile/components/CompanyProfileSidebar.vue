<template>
    <aside class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm p-5 md:p-6 space-y-5">
        <!-- Sidebar Header -->
        <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-700/60">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                <i class="mdi mdi-card-account-details-outline text-emerald-600 dark:text-emerald-400 text-base"></i>
            </div>
            <div>
                <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                    Core Identity &amp; Setup
                </h3>
                <p class="text-[10px] text-slate-500 dark:text-slate-400">
                    Primary legal entity parameters
                </p>
            </div>
        </div>

        <FormField label="Registered Company Name" :editable="canEdit" :display-value="data.companyname" :error="errors?.companyname">
            <input
                v-if="canEdit"
                v-model="edit.companyname"
                :class="inputClass"
                placeholder="Enter registered entity name"
            />
        </FormField>

        <FormField label="Business Trade Name" :editable="canEdit" :display-value="data.trade_name" :error="errors?.trade_name">
            <input
                v-if="canEdit"
                v-model="edit.trade_name"
                :class="inputClass"
                placeholder="Enter trade name / DBA"
            />
        </FormField>

        <FormField label="Industry Classification" :editable="canEdit" :display-value="data.indname" :error="errors?.idind">
            <CSelect
                v-if="canEdit"
                v-model="edit.idind"
                :options="filterOptions?.industry ?? []"
                placeholder="Select industry classification"
            />
        </FormField>

        <FormField label="Company / Entity Type" :editable="canEdit" :display-value="data.unittype_desc" :error="errors?.unittype">
            <CSelect
                v-if="canEdit"
                v-model="edit.unittype"
                :options="[
                    { value: 1, label: 'Public' },
                    { value: 2, label: 'Private' },
                    { value: 3, label: 'Non-Profit' },
                ]"
                placeholder="Select organizational type"
            />
        </FormField>

        <FormField label="Workforce Scale" :editable="canEdit" :display-value="data.size" :error="errors?.idsize">
            <CSelect
                v-if="canEdit"
                v-model="edit.idsize"
                :options="[
                    { value: 1, label: '1 - 49 Employees' },
                    { value: 2, label: '50 - 99 Employees' },
                    { value: 3, label: '100 - 299 Employees' },
                    { value: 4, label: '200 - 399 Employees' },
                    { value: 5, label: '400 - 499 Employees' },
                    { value: 6, label: '500 - 599 Employees' },
                ]"
                placeholder="Select organization scale"
            />
        </FormField>
    </aside>
</template>

<script setup lang="ts">
import FormField from "./FormField.vue";
import CSelect from "@/src/components/select/CSelect.vue";

defineProps<{
    data: Record<string, any>;
    edit: Record<string, any>;
    errors?: Record<string, string>;
    canEdit?: boolean;
    filterOptions?: { industry?: Array<{ id: number | string; text: string }> };
    inputClass: string;
}>();
</script>
