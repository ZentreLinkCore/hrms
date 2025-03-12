<style scoped>
@import '/public/assets/css/payroll/account_classification.css';
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Account Classification</a></li>
                <li class="breadcrumb-item active" aria-current="page">Loan Types</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('loan_types')">
                                    <a class="nav-link active" id="transactiontype" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <p class="d-none d-sm-block">Loan Types</p>
                                    </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <div class="d-flex">
                                <div class="d-flex align-items-center">
                                    <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="500">500</option>
                                    </select>
                                    <label class="ms-2">entries</label>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addLoanTypes">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" v-if="currentTab === 'loan_types'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Type</th>
                                        <th class="custom-th">Mode</th>
                                        <th class="custom-th">Transaction Type</th>
                                        <th class="custom-th">Priority</th>
                                        <th class="custom-th">Status</th>
                                        <th class="custom-th" style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="isLoading">
                                        <td style="text-align: center"></td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="lt in data.data" :key="lt.code">
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.code }}</div>
                                            <div v-else>
                                                <input id="code" type="text" class="form-control" v-model="edit.code" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.desc }}</div>
                                            <div v-else>
                                                <input id="ltypes_desc" type="text" class="form-control" v-model="edit.ltypes_desc" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.typename }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.type"
                                                    :options="[
                                                        {value: 1, label: 'Goverment'}, 
                                                        {value: 2, label: 'Company'}, 
                                                        {value: 3, label: 'Third Party'}]" 
                                                    :placeholder="'Select Status'" 
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.loan_mode }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.mode"
                                                    :options="[
                                                        {value: 'Fixed Amount', label: 'Fixed Amount'}, 
                                                        {value: 'Diminishing Interest', label: 'Diminishing Interest'}, 
                                                        {value: 'Percentage', label: 'Percentage'}]" 
                                                    :placeholder="'Select Loan Mode'" 
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.trans_type }}</div>
                                            <div v-else>
                                                <CSelect :options="filterOptions.trans_type" v-model="edit.trans_type" :placeholder="'Select Transaction Type'" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">{{ lt.priority }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.priority"
                                                    :options="[
                                                        {value: '1', label: '1'}, 
                                                        {value: '2', label: '2'}, 
                                                        {value: '3', label: '3'}, 
                                                        {value: '4', label: '4'}, 
                                                        {value: '5', label: '5'}]" 
                                                    :placeholder="'Select Priority'" 
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== lt.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': lt.statname === 'Active',
                                                            'status-disabled': lt.statname === 'Disable'
                                                        }">
                                                        {{ lt.statname }}
                                                </span>
                                            </div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 1, label: 'Active'}, 
                                                        {value: 0, label: 'Disable'}]" 
                                                    :placeholder="'Select Status'" 
                                                />
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === lt.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveLoanType" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveLoanType() : editLoanTypes(lt)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteLoanType(lt)" title="Delete">
                                                        <i class="mdi mdi-delete"></i>
                                                    </a>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <Pagination
            :data="{ from: data.from, to: data.to, total: data.total }"
            :currentPage="data.current_page || 1"
            :totalPages="data.last_page || 1"
            :limit="3"
            :isLoading="isLoading"
            @page-changed="changePage"
        />

        <!-- Search Modal -->
        <div class="modal fade" id="searchFilter" tabindex="-1" aria-labelledby="searchFilterLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchFilterLabel">Search</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <CSelect :options="filterOptions.loan_code" v-model="filter.loan_code" :placeholder="'Select Code'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="filter.desc"
                                        :placeholder="'Enter Loan Types Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.type"
                                        :options="[
                                            {value: 1, label: 'Goverment'}, 
                                            {value: 2, label: 'Company'}, 
                                            {value: 3, label: 'Third Party'}]" 
                                        :placeholder="'Select Status'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.status"
                                        :options="[
                                            {value: 1, label: 'Active'}, 
                                            {value: 0, label: 'Disable'}]" 
                                        :placeholder="'Select Status'" 
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" @click="handleReset">
                        <i class="btn-icon-prepend" data-feather="refresh-ccw"></i>
                        Reset
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleSearch">
                        <i class="btn-icon-prepend" data-feather="search"></i>
                        Search
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Add Modal -->
        <div class="modal fade" id="addLoanTypes" tabindex="-1" aria-labelledby="addLoanTypesLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLoanTypesLabel">Create Loan Types</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddLoanTypes">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.code"
                                        :placeholder="'Enter Loan Code'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.ltypes_desc"
                                        :placeholder="'Enter Loan Types Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <CSelect 
                                        v-model="add.type"
                                        :options="[
                                            {value: '1', label: 'Government'}, 
                                            {value: '2', label: 'Company'}, 
                                            {value: '3', label: 'Third Party'}]" 
                                        :placeholder="'Select Type'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.mode"
                                        :options="[
                                            {value: 'Fixed Amount', label: 'Fixed Amount'}, 
                                            {value: 'Diminishing Interest', label: 'Diminishing Interest'}, 
                                            {value: 'Percentage', label: 'Percentage'}]" 
                                        :placeholder="'Select Loan Mode'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <CSelect :options="filterOptions.trans_type" v-model="add.trans_type" :placeholder="'Select Transaction Type'" />
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.priority"
                                        :options="[
                                            {value: '1', label: '1'}, 
                                            {value: '2', label: '2'}, 
                                            {value: '3', label: '3'}, 
                                            {value: '4', label: '4'}, 
                                            {value: '5', label: '5'}]" 
                                        :placeholder="'Select Priority'" 
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal">
                        <i class="mdi mdi-cancel"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddLoanTypes">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Loan Types
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Type</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Mode</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Transaction Type</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Priority</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="lt in data.data" :key="lt.code">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.code }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.typename }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.loan_mode }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.trans_type }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ lt.priority }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import * as XLSX from "xlsx";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const printContent = inject('printContent');

const add = ref({
    code : '',
    ltypes_desc : '',
    type : '',
    mode : '',
    trans_type : '',
    priority : '',
});

const edit = ref({
    id : '',
    code : '',
    ltypes_desc:  '',
    type : '',
    mode : '',
    trans_type : '',
    priority : '',
    status : ''
});

const errors = ref({
    code: '',
    ltypes_desc: '',
    type : '',
    mode : '',
    trans_type : '',
    status: ''
});

const filter = ref({
    desc : '',
});

const filterOptions = ref({
    trans_type : [],
    loan_code : [],
});

async function getLoanTypes(params = {}) {
    isLoading.value = true;

    await axios.get("api/payroll/loanTypes", { params }).then((res) => {
        data.value = res.data.loantype;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getLoanTypes();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchFilter', 'addLoanTypes'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});

const currentTab = ref('loan_types');
const isDisabled = ref({
    'loan_types': true,
});

const changeTab = (tab) => {
    currentTab.value = tab;
    getLoanTypes();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "loantype" });
        
        XLSX.writeFile(workbook, "LoanTypes.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        desc: filter.value.desc,
        loan_code: filter.value.loan_code,
        type: filter.value.type,
        status: filter.value.status,
    };
    await getLoanTypes(urlData);
}

const handleAddLoanTypes = async () => {
    const fields = ['code', 'ltypes_desc', 'type', 'mode', 'priority'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) {
            if (field === 'code') errors.value[field] = 'Code is required.';
            if (field === 'ltypes_desc') errors.value[field] = 'Description is required.';
            if (field === 'type') errors.value[field] = 'Type is required.';
            if (field === 'mode') errors.value[field] = 'Loan mode is required.';
            if (field === 'priority') errors.value[field] = 'Priority is required.';
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await axios.post("api/payroll/addLoanTypes", add.value);
        if (data.success) {
            add.value = { code: '',
                            ltypes_desc: '',
                            type: '',
                            mode: '',
                            trans_type: '',
                            priority: '',
                        };
            await getLoanTypes();
            $("#addLoanTypes").modal("hide");
            showAlert('success', 'Success!', data.message);
        } else {
            showAlert('error', 'Error!', data.message);
        }
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = Object.assign({}, error.response.data.errors); 

            const errorMessages = Object.values(errors.value).flat().join('\n');
            showAlert('error', 'Validation Error', errorMessages);
        } else {
            showAlert('error', error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the loan type. Please try again.');
        }
    }
};


async function handleReset() {
    filter.value.desc = '';
    filter.value.loan_code = '';
    filter.value.type = '';
    filter.value.status = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getLoanTypes(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getLoanTypes(urlData);
}

let originalData = {};

const editLoanTypes = (ltype) => {
    originalData = { ...ltype };
    console.log(ltype);

    edit.value.id = ltype.id;
    edit.value.code = ltype.code;
    edit.value.ltypes_desc = ltype.desc;
    edit.value.type = ltype.type;
    edit.value.mode = ltype.loan_mode;
    edit.value.trans_type = ltype.idtrans;
    edit.value.priority = ltype.priority;
    edit.value.status = ltype.status;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        code: '',
        ltypes_desc: '',
        type: '',
        mode: '',
        trans_type: '',
        priority: '',
        status: '',
    };
};

const saveLoanType = async () => {
    try {
        const response = await axios.post('/api/payroll/updateLoanType', {
            id: edit.value.id,
            code: edit.value.code,
            ltypes_desc: edit.value.ltypes_desc,
            type: edit.value.type,
            mode: edit.value.mode,
            trans_type: edit.value.trans_type,
            priority: edit.value.priority,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                code: '',
                ltypes_desc: '',
                type: '',
                mode: '',
                trans_type: '',
                priority: '',
                status: ''
            };
            await getLoanTypes();
            $('#editLoanTypes').modal('hide');
            showAlert('success', 'Success', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating loan type:', error);
        showAlert('error', 'Error', 'An error occurred while updating the loan type.');
    }
};

// Alert for add and update
const showAlert = (icon, title, text) => {
    Swal.fire({
        icon,
        title,
        text,
        width: '250px',
        timer: 3000,
        didOpen: () => Object.assign(Swal.getPopup().style, {
            position: 'fixed',
            top: '175px',
            borderRadius: '8px',
            fontSize: '12px',
            zIndex: '9999'
        })
    });
};

const deleteLoanType = async (ltype) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${ltype.desc}" loan type?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/payroll/deleteLoanType', {
                id: ltype.id,
                ltype_desc: ltype.desc
            });

            if (response.data.success) {
                await getLoanTypes();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting loan type:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the loan type.');
        }
    }
};
</script>