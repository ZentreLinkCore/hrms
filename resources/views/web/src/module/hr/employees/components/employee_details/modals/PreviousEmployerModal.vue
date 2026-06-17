<template>
  <Modal v-model:show="isPreviousEmployerModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-building text-amber-500"></i>
                Previous Employer Details
            </h3>
            <button type="button" @click="isPreviousEmployerModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[80vh] overflow-y-auto space-y-6 text-left">
            <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/20">
                <p class="text-xs text-amber-700 dark:text-amber-400 font-bold flex items-center gap-2">
                    <i class="fa fa-info-circle"></i>
                    Enter historical payroll data for tax consolidation purposes.
                </p>
            </div>

            <!-- Basic Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div v-for="field in [{key: 'name', label: 'Employer Name', ph: 'Enter Employer Name'}, {key: 'tin', label: 'TIN ID', ph: '123-456-789'}]" :key="field.key">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">{{ field.label }}</label>
                    <input v-model="manualCompData.previousEmployer[field.key]" type="text" :placeholder="field.ph"
                        class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                </div>
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Registered Address</label>
                        <input v-model="manualCompData.previousEmployer.address" type="text" placeholder="Enter Registered Address"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Zip Code</label>
                        <input v-model="manualCompData.previousEmployer.zipCode" type="text" placeholder="Enter Zip Code"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Financial Summary Grid -->
            <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div v-for="(label, key) in {
                        gross: 'Gross Income',
                        taxable: 'Taxable Income',
                        nonTaxable: 'Non-Taxable Income',
                        additionalExclusion: 'Additional Exclusion',
                        thirteenthMonth: '13th Month Pay',
                        deMinimis: 'De Minimis Benefits',
                        taxWithheld: 'Tax Withheld'
                    }" :key="key">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">{{ label }}</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                            <InputNumber v-model="manualCompData.previousEmployer.financials[key]" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-amber-500 outline-none transition-all" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="cancelData" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="applyData" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-lg shadow-amber-600/20 transition-all">Apply Data</button>
        </div>
    </Modal>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['update:show', 'save', 'cancel']);

const isPreviousEmployerModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const manualCompData = ref({
    previousEmployer: {
        name: '',
        tin: '',
        address: '',
        zipCode: '',
        financials: {
            gross: 0,
            taxable: 0,
            nonTaxable: 0,
            additionalExclusion: 0,
            thirteenthMonth: 0,
            deMinimis: 0,
            taxWithheld: 0
        }
    }
});

// Sync data when modal opens
watch(() => props.show, (newVal) => {
    if (newVal && props.data?.previousEmployer) {
        manualCompData.value.previousEmployer = JSON.parse(JSON.stringify(props.data.previousEmployer));
    }
});

const applyData = () => {
    emit('save', JSON.parse(JSON.stringify(manualCompData.value.previousEmployer)));
    isPreviousEmployerModalVisible.value = false;
};

const cancelData = () => {
    isPreviousEmployerModalVisible.value = false;
    emit('cancel');
};
</script>