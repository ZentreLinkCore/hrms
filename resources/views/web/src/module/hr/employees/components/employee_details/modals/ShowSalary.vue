<style>
.salary-modal {
    max-width: 400px;
}
</style>

<template>
  <modal v-model:show="showSalaryModal" :dialogClass="'modal-dialog-centered'" :contentClass="'salary-modal'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-coins me-2 fs-9"></span>Current Salary &amp; History
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">View the current salary and salary history details.</p>
        </div>
        <button type="button" class="btn-close" @click="showSalaryModal = false"></button>
    </div>
    <div class="modal-body pb-0">
        <Loading :isVisible="isLoading" />
        <div class="row" v-if="showSalary">
            <div class="col-md-12 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-medium">
                        <div class="fs-10">Salary</div>
                        <span class="text-warning fs-8 fw-bolder">{{ data.salary }}</span>
                    </div>
                    <div class="fw-medium">
                        <button class="btn btn-outline-success btn-sm" type="button" @click="handleSalaryFormControl('update_salary')">
                            <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block">Update Salary</span>
                            <span class="far fa-edit ms-1" data-fa-transform="shrink-3"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-2">
                <div class="fw-medium">
                    <div class="fs-10">Effective Date</div>
                    <span class="fs-md-7 text-success fs-5 fw-bolder">{{ data.effective_date }}</span>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="checkInlineChecked">
                    <label class="form-check-label" for="checkInlineChecked">
                        Remember Password
                    </label>
                </div>
            </div>
            <!-- <div class="col-md-12">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success" @click="showHistory = true">Show Salary History</button>
                </div>
            </div> -->
        </div>
        <div class="row" v-if="showUpdateSalary">
            <div class="col-md-12 mb-3">
                <label class="form-label" for="newSalary">New Salary</label>
                <InputNumber 
                    inputClass="form-control inline-bottom"
                    v-model="newSalary.salaryAmount" 
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" 
                    fluid
                />
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Effective Date</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="newSalary.salaryEffectiveDate"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select Effective Date"
                    :inputClass="'form-control inline-bottom'"
                />
            </div>
        </div>
        <div v-if="showHistory">
            <form @submit.prevent="filterDataTable(filter.search, 'search', 'salhis')" @mousedown.stop>
                <div class="input-group mb-2">
                    <input class="form-control" type="text" placeholder="Search..." v-model="filter.search">
                    <button class="btn btn-icon border bg-transparent" type="submit" id="button-search-addon">
                        <span class="fa fa-search fs-10"></span>
                    </button>
                </div>
            </form>
            <table class="table table-bordered">
                <thead class="bg-200">
                    <tr>
                        <th class="text-center align-middle text-800 border-end">Amount</th>
                        <th class="text-center align-middle text-800 border-end">Effective Date</th>
                        <th class="text-center align-middle text-800">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-if="data.salary_history.data && data.salary_history.data.length > 0">
                        <tr v-for="(form, index) in data.salary_history.data" :key="index">
                            <td class="text-center align-middle text-800">{{ form.amount }}</td>
                            <td class="text-center align-middle text-800">{{ form.effective_date }}</td>
                            <td class="text-center align-middle text-800"><span :class="`badge ${ form.status == 1 ? 'bg-success' : form.status == 2 ? 'bg-info' : 'bg-secondary' }`">{{ form.stat_str }}</span></td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td class="text-center align-middle text-800" colspan="3">No salary history found.</td>
                    </tr>
                </tbody>
            </table>
            <div class="row">
                <div class="col-sm-12 mb-2">
                    <div class="text-center">
                        Showing: <b>{{ data.salary_history.from }}-{{ data.salary_history.to }}</b> of <b>{{ data.salary_history.total }}</b> result
                    </div>
                </div>
                <div class="col-sm-12 mb-3">
                    <div class="d-flex justify-content-center">
                        <center-pagination
                            :data="{ from: data.salary_history.from, to: data.salary_history.to, total: data.salary_history.total }"
                            :currentPage="data.salary_history.current_page || 1"
                            :totalPages="data.salary_history.last_page || 1"
                            :limit="3"
                            @page-changed="(page) => changePage(page, 'salhis')">
                        </center-pagination>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-flex justify-content-between w-100">
            <button v-if="showHistory || showUpdateSalary" class="btn btn-primary" type="button" @click="handleSalaryFormControl('salary')">Back</button>
            <button v-if="showSalary" type="button" class="btn btn-success" @click="handleSalaryFormControl('history')">History</button>
            <button v-if="showUpdateSalary" type="button" class="btn btn-success" @click="handleSalaryFormControl('submit')">Submit</button>
            <button v-if="!showUpdateSalary" class="btn btn-secondary" type="button" @click="showSalaryModal = false" :class="{'ms-auto': !showHistory}">Close</button>
        </div>
    </div>
  </modal>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useApiRequest } from '../../../script/useApiRequest';
import { useToast } from "vue-toastification";

// components
import Modal from '@/src/components/Modal.vue';
import CenterPagination from '@/src/components/custom/CenterPaginationComponent.vue';

const apiRequest = useApiRequest();

const props = defineProps({
    idacct: {
        type: Number,
        required: true,
        default: 0
    },
    showSalary: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({
            salary: 0,
            effective_date: null,
            salary_history: []
        })
    }
});

const emit = defineEmits(['update:show']);

const toast = useToast();

const showHistory = ref(false);
const showSalary = ref(true);
const filter = ref({
    search: ''
});
const newSalary = ref({
    salaryAmount: 0.00,
});
const showUpdateSalary = ref(false);
const isLoading = ref(false);

const showSalaryModal = computed({
  get: () => props.showSalary,
  set: (value) => emit('update:show', value)
});

const resetState = () => {
  showSalary.value = true;
  showUpdateSalary.value = false;
  showHistory.value = false;
}

defineExpose({ resetState });

const handleSalaryFormControl = async (type) => {
    isLoading.value = true;
    if(type === 'update_salary'){
        newSalary.value = {
            salaryAmount: 0.00,
        };
        showSalary.value = false;
        showUpdateSalary.value = true;
        showHistory.value = false;
    }
    if (type === 'history'){
        showHistory.value = true;
        showSalary.value = false;
        showUpdateSalary.value = false;
    }
    if (type === 'salary'){
        showSalary.value = true;
        showUpdateSalary.value = false;
        showHistory.value = false;
    }
    if (type === 'submit'){
        isLoading.value = false;
        const result = await Swal.fire({
            title: 'Are you sure',
            text: 'You want to update the Salary?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        });

        if (result.isConfirmed) {
            const params = {
                id: props.idacct,
                amount: newSalary.value.salaryAmount,
                effective_date: newSalary.value.salaryEffectiveDate,
                type: 'salhis'
            };
            isLoading.value = true;
            await apiRequest.updateEmployeeDetails(params).then((res) => {
                showUpdateSalary.value = false;
                showHistory.value = true;
                toast.success(res.message, { timeout: 3000 });
                params['idacct'] = props.idacct;
                fetchTableData(params);
            });
        }
    }
    setTimeout(() => {
        isLoading.value = false;
    }, 500);
};

async function changePage(page, type) {
    const idacct = props.idacct;
    await fetchTableData({ page, idacct, type });
}

async function filterDataTable(filter, filterType, type) {
    const idacct = props.idacct;
    const params = { idacct };
    params[filterType] = filter;
    params['type'] = type;
        
    await fetchTableData(params);
}

const fetchTableData = async (params = {}) => {
    await apiRequest.getTableData(params).then((res) => {
        if(params.type === 'salhis'){            
            props.data.salary_history = res.dataTable.salary_history;
            props.data.salary = res.dataTable.salary;
            props.data.effective_date = res.dataTable.effective_date;
        }
    })
}
</script>
