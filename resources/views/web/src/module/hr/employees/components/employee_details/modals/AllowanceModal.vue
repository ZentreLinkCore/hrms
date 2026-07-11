<template>
    <Modal v-model:show="isAllowanceModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">

        <!-- Header -->
        <div
            class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-coins text-emerald-500"></i>
                Manage Compensation
            </h3>
            <button type="button" @click="isAllowanceModalVisible = false"
                class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <!-- Tabs -->
        <div
            class="px-6 pt-4 flex gap-1 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" v-for="tab in tabs" :key="tab.key" @click="activeTab = tab.key"
                class="px-4 py-2.5 text-xs font-bold rounded-t-xl transition-all flex items-center gap-2" :class="activeTab === tab.key
                    ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white border border-b-white border-slate-100 dark:border-slate-700 dark:border-b-slate-900 -mb-px'
                    : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300'">
                <i :class="tab.icon"></i>
                {{ tab.label }}
                <span v-if="tab.key === 'allowances' && liveAllowances.length"
                    class="px-1.5 py-0.5 rounded-full text-[9px] bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400">
                    {{ liveAllowances.length }}
                </span>
                <span v-if="tab.key === 'benefits' && liveBenefits.filter(b => b.active).length"
                    class="px-1.5 py-0.5 rounded-full text-[9px] bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400">
                    {{liveBenefits.filter(b => b.active).length}}
                </span>
            </button>
        </div>

        <!-- Tab: Allowances -->
        <div v-show="activeTab === 'allowances'" class="px-6 py-6 max-h-[60vh] overflow-y-auto space-y-4 text-left">

            <!-- Global saving overlay -->
            <div v-if="isSavingNew"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/40 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                <i class="fa fa-circle-notch fa-spin"></i>
                Saving allowance…
            </div>

            <!-- Existing allowances (from backend) -->
            <div v-for="(allowance, index) in liveAllowances" :key="allowance.id ?? index"
                class="relative p-5 rounded-2xl border transition-all"
                :class="allowance._editing
                    ? 'bg-white dark:bg-slate-800 border-emerald-300 dark:border-emerald-700 shadow-lg shadow-emerald-100/50 dark:shadow-none'
                    : 'bg-slate-50 dark:bg-slate-800/50 border-slate-100 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 hover:shadow-md'">

                <!-- View mode -->
                <template v-if="!allowance._editing">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
                                <i class="fa fa-money-bill-wave text-sm text-emerald-500"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ allowance.type }}</p>
                                    <span
                                        class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 uppercase border border-slate-200 dark:border-slate-600">
                                        {{allowanceMethods.find(m => m.id == allowance.method)?.text ??
                                        allowance.method }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span v-for="p in ['1H', '2H']" :key="p"
                                        class="text-[10px] font-bold flex items-center gap-1"
                                        :class="(allowance.period || []).includes(p) ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-300 dark:text-slate-600'">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                            :class="(allowance.period || []).includes(p) ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-slate-700'"></span>
                                        {{ p }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">
                                ₱{{
                                    Number(allowance.amount).toLocaleString(undefined, {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    })
                                }}
                            </p>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="startEdit(index)"
                                    class="p-2 text-slate-400 hover:text-cyan-500 hover:bg-cyan-50 dark:hover:bg-cyan-900/20 rounded-xl transition-all">
                                    <i class="fa fa-pencil-alt text-xs"></i>
                                </button>
                                <button type="button" @click="deleteAllowance(allowance, index)"
                                    :disabled="allowance._deleting" class="p-2 rounded-xl transition-all"
                                    :class="allowance._deleting
                                        ? 'text-rose-300 dark:text-rose-700 cursor-not-allowed'
                                        : 'text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20'">
                                    <i :class="allowance._deleting ? 'fa fa-circle-notch fa-spin' : 'fa fa-trash-alt'"
                                        class="text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Edit mode -->
                <template v-else>
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fa fa-pencil-alt text-xs text-cyan-500"></i>
                        <span
                            class="text-[10px] font-bold text-cyan-600 dark:text-cyan-400 uppercase tracking-widest">Editing</span>
                    </div>
                    <div class="grid grid-cols-12 gap-3 items-end">
                        <!-- Type -->
                        <div class="col-span-4">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Allowance
                                Type</label>
                            <select v-model="allowance._editData.idtype"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                                <option value="" disabled>Select Type</option>
                                <option v-for="opt in allowanceTypes" :key="opt.id" :value="opt.id">{{ opt.text }}
                                </option>
                            </select>
                        </div>
                        <!-- Method -->
                        <div class="col-span-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Method</label>
                            <select v-model="allowance._editData.idmethod"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[10px] font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                                <option v-for="m in allowanceMethods" :key="m.id" :value="m.id">{{ m.text }}</option>
                            </select>
                        </div>
                        <!-- Amount -->
                        <div class="col-span-3">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Amount</label>
                            <div class="relative">
                                <span
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none z-10">₱</span>
                                <InputNumber v-model="allowance._editData.amount" mode="decimal" locale="en-US"
                                    :minFractionDigits="2" :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                                    :pt="{ root: { class: 'w-full' } }"
                                    inputClass="w-full pl-6 pr-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-cyan-500 outline-none transition-all" />
                            </div>
                        </div>
                        <!-- Period -->
                        <div class="col-span-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1 text-center">Period</label>
                            <div
                                class="flex items-center justify-center gap-1 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                                <button v-for="p in ['1H', '2H']" :key="p" type="button"
                                    @click="togglePeriod(allowance._editData.period_arr, p)"
                                    class="flex-1 py-1 rounded-lg text-[9px] font-bold transition-all" :class="allowance._editData.period_arr.includes(p)
                                        ? 'bg-cyan-500 text-white shadow-sm'
                                        : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                    {{ p }}
                                </button>
                            </div>
                        </div>
                        <!-- Save/Cancel -->
                        <div class="col-span-1 flex flex-col gap-1 pb-0.5">
                            <button type="button" @click="saveEdit(allowance, index)" :disabled="allowance._saving"
                                class="p-2 rounded-xl transition-all text-white" :class="allowance._saving
                                    ? 'bg-cyan-300 dark:bg-cyan-800 cursor-not-allowed'
                                    : 'bg-cyan-500 hover:bg-cyan-600 shadow-sm'">
                                <i :class="allowance._saving ? 'fa fa-circle-notch fa-spin' : 'fa fa-check'"
                                    class="text-xs"></i>
                            </button>
                            <button type="button" @click="cancelEdit(index)"
                                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all">
                                <i class="fa fa-times text-xs"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- New Allowance Form -->
            <div v-if="showNewForm"
                class="p-5 rounded-2xl border-2 border-dashed border-emerald-300 dark:border-emerald-700 bg-emerald-50/30 dark:bg-emerald-900/10">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa fa-plus text-xs text-emerald-500"></i>
                    <span
                        class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-widest">New
                        Allowance</span>
                </div>
                <div class="grid grid-cols-12 gap-3 items-end">
                    <!-- Type -->
                    <div class="col-span-4">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Allowance
                            Type</label>
                        <select v-model="newForm.idtype"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Type</option>
                            <option v-for="opt in allowanceTypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
                        </select>
                    </div>
                    <!-- Method -->
                    <div class="col-span-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Method</label>
                        <select v-model="newForm.idmethod"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[10px] font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option v-for="m in allowanceMethods" :key="m.id" :value="m.id">{{ m.text }}</option>
                        </select>
                    </div>
                    <!-- Amount -->
                    <div class="col-span-3">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Amount</label>
                        <div class="relative">
                            <span
                                class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none z-10">₱</span>
                            <InputNumber v-model="newForm.amount" mode="decimal" locale="en-US" :minFractionDigits="2"
                                :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-emerald-500 outline-none transition-all" />
                        </div>
                    </div>
                    <!-- Period -->
                    <div class="col-span-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1 text-center">Period</label>
                        <div
                            class="flex items-center justify-center gap-1 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                            <button v-for="p in ['1H', '2H']" :key="p" type="button"
                                @click="togglePeriod(newForm.period_arr, p)"
                                class="flex-1 py-1 rounded-lg text-[9px] font-bold transition-all" :class="newForm.period_arr.includes(p)
                                    ? 'bg-emerald-500 text-white shadow-sm'
                                    : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                {{ p }}
                            </button>
                        </div>
                    </div>
                    <!-- Actions -->
                    <div class="col-span-1 flex flex-col gap-1 pb-0.5">
                        <button type="button" @click="submitNew" :disabled="isSavingNew"
                            class="p-2 rounded-xl text-white transition-all"
                            :class="isSavingNew ? 'bg-emerald-300 dark:bg-emerald-800 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-600 shadow-sm'">
                            <i :class="isSavingNew ? 'fa fa-circle-notch fa-spin' : 'fa fa-check'" class="text-xs"></i>
                        </button>
                        <button type="button" @click="showNewForm = false"
                            class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all">
                            <i class="fa fa-times text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-if="!liveAllowances.length && !showNewForm"
                class="py-10 text-center border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-2xl cursor-pointer hover:border-emerald-400 transition-colors group"
                @click="openNewForm">
                <i
                    class="fa fa-money-bill-wave text-2xl text-slate-300 dark:text-slate-600 group-hover:text-emerald-400 transition-colors mb-2"></i>
                <p class="text-xs font-bold text-slate-400 group-hover:text-emerald-500 transition-colors">Click to add
                    your first
                    allowance</p>
            </div>

            <!-- Add Row Button -->
            <button v-if="!showNewForm" type="button" @click="openNewForm"
                class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add New Allowance</span>
            </button>
        </div>

        <!-- Tab: Benefits -->
        <div v-show="activeTab === 'benefits'" class="px-6 py-6 max-h-[60vh] overflow-y-auto text-left space-y-5">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                Toggle benefits included in the package
            </p>

            <!-- Benefit Chips Grid -->
            <div class="grid grid-cols-2 gap-3">
                <button v-for="benefit in liveBenefits" :key="benefit.name" type="button"
                    @click="benefit.active = !benefit.active"
                    class="flex items-center gap-3 p-4 rounded-2xl border-2 text-left transition-all"
                    :class="benefit.active
                        ? 'border-cyan-400 bg-cyan-50 dark:bg-cyan-900/20 shadow-md shadow-cyan-100 dark:shadow-none'
                        : 'border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 hover:border-slate-200 dark:hover:border-slate-600'">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 transition-all"
                        :class="benefit.active
                            ? 'bg-cyan-500 text-white shadow-lg shadow-cyan-500/30'
                            : 'bg-slate-200 dark:bg-slate-700 text-slate-400'">
                        <i :class="benefit.icon" class="text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold truncate transition-colors"
                            :class="benefit.active ? 'text-cyan-700 dark:text-cyan-300' : 'text-slate-600 dark:text-slate-400'">
                            {{ benefit.name }}
                        </p>
                        <p class="text-[10px] font-medium mt-0.5"
                            :class="benefit.active ? 'text-cyan-500' : 'text-slate-400'">
                            {{ benefit.active ? 'Included' : 'Not included' }}
                        </p>
                    </div>
                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all"
                        :class="benefit.active
                            ? 'border-cyan-500 bg-cyan-500'
                            : 'border-slate-300 dark:border-slate-600'">
                        <i v-if="benefit.active" class="fa fa-check text-white" style="font-size: 8px;"></i>
                    </div>
                </button>
            </div>

            <!-- Active summary -->
            <div v-if="liveBenefits.some(b => b.active)"
                class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Active Benefits</p>
                <div class="flex flex-wrap gap-2">
                    <span v-for="b in liveBenefits.filter(x => x.active)" :key="b.name"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-bold bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/50">
                        <i class="fa fa-check text-[8px]"></i>
                        {{ b.name }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div
            class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <p class="text-[10px] text-slate-400 font-medium">
                <span v-if="activeTab === 'allowances'">{{ liveAllowances.length }} allowance(s) configured</span>
                <span v-else>{{liveBenefits.filter(b => b.active).length}} benefit(s) selected</span>
            </p>
            <div class="flex items-center gap-3">
                <button type="button" @click="isAllowanceModalVisible = false"
                    class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                    Close
                </button>
                <!-- Benefits save button (allowances are saved per-row inline) -->
                <button v-if="activeTab === 'benefits'" type="button" @click="saveBenefits" :disabled="isSavingBenefits"
                    class="px-6 py-2 rounded-xl text-sm font-bold text-white shadow-lg transition-all bg-cyan-600 hover:bg-cyan-700 shadow-cyan-600/20 flex items-center gap-2"
                    :class="isSavingBenefits ? 'opacity-70 cursor-not-allowed' : ''">
                    <i v-if="isSavingBenefits" class="fa fa-circle-notch fa-spin"></i>
                    Save Benefits
                </button>
            </div>
        </div>

    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import { useEmployeesApi } from '../../../api/employees.api';
import { useToast } from 'vue-toastification';
import { confirmAlert } from '@/src/utils/confirmAlert';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    // Full data object from EmployeeDetails (contains options + compensation + employee)
    data: {
        type: Object,
        default: () => ({})
    },
    initialTab: {
        type: String,
        default: 'allowances'
    }
});

const emit = defineEmits(['update:show', 'save']);

const apiRequest = useEmployeesApi();
const toast = useToast();

const isAllowanceModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const activeTab = ref('allowances');
const tabs = [
    { key: 'allowances', label: 'Monthly Allowances', icon: 'fa fa-coins' },
    { key: 'benefits', label: 'Benefits Package', icon: 'fa fa-shield-alt' },
];

// ── Helpers ───────────────────────────────────────────────────────────────────
const idacct = computed(() => props.data?.employee?.id);
const allowanceTypes = computed(() => props.data?.options?.allowances ?? []);
const allowanceMethods = computed(() => props.data?.options?.allowance_method ?? []);

const togglePeriod = (arr, p) => {
    const idx = arr.indexOf(p);
    if (idx >= 0) arr.splice(idx, 1);
    else arr.push(p);
};

// ── Allowances live list ──────────────────────────────────────────────────────
const liveAllowances = ref([]);
const showNewForm = ref(false);
const isSavingNew = ref(false);

const newFormDefault = () => ({ idtype: '', idmethod: allowanceMethods.value[0]?.id ?? '', amount: 0, period_arr: ['1H', '2H'] });
const newForm = ref(newFormDefault());

// Seed list from props when modal opens
watch(() => props.show, (val) => {
    if (val) {
        activeTab.value = props.initialTab;
        showNewForm.value = false;
        // Map backend allowances → local editable rows
        liveAllowances.value = (props.data?.compensation?.allowances ?? []).map(a => ({
            ...a,
            period: Array.isArray(a.period) ? [...a.period] : [],
            _editing: false,
            _saving: false,
            _deleting: false,
            _editData: null,
        }));
        // Seed benefits from real backend benefit_types
        const activeBenefitIds = (props.data?.compensation?.benefits_ids ?? []);
        liveBenefits.value = (props.data?.options?.benefit_types ?? []).map(b => ({
            id: b.id,
            name: b.text,
            icon: b.icon,
            active: activeBenefitIds.includes(b.id),
        }));
        newForm.value = newFormDefault();
    }
});

const openNewForm = () => {
    newForm.value = newFormDefault();
    showNewForm.value = true;
};

const submitNew = async () => {
    if (!newForm.value.idtype) {
        toast.warning('Please select an allowance type.', { timeout: 3000 });
        return;
    }
    if (newForm.value.amount < 0) {
        toast.warning('Amount must be 0 or greater.', { timeout: 3000 });
        return;
    }

    const confirmed = await confirmAlert({
        type: 'info',
        title: 'Add Allowance',
        message: 'You are about to add a new allowance. Proceed?',
        confirmText: 'Yes, Add it!',
        cancelText: 'Cancel'
    });
    if (!confirmed) return;

    isSavingNew.value = true;
    try {
        const res = await apiRequest.submitData({
            type: 'allowances',
            idacct: idacct.value,
            data: { ...newForm.value }
        });
        if (res) {
            toast.success(res.message ?? 'Allowance added.', { timeout: 3000 });
            await refreshAllowances();
            showNewForm.value = false;
            emit('save');
        }
    } catch (e) {
        toast.error(e?.response?.data?.message ?? 'Failed to add allowance.', { timeout: 3000 });
    } finally {
        isSavingNew.value = false;
    }
};

// ── Edit existing ─────────────────────────────────────────────────────────────
const startEdit = (index) => {
    const a = liveAllowances.value[index];
    // allowance.type is text (from JOIN on allowance_types.name), map to id
    const typeId = allowanceTypes.value.find(t => t.text === a.type)?.id ?? '';
    // allowance.method is stored as numeric id in the DB (ea.method column)
    const methodId = Number(a.method) || (allowanceMethods.value[0]?.id ?? '');
    a._editData = {
        id: a.id,
        idtype: typeId,
        idmethod: methodId,
        amount: Number(a.amount),
        period_arr: [...(a.period ?? [])],
    };
    a._editing = true;
};

const cancelEdit = (index) => {
    liveAllowances.value[index]._editing = false;
    liveAllowances.value[index]._editData = null;
};

const saveEdit = async (allowance, index) => {
    const d = allowance._editData;
    if (!d.idtype) {
        toast.warning('Please select an allowance type.', { timeout: 3000 });
        return;
    }

    const confirmed = await confirmAlert({
        type: 'update',
        title: 'Update Allowance',
        message: 'You are about to update this allowance. Are you sure?',
        confirmText: 'Yes, update it!',
        cancelText: 'Cancel'
    });
    if (!confirmed) return;

    allowance._saving = true;
    try {
        const res = await apiRequest.updateData(d.id, {
            type: 'allowances',
            data: {
                idtype: d.idtype,
                idmethod: d.idmethod,
                amount: d.amount,
                period_arr: d.period_arr,
            }
        });
        if (res) {
            toast.success(res.message ?? 'Allowance updated.', { timeout: 3000 });
            await refreshAllowances();
            emit('save');
        }
    } catch (e) {
        toast.error(e?.response?.data?.message ?? 'Failed to update allowance.', { timeout: 3000 });
        allowance._saving = false;
        allowance._editing = true;
    }
};

// ── Delete ────────────────────────────────────────────────────────────────────
const deleteAllowance = async (allowance, index) => {
    const confirmed = await confirmAlert({
        type: 'danger',
        title: 'Delete Allowance',
        confirmText: 'Delete Allowance',
        message: `You are about to remove <span class="font-black text-slate-900 dark:text-slate-200 underline decoration-rose-500/30 decoration-2 underline-offset-4">${allowance.type}</span>. This will be permanently deleted.`
    });
    if (!confirmed) return;

    liveAllowances.value[index]._deleting = true;
    try {
        const res = await apiRequest.deleteData(allowance.id, { type: 'allowances' });
        if (res) {
            toast.success(res.message ?? 'Allowance deleted.', { timeout: 3000 });
            await refreshAllowances();
            emit('save');
        }
    } catch (e) {
        toast.error(e?.response?.data?.message ?? 'Failed to delete allowance.', { timeout: 3000 });
        liveAllowances.value[index]._deleting = false;
    }
};

// Re-fetch allowances from server and refresh the local list
const refreshAllowances = async () => {
    try {
        const res = await apiRequest.getTableData({ type: 'allowances', idacct: idacct.value });
        liveAllowances.value = (res?.dataTable?.allowances ?? []).map(a => ({
            ...a,
            period: Array.isArray(a.period) ? [...a.period] : [],
            _editing: false,
            _saving: false,
            _deleting: false,
            _editData: null,
        }));
    } catch (e) {
        // silent — parent will re-fetch on 'save' event anyway
    }
};

// ── Benefits ──────────────────────────────────────────────────────────────────
// Icon map for known benefit names (used when rendering real DB benefit_types)
const BENEFIT_ICONS = {
    'Health Insurance': 'fa fa-heartbeat',
    'Life Insurance': 'fa fa-umbrella',
    'Retirement Plan': 'fa fa-piggy-bank',
    'Stock Options': 'fa fa-chart-line',
    'HMO Coverage': 'fa fa-hospital',
    'Dental Coverage': 'fa fa-tooth',
    'Vision Coverage': 'fa fa-eye',
    'Meal Subsidy': 'fa fa-utensils',
};

const liveBenefits = ref([]);
const isSavingBenefits = ref(false);

const saveBenefits = async () => {
    const activeIds = liveBenefits.value.filter(b => b.active).map(b => b.id);

    isSavingBenefits.value = true;
    try {
        const res = await apiRequest.saveBenefits({
            idacct: idacct.value,
            benefit_type_ids: activeIds,
        });
        if (res) {
            toast.success(res.message ?? 'Benefits saved.', { timeout: 3000 });
            emit('save');
            isAllowanceModalVisible.value = false;
        }
    } catch (e) {
        toast.error(e?.response?.data?.message ?? 'Failed to save benefits.', { timeout: 3000 });
    } finally {
        isSavingBenefits.value = false;
    }
};
</script>