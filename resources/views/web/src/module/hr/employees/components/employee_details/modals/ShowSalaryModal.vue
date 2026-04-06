<template>
    <Modal v-model:show="modalShow"
        :dialogClass="`${currentModalView === 'history' ? 'max-w-2xl' : 'max-w-sm'} transition-all duration-300 ease-in-out`">
        <Transition name="view-transition" mode="out-in">
            <!-- View: Security Check -->
            <div v-if="currentModalView === 'verify'" key="verify" class="px-6 py-8 text-center">
                <div
                    class="w-16 h-16 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center mx-auto mb-4 text-amber-600">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                        <i class="fa fa-lock text-amber-600 dark:text-amber-400"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Security Verification</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Sensitive data access requires your
                    administrative password.</p>

                <div class="space-y-4">
                    <div class="relative">
                        <input v-model="verificationPassword" type="password" placeholder="Enter password"
                            class="w-full px-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all text-center font-mono"
                            :class="formErrors.password ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-emerald-500'"
                            @keyup.enter.prevent="verifyPassword" @input="formErrors.password = ''">
                        <p v-if="formErrors.password" class="text-[10px] text-red-500 mt-1 font-bold">{{
                            formErrors.password }}</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button"
                            @click="modalShow = false; verificationPassword = ''; clearErrors();"
                            :disabled="isVerifying"
                            class="flex-1 px-4 py-3 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border border-slate-200 dark:border-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Cancel
                        </button>
                        <button type="button" @click="verifyPassword" :disabled="isVerifying"
                            class="flex-1 px-4 py-3 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                            <i v-if="isVerifying" class="fa fa-spinner animate-spin"></i>
                            <span>{{ isVerifying ? 'Verifying...' : 'Verify' }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- View: Salary History -->
            <div v-else-if="currentModalView === 'history'" key="history">
                <div
                    class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa fa-history text-amber-600 dark:text-amber-400"></i>
                        </div>
                        Salary History
                    </h3>
                    <button type="button" @click="currentModalView = 'update'"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-100 dark:border-cyan-800/50 hover:bg-cyan-100 transition-all">
                        <i class="fa fa-plus"></i>
                        Add Entry
                    </button>
                </div>

                <div class="px-6 py-6 max-h-[60vh] overflow-y-auto">
                    <div class="space-y-3">
                        <div v-for="(history, index) in salaryHistory" :key="index"
                            class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold transition-colors"
                                    :class="history.status === 'Current' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600' : history.status === 'Pending' ? 'bg-amber-100 dark:bg-amber-900/30 text-amber-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-400'">
                                    ₱
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ history.amount }}</p>
                                    <p
                                        class="text-xs text-slate-500 dark:text-slate-400 group-hover:text-slate-600 transition-colors">
                                        {{ history.type }} • {{ history.date }}</p>
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-lg text-[10px] font-bold tracking-wider uppercase inline-flex items-center gap-1"
                                :class="history.status === 'Current' ? 'bg-emerald-500/10 text-emerald-600' : history.status === 'Pending' ? 'bg-amber-500/10 text-amber-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-400'">
                                <span v-if="history.status === 'Current'"
                                    class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span v-else-if="history.status === 'Pending'"
                                    class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                {{ history.status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end bg-slate-50/50 dark:bg-slate-800/50">
                    <button type="button" @click="modalShow = false"
                        class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Close</button>
                </div>
            </div>

            <!-- View: Update Salary -->
            <div v-else-if="currentModalView === 'update'" key="update">
                <div
                    class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fa fa-arrow-up text-cyan-500"></i>
                        New Salary Record
                    </h3>
                    <button type="button" @click="currentModalView = 'history'"
                        class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <div class="px-6 py-6 space-y-5">
                    <div>
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">New
                            Base Salary</label>
                        <div class="relative flex items-center w-full">
                            <span class="absolute left-4 z-10 text-slate-400 font-bold pointer-events-none">₱</span>
                            <InputNumber v-model="newSalaryData.amount" inputId="decimal" mode="decimal" locale="en-US"
                                :minFractionDigits="2" :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                :inputClass="['w-full pl-9 pr-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all', formErrors.amount ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-500']"
                                @input="formErrors.amount = ''" />
                        </div>
                        <p v-if="formErrors.amount" class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{
                            formErrors.amount }}</p>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Effective
                            Date</label>
                        <input v-model="newSalaryData.effectiveDate" type="date"
                            class="w-full px-4 py-3 rounded-xl border bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none transition-all"
                            :class="formErrors.effectiveDate ? 'border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-500'"
                            @input="formErrors.effectiveDate = ''">
                        <p v-if="formErrors.effectiveDate" class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{
                            formErrors.effectiveDate }}</p>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Update
                            Type</label>
                        <select v-model="newSalaryData.type"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 outline-none transition-all appearance-none cursor-pointer">
                            <option>Annual Increase</option>
                            <option>Performance Adjustment</option>
                            <option>Promotion</option>
                            <option>Regularization</option>
                            <option>Market Adjustment</option>
                        </select>
                    </div>
                </div>

                <div
                    class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex flex-col gap-3 bg-slate-50/50 dark:bg-slate-800/50">
                    <p v-if="formErrors.general" class="text-xs text-red-500 font-bold text-center mb-1">{{
                        formErrors.general }}</p>
                    <div class="flex items-center justify-end gap-3">
                        <button type="button" @click="currentModalView = 'history'; clearErrors();"
                            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Back</button>
                        <button type="button" @click="submitSalaryUpdate"
                            class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/20 transition-all">Save
                            Record</button>
                    </div>
                </div>
            </div>
        </Transition>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useApiRequest } from '../../../script/useApiRequest';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isVerified: {
        type: Boolean,
        default: false
    },
    pendingAction: {
        type: String,
        default: ''
    },
    modalView: {
        type: String,
        default: 'history'
    },
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'verified', 'salary-updated']);

const route = useRoute();
const apiRequest = useApiRequest();
const modalShow = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const currentModalView = ref(props.modalView);
const verificationPassword = ref('');
const isVerifying = ref(false);
const salaryHistory = ref([]);

watch(() => props.modalView, (newVal) => {
    currentModalView.value = newVal;
});

const newSalaryData = ref({
    amount: null,
    effectiveDate: null,
    type: 'Annual Increase'
});
const formErrors = ref({});

const clearErrors = () => {
    formErrors.value = {};
};
const verifyPassword = async () => {
    clearErrors();
    if (!verificationPassword.value) {
        formErrors.value.password = 'Password is required';
        return;
    }
    isVerifying.value = true;
    try {
        const res = await apiRequest.showSalary({
            empid: route.query.empid,
            password: verificationPassword.value,
        });

        if (res?.salary !== undefined) {
            verificationPassword.value = '';

            // Populate real salary history from API
            if (res.salary_history?.data?.length) {
                salaryHistory.value = res.salary_history.data.map(h => {
                    const cleanAmount = String(h.amount).replace(/[^0-9.]/g, '');
                    const amountNum = parseFloat(cleanAmount);
                    
                    return {
                        amount: !isNaN(amountNum) 
                            ? '₱' + amountNum.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                            : '₱' + String(h.amount),
                        date: h.effective_date,
                        type: h.type_name ?? h.stat_str,
                        status: h.status === 1 ? 'Current' : h.status === 2 ? 'Pending' : 'Past',
                    };
                });
            }

            emit('verified', res.salary);

            if (props.pendingAction === 'history') {
                currentModalView.value = 'history';
            } else {
                modalShow.value = false;
            }
        } else {
            formErrors.value.password = res?.message ?? 'Invalid password. Please try again.';
        }
    } catch (e) {
        const msg = e?.response?.data?.message ?? e?.message ?? 'Incorrect password or an error occurred.';
        formErrors.value.password = msg;
    } finally {
        isVerifying.value = false;
    }
};

const submitSalaryUpdate = () => {
    formErrors.value = {};

    if (!newSalaryData.value.amount || newSalaryData.value.amount <= 0) {
        formErrors.value.amount = 'Please enter a valid amount';
        return;
    }

    if (!newSalaryData.value.effectiveDate) {
        formErrors.value.effectiveDate = 'Please select an effective date';
        return;
    }

    emit('salary-updated', {
        ...newSalaryData.value
    });

    modalShow.value = false;
};
</script>

<style scoped>
.view-transition-enter-active,
.view-transition-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.view-transition-enter-from {
    opacity: 0;
    transform: translateY(10px) scale(0.98);
}

.view-transition-leave-to {
    opacity: 0;
    transform: translateY(-10px) scale(0.98);
}

.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.3s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}
</style>
