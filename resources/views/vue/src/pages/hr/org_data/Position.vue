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
                <li class="breadcrumb-item"><a href="#">Organizational Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Position</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Position</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addPosition">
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
                                        <th class="custom-th">Position</th>
                                        <th class="custom-th">Unit</th>
                                        <th class="custom-th">Status</th>
                                        <th class="custom-th" style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="isLoading">
                                        <td style="text-align: center" colspan="4">Loading...</td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="4" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="p in data.data" :key="p.id">
                                        <td >
                                            <div v-if="edit.id !== p.id">{{ p.name }}</div>
                                            <div v-else>
                                                <input type="text" v-model="edit.position" class="form-control" />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">{{ p.unitname }}</div>
                                            <div v-else>
                                                <Select 
                                                    :options="filterOptions.units" 
                                                    v-model="edit.units"
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="edit.id !== p.id">
                                                <span class="status-indicator" 
                                                    :class="{
                                                        'status-active': p.statusname === 'Active',
                                                        'status-disabled': p.statusname === 'Disable'
                                                    }">
                                                    {{ p.statusname }}
                                                </span>
                                            </div>
                                            <div v-else>
                                                <Select 
                                                    v-model="edit.status"
                                                    :options="[
                                                        {value: 1, label: 'Active'}, 
                                                        {value: 2, label: 'Disable'}]"
                                                />
                                            </div>
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <template v-if="edit.id === p.id">
                                                    <a class="action-button save" href="javascript:;" @click="savePosition" title="Save">
                                                        <i class="mdi mdi-check"></i>
                                                    </a>
                                                    <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                        <i class="mdi mdi-close"></i>
                                                    </a>
                                                </template>
                                                <template v-else>
                                                    <a class="action-button edit" href="javascript:;" @click="edit.id === p.id ? savePosition() : editPosition(p)" title="Edit">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a class="action-button delete" href="javascript:;" @click="deletePosition(p)" title="Delete">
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
                                    <CSelect :options="filterOptions.position" v-model="filter.position" :placeholder="'Select Position'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
<<<<<<< HEAD
                                    <Select 
                                        v-model="filter.status"
=======
                                    <CSelect 
                                        v-model="edit.status"
>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f
                                        :options="[
                                            {value: 1, label: 'Active'}, 
                                            {value: 2, label: 'Disable'}]" 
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
        <div class="modal fade" id="addPosition" tabindex="-1" aria-labelledby="addPositionLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPositionLabel">Create Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="handleAddPosition">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <input type="text" class="form-control" v-model="add.position" :placeholder="'Enter Position Name'">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.units" v-model="add.units" :placeholder="'Enter Business Unit'" />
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddPosition">
                        <i class="mdi mdi-plus-thick"></i>
<<<<<<< HEAD
                        Create
=======
                        Add
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Update Modal -->
        <div class="modal fade" id="editPosition" tabindex="-1" aria-labelledby="editPositionLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPositionLabel">Update Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label for="position">Position</label>
                                    <input id="position" type="text" class="form-control" v-model="edit.position" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="idheadname">Status</label>
                                    <CSelect 
                                        v-model="edit.status"
                                        :options="[
                                            {value: 1, label: 'Active'}, 
                                            {value: 2, label: 'Disable'}]" 
                                        :placeholder="'Select Status'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="mb-3">
                                    <label for="units">position</label>
                                    <CSelect :options="filterOptions.units" v-model="edit.units" />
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="savePosition">
                        <i class="mdi mdi-content-save-outline"></i>
                        Save
>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f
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
                    <tr v-for="p in data.data" :key="p.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.unitname }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import * as XLSX from "xlsx";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const add = ref({
    position : '',
    units : '',
});

const edit = ref({
  id : '',
  position : '',
  units:  '',
  status : ''
});

const errors = ref({
    position: '',
    units: '',
    status: '',
});

const filter = ref([]);

const filterOptions = ref({
    position : [],
    units : []
});

async function getPosition(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/position", { params }).then((res) => {
        data.value = res.data.position;
        console.log(data.value);
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
            
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getPosition();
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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "position" });
        
        XLSX.writeFile(workbook, "position.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        position: filter.value.position,
        status: filter.value.status,
    };
    await getPosition(urlData);
}

const handleAddPosition = async () => {
    const fields = ['position', 'units'];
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
        const { data } = await axios.post("api/hr/addPosition", add.value);
        if (data.success) {
            add.value = { position: '',
                          units: '',
                        };
            await getPosition();
            $("#addPosition").modal("hide");
            showAlert('success', 'Success!', data.message);
        } else {
            showAlert('error', 'Error!', data.message);
        }
    } catch (error) {
        showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the position. Please try again.');
    }
};


async function handleReset() {
    filter.value.position = '';
    filter.value.status = '';
    await getPosition();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getPosition(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getPosition(urlData);
}

let originalData = {};

const editPosition = (position) => {
    originalData = { ...position };

    edit.value.id = position.id;
    edit.value.position = position.name;
    edit.value.units = position.unitid;
    edit.value.status = position.status;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        position: '',
        units: '',
        status: ''
    };
};

const savePosition = async () => {
    try {
        const response = await axios.post('/api/hr/updatePosition', {
            id: edit.value.id,
            position: edit.value.position,
            units: edit.value.units,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                position: '',
                units: '',
                status: ''
            };
            await getPosition();
            $('#editPosition').modal('hide');
            showAlert('success', 'Success', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating position:', error);
        showAlert('error', 'Error', 'An error occurred while updating the position.');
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

const deletePosition = async (position) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${position.name}" position?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await axios.post('/api/hr/deletePosition', {
                id: position.id,
                position: position.name
            });

            if (response.data.success) {
                await getPosition();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting position:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the position.');
        }
    }
};

</script>