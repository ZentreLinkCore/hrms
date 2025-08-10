<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/careers-icon.webp" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Job <span class="text-info fw-medium">Position</span></h4>
                        <h6 class="mb-1 text-primary">A specific job role held by an employee, encompassing their responsibilities, <br> duties, and level of authority within the organization.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2">Show</span>
                        <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm" type="button" @click="showModal('addPosition')">
                            <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Add</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="showModal('uploadPosition')">
                            <span class="fas fa-upload" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Upload</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="printContent('printTable')">
                            <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Print</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportPosition">
                            <span class="fas fa-file-excel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Export</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Position'"
                    :type="'table-bordered'"
                    :header="{ column: ['Position', 'Unit', 'Status', 'Actions'] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'position', 
                            'unitname', 
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status === 1 ? 'badge-subtle-success' : 'badge-subtle-danger';
                                    let text = row.status === 1 ? 'Active' : 'Inactive';
                                    return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                }
                            },
                            {   
                                type: 'button', 
                                buttons: [
                                    { 
                                        label: 'Edit', 
                                        icon: 'far fa-edit', 
                                        class: 'btn-primary', 
                                        action: (col) => showModal('updateUnits', col)
                                    },
                                    { 
                                        label: 'Delete', 
                                        icon: 'fas fa-trash-alt', 
                                        class: 'btn-danger', 
                                        action: (row) => deleteRowType(row.posid)
                                    }
                                ]
                            }
                        ]
                    }"
                    :data="positions"
                    :highlight="filterPos.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterPosition(filter, type)">
                </table-component>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addPosition" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10 draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Position</label>
                                <input id="position" type="text" class="form-control fs-10" placeholder="Enter Position Name" v-model="add.position" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label>Business Units</label>
                                <c-select
                                    v-model="add.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'"
                                    searchable 
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="addPosition">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Save
                    </button>
                </div>
                </div>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editPosition" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title" id="editPositionLabel">Update Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-2">
                                <label for="position">Position Name</label>
                                <input id="position" type="text" class="form-control fs-10" v-model="edit.position" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="bunit">Business Unit</label>
                                <c-select
                                    v-model="edit.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'" 
                                    searchable
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="status">Status</label>
                                <c-select 
                                    v-model="edit.status"
                                    :options="[
                                        {id: 1, text: 'Active'}, 
                                        {id: 2, text: 'Inactive'}]" 
                                    :placeholder="'Select Status'" 
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="updateUnit">
                        <span class="fas fa-save me-1" data-fa-transform="shrink-3"></span>Update
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div class="modal fade" id="uploadPosition" tabindex="-1" aria-labelledby="uploadPositionLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadPositionLabel">Upload Files</h5>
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

        <!-- Template Sample -->
        <div class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">POSITION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">BUSINESS UNIT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Airport Representative</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">4</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr>
                        <td>ID</td>
                        <td>DESCRIPTION</td>
                    </tr>
                    <tr v-for="pos in options.units" :key="pos.value">
                        <td>{{ pos.id }}</td>
                        <td>{{ pos.text }}</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instruction: Please use ID upon entry from "BUSINESS UNIT" field from `Position Temp` sheet.</td>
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
                    Positions
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in positions.data" :key="p.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.unitname }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import { useToast } from "primevue/usetoast";
import TableComponent from '@/src/components/custom/TableComponent.vue';
const toast = useToast();
import 'dropify';
import 'dropify/dist/css/dropify.css';
import $ from 'jquery';
import "jquery-ui-dist/jquery-ui";
import Modal from 'bootstrap/js/dist/modal';

const isLoading = ref(false);
const positions = ref({data:[]});
const options = ref({
    units : []
});

const fileInput = ref(null);
const selectedFile = ref(null);
const isFileSelected = ref(null);
const filePreview = ref("");
const fileType = ref("");
const csvHeaders = ref([]);
const csvData = ref([]);

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportPosition = () => proxy.$exportTable("printTable", "Position.xlsx", "position");

const exportTemplate = () => {
    const positionTable = document.getElementById("tempsample");
    const sheet2TemplateTable = document.getElementById("sheet2temp");

    const positionSheet = XLSX.utils.table_to_sheet(positionTable);
    const buSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, positionSheet, "Position");
    XLSX.utils.book_append_sheet(workbook, buSheet, "Business Unit Ref");

    XLSX.writeFile(workbook, "PositionTemp.xlsx");
};

async function getPosition(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/position", { params }).then((res) => {
        positions.value = res.data.positions;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterPos = ref({});

async function updateEntries(entries) {
    let filterValue = filterPos.value;
    const urlData = { entries , ...filterValue };
    await getPosition(urlData);
}

async function changePage(page) {
    let filterValue = filterPos.value;
    await getPosition({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterPosition = async (filter, type) => {
    
    filterPos.value[type] = filter;
    const params = {};
    params[type] = filterPos.value[type];
    
    await getPosition(params);
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updateUnits'){
        edit.value = {
            position: col.position,
            units: col.unitid,
            status: col.status,
            posid: col.posid
        }
        $("#editPosition").modal("show");
    }
    
    if(type === 'addPosition'){
        $("#addPosition").modal("show");
    }

    if(type === 'uploadPosition') {
        $("#uploadPosition").modal("show");
    }
}

const handleReset = () => {
    add.value = {
        position: '',
        units: null
    };
};

const addPosition = async () => {
    await axios.post('api/hr/position', add.value)
        .then((res) => {
            if (res.data.success) {
                $("#addPosition").modal("hide");
                toast.add({
                    severity: 'success', 
                    summary: 'Success', 
                    detail: 'Position Created Successfully', 
                    life: 3000
                });
                getPosition();
            }
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
}

const updateUnit = async () => {
    axios.put(`api/hr/position/${edit.value.posid}`, edit.value)
        .then(() => {
            let filterValue = filterPos.value;
            return getPosition({ ...filterValue });
        })
        .then(() => {
            $("#editPosition").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Position Updated Successfully', 
                life: 3000 
            });
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
};

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Position?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`api/hr/position/${id}`).then((res) => {
                getPosition().then(() => {
                    showAlert('success', 'Deleted!', 'Position Deleted Successfully');
                })
            });
        }
    });
}

onMounted(async () => {
    getPosition();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['addPosition', 'editPosition', 'uploadPosition', 'previewModal'];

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

    const previewModal = new Modal(document.getElementById("previewModal"));
    previewModal.show();
};

const expectedHeaders = ["POSITION", "BUSINESS UNIT"];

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

        const response = await axios.post("/api/hr/uploadPosition", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        if (response.data.success) {
            showAlert("success", "Upload Successful", response.data.message);
            isFileSelected.value = false;
            $(".dropify").data("dropify").clearElement();
            $("#uploadPosition").modal("hide");
            await getPosition();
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
                        <th>Position</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>`;

        responseData.duplicates.forEach((row) => {
            duplicateMessage += `
                <tr>
                    <td>${row.row}</td>
                    <td>${row.data.position}</td>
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

</script>