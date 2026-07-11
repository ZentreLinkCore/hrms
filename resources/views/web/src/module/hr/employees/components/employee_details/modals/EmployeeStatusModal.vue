<template>
    <Modal :show="isEmployeeStatusModalVisible"
        @update:show="(val) => !isConfirming && (isEmployeeStatusModalVisible = val)"
        dialogClass="w-full max-w-sm mx-4 transition-all duration-300 ease-in-out">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl animate-fade-in overflow-hidden">
            <!-- Modal Header -->
            <div class="px-4 pt-4 pb-4 border-b border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all duration-300"
                            :class="{
                                'bg-emerald-100 dark:bg-emerald-900/50': statusForm.status === 1,
                                'bg-amber-100 dark:bg-amber-900/50': statusForm.status === 2,
                                'bg-red-100 dark:bg-red-900/50': statusForm.status === 3,
                            }">
                            <i class="fa text-base transition-all duration-300" :class="{
                                'fa-user-check text-emerald-600 dark:text-emerald-400': statusForm.status === 1,
                                'fa-user-clock text-amber-600 dark:text-amber-400': statusForm.status === 2,
                                'fa-user-times text-red-600 dark:text-red-400': statusForm.status === 3,
                            }"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Update Employee
                                Status</h2>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Select a new employment status</p>
                        </div>
                    </div>
                    <button @click="isEmployeeStatusModalVisible = false"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                        <i class="fa fa-times text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Status Options -->
            <div class="px-4 py-4 space-y-2">
                <button v-for="opt in statusOptions" :key="opt.value" @click="selectStatus(opt.value)"
                    class="w-full flex items-center gap-3 p-3 rounded-xl border-2 transition-all duration-200 text-left"
                    :class="statusForm.status === opt.value
                        ? opt.activeClass
                        : 'border-transparent bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700/50'">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors"
                        :class="statusForm.status === opt.value ? opt.iconBg : 'bg-slate-200 dark:bg-slate-700'">
                        <i class="fa text-sm"
                            :class="statusForm.status === opt.value ? opt.iconClass : opt.iconClassInactive"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold transition-colors"
                            :class="statusForm.status === opt.value ? opt.labelActive : 'text-slate-600 dark:text-slate-400'">
                            {{ opt.label }}
                        </p>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 truncate">{{ opt.desc }}</p>
                    </div>
                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all"
                        :class="statusForm.status === opt.value ? opt.radioActive : 'border-slate-300 dark:border-slate-600'">
                        <div v-if="statusForm.status === opt.value" class="w-2 h-2 rounded-full" :class="opt.radioDot">
                        </div>
                    </div>
                </button>

                <!-- Resignation Date -->
                <Transition enter-active-class="transition-all duration-300 ease-out"
                    enter-from-class="opacity-0 max-h-0" enter-to-class="opacity-100 max-h-40"
                    leave-active-class="transition-all duration-200 ease-in" leave-from-class="opacity-100 max-h-40"
                    leave-to-class="opacity-0 max-h-0">
                    <div v-if="statusForm.status === 3" class="overflow-hidden">
                        <div class="pt-1 pb-1">
                            <div
                                class="p-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/40">
                                <label
                                    class="block text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wider mb-2">
                                    <i class="fa fa-calendar-alt mr-1"></i>Resignation / Last Working Date
                                </label>
                                <v-date-picker v-model:value="statusForm.resignation_date" format="YYYY-MM-DD"
                                    valueType="format" placeholder="Select Resignation Date" class="w-full v-datepicker"
                                    :inputClass="'w-full px-3 py-2 rounded-xl border transition-all duration-200 bg-slate-50 dark:bg-slate-900/40 ' + (statusFormErrors.resignation_date
                                        ? 'border-2 border-rose-500 dark:border-rose-500 focus:ring-rose-500'
                                        : 'border border-red-200 dark:border-red-700 focus:ring-red-500')">
                                </v-date-picker>
                                <Transition enter-active-class="transition-all duration-200 ease-out"
                                    enter-from-class="opacity-0 -translate-y-1"
                                    enter-to-class="opacity-100 translate-y-0"
                                    leave-active-class="transition-all duration-150 ease-in"
                                    leave-from-class="opacity-100 translate-y-0"
                                    leave-to-class="opacity-0 -translate-y-1">
                                    <p v-if="statusFormErrors.resignation_date"
                                        class="mt-1.5 flex items-center gap-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                        <i class="fa fa-exclamation-circle text-[10px]"></i>
                                        {{ statusFormErrors.resignation_date }}
                                    </p>
                                </Transition>
                            </div>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- Footer -->
            <div class="px-4 pb-4 flex gap-2">
                <button @click="isEmployeeStatusModalVisible = false"
                    class="flex-1 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                    Cancel
                </button>
                <button @click="saveStatusUpdate"
                    class="flex-1 py-2.5 text-sm font-medium text-white rounded-xl transition-all duration-300" :class="{
                        'bg-emerald-500 hover:bg-emerald-600': statusForm.status === 1,
                        'bg-amber-500 hover:bg-amber-600': statusForm.status === 2,
                        'bg-red-500 hover:bg-red-600': statusForm.status === 3,
                    }">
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

const { handleUpdateDetails } = useEmployeesDetails();

const emit = defineEmits(['update:show', 'success']);

const statusForm = ref({
    status: 1,
    resignation_date: ''
});

watch(() => props.data.employee, (newVal) => {
    if (newVal) {
        statusForm.value.status = newVal.status || 1;
        statusForm.value.resignation_date = newVal.separation_date || '';
    }
}, { immediate: true });

const statusFormErrors = ref({
    resignation_date: ''
});

// Sync visibility with prop
const isEmployeeStatusModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

watch(isEmployeeStatusModalVisible, (val) => {
    if (val) {
        statusForm.value = {
            status: props.data.employee?.status || 1,
            resignation_date: props.data.employee?.separation_date || ''
        };
        statusFormErrors.value = { resignation_date: '' };
    }
});

const statusOptions = [
    {
        value: 1,
        label: 'Active',
        desc: 'Currently employed and working',
        activeClass: 'border-emerald-400 dark:border-emerald-600 bg-emerald-50 dark:bg-emerald-900/20',
        iconBg: 'bg-emerald-100 dark:bg-emerald-900/50',
        iconClass: 'fa-user-check text-emerald-600 dark:text-emerald-400',
        iconClassInactive: 'fa-user-check text-slate-400',
        labelActive: 'text-emerald-700 dark:text-emerald-400',
        radioActive: 'border-emerald-500',
        radioDot: 'bg-emerald-500',
    },
    {
        value: 2,
        label: 'Inactive',
        desc: 'Temporarily not in active service',
        activeClass: 'border-amber-400 dark:border-amber-600 bg-amber-50 dark:bg-amber-900/20',
        iconBg: 'bg-amber-100 dark:bg-amber-900/50',
        iconClass: 'fa-user-clock text-amber-600 dark:text-amber-400',
        iconClassInactive: 'fa-user-clock text-slate-400',
        labelActive: 'text-amber-700 dark:text-amber-400',
        radioActive: 'border-amber-500',
        radioDot: 'bg-amber-500',
    },
    {
        value: 3,
        label: 'Resigned',
        desc: 'Employment has been terminated',
        activeClass: 'border-red-400 dark:border-red-600 bg-red-50 dark:bg-red-900/20',
        iconBg: 'bg-red-100 dark:bg-red-900/50',
        iconClass: 'fa-user-times text-red-600 dark:text-red-400',
        iconClassInactive: 'fa-user-times text-slate-400',
        labelActive: 'text-red-700 dark:text-red-400',
        radioActive: 'border-red-500',
        radioDot: 'bg-red-500',
    },
];

const selectStatus = (value) => {
    statusForm.value.status = value;
    if (value !== 3) {
        statusForm.value.resignation_date = props.data.employee.separation_date || '';
        statusFormErrors.value.resignation_date = '';
    }
};

const saveStatusUpdate = async () => {
    if (statusForm.value.status === 3 && !statusForm.value.resignation_date) {
        statusFormErrors.value.resignation_date = 'Resignation date is required.';
        return;
    }

    const payload = {
        id: props.data.employee.id,
        status: statusForm.value.status,
        separation_date: statusForm.value.status === 3 ? statusForm.value.resignation_date : null,
        type: 'status_update'
    };
    
    await handleUpdateDetails(payload, {
        successMessage: 'Employee status updated successfully',
        errorMessage: 'Failed to update employee status',
        onSuccess: () => {
            isEmployeeStatusModalVisible.value = false;
            emit('success');
        }
    });
};
</script>