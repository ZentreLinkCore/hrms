<template>
    <Modal v-model:show="isManualCompModalVisible" dialogClass="max-w-2xl transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-edit text-amber-500"></i>
                Manual Processing Settings
            </h3>
            <button type="button" @click="isManualCompModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-6 text-left">
            <!-- Tax Section -->
            <div class="p-5 rounded-2xl bg-slate-900 text-white shadow-xl">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-3 bg-cyan-400 rounded-full"></span>
                        Internal Revenue (Tax)
                    </h4>
                    <select v-model="manualCompData.ir.type" class="bg-white/10 border border-white/20 rounded-lg px-2 py-1 text-[10px] font-bold outline-none focus:ring-1 focus:ring-cyan-400 cursor-pointer">
                        <option class="bg-slate-900">Table-Based</option>
                        <option class="bg-slate-900">Fixed Amount</option>
                        <option class="bg-slate-900">Exempted</option>
                    </select>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-2">Deduction Period</p>
                        <div class="flex gap-2">
                            <button v-for="p in ['1H', '2H']" :key="p" @click="togglePeriod(manualCompData.ir.periods, p)"
                                class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all border"
                                :class="manualCompData.ir.periods.includes(p) ? 'bg-cyan-500 border-cyan-400 text-white' : 'bg-white/5 border-white/10 text-slate-400 hover:bg-white/10'">
                                {{ p }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statutory Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="(cfg, key) in { sss: 'SSS', pagibig: 'Pag-ibig', philhealth: 'Philhealth' }" :key="key" 
                    class="p-4 rounded-2xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 hover:border-slate-200 dark:hover:border-slate-700 transition-all">
                    <div class="flex flex-col gap-2 mb-3">
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">{{ cfg }}</h4>
                        <select v-model="manualCompData[key].mode" class="w-full text-[10px] font-bold px-2 py-1.5 rounded bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 outline-none focus:ring-1 focus:ring-amber-500 transition-all cursor-pointer appearance-none">
                            <option>Default</option>
                            <option>Actual</option>
                            <option>Custom</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    
                    <div class="space-y-3 pt-2 border-t border-slate-100 dark:border-slate-700/50">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5">Period</p>
                            <div class="flex gap-1.5">
                                <button v-for="p in ['1H', '2H']" :key="p" @click="togglePeriod(manualCompData[key].periods, p)"
                                    class="flex-1 py-1 rounded text-[10px] font-bold transition-all border"
                                    :class="manualCompData[key].periods.includes(p) ? 'bg-slate-900 dark:bg-slate-700 border-slate-900 dark:border-slate-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50'">
                                    {{ p }}
                                </button>
                            </div>
                        </div>
                        <div :class="{ 'opacity-50 pointer-events-none transition-opacity': manualCompData[key].mode === 'Default' }">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">{{ cfg === 'Pag-ibig' ? 'Pag-IBIG' : cfg }} Amount</p>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                                <InputNumber v-model="manualCompData[key].amount" inputId="decimal" mode="decimal" locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" 
                                    :unstyled="true" placeholder="0.00"
                                    :pt="{ root: { class: 'w-full' } }"
                                    inputClass="w-full pl-6 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-amber-500 outline-none transition-all" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous Employer Toggle Section -->
            <div class="p-5 rounded-2xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 mt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-1">Previous Employer</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Include payroll data from a previous employer for tax consolidation.</p>
                    </div>
                    <div class="flex gap-1 bg-white dark:bg-slate-800 p-1 rounded-lg border border-slate-200 dark:border-slate-700">
                        <button v-for="opt in [{label: 'No', value: false}, {label: 'Yes', value: true}]" :key="opt.label"
                            @click="manualCompData.previousEmployer.hasPrevious = opt.value"
                            class="px-4 py-1.5 rounded-md text-[10px] font-bold transition-all"
                            :class="manualCompData.previousEmployer.hasPrevious === opt.value ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-400 hover:text-slate-600'">
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isManualCompModalVisible = false" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveChanges" class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-lg shadow-amber-600/20 transition-all">Save Changes</button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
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

const emit = defineEmits(['update:show', 'save', 'open-previous-employer']);

const isManualCompModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const manualCompData = ref({
    ir: { type: 'Table-Based', periods: ['1H', '2H'] },
    sss: { mode: 'Default', periods: ['1H', '2H'], amount: 0 },
    pagibig: { mode: 'Default', periods: ['1H', '2H'], amount: 0 },
    philhealth: { mode: 'Default', periods: ['1H', '2H'], amount: 0 },
    previousEmployer: { hasPrevious: false }
});

const GOVTYPE_MAP = {
    'Default': 1,
    'Actual': 2,
    'Custom': 3,
    'Manual': 4
};

// Sync data when modal opens
watch(() => props.show, (newVal) => {
    if (newVal && props.data?.employee) {
        const emp = props.data.employee;
        manualCompData.value = {
            ir: {
                type: emp.internal_revenue || 'Table-Based',
                periods: Array.isArray(emp.internal_revenue_type_arr)
                    ? emp.internal_revenue_type_arr.map(p => p + 'H')
                    : ['1H', '2H']
            },
            sss: {
                mode: emp.sss_type || 'Default',
                periods: Array.isArray(emp.sss_type_arr)
                    ? emp.sss_type_arr.map(p => p + 'H')
                    : ['1H', '2H'],
                amount: Number(emp.sss_amount || 0)
            },
            pagibig: {
                mode: emp.ibig_type || 'Default',
                periods: Array.isArray(emp.ibig_type_arr)
                    ? emp.ibig_type_arr.map(p => p + 'H')
                    : ['1H', '2H'],
                amount: Number(emp.ibig_amount || 0)
            },
            philhealth: {
                mode: emp.philhealth_type || 'Default',
                periods: Array.isArray(emp.philhealth_type_arr)
                    ? emp.philhealth_type_arr.map(p => p + 'H')
                    : ['1H', '2H'],
                amount: Number(emp.philhealth_amount || 0)
            },
            previousEmployer: {
                hasPrevious: emp.prev_employer ? true : false
            }
        };
    }
});

// Watch for previous employer toggle
watch(() => manualCompData.value.previousEmployer.hasPrevious, (newVal) => {
    if (newVal) {
        emit('open-previous-employer');
    }
});

// Helper to toggle periods
const togglePeriod = (periods, p) => {
    const index = periods.indexOf(p);
    if (index > -1) {
        periods.splice(index, 1);
    } else {
        periods.push(p);
    }
};

const saveChanges = () => {
    const sss_type_id = GOVTYPE_MAP[manualCompData.value.sss.mode] || 1;
    const ibig_type_id = GOVTYPE_MAP[manualCompData.value.pagibig.mode] || 1;
    const philhealth_type_id = GOVTYPE_MAP[manualCompData.value.philhealth.mode] || 1;

    emit('save', {
        id: props.data.employee.id,
        sss_type_id,
        sss_type_arr: manualCompData.value.sss.periods.map(p => p === '1H' ? 1 : 2),
        sss_amount: manualCompData.value.sss.amount,
        
        ibig_type_id,
        ibig_type_arr: manualCompData.value.pagibig.periods.map(p => p === '1H' ? 1 : 2),
        ibig_amount: manualCompData.value.pagibig.amount,
        
        philhealth_type_id,
        philhealth_type_arr: manualCompData.value.philhealth.periods.map(p => p === '1H' ? 1 : 2),
        philhealth_amount: manualCompData.value.philhealth.amount,

        internal_revenue: manualCompData.value.ir.type,
        internal_revenue_type_arr: manualCompData.value.ir.periods.map(p => p === '1H' ? 1 : 2),

        type: 'configuration'
    });
    isManualCompModalVisible.value = false;
};
</script>