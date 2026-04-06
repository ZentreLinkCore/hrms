<template>
    <Modal v-model:show="isAllowanceModalVisible" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
        <div
            class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa fa-coins text-emerald-500"></i>
                Manage Monthly Allowances
            </h3>
            <button type="button" @click="isAllowanceModalVisible = false"
                class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-6 max-h-[70vh] overflow-y-auto space-y-4 text-left">
            <div v-for="(allowance, index) in tempAllowances" :key="index"
                class="relative p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200/50 dark:hover:shadow-none">

                <div class="grid grid-cols-12 gap-4 items-end">
                    <!-- Column 1: Type -->
                    <div class="col-span-4">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Allowance
                            Type</label>
                        <select v-model="allowance.type"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled>Select Type</option>
                            <option
                                v-for="opt in ['Transportation', 'Meal', 'Communication', 'Clothing', 'Laundry', 'Medical']"
                                :key="opt" :value="opt">{{ opt }}</option>
                        </select>
                    </div>

                    <!-- Column 2: Method -->
                    <div class="col-span-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Method</label>
                        <select v-model="allowance.method"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[10px] font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="Fixed">Fixed</option>
                            <option value="Percentage">Percent</option>
                        </select>
                    </div>

                    <!-- Column 3: Amount -->
                    <div class="col-span-3">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Amount</label>
                        <div class="relative">
                            <span
                                class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 pointer-events-none">₱</span>
                            <InputNumber v-model="allowance.amount" inputId="decimal" mode="decimal" locale="en-US"
                                :minFractionDigits="2" :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                                :pt="{ root: { class: 'w-full' } }"
                                inputClass="w-full pl-6 pr-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white focus:ring-1 focus:ring-emerald-500 outline-none transition-all" />
                        </div>
                    </div>

                    <!-- Column 4: Period Selection -->
                    <div class="col-span-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1 text-center">Period</label>
                        <div
                            class="flex items-center justify-center gap-1 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                            <button v-for="p in ['1H', '2H']" :key="p" type="button"
                                @click="allowance.period.includes(p) ? allowance.period.splice(allowance.period.indexOf(p), 1) : allowance.period.push(p)"
                                class="flex-1 py-1 rounded-lg text-[9px] font-bold transition-all"
                                :class="allowance.period.includes(p) ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                {{ p }}
                            </button>
                        </div>
                    </div>

                    <!-- Column 5: Remove Row -->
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
                <p class="text-xs font-bold text-slate-400 group-hover:text-emerald-500 transition-colors italic">Click
                    here to add your first allowance</p>
            </div>

            <!-- Add Row Button -->
            <button type="button" @click="addAllowanceRow"
                class="w-full py-4 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-slate-400 hover:text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all flex items-center justify-center gap-2">
                <i class="fa fa-plus"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Add New Allowance</span>
            </button>
        </div>

        <div
            class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isAllowanceModalVisible = false"
                class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">Cancel</button>
            <button type="button" @click="saveAllowance"
                class="px-6 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">Save
                All Changes</button>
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
    }
});

const emit = defineEmits(['update:show', 'save']);

const isAllowanceModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const tempAllowances = ref([]);

// Sync local copy when modal opens
watch(() => props.show, (newVal) => {
    if (newVal) {
        tempAllowances.value = props.allowances.map(a => ({
            ...a,
            period: Array.isArray(a.period) ? [...a.period] : []
        }));
    }
});

const addAllowanceRow = () => {
    tempAllowances.value.push({
        type: '',
        method: 'Fixed',
        amount: 0,
        period: ['1H', '2H']
    });
};

const removeAllowanceRow = (index) => {
    tempAllowances.value.splice(index, 1);
};

const saveAllowance = () => {
    // Basic validation
    const isValid = tempAllowances.value.every(a => a.type && a.amount >= 0);
    if (!isValid) {
        alert('Please fill in all allowance types and amounts.');
        return;
    }

    emit('save', [...tempAllowances.value]);
    isAllowanceModalVisible.value = false;
};
</script>