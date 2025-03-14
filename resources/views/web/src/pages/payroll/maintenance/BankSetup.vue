<style scoped>
@import '/public/assets/css/payroll/main_payroll.css';
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Maintenance</a></li>
                <li class="breadcrumb-item active" aria-current="page">Bank List</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('bank_setup')">
                                    <a class="nav-link active" id="transactiontype" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <p class="d-none d-sm-block">Banks</p>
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
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addBankList">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#uploadBankList">
                                        <span class="mdi mdi-upload"></span> &nbsp; Upload
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" v-if="currentTab === 'bank_setup'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Acronym</th>
                                        <th class="custom-th">Bank</th>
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
                                    <tr v-else v-for="bl in data.data" :key="bl.acronym">
                                        <td>
                                            <div v-if="edit.id !== bl.id">{{ bl.acronym }}</div>
                                            <div v-else>
                                                <input id="acronym" type="text" class="form-control" v-model="edit.acronym" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== bl.id">{{ bl.bank }}</div>
                                            <div v-else>
                                                <input id="bank" type="text" class="form-control" v-model="edit.bank" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== bl.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': bl.statname === 'Active',
                                                            'status-disabled': bl.statname === 'Disable'
                                                        }">
                                                        {{ bl.statname }}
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
                                                <template v-if="edit.id === bl.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveBankSetup" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveBankSetup() : editBankSetup(bl)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteBankList(bl)" title="Delete">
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
                                        v-model="filter.bank"
                                        :placeholder="'Enter Bank List Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <CSelect :options="filterOptions.flr_bnklist" v-model="filter.acronym" :placeholder="'Select Acronym'" />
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
        <div class="modal fade" id="addBankList" tabindex="-1" aria-labelledby="addBankListLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBankListLabel">Create Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddBankList">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.acronym"
                                        :placeholder="'Enter Bank Acronym'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.bank"
                                        :placeholder="'Enter Bank Description'"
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddBankList">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div class="modal fade" id="uploadBankList" tabindex="-1" aria-labelledby="uploadBankListLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
            <div class="modal-content upload-container">
                <div class="modal-header">
                <h5 class="modal-title">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                <form id="dropzoneForm" class="dropzone"></form>
                </div>

                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary upload-btn" @click="uploadFiles">Upload</button>
                </div> -->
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
                    Bank List
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">ACRONYM</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">BANK</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="bl in data.data" :key="bl.acronym">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bl.acronym }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bl.bank }}</td>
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
import Dropzone from "dropzone";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const printContent = inject('printContent');

const dropzoneRef = ref(null);

const add = ref({
    acronym : '',
    bank : '',
});

const edit = ref({
    id : '',
    acronym : '',
    bank:  '',
    status : ''
});

const errors = ref({
    acronym: '',
    bank: '',
    status: ''
});

const filter = ref({
    desc : '',
});

const filterOptions = ref({
    flr_bnklist : [],
});

async function getBankList(params = {}) {
    isLoading.value = true;

    await axios.get("api/payroll/bankList", { params }).then((res) => {
        data.value = res.data.banklist;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getBankList();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchFilter', 'addBankList', 'uploadBankList'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });

    dropzoneRef.value = new Dropzone("#dropzoneForm", {
        url: "/upload", // Set your backend API for uploading files
        autoProcessQueue: false, // Manual upload trigger
        maxFiles: 5, // Max 5 files at a time
        maxFilesize: 10, // Max 10MB per file
        acceptedFiles: ".xls,.xlsx,.csv,.doc,.docx,.pdf,.txt", // Allowed file types
        addRemoveLinks: true, // Show remove file option
        dictDefaultMessage: `
            <div class="dropzone-message">
                <span style="font-size: 50px" class="mdi mdi-cloud-upload-outline upload-icon"></span>
                <br>
                Drag & Drop files here or Click to Upload
            </div>
        `,
        dictRemoveFile: "Remove",
        parallelUploads: 5, // Allow multiple file uploads
    });
});

const uploadFiles = () => {
  if (dropzoneRef.value) {
    dropzoneRef.value.processQueue();
  }
};

const currentTab = ref('bank_setup');
const isDisabled = ref({
    'bank_setup': true,
});

const changeTab = (tab) => {
    currentTab.value = tab;
    getBankList();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "bank" });
        
        XLSX.writeFile(workbook, "BankList.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        acronym: filter.value.acronym,
        bank: filter.value.bank,
        status: filter.value.status
    };
    await getBankList(urlData);
}

const handleAddBankList = async () => {
    const fields = ['acronym', 'bank'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) {
            if (field === 'acronym') errors.value[field] = 'Acronym is required.';
            if (field === 'bank') errors.value[field] = 'Bank Description is required.';
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await axios.post("api/payroll/addBankList", add.value);
        if (data.success) {
            add.value = { acronym: '',
                            bank: '',
                        };
            await getBankList();
            $("#addBankList").modal("hide");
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
            showAlert('error', error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the bank list. Please try again.');
        }
    }
};


async function handleReset() {
    filter.value.acronym = '';
    filter.value.bank = '';
    filter.value.status = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getBankList(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getBankList(urlData);
}

let originalData = {};

const editBankSetup = (bank) => {
    originalData = { ...bank };

    edit.value.id = bank.id;
    edit.value.acronym = bank.acronym;
    edit.value.bank = bank.bank;
    edit.value.status = bank.status;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        acronym: '',
        bank: '',
        status: '',
    };
};

const saveBankSetup = async () => {
    try {
        const response = await axios.post('/api/payroll/updateBankList', {
            id: edit.value.id,
            acronym: edit.value.acronym,
            bank: edit.value.bank,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                acronym: '',
                bank: '',
                status: ''
            };
            await getBankList();
            $('#editBankSetup').modal('hide');
            showAlert('success', 'Success', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating bank list:', error);
        showAlert('error', 'Error', 'An error occurred while updating the bank list.');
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

const deleteBankList = async (blist) => {
    console.log(blist);
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${blist.bank}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/payroll/deleteBankList', {
                id: blist.id,
                bank: blist.bank
            });

            if (response.data.success) {
                await getBankList();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting bank list:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the bank list.');
        }
    }
};
</script>