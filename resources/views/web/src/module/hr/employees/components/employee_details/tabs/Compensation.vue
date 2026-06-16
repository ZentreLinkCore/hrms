<template>
    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <i class="fa fa-money-bill-wave text-emerald-600 dark:text-emerald-400"></i>
                    </div>
                    Compensation Details
                </h2>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                    <i class="fa fa-lock"></i>
                    Confidential Information
                </span>
            </div>

            <!-- Salary Card -->
            <div
                class="bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-2xl p-6 mb-6 text-white shadow-lg shadow-emerald-500/20">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-emerald-100 text-sm font-medium">Base Monthly Salary</p>
                    <div class="flex gap-2">
                        <button @click="openHistoryModal"
                            class="text-[10px] bg-white/10 hover:bg-white/20 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                            <i class="fa fa-history"></i>
                            History
                        </button>
                        <button @click="toggleInlineSalary"
                            class="text-[10px] bg-white/20 hover:bg-white/30 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                            <i v-if="!isSalaryVisible" class="fa fa-eye"></i>
                            <i v-else class="fa fa-eye-slash"></i>
                            {{ isSalaryVisible ? 'Hide' : 'Show' }}
                        </button>
                    </div>
                </div>
                <p class="text-4xl font-bold mb-4 font-mono tracking-tight">
                    {{ isSalaryVisible ? revealedSalary : '••••••••••' }}
                </p>
                <div class="flex items-center gap-4 text-xs text-emerald-100 font-medium">
                    <span class="bg-white/10 px-2.5 py-1 rounded-lg">Effective: {{ isSalaryVisible ?
                        revealedEffectiveDate : 'MMM DD, YYYY' }}</span>
                    <span>•</span>
                    <span>Monthly</span>
                </div>
            </div>

            <!-- Payroll Configuration -->
            <div class="flex items-center justify-between mb-4">
                <h3
                    class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                    Payroll Configuration
                </h3>
                <button @click="openPayrollConfigModal"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 hover:bg-cyan-100 transition-all border border-cyan-100 dark:border-cyan-800/50">
                    <i class="fa fa-pencil-alt"></i>
                    Edit
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Days in a Month</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.daysmonth ||
                        '26.0833' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Paygroup</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.paygrp ||
                        'Monthlies' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Release Through</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.payrelease ||
                        'Bank' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        CBA</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.cba ||
                        'Non-Member' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Remaining Period</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.remaining_period
                        || '0' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Service Charge</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.sc_stat ? 'Yes' :
                        'No' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Absences</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.absences || 'N/A'
                    }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Lates</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.lates || 'N/A' }}
                    </p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Undertime</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.undertime || 'N/A'
                    }}</p>
                </div>
            </div>
        </div>

        <!-- Manual Compensation & Allowances Group -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Allowances & Benefits -->
            <div class="space-y-6">
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h3
                            class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                            Monthly Allowances
                        </h3>
                        <button @click="openAllowanceModal"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 transition-all border border-emerald-100 dark:border-emerald-800/50">
                            <i class="fa fa-pencil-alt"></i>
                            Edit
                        </button>
                    </div>

                    <div class="space-y-3 max-h-[305px] overflow-y-auto pr-1">
                        <div v-for="(allowance, index) in manualAllowances" :key="index"
                            class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 hover:shadow-md transition-all">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ allowance.type }}</p>
                                    <span
                                        class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase">
                                        {{ allowance.method }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                                        ₱{{ allowance.amount.toLocaleString(undefined, {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }) }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div v-for="p in ['1H', '2H']" :key="p"
                                        class="flex items-center gap-1.5 opacity-50 transition-opacity"
                                        :class="{ 'opacity-100': allowance.period.includes(p) }">
                                        <div class="w-1.5 h-1.5 rounded-full"
                                            :class="allowance.period.includes(p) ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-slate-300 dark:bg-slate-700'">
                                        </div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider"
                                            :class="allowance.period.includes(p) ? 'text-slate-700 dark:text-slate-300' : 'text-slate-400 font-medium'">
                                            {{ p }} Deduction
                                        </span>
                                    </div>
                                </div>
                                <span v-if="allowance.period.length === 0"
                                    class="text-[10px] font-bold text-slate-400 italic">No deduction set</span>
                            </div>
                        </div>

                        <div v-if="manualAllowances.length === 0"
                            class="py-12 text-center border-2 border-dashed border-slate-100 dark:border-slate-800 rounded-2xl">
                            <p class="text-xs font-medium text-slate-400">No allowances added yet.</p>
                        </div>
                    </div>

                    <div class="mt-auto pt-6">
                        <h3
                            class="text-sm font-bold text-slate-900 dark:text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                            Benefits Package
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="benefit in employeeDetails.compensation.benefits" :key="benefit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-cyan-50 dark:bg-cyan-900/20 text-cyan-700 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-800/50">
                                <i class="fa fa-check"></i>
                                {{ benefit }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manual Settings (SSS, Pagibig, Philhealth) -->
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3
                        class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                        Manual Processing Settings
                    </h3>
                    <button @click="openManualCompModal"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-amber-600 bg-amber-50 dark:bg-amber-900/20 hover:bg-amber-100 transition-all border border-amber-100 dark:border-amber-800/50">
                        <i class="fa fa-pencil-alt"></i>
                        Edit
                    </button>
                </div>
                <div class="space-y-4">
                    <div v-for="tag in ['SSS', 'Pag-ibig', 'Philhealth']" :key="tag"
                        class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between items-start mb-3">
                            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ tag }}</p>
                            <span
                                class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400">Default</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Period</p>
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">No Deduction</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Amount</p>
                                <p class="text-xs font-bold text-slate-900 dark:text-white">₱0.00</p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="p-4 rounded-xl bg-slate-900 dark:bg-slate-900/50 border border-slate-800 text-white shadow-xl">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-xs font-bold">Internal Revenue</p>
                            <span
                                class="text-[10px] font-bold px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-300">Table-Based</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Deduction Period:</span>
                                <span class="font-semibold">Is Deducted</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Previous Employer:</span>
                                <span class="font-semibold text-emerald-400">Yes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banking Information Footer -->
        <div
            class="bg-gradient-to-r from-slate-50 to-white dark:from-slate-700/30 dark:to-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <h3
                class="text-sm font-bold text-slate-900 dark:text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                <i class="fa fa-credit-card text-cyan-500"></i>
                Banking Information
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                        <i class="fa fa-university text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Primary Bank
                        </p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ data.banktype }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="fa fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Account Number</p>
                            <button @click="toggleBankAccount"
                                class="cursor-pointer text-slate-400 hover:text-cyan-500 transition-colors"
                                :title="isBankAccVisible ? 'Hide account number' : 'Show account number'">
                                <i :class="isBankAccVisible ? 'fa fa-eye' : 'fa fa-eye-slash'" class="text-xs"></i>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono tracking-widest">
                            {{ isBankAccVisible ? data.bank_acc_no :
                                maskAccountNumber(data.bank_acc_no) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ShowSalary :data="data" v-model:show="isPasswordModalVisible" :is-verified="isVerified"
        :pending-action="pendingAction" :modal-view="modalView" @verified="handleSalaryVerified"
        @salary-updated="$emit('success')" />

    <Allowance v-model:show="showAllowanceModal" :allowances="manualAllowances" @save="handleAllowanceSave" />

    <ManualProcessingSettings v-model:show="isManualCompModalVisible" @save="handleManualCompSave"
        @open-previous-employer="isPreviousEmployerModalVisible = true" />

    <PreviousEmployer v-model:show="isPreviousEmployerModalVisible" :data="manualCompData"
        @save="handlePreviousEmployerSave" @cancel="handlePreviousEmployerCancel" />

    <PayrollConfiguration v-model:show="isPayrollConfigModalVisible" :data="data" @success="$emit('success')" />
</template>

<script setup>
import { ref, computed } from 'vue';
import ShowSalary from '../modals/ShowSalaryModal.vue';
import Allowance from '../modals/AllowanceModal.vue';
import ManualProcessingSettings from '../modals/ManualProcessingSettingsModal.vue';
import PreviousEmployer from '../modals/PreviousEmployerModal.vue';
import PayrollConfiguration from '../modals/PayrollConfigurationModal.vue';

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['success']);

const isBankAccVisible = ref(false);
const isSalaryVisible = ref(false);
const isVerified = ref(false);
const revealedSalary = ref(null);
const revealedEffectiveDate = ref(null);
const pendingAction = ref(null);
const modalView = ref('verify');
const isPasswordModalVisible = ref(false);
const showAllowanceModal = ref(false);
const isManualCompModalVisible = ref(false);
const isPreviousEmployerModalVisible = ref(false);
const isPayrollConfigModalVisible = ref(false);
const manualCompData = ref({
    previousEmployer: {
        hasPrevious: false, financials: {}
    }
});
const payrollConfigData = ref({
    paygroup: 'Monthlies',
    cba_status: 'Non Member',
    days_in_a_month: '26',
    release_through: 'Bank',
    remaining_period: '0',
    sc_stat: false,
    absences: '0',
    lates: '0',
    undertime: '0'
});
const manualBenefits = ref(['Health Insurance', 'Life Insurance', 'Retirement Plan', 'Stock Options']);

const toggleBankAccount = () => {
    if (!isVerified.value && !isBankAccVisible.value) {
        pendingAction.value = 'bank';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isBankAccVisible.value = !isBankAccVisible.value;
    }
};

const maskAccountNumber = (accountNumber) => {
    if (!accountNumber) return 'N/A';
    const visibleDigits = 4;
    const maskedPart = '*'.repeat(accountNumber.length - visibleDigits);
    return maskedPart + accountNumber.slice(-visibleDigits);
};

const toggleInlineSalary = () => {
    if (!isVerified.value && !isSalaryVisible.value) {
        pendingAction.value = 'toggle';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isSalaryVisible.value = !isSalaryVisible.value;
    }
}

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

const manualAllowances = ref([
    { type: 'Transportation', method: 'Fixed', amount: 3000, period: ['1H', '2H'] },
    { type: 'Meal', method: 'Fixed', amount: 2500, period: ['1H'] },
    { type: 'Communication', method: 'Fixed', amount: 1500, period: ['2H'] }
]);

const clearErrors = () => {
    // Logic to clear errors if any
};

const handleSalaryVerified = (salary, effectiveDate) => {
    isVerified.value = true;
    revealedSalary.value = salary;
    revealedEffectiveDate.value = effectiveDate;

    if (pendingAction.value === 'bank') {
        isBankAccVisible.value = true;
    } else {
        isSalaryVisible.value = true;
    }
};

const openHistoryModal = () => {
    if (!isVerified.value) {
        pendingAction.value = 'history';
        modalView.value = 'verify';
    } else {
        modalView.value = 'history';
    }
    isPasswordModalVisible.value = true;
};

const openPayrollConfigModal = () => {
    isPayrollConfigModalVisible.value = true;
};

const handlePayrollConfigSave = (data) => {
    payrollConfigData.value = data;
};

const openAllowanceModal = () => {
    showAllowanceModal.value = true;
};

const handleAllowanceSave = ({ allowances, benefits }) => {
    manualAllowances.value = allowances;
    manualBenefits.value = benefits;
    
    console.log('Updated Allowances:', allowances);
    console.log('Updated Benefits:', benefits);
};

const openManualCompModal = () => {
    isManualCompModalVisible.value = true;
};

const handleManualCompSave = (data) => {
    manualCompData.value = data;
};

const handlePreviousEmployerSave = (data) => {
    manualCompData.value.previousEmployer = {
        ...manualCompData.value.previousEmployer,
        ...data,
        hasPrevious: true
    };
};

const handlePreviousEmployerCancel = () => {
    manualCompData.value.previousEmployer.hasPrevious = false;
};

const employeeDetails = computed(() => {
    return {
        compensation: {
            baseSalary: '₱85,000.00',
            salaryGrade: 'Grade 7',
            payFrequency: 'Semi-monthly',
            bankName: 'BDO Unibank',
            bankAccount: '****-****-1234',
            allowances: manualAllowances.value.map(a => ({
                type: a.type,
                method: a.method,
                amount: typeof a.amount === 'number' ? '₱' + a.amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : a.amount,
                period: a.period.length > 0 ? a.period.join(', ') : 'No Deduction'
            })),
            benefits: manualBenefits.value,
        },
    }
});
</script>