<template>
    <div class="card mb-3">
        <div class="card-header pb-0 m-0 pt-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Remuneration</h5>
                </div>
                <div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm me-2" type="button" @click="showModal('renumeration')">
                            <span class="far fa-edit" data-fa-transform="shrink-3"></span>
                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Edit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane active" id="employment-type" role="tabpanel" aria-labelledby="employment-type-tab">
                    <div class="row mx-0 border-bottom p-3">
                        <div class="col-md-12 mb-3" v-for="(row, index) in compensation_form.compensation" :key="index">
                            <h4 class="fs-9 fw-bold mb-2">{{ row.header }}</h4>
                            <div class="row">
                                <div :class="`${field.col} mb-md-2`" v-for="(field, index) in row.type" :key="index">
                                    <div class="text-muted fw-medium mb-max-2">
                                        <div class="me-2"><i :class="`${field.icon} me-2`"></i>{{ field.label }}:</div>
                                        <span v-if="field.label !== 'Salary'" :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                        <div v-else class="d-flex justify-content-between align-items-center">
                                            <span :class="field.spanClass">{{ field.value ?? 'N/A' }}</span>
                                            <a type="button" class="badge bg-success text-decoration-none"
                                                @click="showModal('salary')">
                                                <i class="btn-icon-prepend bx bx-lock-alt"></i>
                                                Show Salary
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <h4 class="fs-9 fw-bold mb-2">Manual Compensation</h4>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-user me-2"></i>SSS:
                                        <span class="text-secondary">{{ data.employee?.sss_type ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Period: <span
                                            class="text-secondary">{{ data.employee?.sss_period_type ? data.employee?.sss_period_type : 'No Deduction' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-dollar me-2"></i>SSS
                                        Amount: <span class="text-secondary">{{ isNaN(Number(data.employee?.sss_amount)) ? '0.00' : Number(data.employee?.sss_amount).toFixed(2) }}</span></p>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-user me-2"></i>Pag-ibig: <span
                                            class="text-secondary">{{ data.employee?.ibig_type ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Period: <span
                                            class="text-secondary">{{ data.employee?.ibig_period_type ? data.employee?.ibig_period_type : 'No Deduction' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-dollar me-2"></i>Pag-ibig
                                        Amount: <span class="text-secondary">{{ isNaN(Number(data.employee?.ibig_amount)) ? '0.00' : Number(data.employee?.ibig_amount).toFixed(2) }}</span></p>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-user me-2"></i>Philhealth:
                                        <span class="text-secondary">{{ data.employee?.philhealth_type ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Period: <span
                                            class="text-secondary">{{ data.employee?.philhealth_period_type ? data.employee?.philhealth_period_type : 'No Deduction' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-dollar me-2"></i>Philhealth
                                        Amount: <span class="text-secondary">{{ isNaN(Number(data.employee?.philhealth_amount)) ? '0.00' : Number(data.employee?.philhealth_amount).toFixed(2) }}</span></p>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <p class="text-muted fw-medium mb-0"><i class="bx bx-user me-2"></i>Internal
                                        Revenue: <span class="text-secondary">{{ data.employee?.internal_revenue ?? 'N/A' }}</span></p>
                                    <p class="text-muted fw-medium mb-0"><i
                                            class="mdi mdi-calendar-blank me-2"></i>Period: <span
                                            class="text-secondary">{{ data.employee?.internal_revenue_period_type ? data.employee?.internal_revenue_period_type : 'Is Deducted' }}</span></p>
                                    <p class="text-muted fw-medium mb-0 me-2">
                                        <i class="bx bx-user me-2"></i>With Previous Employer:
                                    </p>
                                    <div class="d-flex gap-4 align-items-start">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" v-model="prev_employer" :true-value="1" :false-value="0" @change="changePrevEmployer"/>
                                            <label class="form-check-label mb-0" for="yes">Yes</label>
                                        </div>
                                        <a type="button" class="badge bg-success text-decoration-none" v-if="prev_employer === 1" style="margin: 2px;" @click="showModal('prevEmployer')">
                                            {{ updatePrevEmployerText }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <h4 class="fs-9 fw-bold mb-2">Benefits</h4>
                            <div class="tab-pane active show" id="team-tab" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="me-2 text-muted fw-medium">Allowances</div>
                                    <a type="button" class="badge bg-success text-decoration-none"
                                        @click="showModal('allowances')">Add Allowances</a>
                                </div>
                                <table-component :title="'Allowances'" :type="'table-bordered'"
                                    :header="{ column: ['Type', 'Method', 'Amount', 'Period', 'Action'] }" :body="{
                                        addClass: { method: 'text-center', amount: 'text-end', period: 'text-center', button: 'text-center' },
                                        column:
                                            ['type', 'method', 'amount', 'period',
                                                {
                                                    type: 'button',
                                                    buttons: [
                                                        {
                                                            label: 'Edit',
                                                            icon: 'far fa-edit',
                                                            class: 'btn-primary',
                                                            action: (row) => showModal('updateallowance', row)
                                                        },
                                                        {
                                                            label: 'Delete',
                                                            icon: 'fas fa-trash-alt',
                                                            class: 'btn-danger',
                                                            action: (row) => deleteRowType('allowances', row.id)
                                                        }
                                                    ]
                                                }
                                            ]
                                    }" 
                                    :addClass="{
                                        header: { thead: 'table-bg-200', th: 'border' },
                                        body: { td: 'border-start border-end border-bottom' }
                                    }" 
                                    :formatType="{ amount: 'amount' }" 
                                    :data="data.allowances"
                                    :forms="{ 'sort': true, 'search': true }"
                                    @page_changed="(page) => changePage(page, 'allowances')"
                                    @search="(filter, type) => filterDataTable(filter, type, 'allowances')"
                                    :isLoading="isLoading.allowances">
                                </table-component>
                                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                    <div class="me-2 text-muted fw-medium">Leaves Entitlement</div>
                                    <a type="button" class="badge bg-success text-decoration-none"
                                        @click="showModal('leaves')">Add Leaves</a>
                                </div>
                                <table-component :title="'Leaves Entitlement'" :type="'table-bordered'"
                                    :header="{ column: ['Leaves', 'Entitlement<br>(Day/s)', 'Used<br>(Day/s)', 'Balance<br>(Day/s)', 'Action'] }"
                                    :body="{
                                        addClass: { entitle: 'text-end', used: 'text-end', balance: 'text-end', button: 'text-center' },
                                        column:
                                            ['leavetype', 'entitle', 'used', 'balance',
                                                {
                                                    type: 'button',
                                                    buttons: [
                                                        {
                                                            label: 'Edit',
                                                            icon: 'far fa-edit',
                                                            class: 'btn-primary',
                                                            action: (row) => showModal('updateleaves', row)
                                                        },
                                                        {
                                                            label: 'Delete',
                                                            icon: 'fas fa-trash-alt',
                                                            class: 'btn-danger',
                                                            action: (row) => deleteRowType('leaves', row.id)
                                                        }
                                                    ]
                                                }
                                            ]
                                    }" 
                                    :addClass="{
                                        header: { thead: 'table-bg-200', th: 'border' },
                                        body: { td: 'border-start border-end border-bottom' },
                                    }" 
                                    :formatType="{ amount: 'amount' }" 
                                    :data="data.leaves"
                                    :forms="{ 'sort': true, 'search': true }"
                                    @page_changed="(page) => changePage(page, 'leaves')"
                                    @search="(filter, type) => filterDataTable(filter, type, 'leaves')"
                                    :isLoading="isLoading.leaves">
                                </table-component>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Renumeration Modal -->
        <edit-remuneration v-if="!isMobile" v-model:show="showEditRenumerationModal" :modal-type="modalType" :employee-details="data.employee" :options="data.options" @details-updated="onDetailsUpdated" />
        <!-- General Information Drawer for Mobile -->
        <remuneration-drawer v-else v-model:show="showEditRenumerationModal" :modal-type="modalType" :employee-details="data.employee" :options="data.options" @details-updated="onDetailsUpdated" />

        <!-- Salary Modal -->
        <ShowSalary ref="showSalaryRef" v-model:show="showSalaryModal" :idacct="data.employee?.id" :data="salhis" />
        
        <!-- Allowance Modal -->
        <allowance v-model:show="employeesDetailsStore.showAllowanceModal.value" :data="allowanceData" :idacct="data.employee?.id" :options="data.options" @submit="handleSubmitTableRow" />
        <allowance v-model:show="employeesDetailsStore.showUpdateAllowanceModal.value" :data="allowanceData" :idacct="data.employee?.id" :options="data.options" @submit="handleUpdateTableRow" :button-text="'Update'" />
        
        <!-- Leaves Modal -->
        <leaves v-model:show="employeesDetailsStore.showLeaveModal.value" :data="leavesData" :idacct="data.employee?.id" :options="data.options" @submit="handleSubmitTableRow" />
        <leaves v-model:show="employeesDetailsStore.showUpdateLeaveModal.value" :data="leavesData" :idacct="data.employee?.id" :options="data.options" @submit="handleUpdateTableRow" :button-text="'Update'" />

        <!-- Previous Employer Modal -->
        <previous-employer-drawer v-if="isMobile" v-model:show="showPrevEmployerModal" :prev="prev" :button-text="'Confirm'" />
        <previous-employer v-else v-model:show="showPrevEmployerModal" :prev="prev" :button-text="'Confirm'" />
    </div>
</template>

<script setup>
import { ref, computed, watch  } from 'vue';
import { format } from 'date-fns';
import { useEmployeesDetails } from '@/src/module/hr/employees/script/useEmployeesDetails';
import { useApiRequest } from '../../../script/useApiRequest';
import { useToast } from "vue-toastification";
import { isMobile } from '@/src/utils/useDevice';

// Components
import TableComponent from '@/src/components/custom/TableComponent.vue';
import ShowSalary from '../modals/ShowSalary.vue';
import Allowance from '../modals/Allowance.vue';
import Leaves from '../modals/Leaves.vue';
import EditRemuneration from '../modals/EditRemuneration.vue';
import RemunerationDrawer from '../mobile/RemunerationDrawer.vue';
import PreviousEmployer from '../modals/PreviousEmployer.vue';
import PreviousEmployerDrawer from '../mobile/PreviousEmployerDrawer.vue';

const employeesDetailsStore = useEmployeesDetails();
const apiRequest = useApiRequest();
const toast = useToast();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Object,
        required: true
    },
    fetchEmployeeDetails: {
        type: Function,
        required: true
    }
});

const updatePrevEmployerText = ref('Show Previous Employer');
const leaves = ref([]);
const employee = ref({
    prev_employer: 0
});
const prev = ref({
    gross: 0.00,
    taxable: 0.00,
    nontax: 0.00,
    additional: 0.00,
    month13th: 0.00,
    deminimis: 0.00,
    taxwithheld: 0.00,
});
const showSalaryModal = ref(false);
const salhis = ref({
    salary: 0,
    effective_date: null,
    salary_history: []
});
const allowanceData = ref({ amount: 0.00, period_arr: [] });
const leavesData = ref({ entitle: 0 });
const showEditRenumerationModal = ref(false);
const modalType = ref('remuneration');
const showPrevEmployerModal = ref(false);
const prev_employer = ref(false);
const showSalaryRef = ref(null)

watch(() => props.data.employee, (employeeDetails) => {
    if (employeeDetails) {
      employee.value = employeeDetails
        prev_employer.value = employeeDetails.prev_employer;
    }
  }, { immediate: true }
)

const compensation_form = computed(() => {
    const details = {
        compensation: [
            {
                header: 'Compensation',
                type: [
                    {'label': 'Salary', 'col': 'col-md-3', 'value': employee.value?.salary?.toString().replace(/./g, '•') ?? '', 'icon': 'bx bx-dollar', 'spanClass': 'text-secondary'},
                    {'label': 'Effective Date', 'col': 'col-md-3', 'value': employee.value?.salary_effective_date ? format(new Date(employee.value?.salary_effective_date), 'MMMM d, yyyy') : 'N/A', 'icon': 'mdi mdi-calendar-blank', 'spanClass': 'text-secondary'},
                    {'label': 'Paygroup', 'col': 'col-md-3', 'value': employee.value?.paygrp, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Remaining Period', 'col': 'col-md-3', 'value': employee.value?.remaining_period, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Service Charge', 'col': 'col-md-3', 'value': employee.value?.sc_stat, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'CBA', 'col': 'col-md-3', 'value': employee.value?.cba, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Days in a Month', 'col': 'col-md-3', 'value': employee.value?.daysmonth, 'icon': 'bx bx-moon', 'spanClass': 'text-secondary'},
                    {'label': 'Release Through', 'col': 'col-md-3', 'value': employee.value?.payrelease, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'Basic Pay', 'col': 'col-md-3', 'value': employee.value?.basicpay, 'icon': 'bx bx-dollar-circle', 'spanClass': 'text-secondary'},
                    {'label': 'Absences', 'col': 'col-md-3', 'value': employee.value?.absences, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Lates', 'col': 'col-md-3', 'value': employee.value?.lates, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                    {'label': 'Undertime', 'col': 'col-md-3', 'value': employee.value?.undertime, 'icon': 'bx bx-user', 'spanClass': 'text-secondary'},
                ],
            },
        ]
    };

    return details;
});

const showModal = (type, field = {}) => {
    const response = {};
    Object.entries(field).forEach(([key, value]) => {
        response[key] = value;
    });
    
    if (type == 'salary') {
        showSalaryVisibility();
    }
    if (type == 'allowances') {
        employeesDetailsStore.showAllowanceModal.value = true;
        allowanceData.value = { amount: 0.00, period_arr: [] };
    }
    if (type == 'updateallowance') {
        employeesDetailsStore.showUpdateAllowanceModal.value = true;
        allowanceData.value = response;
    }
    if (type == 'leaves'){
        employeesDetailsStore.showLeaveModal.value = true;
        leavesData.value = { entitle: 0 };
    };
    if (type == 'updateleaves'){
        employeesDetailsStore.showUpdateLeaveModal.value = true;
        leavesData.value = response;
    };
    if (type == 'renumeration'){
        showEditRenumerationModal.value = true;
    };
    if (type == 'prevEmployer'){
        showPrevEmployerModal.value = true;

        apiRequest.showPrevEmployer({ idacct: employee.value.id }).then((res) => {
             prev.value = {
                id: employee.value.id,
                idpaygrp: employee.value.idpaygrp,
                prev_employer: 1,
                employer: res.prev_employername,
                tin: res.prev_tin,
                registered_address: res.prev_regaddr,
                zip_code: res.prev_code,
                gross: res.prev_gross_amount ?? 0.00,
                taxable: res.prev_taxincome ?? 0.00,
                nontax: res.prev_nontaxincome ?? 0.00,
                additional: res.prev_additional_exclusion ?? 0.00,
                month13th: res.prev_13th_month_pay ?? 0.00,
                deminimis: res.prev_deminimis ?? 0.00,
                taxwithheld: res.prev_wtax ?? 0.00,
                type: 'previous_employer',
            };
        });
    };
};

const showSalaryVisibility = async () => {
    await Swal.fire({
        title: "Enter password to Access Salary",
        input: "password",
        inputLabel: "Password",
        inputPlaceholder: "Enter password",
        inputAttributes: {
            maxlength: "10",
            autocapitalize: "off",
            autocorrect: "off"
        },
        showCancelButton: true,
        confirmButtonText: "Submit",
        showLoaderOnConfirm: true,
        preConfirm: async (password) => {
            if (!password) {
                Swal.showValidationMessage('Please enter a password');
                return false;
            }

            const data = {
                password: password,
                idacct: employee.value?.id,
            }

            await apiRequest.showSalary(data).then((res) => {
                showSalaryRef.value?.resetState();
                showSalaryModal.value = true;
                salhis.value.salary_history = res.salary_history;
                salhis.value.salary = res.salary;
                salhis.value.effective_date = res.effective_date;
            }).catch((e) => {
                Swal.showValidationMessage(e.original.response.data.message);
            });
        }
    });
}

const changePrevEmployer = async() => {
    if (employee.value.prev_employer === 1) {
        const result = await Swal.fire({
            title: 'Reset Previous Employer?',
            text: 'Unchecking this will reset the Previous Employer information for this employee. Do you want to continue?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reset it!',
            cancelButtonText: 'Cancel',
        });

        if (result.isConfirmed) {
            employee.value.prev_employer = 0;
            const params = {
                id: employee.value.id,
                prev_employer: 0,
                type: 'previous_employer',
            }
            apiRequest.updateEmployeeDetails(params).then(() => {
                toast.success('Previous Employer information has been reset.', { timeout: 3000});
            });
        } else {
            prev_employer.value = 1;
        }
    }
}

const handleSubmitTableRow = (type, field, idacct) => {
    employeesDetailsStore.handleSubmitTableRow(type, field, idacct).then((res) => {
       if (!res) return;

       props.isLoading[type] = true;
       if (type === 'allowances') {
           props.data.allowances = res;
       }
       if (type === 'leaves') {
           props.data.leaves = res;
       }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const handleUpdateTableRow = (type, field, idacct) => {
    employeesDetailsStore.handleUpdateTableRow(type, field, idacct).then((res) => {
       if (!res) return;

       props.isLoading[type] = true;
       if (type === 'allowances') {
           props.data.allowances = res;
       }
       if (type === 'leaves') {
           props.data.leaves = res;
       }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const deleteRowType = (type, id) => {
    employeesDetailsStore.handleDeleteTableRow(type, id, employee.value?.id).then((res) => {
        if (!res) return;
        
        props.isLoading[type] = true;
        if (type === 'allowances') {
            props.data.allowances = res;
        }
        if (type === 'leaves') {
            props.data.leaves = res;
        }
    }).catch((e) => {
       toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const changePage = async (page, type) => {
    const idacct = employee.value?.id;
    await employeesDetailsStore.changePage(page, type, idacct).then((res) => {
        if (!res) return;
        props.isLoading[type] = true;
        if (type === 'allowances') {
            props.data.allowances = res;
        }
    }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

const filterDataTable = async (filter, filterType, type) => {
    const idacct = props.data.employee?.id;
    const params = { idacct };
    params[filterType] = filter;
    params['type'] = type;

   await employeesDetailsStore.fetchTableData(params).then((res) => {
       if (!res) return;
       props.isLoading[type] = true;
       if (type === 'allowances') {
           props.data.allowances = res;
       }
       if (type === 'leaves') {
           props.data.leaves = res;
       }
   }).finally(() => {
        setTimeout(() => {
            props.isLoading[type] = false;
        }, 500);
    });
}

function onDetailsUpdated(newDetails) {
  props.fetchEmployeeDetails({ empid: newDetails.empid });
}

</script>