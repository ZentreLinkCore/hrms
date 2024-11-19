<style scoped>
.status-indicator {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 15px;
    color: white;
    font-weight: bold;
}

.status-active {
    background-color: green;
}

.status-disabled {
    background-color: red;
}

.modal-content {
    margin-top: 150px;
}

.table-responsive {
    height: 740px;
}

.action-button {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: transparent;
  border: none;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.164);
  cursor: pointer;
  transition: 0.3s;
  overflow: hidden;
  position: relative;
  text-decoration: none !important;
}

.action-button:hover {
  width: 90px;
  border-radius: 50px;
}

.action-button::before {
  display: none;
  color: white;
  transition: 0.3s;
  font-size: 2px;
}

.action-button:hover::before {
  display: block;
  padding-right: 10px;
  font-size: 13px;
  opacity: 1;
  transform: translateY(0);
}

.save {
    color: rgb(234, 241, 234);
  background-color: rgb(48, 198, 48);
}
.save::before {
  content: "Save";
}

.cancel {
    color: rgb(234, 241, 234);
  background-color: rgb(232, 97, 63);
}
.cancel::before {
  content: "Cancel";
}

.edit:hover {
  background-color: rgb(74, 120, 218);
}
.edit::before {
  content: "Edit";
}

.delete {
    color: rgb(232, 97, 63);
}

.delete:hover {
  background-color: rgb(232, 97, 63);
}

.delete::before {
  content: "Delete";
}

.action-buttons a.edit:hover i {
    color: rgb(234, 241, 234);
}
.action-buttons a.delete:hover i {
    color: rgb(234, 241, 234);
}
.action-buttons a.save:hover i {
    color: rgb(234, 241, 234);
}
.action-buttons a.cancel:hover i {
    color: rgb(234, 241, 234);
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Preferences</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Preferences</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addPreference">
                                        <span class="mdi mdi-plus"></span> &nbsp; Add
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printTable"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <!-- <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportToPDF"><span class="mdi mdi-file-pdf-box"></span> &nbsp; Export to PDF</a> -->
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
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
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="custom-th">Code</th>
                                        <th class="custom-th">Description</th>
                                        <th class="custom-th">Remarks</th>
                                        <th class="custom-th">Measure</th>
                                        <th class="custom-th">Value</th>
                                        <th class="custom-th" style="text-align: center;">Status</th>
                                        <th class="custom-th" style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="isLoading">
                                        <td style="text-align: center"></td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="columnCount + 1" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="p in data.data" :key="p.alias">
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.alias }}</div>
                                            <div v-else>
                                                <input type="text" class="form-control" v-model="edit.code">
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.prefname }}</div>
                                            <div v-else>
                                                <input type="text" class="form-control" v-model="edit.name">
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.remarks }}</div>
                                            <div v-else>
                                                <input type="text" class="form-control" v-model="edit.remarks">
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.measure }}</div>
                                            <div v-else>
                                                <Select id="measure" :options="filterOptions.measure" v-model="edit.measure" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.value }}</div>
                                            <div v-else>
                                                <input type="text" class="form-control" v-model="edit.value">
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id" style="text-align: center;">
                                                <span class="status-indicator" 
                                                    :class="{
                                                        'status-active': p.status === 'Active',
                                                        'status-disabled': p.status === 'Disable'
                                                    }">
                                                    {{ p.status }}
                                                </span>
                                            </div>
                                            <div v-else>
                                                <Select id="status" 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 0, label: 'Disable'}, 
                                                        {value: 1, label: 'Active'}]" 
                                                    :placeholder="'Select Status'"
                                                />
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === p.id">
                                                    <a class="action-button save" href="javascript:;" @click="savePreference" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === p.id ? savePreference() : editPreference(p)" title="Update">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a class="action-button delete" href="javascript:;" @click="deletePreference(p)" title="Delete"><i class="mdi mdi-delete"></i></a>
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
            <div class="modal-dialog">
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
                                    <input type="text" class="form-control"  v-model="filter.description" :placeholder="'Enter Description Keyword'">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <input type="text" v-model="filter.code" class="form-control" :placeholder="'Enter Code'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.measure" v-model="filter.measure" :placeholder="'Select Measure'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect id="status" 
                                        v-model="filter.status"
                                        :options="[
                                            {value: 0, label: 'Disable'}, 
                                            {value: 1, label: 'Active'}]" 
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
        <div class="modal fade" id="addPreference" tabindex="-1" aria-labelledby="addPreferenceLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPreferenceLabel">Add Preferences</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddPreference">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control" v-model="add.code" :placeholder="'Enter Code'">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control" v-model="add.name" :placeholder="'Enter Name'">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <input type="text" class="form-control" v-model="add.remarks" :placeholder="'Enter Remarks'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.measure" v-model="add.measure" :placeholder="'Select Measure'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control" v-model="add.value" :placeholder="'Enter Value'" />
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddPreference">
                        <i class="mdi mdi-plus-thick"></i>
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

<<<<<<< HEAD
=======
        <!-- Update Modal -->
        <div class="modal fade" id="editPreference" tabindex="-1" aria-labelledby="editPreferenceLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPreferenceLabel">Update Preferences</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="code">Code</label>
                                    <input id="code" type="text" class="form-control" v-model="edit.code">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input id="name" type="text" class="form-control" v-model="edit.name">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="remarks">Remarks</label>
                                    <input id="remarks" type="text" class="form-control" v-model="edit.remarks">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="value">Value</label>
                                    <input id="value" type="text" class="form-control" v-model="edit.value" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="measure">Measure</label>
                                    <CSelect id="measure" :options="filterOptions.measure" v-model="edit.measure" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <CSelect id="status" 
                                        v-model="edit.status"
                                        :options="[
                                            {value: 0, label: 'Disable'}, 
                                            {value: 1, label: 'Active'}]" 
                                        :placeholder="'Select Status'"
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal" @click="handleReset">
                        <i class="mdi mdi-cancel"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="savePreference">
                        <i class="mdi mdi-content-save-outline"></i>
                        Save
                    </button>
                </div>
                </div>
            </div>
        </div>

>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f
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
                    HR Access - Preferences
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 8cqi">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 90px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Remarks</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Measure</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in data.data" :key="p.alias">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.alias }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.prefname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.remarks }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.measure }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.value }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref } from "vue";
import * as XLSX from "xlsx";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const add = ref({
    code : '',
    name : '',
    remarks : '',
    measure : '',
    value : ''
});

const edit = ref({
  id: '',
  code: '',
  name: '',
  remarks: '',
  measure: '',
  value: '',
  status: ''
});

const errors = ref({
    code: '',
    name: '',
    measure: '',
    value: ''
});

const filter = ref({
    code : '',
    description : '',
    measure : '',
    status : ''
});

const filterOptions = ref({
    measure : [],
});

async function getPreference(params = {}) {
    isLoading.value = true;
    await axios.get("api/hr/preferences", { params }).then((res) => {
        data.value = res.data.preferences;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getPreference();
});

const printTable = () => {
  const printContent = document.getElementById('printTable');
  const newWindow = window.open('', '', 'width=1000,height=700');
  const style = document.querySelector('style')?.outerHTML || '';
  const link = document.querySelector('link')?.outerHTML || '';
  
  newWindow.document.write(`<html><head>${style}${link}</head><body>${printContent.outerHTML}</body></html>`);
  newWindow.document.close();
  newWindow.focus();
  newWindow.print();
};

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "preference" });
        
        XLSX.writeFile(workbook, "preference.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        code: filter.value.code,
        description: filter.value.description,
        measure: filter.value.measure,
        status: filter.value.status,
    };
    await getPreference(urlData);
}

const handleAddPreference = async () => {
    const fields = ['code', 'name', 'measure', 'value'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) errors.value[field] = `${field.charAt(0).toUpperCase() + field.slice(1)} is required.`;
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await axios.post("api/hr/addPreferences", add.value);
        if (data.success) {
            add.value = { code: '', name: '', measure: '', value: '' };
            await getPreference();
            $("#addPreference").modal("hide");
            showAlert('success', 'Success!', data.message);
        } else {
            showAlert('error', 'Error!', data.message);
        }
    } catch (error) {
        showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the preference. Please try again.');
    }
};


async function handleReset() {
    filter.value.code = '';
    filter.value.description = '';
    filter.value.measure = '';
    filter.value.status = '';
    await getPreference();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getPreference(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getPreference(urlData);
}

let originalData = {};

const editPreference = (preference) => {
    originalData = { ...preference };

    edit.value.id = preference.id;
    edit.value.code = preference.alias;
    edit.value.name = preference.prefname;
    edit.value.remarks = preference.remarks;
    edit.value.measure = preference.idmeasure;
    edit.value.value = preference.value;
    edit.value.status = preference.flags;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        code: '',
        name: '',
        remarks: '',
        measure: '',
        value: '',
        status: ''
    };
};

const savePreference = async () => {
    try {
        const response = await axios.post('/api/hr/updatePreferences', {
            id: edit.value.id,
            code: edit.value.code,
            name: edit.value.name,
            remarks: edit.value.remarks,
            measure: edit.value.measure,
            value: edit.value.value,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                code: '',
                name: '',
                remarks: '',
                measure: '',
                value: '',
                status: ''
            };
            await getPreference();
            $('#editPreference').modal('hide');
            showAlert('success', 'Preferences Updated', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating preference:', error);
        showAlert('error', 'Error', 'An error occurred while updating the preference.');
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

const deletePreference = async (preference) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${preference.prefname}" preference?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/hr/deletePreferences', {
                id: preference.id,
                name: preference.prefname
            });

            if (response.data.success) {
                await getPreference();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting preference:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the preference.');
        }
    }
};

</script>