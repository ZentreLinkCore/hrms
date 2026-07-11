<template>
<Modal v-model:show="isRestrictionModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    <i class="fa fa-exclamation-triangle text-red-600 dark:text-red-400"></i>
                </div>
                Account Restrictions
            </h3>
            <button type="button" @click="isRestrictionModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="px-6 py-6 space-y-6 bg-white dark:bg-slate-900">
            <p class="text-xs text-slate-500 leading-relaxed">Control employee access to the system. Holding restricts specific actions while suspending completely blocks login.</p>

            <div class="space-y-4">
                <label class="flex items-start gap-4 p-4 rounded-xl border cursor-pointer transition-all"
                    :class="editRestrictionForm.is_hold ? 'border-orange-500 bg-orange-50/50 dark:bg-orange-900/10 dark:border-orange-500/50' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                    <div class="flex items-center h-5 mt-0.5">
                        <input type="checkbox" v-model="editRestrictionForm.is_hold" class="w-4 h-4 rounded border-slate-300 text-orange-600 focus:ring-orange-600 bg-white">
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" :class="editRestrictionForm.is_hold ? 'text-orange-700 dark:text-orange-400' : 'text-slate-900 dark:text-white'">Hold Account</h4>
                        <p class="text-xs mt-1" :class="editRestrictionForm.is_hold ? 'text-orange-600/80 dark:text-orange-400/80' : 'text-slate-500'">Place the employee's account on a temporary hold.</p>
                    </div>
                </label>

                <label class="flex items-start gap-4 p-4 rounded-xl border cursor-pointer transition-all"
                    :class="editRestrictionForm.is_suspended ? 'border-red-500 bg-red-50/50 dark:bg-red-900/10 dark:border-red-500/50' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                    <div class="flex items-center h-5 mt-0.5">
                        <input type="checkbox" v-model="editRestrictionForm.is_suspended" class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-600 bg-white">
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" :class="editRestrictionForm.is_suspended ? 'text-red-700 dark:text-red-400' : 'text-slate-900 dark:text-white'">Suspend Account</h4>
                        <p class="text-xs mt-1" :class="editRestrictionForm.is_suspended ? 'text-red-600/80 dark:text-red-400/80' : 'text-slate-500'">Prevent the employee from logging into any portal permanently or until lifted.</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3 bg-slate-50/50 dark:bg-slate-800/50">
            <button type="button" @click="isRestrictionModalVisible = false" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</button>
            <button type="button" @click="saveRestrictions" :disabled="isUpdatingRestrictions" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 dark:bg-red-600 hover:bg-black dark:hover:bg-red-700 shadow-lg shadow-slate-900/20 dark:shadow-red-900/20 transition-all flex items-center gap-2 disabled:opacity-70">
                <i v-if="isUpdatingRestrictions" class="fa fa-spinner animate-spin"></i>
                Apply Restrictions
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, watch } from 'vue';
import Modal from "@/src/components/Modal.vue";
import Swal from 'sweetalert2';
import { useEmployeesApi } from '../../../api/employees.api';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    restrictionData: {
        type: Object,
        default: () => ({
            is_hold: false,
            is_suspended: false
        })
    },
    employeeId: {
        type: Number,
        default: null
    }
});

const emit = defineEmits(['update:show', 'success']);

const apiRequest = useEmployeesApi();
const isRestrictionModalVisible = ref(false);
const isUpdatingRestrictions = ref(false);
const editRestrictionForm = ref({
    is_hold: false,
    is_suspended: false,
});

// Sync visibility with prop
watch(() => props.show, (newVal) => {
    isRestrictionModalVisible.value = newVal;
    if (newVal) {
        editRestrictionForm.value = { ...props.restrictionData };
    }
});

// Sync prop with visibility
watch(isRestrictionModalVisible, (newVal) => {
    emit('update:show', newVal);
});

const saveRestrictions = async () => {
    isUpdatingRestrictions.value = true;
    try {
        await apiRequest.updateRestrictions({
            id: props.employeeId,
            is_hold: editRestrictionForm.value.is_hold,
            is_suspended: editRestrictionForm.value.is_suspended
        });
        
        Swal.fire({
            icon: 'success',
            title: 'Restrictions Updated',
            text: 'Account restrictions successfully applied.',
            confirmButtonColor: '#0f172a'
        });
        
        emit('success', { ...editRestrictionForm.value });
        isRestrictionModalVisible.value = false;
    } catch (error) {
        Swal.fire("Error", "Failed to update restrictions.", "error");
    } finally {
        isUpdatingRestrictions.value = false;
    }
};
</script>