<template>
    <section class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
            <div class="w-9 h-9 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center">
                <i class="mdi mdi-map-marker text-emerald-600 dark:text-emerald-400 text-lg"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Location Addresses</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Registered business address details</p>
            </div>
        </div>

        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <FormField label="Unit No. and Building Name" :editable="canEdit" :display-value="data.addr_bldg">
                    <input v-if="canEdit" :class="inputClass" v-model="edit.addr_bldg" placeholder="Building / unit" />
                </FormField>
            </div>

            <FormField label="Street" :editable="canEdit" :display-value="data.addr_street">
                <input v-if="canEdit" :class="inputClass" v-model="edit.addr_street" placeholder="Street" />
            </FormField>

            <FormField label="Barangay" :editable="canEdit" :display-value="data.addr_brgy">
                <input v-if="canEdit" :class="inputClass" v-model="edit.addr_brgy" placeholder="Barangay" />
            </FormField>

            <FormField label="City / Municipality" :editable="canEdit" :display-value="data.addr_city">
                <input v-if="canEdit" :class="inputClass" v-model="edit.addr_city" placeholder="City" />
            </FormField>

            <FormField label="Province" :editable="canEdit" :display-value="data.addr_prov">
                <input v-if="canEdit" :class="inputClass" v-model="edit.addr_prov" placeholder="Province" />
            </FormField>

            <FormField label="Zip Code" :editable="canEdit" :display-value="data.addr_code">
                <input v-if="canEdit" :class="inputClass" v-model="edit.addr_code" placeholder="Zip code" />
            </FormField>

            <FormField label="RDO Code" :editable="canEdit" :display-value="data.rdo">
                <input v-if="canEdit" :class="inputClass" v-model="edit.rdo" placeholder="RDO code" />
            </FormField>
        </div>
    </section>
</template>

<script setup>
import FormField from "../FormField.vue";

defineProps({
    data: { type: Object, required: true },
    edit: { type: Object, required: true },
    canEdit: { type: Boolean, default: false },
    inputClass: { type: String, required: true },
});
</script>
