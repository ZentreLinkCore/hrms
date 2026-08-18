<template>
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                <i class="mdi mdi-map-marker text-emerald-600 dark:text-emerald-400 text-base"></i>
            </div>
            <div>
                <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                    Registered Physical Location
                </h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Official business address, principal office premises, and postal delivery routing
                </p>
            </div>
        </div>

        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <FormField label="Building Name, Floor, & Unit Number" :editable="canEdit" :display-value="data.addr_bldg">
                    <input v-if="canEdit" v-model="edit.addr_bldg" :class="inputClass" placeholder="e.g. 5th Floor, Tower 1, Cebu IT Park" />
                </FormField>
            </div>

            <FormField label="Street Address" :editable="canEdit" :display-value="data.addr_street">
                <input v-if="canEdit" v-model="edit.addr_street" :class="inputClass" placeholder="e.g. Salinas Drive, Lahug" />
            </FormField>

            <FormField label="Barangay / District" :editable="canEdit" :display-value="data.addr_brgy">
                <input v-if="canEdit" v-model="edit.addr_brgy" :class="inputClass" placeholder="e.g. Apas" />
            </FormField>

            <FormField label="City / Municipality" :editable="canEdit" :display-value="data.addr_city">
                <input v-if="canEdit" v-model="edit.addr_city" :class="inputClass" placeholder="e.g. Cebu City" />
            </FormField>

            <FormField label="Province / Region" :editable="canEdit" :display-value="data.addr_prov">
                <input v-if="canEdit" v-model="edit.addr_prov" :class="inputClass" placeholder="e.g. Cebu" />
            </FormField>

            <FormField label="Postal / ZIP Code" :editable="canEdit" :display-value="data.addr_code">
                <input v-if="canEdit" v-model="edit.addr_code" :class="inputClass" placeholder="e.g. 6000" />
            </FormField>

            <FormField label="Country / Territory" :editable="false" display-value="Philippines">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Philippines (PH)</span>
            </FormField>
        </div>
    </section>
</template>

<script setup lang="ts">
import FormField from "../FormField.vue";

defineProps<{
    data: Record<string, any>;
    edit: Record<string, any>;
    canEdit?: boolean;
    inputClass: string;
}>();
</script>
