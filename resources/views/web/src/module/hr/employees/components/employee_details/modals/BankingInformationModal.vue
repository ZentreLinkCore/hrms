<template>
    <Modal v-model:show="isModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-credit-card text-cyan-600 dark:text-cyan-400 text-sm"></i>
                </div>
                Edit Banking Information
            </h3>
            <button type="button" @click="isModalVisible = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <i class="fa fa-times text-sm"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-4 text-left">
            <!-- Primary Bank -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Primary Bank <span class="text-rose-500">*</span>
                </label>
                <select v-model="form.bankid" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                    <option value="">Select Bank</option>
                    <option v-for="opt in (data.options?.banktypes || data.options?.banklist || [])" :key="opt.id" :value="opt.id">
                        {{ opt.text || opt.name }}
                    </option>
                </select>
            </div>

            <!-- Bank Account No -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Bank Account Number <span class="text-rose-500">*</span>
                </label>
                <input
                    v-model="form.bank_acc_no"
                    type="text"
                    placeholder="e.g. 1234-1234-12"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all font-mono tracking-wider"
                />
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isModalVisible = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                Cancel
            </button>
            <button
                type="button"
                :disabled="isSubmitting"
                @click="saveBankingInfo"
                class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 shadow-md shadow-cyan-600/20 transition-all flex items-center gap-2 disabled:opacity-60 cursor-pointer"
            >
                <i v-if="isSubmitting" class="fa fa-spinner animate-spin"></i>
                <span>{{ isSubmitting ? 'Saving...' : 'Save Changes' }}</span>
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { useEmployeesDetails } from "../../../composables/useEmployeesDetails";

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

const emit = defineEmits(['update:show', 'success']);

const { handleUpdateDetails } = useEmployeesDetails();

const isSubmitting = ref(false);

const isModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const form = ref({
    bankid: null,
    bank_acc_no: ''
});

// Sync data when modal opens
watch(() => props.show, (newVal) => {
    if (newVal && props.data.employee) {
        form.value = {
            id: props.data.employee.id || null,
            bankid: props.data.employee.bankid || null,
            bank_acc_no: props.data.employee.bank_acc_no || ''
        };
    }
});

const saveBankingInfo = async () => {
    isSubmitting.value = true;
    const payload = {
        id: form.value.id,
        bankid: form.value.bankid,
        bank_acc_no: form.value.bank_acc_no,
        type: 'configuration'
    };

    try {
        await handleUpdateDetails(payload, {
            successMessage: 'Banking information updated successfully',
            errorMessage: 'Failed to update banking information',
            onSuccess: () => {
                isModalVisible.value = false;
                emit('success');
            }
        });
    } finally {
        isSubmitting.value = false;
    }
};
</script>
