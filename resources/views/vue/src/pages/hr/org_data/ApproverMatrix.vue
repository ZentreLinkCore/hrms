<template>
    <div>
        
    </div>
</template>
<style scoped>
.status-circle {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: 5px;
}

.modal-content {
    margin-top: 150px;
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
                <li class="breadcrumb-item active" aria-current="page">Approver Matrix</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Approver Matrix</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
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
                                        <th class="custom-th sticky-column">Business Unit</th>
                                        <th class="custom-th sticky-column">Type</th>
                                        <th class="custom-th">Head</th>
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
                                    <tr v-else v-for="apm in data.data" :key="apm.id">
                                        <td class="sticky-column">{{ apm.classification }}</td>
                                        <td class="sticky-column">{{ apm.type }}</td>
                                        <td>{{ apm.idheadname }}</td>
                                        <td>
                                            <span class="status-circle" 
                                                :style="{ backgroundColor: getStatusColor(apm.statusname) }">
                                            </span>{{ apm.statusname }}
                                        </td>
                                        <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                            <div class="action-buttons">
                                                <a class="edit" href="javascript:;" @click="editBusinessUnit(bu)" data-bs-toggle="modal" data-bs-target="#editBusinessUnit" title="View">
                                                    <i class="mdi mdi-eye-arrow-left-outline"></i>
                                                </a>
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
                            <div class="col-sm-12">
                                <div class="mb-3" style="text-align: center;">
                                    <custom-select :options="filterOptions.units" v-model="filter.units" :placeholder="'Select Classification'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <custom-select :options="filterOptions.unittype" v-model="filter.unittype" :placeholder="'Select Type'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <custom-select :options="{1:'Active', 2:'Disable'}" v-model="filter.status" :placeholder="'Select Status'" />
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

        <!-- View Modal -->
        <div class="modal fade" id="editBusinessUnit" tabindex="-1" aria-labelledby="editBusinessUnitLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBusinessUnitLabel">Update Business Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="type">Type</label>
                                    <custom-select id="type" :options="filterOptions.unittype" v-model="edit.unittype" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="units">Classification Name</label>
                                    <input id="units" type="text" class="form-control" v-model="edit.class_name" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="idheadname">Head</label>
                                    <custom-select id="idheadname" :options="filterOptions.empname" v-model="edit.idhead" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="units">Classification Under</label>
                                    <custom-select id="units" :options="filterOptions.units" v-model="edit.units" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="site">Site</label>
                                    <custom-select id="site" :options="filterOptions.site" v-model="edit.site" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <custom-select id="status" :options="{1:'Active', 2:'Disable'}" v-model="edit.status" />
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
                    <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="saveBusinessUnit">
                        <i class="mdi mdi-content-save-outline"></i>
                        Save
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref } from "vue";
import * as XLSX from "xlsx";
import Swal from 'sweetalert2';

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const edit = ref({
  id : '',
  unittype : '',
  units:  '',
  idheadname : '',
  class_name : '',
  site : '',
  status : ''
});

const errors = ref({
    class_name: '',
    unittype: '',
    idhead: '',
    units: '',
    site: '',
});

const filter = ref([]);

const filterOptions = ref({
    units : [],
    unittype : [],
    empname : [],
    site: []
});

async function getApproverMatrix(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/approverMatrix", { params }).then((res) => {
        data.value = res.data.businessunit;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

function getStatusColor(statusname) {
    if (statusname === "Active") {
        return "green";
    } else if (statusname === "Disable") {
        return "red";
    } else {
        return "gray";
    }
}

onMounted(async () => {
    getApproverMatrix();
});

async function handleSearch() {
    const urlData = {
        units: filter.value.units,
        unittype: filter.value.unittype,
        status: filter.value.status,
    };
    await getApproverMatrix(urlData);
}

async function handleReset() {
    filter.value.units = '';
    filter.value.unitypes = '';
    filter.value.status = '';
    await getApproverMatrix();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getApproverMatrix(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getApproverMatrix(urlData);
}

const editBusinessUnit = (businessunit) => {
    edit.value.id = businessunit.id;
    edit.value.unittype = businessunit.unittype;
    edit.value.units = businessunit.idunder;
    edit.value.idhead = businessunit.idhead;
    edit.value.class_name = businessunit.classification;
    edit.value.site = businessunit.site;
    edit.value.status = businessunit.status;
};

const saveBusinessUnit = async () => {
    try {
        const response = await axios.post('/api/hr/businessunit/updateBusinessUnit', {
            id: edit.value.id,
            unittype: edit.value.unittype,
            units: edit.value.units,
            idhead: edit.value.idhead,
            class_name: edit.value.class_name,
            site: edit.value.site,
            status: edit.value.status
        });

        if (response.data.success) {
            await getApproverMatrix();
            $('#editBusinessUnit').modal('hide');
            showAlert('success', 'Success', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating business unit:', error);
        showAlert('error', 'Error', 'An error occurred while updating the business unit.');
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

// const deleteBusinessUnit = async (businessunit) => {
//     const confirmDelete = await Swal.fire({
//         title: 'Are you sure?',
//         text: `You want to delete the "${businessunit.classification}" business unit?`,
//         icon: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#3085d6',
//         cancelButtonColor: '#d33',
//         confirmButtonText: 'Yes, delete it!'
//     });

//     if (confirmDelete.isConfirmed) {
//         try {
//             const response = await axios.post('/api/hr/businessunit/deleteBusinessUnit', {
//                 id: businessunit.id,
//                 class_name: businessunit.classification
//             });

//             if (response.data.success) {
//                 await getApproverMatrix();
//                 showAlert('success', 'Deleted!', response.data.message);
//             } else {
//                 showAlert('error', 'Error!', response.data.message);
//             }
//         } catch (error) {
//             console.error('Error deleting business unit:', error);
//             showAlert('error', 'Error', 'An error occurred while deleting the business unit.');
//         }
//     }
// };

</script>