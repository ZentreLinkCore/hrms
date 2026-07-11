<template>
    <Modal v-model:show="isAccountTypeModalVisible" dialogClass="w-full max-w-sm mx-4 transition-all duration-300 ease-in-out" >     
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl animate-fade-in overflow-hidden">
            <!-- Modal Header -->
            <div class="px-4 pt-4 pb-4 border-b border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-violet-100 dark:bg-violet-900/50 flex items-center justify-center">
                            <i class="fa fa-id-card text-base text-violet-600 dark:text-violet-400"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Update Account Type</h2>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Choose a role or enter a custom one</p>
                        </div>
                    </div>
                    <button @click="isAccountTypeModalVisible = false" class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                        <i class="fa fa-times text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Role Cards -->
            <div class="px-4 py-4">
                <div class="grid grid-cols-2 gap-2">
                    <button v-for="role in accountTypeOptions" :key="role.value"
                        @click="accountTypeForm.access_type = role.value"
                        class="flex items-center gap-2.5 p-3 rounded-xl border-2 transition-all duration-200 text-left"
                        :class="accountTypeForm.access_type === role.value
                            ? 'border-violet-400 dark:border-violet-600 bg-violet-50 dark:bg-violet-900/20'
                            : 'border-transparent bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700/50'">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors"
                            :class="accountTypeForm.access_type === role.value
                                ? 'bg-violet-100 dark:bg-violet-900/50'
                                : 'bg-slate-200 dark:bg-slate-700'">
                            <i class="fa text-sm transition-colors"
                                :class="[role.icon, accountTypeForm.access_type === role.value
                                    ? 'text-violet-600 dark:text-violet-400'
                                    : 'text-slate-400']"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold truncate transition-colors"
                                :class="accountTypeForm.access_type === role.value
                                    ? 'text-violet-700 dark:text-violet-300'
                                    : 'text-slate-600 dark:text-slate-400'">
                                {{ role.label }}
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500 truncate">{{ role.desc }}</p>
                        </div>
                        <div class="w-3.5 h-3.5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all"
                            :class="accountTypeForm.access_type === role.value
                                ? 'border-violet-500'
                                : 'border-slate-300 dark:border-slate-600'">
                            <div v-if="accountTypeForm.access_type === role.value" class="w-1.5 h-1.5 rounded-full bg-violet-500"></div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-4 pb-4 flex gap-2">
                <button @click="isAccountTypeModalVisible = false"
                    class="flex-1 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                    Cancel
                </button>
                <button @click="saveAccountTypeUpdate"
                    class="flex-1 py-2.5 text-sm font-medium text-white bg-violet-500 hover:bg-violet-600 rounded-xl transition-colors">
                    <i class="fa fa-check mr-1.5"></i>Save Changes
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from "@/src/components/Modal.vue";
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

const accountTypeForm = ref({
    access_type: ''
});

watch(() => props.data.employee, (newVal) => {
    if (newVal) {
        accountTypeForm.value.access_type = newVal.access_type_id || '';
    }
}, { immediate: true });

// Sync visibility with prop
const isAccountTypeModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

watch(isAccountTypeModalVisible, (val) => {
    if (val) {
        accountTypeForm.value.access_type = props.data.employee?.access_type_id || '';
    }
});

const accountTypeOptions = [
    { value: 2, label: 'Manager',     desc: 'Team oversight',        icon: 'fa-user-tie' },
    { value: 3, label: 'Employee',    desc: 'Standard access',       icon: 'fa-user' },
    { value: 4, label: 'HR',          desc: 'Human resources',       icon: 'fa-users' },
    { value: 5, label: 'Timekeeping', desc: 'Attendance & hours',    icon: 'fa-clock' },
    { value: 6, label: 'Payroll',     desc: 'Compensation & salary', icon: 'fa-money-bill-wave' },
    { value: 7, label: 'Admin',       desc: 'Full system access',    icon: 'fa-shield-alt' },
];

const saveAccountTypeUpdate = async () => {
    const payload = { 
        id: props.data.employee.id,
        access_type_id: accountTypeForm.value.access_type, 
        type: 'account_type_update' 
    };
    
    await handleUpdateDetails(payload, {
        successMessage: 'Account type updated successfully',
        errorMessage: 'Failed to update account type',
        onSuccess: () => {
            isAccountTypeModalVisible.value = false;
            emit('success');
        }
    });
};
</script>