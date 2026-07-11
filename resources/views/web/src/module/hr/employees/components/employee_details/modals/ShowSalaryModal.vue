<style scoped>
.view-transition-enter-active,
.view-transition-leave-active {
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.view-transition-enter-from {
    opacity: 0;
    transform: translateY(8px) scale(0.99);
}

.view-transition-leave-to {
    opacity: 0;
    transform: translateY(-8px) scale(0.99);
}
</style>

<template>
    <Modal :show="modalShow" @update:show="(val) => !isVerifying && (modalShow = val)"
        :dialogClass="`${currentModalView === 'history' ? 'max-w-2xl' : 'max-w-sm'} w-full transition-all duration-300 ease-in-out`">

        <Transition name="view-transition" mode="out-in">

            <!-- ── View: Security Verification ─────────────────────────── -->
            <div v-if="currentModalView === 'verify'" key="verify" class="overflow-hidden rounded-2xl">
                <!-- Header -->
                <div class="px-6 pt-6 pb-5 text-center border-b border-slate-100 dark:border-slate-700/60">
                    <div
                        class="w-14 h-14 rounded-2xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center mx-auto mb-4 ring-4 ring-amber-100/60 dark:ring-amber-900/20">
                        <i class="fa fa-lock text-xl text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Security Verification</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                        Sensitive data access requires your administrative password.
                    </p>
                </div>

                <!-- Body -->
                <div class="px-6 py-5 space-y-3">
                    <div class="relative">
                        <input v-model="verificationPassword" :type="showPassword ? 'text' : 'password'"
                            placeholder="Enter password"
                            class="w-full pl-4 pr-10 py-3 rounded-xl border text-sm bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all font-mono tracking-widest"
                            :class="formErrors.password
                                ? 'border-red-400 dark:border-red-500 focus:ring-2 focus:ring-red-500/20'
                                : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400'"
                            @keyup.enter.prevent="verifyPassword" @input="formErrors.password = ''" />
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                            <i :class="showPassword ? 'fa fa-eye-slash' : 'fa fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                    <Transition enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0">
                        <p v-if="formErrors.password"
                            class="text-[11px] text-red-500 mt-1.5 flex items-center gap-1">
                            <i class="fa fa-exclamation-circle text-[10px]"></i>{{ formErrors.password }}
                        </p>
                    </Transition>
                </div>

                <!-- Footer -->
                <div class="px-6 pb-6 flex gap-2.5">
                    <button type="button" @click="modalShow = false; verificationPassword = ''; clearErrors();"
                        :disabled="isVerifying"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        Cancel
                    </button>
                    <button type="button" @click="verifyPassword" :disabled="isVerifying || !verificationPassword"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 shadow-md shadow-amber-500/20 transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                        <i v-if="isVerifying" class="fa fa-spinner animate-spin text-xs"></i>
                        <i v-else class="fa fa-unlock text-xs"></i>
                        <span>{{ isVerifying ? 'Verifying...' : 'Verify Access' }}</span>
                    </button>
                </div>
            </div>

            <!-- ── View: Salary History ─────────────────────────────────── -->
            <div v-else-if="currentModalView === 'history'" key="history" class="overflow-hidden rounded-2xl flex flex-col max-h-[80vh]">
                <!-- Header -->
                <div class="flex-shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-slate-50/80 dark:bg-slate-800/40">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center">
                            <i class="fa fa-history text-amber-600 dark:text-amber-400 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Salary History
                            </h3>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">
                                {{ pagination.total }} record{{ pagination.total !== 1 ? 's' : '' }}
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="currentModalView = 'update'"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-cyan-600 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-200 dark:border-cyan-800/50 hover:bg-cyan-100 dark:hover:bg-cyan-900/40 transition-all">
                        <i class="fa fa-plus text-[10px]"></i> Add Entry
                    </button>
                </div>

                <!-- Search & Filters -->
                <div class="flex-shrink-0 px-6 py-3 border-b border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-900 flex gap-2">
                    <div class="relative flex-1">
                        <input v-model="searchQuery" type="text" placeholder="Search amount, date, type..."
                            class="w-full pl-9 pr-8 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400"
                            @input="handleSearchInput" />
                        <i class="fa fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px]"></i>
                        <button v-if="searchQuery" type="button" @click="clearSearch"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                            <i class="fa fa-times text-[10px]"></i>
                        </button>
                    </div>
                    <div class="relative w-32 flex-shrink-0">
                        <select v-model="statusFilter" @change="handleFilterChange"
                            class="w-full pl-3 pr-8 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 appearance-none cursor-pointer">
                            <option value="">All Status</option>
                            <option value="1">Current</option>
                            <option value="2">Pending</option>
                            <option value="0">Past</option>
                        </select>
                        <i class="fa fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-[9px] pointer-events-none"></i>
                    </div>
                </div>

                <!-- List -->
                <div class="flex-1 min-h-0 overflow-y-auto px-6 py-4 space-y-2">

                    <!-- Refreshing state -->
                    <div v-if="isRefreshing" class="py-10 flex flex-col items-center gap-2 text-slate-400 dark:text-slate-500">
                        <i class="fa fa-spinner animate-spin text-xl"></i>
                        <p class="text-xs font-medium">Refreshing history...</p>
                    </div>

                    <!-- Empty state -->
                    <div v-else-if="!salaryHistory.length" class="py-12 flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center mb-3">
                            <i class="fa fa-file-invoice-dollar text-slate-300 dark:text-slate-600 text-xl"></i>
                        </div>
                        <p class="text-sm font-medium text-slate-400 dark:text-slate-500">No salary records found</p>
                    </div>

                    <template v-else>
                    <div v-for="(history, index) in salaryHistory" :key="index"
                        class="flex items-center justify-between p-4 rounded-xl border transition-all group" :class="{
                            'border-emerald-200 dark:border-emerald-800/40 bg-emerald-50/50 dark:bg-emerald-900/10': history.status === 'Current',
                            'border-amber-200 dark:border-amber-800/40 bg-amber-50/50 dark:bg-amber-900/10': history.status === 'Pending',
                            'border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-700/20': history.status === 'Past',
                        }">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold flex-shrink-0"
                                :class="{
                                    'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400': history.status === 'Current',
                                    'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400': history.status === 'Pending',
                                    'bg-slate-100 dark:bg-slate-700 text-slate-400': history.status === 'Past',
                                }">₱</div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ history.amount }}</p>
                                    <span v-if="history.type" 
                                        class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-semibold bg-slate-100 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 border border-slate-200/40 dark:border-slate-700/40">
                                        {{ history.type }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Effective: {{ history.date }}</p>
                            </div>
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider"
                            :class="{
                                'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400': history.status === 'Current',
                                'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400': history.status === 'Pending',
                                'bg-slate-100 dark:bg-slate-700 text-slate-400': history.status === 'Past',
                            }">
                            <span class="w-1.5 h-1.5 rounded-full" :class="{
                                'bg-emerald-500': history.status === 'Current',
                                'bg-amber-500 animate-pulse': history.status === 'Pending',
                                'bg-slate-300 dark:bg-slate-500': history.status === 'Past',
                            }"></span>
                            {{ history.status }}
                        </span>
                    </div>
                    </template>
                </div>

                <!-- Pagination Controls -->
                <div v-if="salaryHistory.length && pagination.lastPage > 1" 
                    class="flex-shrink-0 px-6 py-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-slate-50/40 dark:bg-slate-800/20">
                    <div class="text-[11px] text-slate-400 dark:text-slate-500">
                        Showing <span class="font-semibold text-slate-700 dark:text-slate-300">{{ pagination.from }}</span> to 
                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ pagination.to }}</span> of 
                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ pagination.total }}</span> records
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="refreshSalaryHistory(pagination.currentPage - 1)" 
                            :disabled="pagination.currentPage === 1 || isRefreshing"
                            class="w-7 h-7 rounded-lg flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/60 text-slate-500 dark:text-slate-400 transition-all disabled:opacity-40 disabled:hover:bg-transparent disabled:cursor-not-allowed">
                            <i class="fa fa-chevron-left text-[9px]"></i>
                        </button>
                        <button v-for="page in pagination.lastPage" :key="page" type="button"
                            @click="refreshSalaryHistory(page)" :disabled="isRefreshing"
                            class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-semibold transition-all"
                            :class="pagination.currentPage === page 
                                ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' 
                                : 'border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700/60'">
                            {{ page }}
                        </button>
                        <button type="button" @click="refreshSalaryHistory(pagination.currentPage + 1)" 
                            :disabled="pagination.currentPage === pagination.lastPage || isRefreshing"
                            class="w-7 h-7 rounded-lg flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/60 text-slate-500 dark:text-slate-400 transition-all disabled:opacity-40 disabled:hover:bg-transparent disabled:cursor-not-allowed">
                            <i class="fa fa-chevron-right text-[9px]"></i>
                        </button>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex-shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-800/40 flex justify-end">
                    <button type="button" @click="modalShow = false"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 transition-all">
                        Close
                    </button>
                </div>
            </div>

            <!-- ── View: Add Salary Record ──────────────────────────────── -->
            <div v-else-if="currentModalView === 'update'" key="update" class="overflow-hidden rounded-2xl">
                <!-- Header -->
                <div
                    class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-slate-50/80 dark:bg-slate-800/40">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-cyan-100 dark:bg-cyan-900/40 flex items-center justify-center">
                            <i class="fa fa-arrow-trend-up text-cyan-600 dark:text-cyan-400 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">New Salary Record
                            </h3>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Fill in the details below</p>
                        </div>
                    </div>
                    <button type="button" @click="currentModalView = 'history'; clearErrors();"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                        <i class="fa fa-times text-xs"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-5 space-y-4">
                    <!-- Amount -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">
                            New Base Salary
                        </label>
                        <div class="relative">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm pointer-events-none">₱</span>
                            <InputNumber v-model="newSalaryData.amount" inputId="salary-amount" mode="decimal"
                                locale="en-US" :minFractionDigits="2" :maxFractionDigits="2" :unstyled="true"
                                placeholder="0.00" :pt="{ root: { class: 'w-full' } }" :inputClass="[
                                    'w-full pl-9 pr-4 py-3 rounded-xl border text-sm bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all',
                                    formErrors.amount
                                        ? 'border-red-400 dark:border-red-500 focus:ring-2 focus:ring-red-500/20'
                                        : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-400/30 focus:border-cyan-400'
                                ]" @input="formErrors.amount = ''" />
                        </div>
                        <Transition enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0">
                            <p v-if="formErrors.amount" class="text-[11px] text-red-500 mt-1.5 flex items-center gap-1">
                                <i class="fa fa-exclamation-circle text-[10px]"></i>{{ formErrors.amount }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Effective Date -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">
                            Effective Date
                        </label>
                        <v-date-picker v-model:value="newSalaryData.effectiveDate" format="YYYY-MM-DD"
                            valueType="format" placeholder="Select date" class="w-full v-datepicker"
                            :inputClass="'w-full px-4 py-3 rounded-xl border text-sm bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all ' + (formErrors.effectiveDate
                                ? 'border-red-400 dark:border-red-500 focus:ring-2 focus:ring-red-500/20'
                                : 'border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-400/30 focus:border-cyan-400')" @change="formErrors.effectiveDate = ''" />
                        <Transition enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0">
                            <p v-if="formErrors.effectiveDate"
                                class="text-[11px] text-red-500 mt-1.5 flex items-center gap-1">
                                <i class="fa fa-exclamation-circle text-[10px]"></i>{{ formErrors.effectiveDate }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Update Type — select -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">
                            Adjustment Type
                        </label>
                        <select v-model="newSalaryData.type"
                            class="w-full px-4 py-3 rounded-xl border text-sm bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white outline-none transition-all appearance-none cursor-pointer border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-cyan-400/30 focus:border-cyan-400">
                            <option v-for="t in data.options.salary_adjustment_types" :key="t.id" :value="t.id">{{
                                t.name }}</option>
                        </select>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 pb-6 pt-2 space-y-3">
                    <Transition enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0">
                        <p v-if="formErrors.general"
                            class="text-xs text-red-500 font-semibold text-center flex items-center justify-center gap-1">
                            <i class="fa fa-exclamation-triangle text-[11px]"></i>{{ formErrors.general }}
                        </p>
                    </Transition>
                    <div class="flex gap-2.5">
                        <button type="button" @click="currentModalView = 'history'; clearErrors();"
                            class="flex-1 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                            Back
                        </button>
                        <button type="button" :disabled="isSubmitting" @click="submitSalaryUpdate"
                            class="flex-1 py-2.5 rounded-xl text-sm font-semibold text-white bg-cyan-500 hover:bg-cyan-600 shadow-md shadow-cyan-500/20 transition-all">
                            <i class="fa fa-check mr-1.5"></i> {{ isSubmitting ? 'Saving...' : 'Save Record' }}
                        </button>
                    </div>
                </div>
            </div>

        </Transition>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useEmployeesApi } from '../../../api/employees.api';
import Modal from '@/src/components/Modal.vue';
import { useEmployeesDetails } from "../../../composables/useEmployeesDetails";

const props = defineProps({
    data: { type: Object, required: true },
    isVerified: { type: Boolean, default: false },
    pendingAction: { type: String, default: '' },
    modalView: { type: String, default: 'history' },
    show: { type: Boolean, default: false },
});

const emit = defineEmits(['update:show', 'verified', 'salary-updated']);

const route = useRoute();
const apiRequest = useEmployeesApi();
const { handleUpdateDetails } = useEmployeesDetails();

const modalShow = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val),
});

const currentModalView     = ref(props.modalView);
const verificationPassword = ref('');
const verifiedPassword     = ref('');
const showPassword         = ref(false);
const isVerifying          = ref(false);
const isRefreshing         = ref(false);
const salaryHistory        = ref([]);
const formErrors           = ref({});
const isSubmitting         = ref(false);

const searchQuery = ref('');
const statusFilter = ref('');

const pagination = ref({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
});

const salaryTypes = [
    'Annual Increase',
    'Performance Adjustment',
    'Promotion',
    'Regularization',
    'Market Adjustment',
    'Other',
];

const newSalaryData = ref({
    amount: null,
    effectiveDate: null,
    type: 1,
});

// Sync modal view from parent + reset state on open
watch(modalShow, (val) => {
    if (val) {
        currentModalView.value = props.modalView;
        verificationPassword.value = '';
        showPassword.value = false;
        clearErrors();
        resetSalaryForm();
        resetPagination();
        searchQuery.value = '';
        statusFilter.value = '';
    } else {
        verifiedPassword.value = '';
    }
});

watch(() => props.modalView, (val) => {
    currentModalView.value = val;
});

const clearErrors = () => { formErrors.value = {}; };

const resetSalaryForm = () => {
    newSalaryData.value = { amount: null, effectiveDate: null, type: 1 };
};

const resetPagination = () => {
    pagination.value = {
        currentPage: 1,
        lastPage: 1,
        perPage: 10,
        total: 0,
        from: 0,
        to: 0,
    };
};

const formatAmount = (raw) => {
    const num = parseFloat(String(raw).replace(/[^0-9.]/g, ''));
    return isNaN(num)
        ? '₱' + raw
        : '₱' + num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const mapHistory = (data = []) => data.map(h => ({
    amount: formatAmount(h.amount),
    date:   h.effective_date,
    type:   h.type_name ?? h.stat_str,
    status: h.status === 1 ? 'Current' : h.status === 2 ? 'Pending' : 'Past',
}));

const refreshSalaryHistory = async (page = 1) => {
    if (!verifiedPassword.value) return;
    isRefreshing.value = true;
    try {
        const res = await apiRequest.showSalary({
            empid: route.query.empid,
            password: verifiedPassword.value,
            page: page,
            search: searchQuery.value || undefined,
            salary_status: statusFilter.value || undefined,
        });
        if (res?.salary_history) {
            salaryHistory.value = mapHistory(res.salary_history.data);
            pagination.value = {
                currentPage: res.salary_history.current_page ?? 1,
                lastPage: res.salary_history.last_page ?? 1,
                perPage: res.salary_history.per_page ?? 10,
                total: res.salary_history.total ?? 0,
                from: res.salary_history.from ?? 0,
                to: res.salary_history.to ?? 0,
            };
            emit('verified', res.salary, res.effective_date);
        }
    } finally {
        isRefreshing.value = false;
    }
};

const verifyPassword = async () => {
    clearErrors();

    if (!verificationPassword.value) {
        formErrors.value.password = 'Password is required.';
        return;
    }

    isVerifying.value = true;
    try {
        const res = await apiRequest.showSalary({
            empid: route.query.empid,
            password: verificationPassword.value,
            page: 1,
            search: searchQuery.value || undefined,
            status: statusFilter.value || undefined,
        });

        if (res?.salary !== undefined) {
            verifiedPassword.value     = verificationPassword.value;
            verificationPassword.value = '';
            showPassword.value         = false;

            salaryHistory.value = mapHistory(res.salary_history?.data ?? []);
            if (res?.salary_history) {
                pagination.value = {
                    currentPage: res.salary_history.current_page ?? 1,
                    lastPage: res.salary_history.last_page ?? 1,
                    perPage: res.salary_history.per_page ?? 10,
                    total: res.salary_history.total ?? 0,
                    from: res.salary_history.from ?? 0,
                    to: res.salary_history.to ?? 0,
                };
            }

            emit('verified', res.salary, res.effective_date);
            if (props.pendingAction === 'history') {
                currentModalView.value = 'history';
            } else {
                modalShow.value = false;
            }
        } else {
            formErrors.value.password = res?.message ?? 'Invalid password. Please try again.';
        }
    } catch (e) {
        formErrors.value.password = e?.response?.data?.message ?? e?.message ?? 'Incorrect password or an error occurred.';
    } finally {
        isVerifying.value = false;
    }
};

let searchDebounceTimeout = null;
const handleSearchInput = () => {
    if (searchDebounceTimeout) {
        clearTimeout(searchDebounceTimeout);
    }
    searchDebounceTimeout = setTimeout(() => {
        refreshSalaryHistory(1);
    }, 300);
};

const handleFilterChange = () => {
    refreshSalaryHistory(1);
};

const clearSearch = () => {
    searchQuery.value = '';
    refreshSalaryHistory(1);
};

const submitSalaryUpdate = async () => {
    if (isSubmitting.value) return;
    clearErrors();

    if (!newSalaryData.value.amount || newSalaryData.value.amount <= 0) {
        formErrors.value.amount = 'Please enter a valid salary amount.';
        return;
    }

    if (!newSalaryData.value.effectiveDate) {
        formErrors.value.effectiveDate = 'Please select an effective date.';
        return;
    }
    
    isSubmitting.value = true;
    try {
        const payload = {
            id: props.data.employee.id,
            amount: newSalaryData.value.amount,
            effective_date: newSalaryData.value.effectiveDate,
            adjustment_type_id: newSalaryData.value.type,
            type: 'salary_update',
        };
        
        await handleUpdateDetails(payload, {
            errorMessage: 'Failed to update employee salary',
            onSuccess: async () => {
                resetSalaryForm();
                currentModalView.value = 'history';
                await refreshSalaryHistory();
            }
        });
    } finally {
        isSubmitting.value = false;  // always unlock
    }
};
</script>