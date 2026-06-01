<template>
    <Modal v-model:show="isPayrollConfigModalVisible" dialogClass="max-w-2xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-info-circle text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Edit Payroll Configuration
            </h3>
            <button type="button" @click="isPayrollConfigModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-6 text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Paygroup -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Paygroup</label>
                    <select v-model="payrollConfigForm.idpaygrp" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in data.options.paygrp" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                    </select>
                </div>

                <!-- CBA Status -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">CBA Status</label>
                    <select v-model="payrollConfigForm.cba" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in ['Non Member', 'Member', 'Agency Paying', 'Confi', 'Officer']" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                </div>

                <!-- Days in a Month -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Days in a Month</label>
                    <input v-model="payrollConfigForm.daysmonth" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Release Through -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Release Through</label>
                    <select v-model="payrollConfigForm.payrelease" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in ['Bank', 'Cash']" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                </div>

                <!-- Remaining Period -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Remaining Period</label>
                    <input v-model="payrollConfigForm.remaining_period" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                </div>

                <!-- Service Charge Toggle -->
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-1">Service Charge</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Enable service charge benefits.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" v-model="payrollConfigForm.sc_stat" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-cyan-600"></div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <!-- Absences -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Absences</label>
                    <select v-model="payrollConfigForm.idabsences" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in data.options.paytypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                    </select>
                </div>

                    <!-- Lates -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Lates</label>
                    <select v-model="payrollConfigForm.idlates" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in data.options.paytypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                    </select>
                </div>
                
                <!-- Undertime -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Undertime</label>
                    <select v-model="payrollConfigForm.idundertime" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                        <option v-for="opt in data.options.paytypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isPayrollConfigModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="savePayrollConfig" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { useEmployeesDetails } from "../../../script/useEmployeesDetails";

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

const { handleUpdateDetails } = useEmployeesDetails();

const emit = defineEmits(['update:show', 'success']);

const isPayrollConfigModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const payrollConfigForm = ref({
    idpaygrp: 2,
    cba: 'Non Member',
    daysmonth: '26',
    payrelease: 'Bank',
    remaining_period: '0',
    sc_stat: false,
    idabsences: '1',
    idlates: '1',
    idundertime: '1'
});

// Sync data when modal opens
watch(() => props.show, (newVal) => {
    if (newVal && props.data.employee) {
        payrollConfigForm.value = { ...props.data.employee };
    }
});

const savePayrollConfig = async () => {
    
    const payload = { 
        ...props.data.employee, ...payrollConfigForm.value, type: 'compensation' 
    };
        
    await handleUpdateDetails(payload, {
        successMessage: 'Payroll configuration updated successfully',
        errorMessage: 'Failed to update payroll configuration',
        onSuccess: () => {
            isPayrollConfigModalVisible.value = false;
            emit('success');
        }
    });
};
</script>