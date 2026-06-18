<template>
    <aside
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-5 md:p-6 space-y-5"
    >
        <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-700">
            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center">
                <i class="mdi mdi-card-account-details-outline text-teal-600 dark:text-teal-400"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Core Identity</h3>
        </div>

        <FormField label="Company Name" :editable="canEdit" :display-value="data.companyname" :error="errors.companyname">
            <input
                v-if="canEdit"
                :class="inputClass"
                v-model="edit.companyname"
                placeholder="Enter company name"
            />
        </FormField>

        <FormField label="Industry" :editable="canEdit" :display-value="data.indname" :error="errors.idind">
            <CSelect v-if="canEdit" v-model="edit.idind" :options="filterOptions.industry" placeholder="Select industry" />
        </FormField>

        <FormField label="Company Type" :editable="canEdit" :display-value="data.unittype_desc" :error="errors.unittype">
            <CSelect
                v-if="canEdit"
                v-model="edit.unittype"
                :options="[
                    { value: 1, label: 'Public' },
                    { value: 2, label: 'Private' },
                    { value: 3, label: 'Non-Profit' },
                ]"
                placeholder="Select company type"
            />
        </FormField>

        <FormField label="Company Size" :editable="canEdit" :display-value="data.size" :error="errors.idsize">
            <CSelect
                v-if="canEdit"
                v-model="edit.idsize"
                :options="[
                    { value: 1, label: '1-49' },
                    { value: 2, label: '50-99' },
                    { value: 3, label: '100-299' },
                    { value: 4, label: '200-399' },
                    { value: 5, label: '400-499' },
                    { value: 6, label: '500-599' },
                ]"
                placeholder="Select company size"
            />
        </FormField>
    </aside>
</template>

<script setup>
import FormField from "./FormField.vue";

defineProps({
    data: { type: Object, required: true },
    edit: { type: Object, required: true },
    errors: { type: Object, default: () => ({}) },
    canEdit: { type: Boolean, default: false },
    filterOptions: { type: Object, default: () => ({ industry: [] }) },
    inputClass: { type: String, required: true },
});
</script>
