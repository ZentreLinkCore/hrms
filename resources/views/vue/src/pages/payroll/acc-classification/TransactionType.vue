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
                <li class="breadcrumb-item active" aria-current="page">Transaction Types</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('transaction_types')">
                                    <a class="nav-link active" id="transactiontype" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <p class="d-none d-sm-block">Transaction Types</p>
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
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addTransactionTypes">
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
                        <div class="table-responsive" v-if="currentTab === 'transaction_types'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Class</th>
                                        <th class="custom-th">COA Code</th>
                                        <th class="custom-th">Chart of Account</th>
                                        <th class="custom-th">Entry Type</th>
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
                                    <tr v-else v-for="tt in data.data" :key="tt.code">
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.code }}</div>
                                            <!-- <div v-else>
                                                <input id="code" type="text" class="form-control" v-model="edit.code" />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.desc }}</div>
                                            <!-- <div v-else>
                                                <input id="tclass_desc" type="text" class="form-control" v-model="edit.tclass_desc" />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.tclassdesc }}</div>
                                            <!-- <div v-else>
                                                <CSelect 
                                                    v-model="edit.istax"
                                                    :options="[
                                                        {value: '0', label: 'Non-Taxable'}, 
                                                        {value: '1', label: 'Taxable'}]" 
                                                    :placeholder="'Select Tax Type'"
                                                />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.coa_code }}</div>
                                            <!-- <div v-else>
                                                <CSelect 
                                                    v-model="edit.transtype"
                                                    :options="[
                                                        {value: '0', label: 'Deductions'}, 
                                                        {value: '1', label: 'Earnings'}]" 
                                                    :placeholder="'Select Transaction Type'" 
                                                />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.coa_desc }}</div>
                                            <!-- <div v-else>
                                                <CSelect 
                                                    v-model="edit.transtype"
                                                    :options="[
                                                        {value: '0', label: 'Deductions'}, 
                                                        {value: '1', label: 'Earnings'}]" 
                                                    :placeholder="'Select Transaction Type'" 
                                                />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">{{ tt.entrytype_name }}</div>
                                            <!-- <div v-else>
                                                <CSelect 
                                                    v-model="edit.transtype"
                                                    :options="[
                                                        {value: '0', label: 'Deductions'}, 
                                                        {value: '1', label: 'Earnings'}]" 
                                                    :placeholder="'Select Transaction Type'" 
                                                />
                                            </div> -->
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tt.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': tt.statname === 'Active',
                                                            'status-disabled': tt.statname === 'Disable'
                                                        }">
                                                        {{ tt.statname }}
                                                </span>
                                            </div>
                                            <!-- <div v-else>
                                                <CSelect 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 1, label: 'Active'}, 
                                                        {value: 0, label: 'Disable'}]" 
                                                    :placeholder="'Select Status'" 
                                                />
                                            </div> -->
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === tt.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveTransactionType" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveTransactionType() : editTransactionClass(tt)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteTransactionClass(tt)" title="Delete">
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
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="filter.desc"
                                        :placeholder="'Enter Transaction Types Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.ttype_code" v-model="filter.ttype_code" :placeholder="'Select Code'" />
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
        <div class="modal fade" id="addTransactionTypes" tabindex="-1" aria-labelledby="addTransactionTypesLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTransactionTypesLabel">Create Transaction Types</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddTransactionTypes">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.ttypes_desc"
                                        :placeholder="'Enter Transaction Types Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.code"
                                        :placeholder="'Enter Code'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <CSelect :options="filterOptions.tclassdesc" v-model="add.tclass" :placeholder="'Select Transaction Class'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.entrytype" multiple
                                        :options="[
                                            {value: 'B', label: 'Batch Entry'}, 
                                            {value: 'R', label: 'Recurring Entry'}, 
                                            {value: 'BN', label: 'Bonus Entry'}]" 
                                        :placeholder="'Select Entry Type'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <CSelect :options="filterOptions.coa_desc" v-model="add.coa" :placeholder="'Select Chart of Account'" />
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal">
                        <i class="mdi mdi-cancel"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddTransactionTypes">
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
                    Transaction Types
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Class</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">COA Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Chart of Account</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Entry Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="tt in data.data" :key="tt.code">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.code }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.tclassdesc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.coa_code }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.coa_desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.entrytype_name }}</td>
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
    ttypes_desc : '',
    tclass : '',
    entrytype : [],
    coa : '',
});

const edit = ref({
    id : '',
    code : '',
    tclass_desc:  '',
    istax : '',
    transtype : '',
    status : ''
});

const errors = ref({
    code: '',
    tclass_desc: '',
    istax : '',
    transtype : '',
    status: ''
});

const filter = ref({
    desc : '',
});

const filterOptions = ref({
    tclassdesc : [],
    coa_desc : [],
    ttype_code : [],
});

async function getTransactionType(params = {}) {
    isLoading.value = true;

    await axios.get("api/payroll/transactionTypes", { params }).then((res) => {
        data.value = res.data.transtypes;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getTransactionType();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchFilter', 'addTransactionTypes'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});

const currentTab = ref('transaction_types');
const isDisabled = ref({
    'transaction_types': true,
});

const changeTab = (tab) => {
    currentTab.value = tab;
    getTransactionType();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "transactiontype" });
        
        XLSX.writeFile(workbook, "TransactionType.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        desc: filter.value.desc,
        ttype_code: filter.value.ttype_code,
        status: filter.value.status,
    };
    await getTransactionType(urlData);
}

const handleAddTransactionTypes = async () => {
    const fields = ['ttypes_desc', 'code', 'tclass', 'entrytype', 'coa'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) {
            if (field === 'code') errors.value[field] = 'Code is required.';
            if (field === 'ttypes_desc') errors.value[field] = 'Description is required.';
            if (field === 'tclass') errors.value[field] = 'Transaction Class is required.';
            if (field === 'entrytype') errors.value[field] = 'Entry Type is required.';
            if (field === 'coa') errors.value[field] = 'Chart of Account is required.';
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await axios.post("api/payroll/addTransactionTypes", add.value);
        if (data.success) {
            add.value = { code: '',
                          ttypes_desc: '',
                          tclassdesc: '',
                          entrytype: '',
                          coa: '',
                        };
            await getTransactionType();
            $("#addTransactionTypes").modal("hide");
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
            showAlert('error', error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the transaction type. Please try again.');
        }
    }
};


async function handleReset() {
    filter.value.desc = '';
    filter.value.ttype_code = '';
    filter.value.status = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getTransactionType(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getTransactionType(urlData);
}

let originalData = {};

const editTransactionClass = (tclass) => {
    originalData = { ...tclass };

    edit.value.id = tclass.id;
    edit.value.code = tclass.code;
    edit.value.tclass_desc = tclass.desc;
    edit.value.istax = tclass.istax;
    edit.value.transtype = tclass.transtype;
    edit.value.status = tclass.status;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        code: '',
        tclass_desc: '',
        istax: '',
        transtype: '',
        status: '',
    };
};

const saveTransactionType = async () => {
    try {
        const response = await axios.post('/api/payroll/updateTransactionClass', {
            id: edit.value.id,
            code: edit.value.code,
            tclass_desc: edit.value.tclass_desc,
            istax: edit.value.istax,
            transtype: edit.value.transtype,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                code: '',
                tclass_desc: '',
                istax: '',
                transtype: '',
                status: ''
            };
            await getTransactionType();
            $('#editTransactionClass').modal('hide');
            showAlert('success', 'Success', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating transaction class:', error);
        showAlert('error', 'Error', 'An error occurred while updating the transaction class.');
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

const deleteTransactionClass = async (tclass) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${tclass.desc}" transaction class?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/payroll/deleteTransactionClass', {
                id: tclass.id,
                tclass_desc: tclass.desc
            });

            if (response.data.success) {
                await getTransactionType();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting transaction class:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the transaction class.');
        }
    }
};
</script>