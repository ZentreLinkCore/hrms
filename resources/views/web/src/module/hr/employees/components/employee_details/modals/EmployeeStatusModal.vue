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
                            }">
                            <i class="fa text-base transition-all duration-300" :class="{
                                'fa-user-check text-emerald-600 dark:text-emerald-400': statusForm.status === 1,
                                'fa-user-clock text-amber-600 dark:text-amber-400': statusForm.status === 2,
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

                <!-- Separation notice -->
                <div class="pt-1">
                    <div class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-700">
                        <i class="fa fa-info-circle text-slate-400 dark:text-slate-500 text-sm mt-0.5"></i>
                        <p class="text-[11px] leading-relaxed text-slate-500 dark:text-slate-400">
                            To mark an employee as <span class="font-semibold text-slate-600 dark:text-slate-300">resigned or separated</span>,
                            file it through <span class="font-semibold text-teal-600 dark:text-teal-400">HR → Separation</span>.
                            That workflow handles clearance and final-pay accountabilities.
                        </p>
                    </div>
                </div>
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
                        'bg-slate-500 hover:bg-slate-600': statusForm.status !== 1 && statusForm.status !== 2,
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
    status: 1
});

watch(() => props.data.employee, (newVal) => {
    if (newVal) {
        statusForm.value.status = newVal.status || 1;
    }
}, { immediate: true });

// Sync visibility with prop
const isEmployeeStatusModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

watch(isEmployeeStatusModalVisible, (val) => {
    if (val) {
        statusForm.value = {
            status: props.data.employee?.status || 1
        };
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
];

const selectStatus = (value) => {
    statusForm.value.status = value;
};

const saveStatusUpdate = async () => {
    const payload = {
        id: props.data.employee.id,
        status: statusForm.value.status,
        separation_date: null,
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