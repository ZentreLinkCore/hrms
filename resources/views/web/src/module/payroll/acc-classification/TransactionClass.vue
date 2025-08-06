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
                <li class="breadcrumb-item"><a href="#">Account Classification</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transaction Class</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="aside-body mb-3">
                            <ul class="nav nav-tabs mt-3" role="tablist">
                                <li class="nav-item" @click="changeTab('transaction_class')">
                                    <a class="nav-link active" id="transactionclass" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                        <p class="d-none d-sm-block">Transaction Class</p>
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
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addTransactionClass">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#uploadTransactionClass">
                                        <span class="mdi mdi-upload"></span> &nbsp; Upload
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportOvertimeRate"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" v-if="currentTab === 'transaction_class'">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Tax Type</th>
                                        <th class="custom-th">Transaction Type</th>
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
                                    <tr v-else v-for="tc in data.data" :key="tc.code">
                                        <td>
                                            <div v-if="edit.id !== tc.id">{{ tc.code }}</div>
                                            <div v-else>
                                                <input id="code" type="text" class="form-control" v-model="edit.code" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tc.id">{{ tc.desc }}</div>
                                            <div v-else>
                                                <input id="tclass_desc" type="text" class="form-control" v-model="edit.tclass_desc" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tc.id">{{ tc.taxstatname }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.istax"
                                                    :options="[
                                                        {value: '0', label: 'Non-Taxable'}, 
                                                        {value: '1', label: 'Taxable'}]" 
                                                    :placeholder="'Select Tax Type'"
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tc.id">{{ tc.transtypename }}</div>
                                            <div v-else>
                                                <CSelect 
                                                    v-model="edit.transtype"
                                                    :options="[
                                                        {value: '0', label: 'Deductions'}, 
                                                        {value: '1', label: 'Earnings'}]" 
                                                    :placeholder="'Select Transaction Type'" 
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== tc.id">
                                                <span class="status-indicator"
                                                    :class="{
                                                            'status-active': tc.statname === 'Active',
                                                            'status-disabled': tc.statname === 'Disable'
                                                        }">
                                                        {{ tc.statname }}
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
                                                <template v-if="edit.id === tc.id">
                                                    <a class="action-button save" href="javascript:;" @click="saveTransactionClass" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveTransactionClass() : editTransactionClass(tc)" title="Update">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deleteTransactionClass(tc)" title="Delete">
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
                                        :placeholder="'Enter Transaction Class Description'"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.tclass_code" v-model="filter.tclass_code" :placeholder="'Select Code'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.istax"
                                        :options="[
                                            {value: '0', label: 'Non-taxable'}, 
                                            {value: '1', label: 'Taxable'}]" 
                                        :placeholder="'Select Tax Type'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.transtype"
                                        :options="[
                                            {value: '0', label: 'Deductions'}, 
                                            {value: '1', label: 'Earnings'}]" 
                                        :placeholder="'Select Transaction Types'" 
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
        <div class="modal fade" id="addTransactionClass" tabindex="-1" aria-labelledby="addTransactionClassLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTransactionClassLabel">Create Transaction Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddTransactionClass">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text"
                                        class="form-control"
                                        v-model="add.tclass_desc"
                                        :placeholder="'Enter Transaction Class Description'"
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
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.istax"
                                        :options="[
                                            {value: '0', label: 'Non-Taxable'}, 
                                            {value: '1', label: 'Taxable'}]" 
                                        :placeholder="'Select Tax Type'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="add.transtype"
                                        :options="[
                                            {value: '0', label: 'Deductions'}, 
                                            {value: '1', label: 'Earnings'}]" 
                                        :placeholder="'Select Transaction Type'" 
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddTransactionClass">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div class="modal fade" id="uploadTransactionClass" tabindex="-1" aria-labelledby="uploadTransactionClassLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadTransactionClassLabel">Upload Files</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input
                            type="file"
                            ref="fileInput"
                            class="dropify"
                            data-max-file-size="10M"
                            data-allowed-file-extensions="xls xlsx csv"
                            @change="handleFileChange"
                        />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success me-auto" @click="exportTemplate">
                            Download Template
                        </button>
                        <button type="button" class="btn btn-info" @click="previewFile" :disabled="!selectedFile">
                            Preview
                        </button>
                        <button type="button" class="btn btn-primary" @click="uploadFile" :disabled="!selectedFile">
                            Upload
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
                    Transaction Class
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Tax Type</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Transaction Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="tc in data.data" :key="tc.code">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tc.code }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tc.desc }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tc.taxstatname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tc.transtypename }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Template Sample -->
        <div class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">CODE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">DESCRIPTION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">TAX TYPE</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">TRANSACTION TYPE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">OTREG</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Overtime Regular</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">1</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">1</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr>
                        <td colspan="2">TAX TYPE</td>
                    </tr>
                    <tr>
                        <td>ID</td>
                        <td>DESCRIPTION</td>
                    </tr>
                    <tr>
                        <td>0</td>
                        <td>Non-taxable</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Taxable</td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td colspan="2">TRANSACTION TYPE</td>
                    </tr>
                    <tr>
                        <td>ID</td>
                        <td>DESCRIPTION</td>
                    </tr>
                    <tr>
                        <td>0</td>
                        <td>Deduction</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Earnings</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instructions: Please use ID upon entry from "TAX TYPE" and "TRANSACTION TYPE" field from Transaction Class Temp sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Preview Modal -->
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
            <div class="modal-dialog custom-modal-width draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="previewModalLabel">File Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div v-if="fileType === 'image'">
                            <img :src="filePreview" alt="Preview Image" class="img-fluid" />
                        </div>
                        <div v-else-if="fileType === 'pdf'">
                            <iframe :src="filePreview" width="100%" height="500px"></iframe>
                        </div>
                        <div v-else-if="fileType === 'csv'" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-bordered" style="border-collapse: collapse;">
                                <thead style="position: sticky; top: 0; background: #1a1a2e; z-index: 10;">
                                    <tr>
                                        <th v-for="(header, index) in csvHeaders" :key="index">{{ header }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-primary" v-for="(row, index) in csvData" :key="index">
                                        <td v-for="(cell, cellIndex) in row" :key="cellIndex">{{ cell }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else>
                            <p>No preview available for this file type.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import * as XLSX from "xlsx";
import 'dropify';
import 'dropify/dist/css/dropify.css';
import $ from 'jquery';
import "jquery-ui-dist/jquery-ui";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const printContent = inject('printContent');

const fileInput = ref(null);
const selectedFile = ref(null);
const isFileSelected = ref(null);
const filePreview = ref("");
const fileType = ref("");
const csvHeaders = ref([]);
const csvData = ref([]);

const add = ref({
    code : '',
    tclass_desc : '',
    istax : '',
    transtype : '',
    status : '',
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
    tclass_code : [],
});

async function getTransactionClass(params = {}) {
    isLoading.value = true;

    await axios.get("api/payroll/transactionClass", { params }).then((res) => {
        data.value = res.data.transclass;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getTransactionClass();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchFilter', 'addTransactionClass', 'uploadTransactionClass', 'previewModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });

    const dropifyInstance = $(".dropify").dropify({
        messages: {
        default: "Drag and drop a file here or click to upload",
        replace: "Drag and drop or click to replace",
        remove: "Remove",
        },
    });

    dropifyInstance.on("dropify.error.fileSize", () => {
        showAlert("error", "File Too Large", "The file size exceeds the 10MB limit!");
    });

    dropifyInstance.on("dropify.error.fileExtension", () => {
        showAlert("error", "Invalid File Type", "Only XLS, XLSX, and CSV files are allowed!");
    });

    $(".dropify").on("change", handleFileChange);
});

const handleFileChange = (event) => {
  if (event.target.files.length > 0) {
    selectedFile.value = event.target.files[0];
  } else {
    selectedFile.value = null;
  }
};

const previewFile = async () => {
    if (!selectedFile.value) {
        alert("No File Selected. Please select a file before previewing.");
        return;
    }

    const file = selectedFile.value;
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (["png", "jpg", "jpeg"].includes(fileExtension)) {
        fileType.value = "image";
        filePreview.value = URL.createObjectURL(file);
    } else if (fileExtension === "pdf") {
        fileType.value = "pdf";
        filePreview.value = URL.createObjectURL(file);
    } else if (["csv", "xls", "xlsx"].includes(fileExtension)) {
        fileType.value = "csv";
        const reader = new FileReader();
        reader.onload = (e) => {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: "array" });
        const sheetName = workbook.SheetNames[0];
        const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

        csvHeaders.value = sheet[0] || [];
        csvData.value = sheet.slice(1, 500);
        };
        reader.readAsArrayBuffer(file);
    } else {
        fileType.value = "unknown";
        filePreview.value = "";
    }

    const previewModal = new bootstrap.Modal(document.getElementById("previewModal"));
    previewModal.show();
};

const expectedHeaders = ["CODE", "DESCRIPTION", "TAX TYPE", "TRANSACTION TYPE"];

const uploadFile = async () => {
    if (!fileInput.value.files.length) {
        showAlert("error", "No File Selected", "Please select a file before uploading.");
        return;
    }

    const file = fileInput.value.files[0];
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (!["csv", "xls", "xlsx"].includes(fileExtension)) {
        showAlert("error", "Invalid File Type", "Please upload a valid Excel or CSV file.");
        return;
    }

    const reader = new FileReader();
    reader.onload = async (e) => {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: "array" });
        const sheetName = workbook.SheetNames[0];
        const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

        if (!sheet.length) {
            showAlert("error", "Invalid File", "The selected file is empty.");
            return;
        }

        const uploadedHeaders = sheet[0].map(header => header.trim().toUpperCase());

        if (!validateHeaders(uploadedHeaders, expectedHeaders)) {
            showAlert("error", "Invalid File Format", "The uploaded file does not match the required template.");
            return;
        }

        const formData = new FormData();
        formData.append("file", file);

        const response = await axios.post("/api/payroll/uploadTransactionClass", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        if (response.data.success) {
            showAlert("success", "Upload Successful", response.data.message);
            isFileSelected.value = false;
            $(".dropify").data("dropify").clearElement();
            $("#uploadTransactionClass").modal("hide");
            await getTransactionClass();
        } else {
            await handleUploadError(response.data);
        }
    };
    reader.readAsArrayBuffer(file);
};

const validateHeaders = (uploaded, expected) => {
    return expected.every(header => uploaded.includes(header));
};

const handleUploadError = async (responseData) => {
    let errorMessage = responseData.message;

    let showError = await Swal.fire({
        title: "Duplicate Entries",
        text: errorMessage,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Show Error",
        cancelButtonText: "OK",
        reverseButtons: true,
        didOpen: () => {
            $(".swal2-popup").draggable({
                handle: ".swal2-title",
                containment: "body",
            });
        },
    });

    if (showError.isConfirmed && responseData.duplicates && responseData.duplicates.length > 0) {
        let duplicateMessage = `<div style="max-height: 1200px; overflow-y: auto;">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>`;

        responseData.duplicates.forEach((row) => {
            duplicateMessage += `
                <tr>
                    <td>${row.row}</td>
                    <td>${row.data.code}</td>
                    <td>${row.data.description}</td>
                    <td>${row.error}</td>
                </tr>`;
        });

        duplicateMessage += `</tbody></table></div>`;

        await Swal.fire({
            title: "Error Logs",
            html: duplicateMessage,
            width: "700px",
            didOpen: () => {
                $(".swal2-popup").draggable({
                    handle: ".swal2-title",
                    containment: "body",
                });
            },
        });
    }
};

const currentTab = ref('transaction_class');
const isDisabled = ref({
    'transaction_class': true,
});

const changeTab = (tab) => {
    currentTab.value = tab;
    getTransactionClass();
    isDisabled.value[tab] = true;
    errors.value = {};
}

const exportTable = (tableId, filename, sheetName) => {
    const table = document.getElementById(tableId);
    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: sheetName });
        XLSX.writeFile(workbook, filename);
    } else {
        console.error(`Table with ID '${tableId}' not found!`);
    }
};

const exportOvertimeRate = () => exportTable("printTable", "Transaction Class.xlsx", "transaction_rates");

const exportTemplate = () => {
    const transactionClassTable = document.getElementById("tempsample");
    const sheet2TemplateTable = document.getElementById("sheet2temp");

    const transactionClassSheet = XLSX.utils.table_to_sheet(transactionClassTable);
    const refTaxTransactionSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, transactionClassSheet, "Transaction Class Temp");
    XLSX.utils.book_append_sheet(workbook, refTaxTransactionSheet, "Tax and Transaction Type Ref");

    XLSX.writeFile(workbook, "TransactionClassTemp.xlsx");
};

async function handleSearch() {
    const urlData = {
        desc: filter.value.desc,
        tclass_code: filter.value.tclass_code,
        istax: filter.value.istax,
        transtype: filter.value.transtype,
        status: filter.value.status,
    };
    await getTransactionClass(urlData);
}

const handleAddTransactionClass = async () => {
    const fields = ['code', 'tclass_desc', 'istax', 'transtype'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) {
            if (field === 'code') errors.value[field] = 'Code is required.';
            if (field === 'tclass_desc') errors.value[field] = 'Description is required.';
            if (field === 'istax') errors.value[field] = 'Taxable Type is required.';
            if (field === 'transtype') errors.value[field] = 'Transaction Type is required.';
        }
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    const { data } = await axios.post("api/payroll/transactionClass", add.value);
    if (data.success) {
        add.value = { code: '',
                        tclass_desc: '',
                        istax: '',
                        transtype: '',
                    };
        await getTransactionClass();
        $("#addTransactionClass").modal("hide");
        showAlert('success', 'Success!', data.message);
    } else {
        if (data.message.code){
            showAlert('error', 'Error!', 'Code already exist');
        }else{
            showAlert('error', 'Error!', 'Description already exist.');
        }
    }
};

async function handleReset() {
    filter.value.desc = '';
    filter.value.tclass_code = '';
    filter.value.istax = '';
    filter.value.transtype = '';
    filter.value.status = '';
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getTransactionClass(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getTransactionClass(urlData);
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

const saveTransactionClass = async () => {
    const response = await axios.put(`/api/payroll/transactionClass/${edit.value.id}`, {
        id: edit.value.id,
        code: edit.value.code,
        tclass_desc: edit.value.tclass_desc,
        istax: edit.value.istax,
        transtype: edit.value.transtype,
        status: edit.value.status
    }, {
        headers: {
            'Content-Type': 'application/json'
        }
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
        await getTransactionClass();
        $('#editTransactionClass').modal('hide');
        showAlert('success', 'Success', response.data.message);
    } else {
        if (response.data.message.code){
            showAlert('error', 'Error!', 'Code already exist');
        }else{
            showAlert('error', 'Error!', 'Description already exist.');
        }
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
            const response = await axios.delete(`/api/payroll/transactionClass/${tclass.id}`, {
                id: tclass.id,
                tclass_desc: tclass.desc
            });

            if (response.data.success) {
                await getTransactionClass();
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