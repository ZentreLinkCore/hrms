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
        <div class="px-6 pt-4 flex gap-1 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button"
                v-for="tab in tabs" :key="tab.key"
                @click="activeTab = tab.key"
                class="px-4 py-2.5 text-xs font-bold rounded-t-xl transition-all flex items-center gap-2"
                :class="activeTab === tab.key
                    ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white border border-b-white border-slate-100 dark:border-slate-700 dark:border-b-slate-900 -mb-px'
                    : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300'">
                <i :class="tab.icon"></i>
                {{ tab.label }}
                <span v-if="tab.key === 'allowances' && tempAllowances.length"
                    class="px-1.5 py-0.5 rounded-full text-[9px] bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400">
                    {{ tempAllowances.length }}
                </span>
                <span v-if="tab.key === 'benefits' && tempBenefits.filter(b => b.active).length"
                    class="px-1.5 py-0.5 rounded-full text-[9px] bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400">
                    {{ tempBenefits.filter(b => b.active).length }}
                </span>
            </button>
        </div>

        <!-- Tab: Allowances -->
        <div v-show="activeTab === 'allowances'" class="px-6 py-6 max-h-[60vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(allowance, index) in tempAllowances" :key="index"
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">
                <div class="grid grid-cols-12 gap-4 items-end">
                    <!-- Type -->
                    <div class="col-span-4">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Allowance Type</label>
                        <select v-model="allowance.type"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Type</option>
                            <option v-for="opt in ['Transportation', 'Meal', 'Communication', 'Clothing', 'Laundry', 'Medical']"
                                :key="opt" :value="opt">{{ opt }}</option>
                        </select>
                    </div>

                    <!-- Method -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Method</label>
                        <select v-model="allowance.method"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[10px] font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="Fixed">Fixed</option>
                            <option value="Percentage">Percent</option>
                        </select>
                    </div>

                    <!-- Amount -->
                    <div class="col-span-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Amount</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                            <InputNumber v-model="allowance.amount" inputId="decimal" mode="decimal" locale="en-US"
                                :minFractionDigits="2" :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-emerald-500 outline-none transition-all" />
                        </div>
                    </div>

                    <!-- Period -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1 text-center">Period</label>
                        <div class="flex items-center justify-center gap-1 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                            <button v-for="p in ['1H', '2H']" :key="p" type="button"
                                @click="allowance.period.includes(p) ? allowance.period.splice(allowance.period.indexOf(p), 1) : allowance.period.push(p)"
                                class="flex-1 py-1 rounded-lg text-[9px] font-bold transition-all"
                                :class="allowance.period.includes(p)
                                    ? 'bg-emerald-500 text-white shadow-sm'
                                    : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                {{ p }}
                            </button>
                        </div>
                    </div>

                    <!-- Remove -->
                    <div class="col-span-1 pb-1 flex justify-center">
                        <button type="button" @click="removeAllowanceRow(index)"
                            class="p-2 text-slate-300 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-all">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="tempAllowances.length === 0"
                class="py-12 text-center border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-3xl group hover:border-emerald-500 transition-colors cursor-pointer"
                @click="addAllowanceRow">
                <p class="text-xs font-bold text-slate-400 group-hover:text-emerald-500 transition-colors italic">
                    Click here to add your first allowance
                </p>
            </div>

            <!-- Add Row -->
            <button type="button" @click="addAllowanceRow"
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
                <button
                    v-for="benefit in tempBenefits"
                    :key="benefit.name"
                    type="button"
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
            <div v-if="tempBenefits.some(b => b.active)"
                class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Active Benefits</p>
                <div class="flex flex-wrap gap-2">
                    <span v-for="b in tempBenefits.filter(x => x.active)" :key="b.name"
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
                <span v-if="activeTab === 'allowances'">{{ tempAllowances.length }} allowance(s) configured</span>
                <span v-else>{{ tempBenefits.filter(b => b.active).length }} benefit(s) selected</span>
            </p>
            <div class="flex items-center gap-3">
                <button type="button" @click="isAllowanceModalVisible = false"
                    class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                    Cancel
                </button>
                <button type="button" @click="saveAll"
                    class="px-6 py-2 rounded-xl text-sm font-bold text-white shadow-lg transition-all"
                    :class="activeTab === 'allowances'
                        ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20'
                        : 'bg-cyan-600 hover:bg-cyan-700 shadow-cyan-600/20'">
                    Save All Changes
                </button>
            </div>
        </div>

    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    allowances: {
        type: Array,
        default: () => []
    },
    benefits: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'save']);

const isAllowanceModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const activeTab = ref('allowances');

const tabs = [
    { key: 'allowances', label: 'Monthly Allowances', icon: 'fa fa-coins' },
    { key: 'benefits',   label: 'Benefits Package',   icon: 'fa fa-shield-alt' },
];

// Static benefits list — toggle active state
const STATIC_BENEFITS = [
    { name: 'Health Insurance',  icon: 'fa fa-heartbeat',   active: false },
    { name: 'Life Insurance',    icon: 'fa fa-umbrella',    active: false },
    { name: 'Retirement Plan',   icon: 'fa fa-piggy-bank',  active: false },
    { name: 'Stock Options',     icon: 'fa fa-chart-line',  active: false },
    { name: 'HMO Coverage',      icon: 'fa fa-hospital',    active: false },
    { name: 'Dental Coverage',   icon: 'fa fa-tooth',       active: false },
    { name: 'Vision Coverage',   icon: 'fa fa-eye',         active: false },
    { name: 'Meal Subsidy',      icon: 'fa fa-utensils',    active: false },
];

const tempAllowances = ref([]);
const tempBenefits   = ref([]);

watch(() => props.show, (newVal) => {
    if (newVal) {
        activeTab.value = 'allowances';

        tempAllowances.value = props.allowances.map(a => ({
            ...a,
            period: Array.isArray(a.period) ? [...a.period] : []
        }));

        // Map active state from parent prop (array of strings)
        tempBenefits.value = STATIC_BENEFITS.map(b => ({
            ...b,
            active: props.benefits.includes(b.name)
        }));
    }
});

const addAllowanceRow = () => {
    tempAllowances.value.push({ type: '', method: 'Fixed', amount: 0, period: ['1H', '2H'] });
};

const removeAllowanceRow = (index) => {
    tempAllowances.value.splice(index, 1);
};

const saveAll = () => {
    const isValid = tempAllowances.value.every(a => a.type && a.amount >= 0);
    if (!isValid) {
        alert('Please fill in all allowance types and amounts.');
        return;
    }

    emit('save', {
        allowances: [...tempAllowances.value],
        benefits: tempBenefits.value.filter(b => b.active).map(b => b.name)
    });

    isAllowanceModalVisible.value = false;
};
</script>