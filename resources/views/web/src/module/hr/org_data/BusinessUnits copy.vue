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
                    <li class="breadcrumb-item active" aria-current="page">Business Units</li>
                </ol>
            </nav>
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <h6 class="card-title mb-0">Business Units</h6>
                                <div class="dropdown">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                        <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addBusinessUnit">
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
                                            <th class="custom-th">Type</th>
                                            <th class="custom-th">Classification</th>
                                            <th class="custom-th">Under</th>
                                            <th class="custom-th">Head</th>
                                            <th class="custom-th">Location</th>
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
                                        <tr v-else v-for="bu in data.data" :key="bu.classification">
                                            <td>
                                                <div v-if="edit.id !== bu.id">{{ bu.type }}</div>
                                                <div v-else>
                                                    <CSelect
                                                        v-model="edit.unittype" 
                                                        :options="filterOptions.unittype" 
                                                        :placeholder="'Select Unit Type'" 
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== bu.id">{{ bu.classification }}</div>
                                                <div v-else>
                                                    <input id="units" type="text" class="form-control" v-model="edit.class_name" />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== bu.id">{{ bu.undername }}</div>
                                                <div v-else>
                                                    <CSelect
                                                        v-model="edit.units" 
                                                        :options="filterOptions.units" 
                                                        :placeholder="'Select Classification'" 
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== bu.id">{{ bu.idheadname }}</div>
                                                <div v-else>
                                                    <CSelect
                                                        v-model="edit.idhead" 
                                                        :options="filterOptions.empname" 
                                                        :placeholder="'Select Employee'" 
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== bu.id">{{ bu.sitename }}</div>
                                                <div v-else>
                                                    <CSelect
                                                        v-model="edit.site" 
                                                        :options="filterOptions.site" 
                                                        :placeholder="'Select Site'" 
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== bu.id">
                                                    <span class="status-indicator"
                                                        :class="{
                                                                'status-active': bu.statusname === 'Active',
                                                                'status-disabled': bu.statusname === 'Disable'
                                                            }">
                                                            {{ bu.statusname }}
                                                    </span>
                                                </div>
                                                <div v-else>
                                                    <CSelect 
                                                        v-model="edit.status"
                                                        :options="[
                                                            {value: 1, label: 'Active'}, 
                                                            {value: 2, label: 'Disable'}]" 
                                                        :placeholder="'Select Status'" 
                                                    />
                                                </div>
                                            </td>
                                            <td style="display: flex; justify-content: center; text-align: center; align-items: center;">
                                                <div class="action-buttons">
                                                    <template v-if="edit.id === bu.id">
                                                        <a class="action-button save" href="javascript:;" @click="saveBusinessUnit" title="Save">
                                                            <i class="mdi mdi-check"></i>
                                                        </a>
                                                        <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                            <i class="mdi mdi-close"></i>
                                                        </a>
                                                    </template>
                                                    <template v-else>
                                                        <a class="action-button edit" href="javascript:;" @click="edit.id === bu.id ? saveBusinessUnit() : editBusinessUnit(bu)" title="Update">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </a>
                                                        <a class="action-button delete" href="javascript:;" @click="deleteBusinessUnit(bu)" title="Delete">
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
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <CSelect :options="filterOptions.units" v-model="filter.units" :placeholder="'Select Classification'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <CSelect :options="filterOptions.unittype" v-model="filter.unittype" :placeholder="'Select Type'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <CSelect 
                                            v-model="filter.status"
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
            <div class="modal fade" id="addBusinessUnit" tabindex="-1" aria-labelledby="addBusinessUnitLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addBusinessUnitLabel">Create Business Unit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="handleAddBusinessUnit">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="mb-3" style="text-align: center;">
                                        <input type="text"
                                            class="form-control"
                                            v-model="add.class_name"
                                            :placeholder="'Enter Classification Name'"
                                        />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3" style="text-align: center;">
                                        <CSelect :options="filterOptions.unittype" v-model="add.unittype" :placeholder="'Enter Unit Type'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <CSelect :options="filterOptions.empname" v-model="add.idhead" :placeholder="'Enter Head'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <CSelect id="units" :options="filterOptions.units" v-model="add.units" :placeholder="'Enter Classification Under'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3" style="text-align: center;">
                                        <CSelect id="site" :options="filterOptions.site" v-model="add.site" :placeholder="'Enter Site'" />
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
                        <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddBusinessUnit">
                            <i class="mdi mdi-plus-thick"></i>
                            Add
                        </button>
                    </div>
                    </div>
                </div>
            </div>
    
            <!-- Update Modal -->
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
                                        <CSelect
                                            v-model="edit.unittype" 
                                            :options="filterOptions.unittype" 
                                            :placeholder="'Select Unit Type'" 
                                        />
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
                                        <CSelect
                                            v-model="edit.idhead" 
                                            :options="filterOptions.empname" 
                                            :placeholder="'Select Employee'" 
                                        />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="units">Classification Under</label>
                                        <CSelect
                                            v-model="edit.units" 
                                            :options="filterOptions.units" 
                                            :placeholder="'Select Classification'" 
                                        />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="site">Site</label>
                                        <CSelect
                                            v-model="edit.site" 
                                            :options="filterOptions.site" 
                                            :placeholder="'Select Site'" 
                                        />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="status">Status</label>
                                        <CSelect 
                                            v-model="edit.status"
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
                        Business Unit
                    </p>
                </div><br>
                <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                    <thead>
                        <tr>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px">Type</th>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Location</th>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Classification</th>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Head</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="bu in data.data" :key="bu.classification">
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bu.type }}</td>
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bu.sitename }}</td>
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bu.classification }}</td>
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ bu.idheadname }}</td>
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
        class_name : '',
        unittype : '',
        idhead : '',
        units : '',
        site : ''
    });
    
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
    
    async function getBusinessUnit(params = {}) {
        isLoading.value = true;
    
        await axios.get("api/hr/businessunit", { params }).then((res) => {
            data.value = res.data.businessunit;
            filterOptions.value = res.data.filter;
            totalItems.value = res.data.list;
            columnCount.value = res.data.column;
            $("#searchFilter").modal("hide");
            isLoading.value = false;
        })
    }
    
    onMounted(async () => {
        getBusinessUnit();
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
            const workbook = XLSX.utils.table_to_book(table, { sheet: "business_unit" });
            
            XLSX.writeFile(workbook, "businessunit.xlsx");
        } else {
            console.error("Table element not found!");
        }
    };
    
    async function handleSearch() {
        const urlData = {
            units: filter.value.units,
            unittype: filter.value.unittype,
            status: filter.value.status,
        };
        await getBusinessUnit(urlData);
    }
    
    const handleAddBusinessUnit = async () => {
        const fields = ['class_name', 'unittype', 'idhead', 'units', 'site'];
        errors.value = Object.fromEntries(fields.map(f => [f, '']));
    
        const valid = fields.every(field => {
            if (!add.value[field]) {
                // Set custom error messages for each field
                if (field === 'class_name') errors.value[field] = 'Class Name is required.';
                if (field === 'unittype') errors.value[field] = 'Unit Type is required.';
                if (field === 'idhead') errors.value[field] = 'Head is required.';
                if (field === 'units') errors.value[field] = 'Business Unit Under is required.';
                if (field === 'site') errors.value[field] = 'Site is required.';
            }
            return !!add.value[field];
        });
    
        if (!valid) {
            showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
            return;
        }
    
        try {
            const { data } = await axios.post("api/hr/addBusinessUnit", add.value);
            if (data.success) {
                add.value = { class_name: '',
                              unittype: '',
                              idhead: '',
                              units: '',
                              site: ''
                            };
                await getBusinessUnit();
                $("#addBusinessUnit").modal("hide");
                showAlert('success', 'Success!', data.message);
            } else {
                showAlert('error', 'Error!', data.message);
            }
        } catch (error) {
            showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the business unit. Please try again.');
        }
    };
    
    
    async function handleReset() {
        filter.value.units = '';
        filter.value.unitypes = '';
        filter.value.status = '';
        await getBusinessUnit();
    };
    
    async function changePage(page) {
        let filterValue = filter.value;
        const urlData = { page, entries : entriesPerPage.value , ...filterValue };
        await getBusinessUnit(urlData);
    }
    
    async function updateEntries(entries) {
        let filterValue = filter.value;
        const urlData = { entries , ...filterValue };
        await getBusinessUnit(urlData);
    }
    
    let originalData = {};
    
    const editBusinessUnit = (businessunit) => {
        originalData = { ...businessunit };
    
        edit.value.id = businessunit.id;
        edit.value.unittype = businessunit.unittype;
        edit.value.units = businessunit.idunder;
        edit.value.idhead = businessunit.idhead;
        edit.value.class_name = businessunit.classification;
        edit.value.site = businessunit.site;
        edit.value.status = businessunit.status;
    };
    
    const cancelEdit = () => {
        edit.value = {
            id: '',
            unittype: '',
            units: '',
            idhead: '',
            class_name: '',
            site: '',
            status: ''
        };
    };
    
    const saveBusinessUnit = async () => {
        try {
            const response = await axios.post('/api/hr/updateBusinessUnit', {
                id: edit.value.id,
                unittype: edit.value.unittype,
                units: edit.value.units,
                idhead: edit.value.idhead,
                class_name: edit.value.class_name,
                site: edit.value.site,
                status: edit.value.status
            });
    
            if (response.data.success) {
                edit.value = {
                    id: '',
                    unittype: '',
                    units: '',
                    idhead: '',
                    class_name: '',
                    site: '',
                    status: ''
                };
                await getBusinessUnit();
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
    
    const deleteBusinessUnit = async (businessunit) => {
        const confirmDelete = await Swal.fire({
            title: 'Are you sure?',
            text: `You want to delete the "${businessunit.classification}" business unit?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        });
    
        if (confirmDelete.isConfirmed) {
            try {
                const response = await axios.post('/api/hr/deleteBusinessUnit', {
                    id: businessunit.id,
                    class_name: businessunit.classification
                });
    
                if (response.data.success) {
                    await getBusinessUnit();
                    showAlert('success', 'Deleted!', response.data.message);
                } else {
                    showAlert('error', 'Error!', response.data.message);
                }
            } catch (error) {
                console.error('Error deleting business unit:', error);
                showAlert('error', 'Error', 'An error occurred while deleting the business unit.');
            }
        }
    };
    
    </script>