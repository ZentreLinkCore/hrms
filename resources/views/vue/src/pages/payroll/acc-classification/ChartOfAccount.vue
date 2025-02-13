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
                    <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                    <li class="breadcrumb-item"><a href="#">Account Classification</a></li>
                    <li class="breadcrumb-item"><a href="#">Accounting and Enterprise Resource Planning (ERP)</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ getCurrentTabLabel(currentTab) }}</li>
                </ol>
            </nav>
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="aside-body mb-3">
                                <ul class="nav nav-tabs mt-3" role="tablist">
                                    <li class="nav-item" @click="changeTab('chart_of_account')">
                                        <a class="nav-link active" id="chats-tab" data-bs-toggle="tab" data-bs-target="#chats" role="tab" aria-controls="chats" aria-selected="true">
                                        <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                            <i data-feather="map" class="icon-sm me-sm-2 me-lg-0 me-xl-2 mb-md-1 mb-xl-0"
                                            :class="{ 'text-primary': currentTab === 'chart_of_account' }"></i>
                                            <p class="d-none d-sm-block">Chart of Accounts</p>
                                        </div>
                                        </a>
                                    </li>
                                    <li class="nav-item" @click="changeTab('sap_code')">
                                        <a class="nav-link" id="calls-tab" data-bs-toggle="tab" data-bs-target="#calls" role="tab" aria-controls="calls" aria-selected="false">
                                        <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                            <i data-feather="target" class="icon-sm me-sm-2 me-lg-0 me-xl-2 mb-md-1 mb-xl-0"
                                            :class="{ 'text-primary': currentTab === 'sap_code' }"></i>
                                            <p class="d-none d-sm-block">SAP Codes</p>
                                        </div>
                                        </a>
                                    </li>
                                    <li class="nav-item" @click="changeTab('sap_batch')">
                                        <a class="nav-link" id="contacts-tab" data-bs-toggle="tab" data-bs-target="#contacts" role="tab" aria-controls="contacts" aria-selected="false">
                                        <div class="d-flex flex-row flex-lg-column flex-xl-row align-items-center justify-content-center">
                                            <i data-feather="package" class="icon-sm me-sm-2 me-lg-0 me-xl-2 mb-md-1 mb-xl-0"
                                            :class="{ 'text-primary': currentTab === 'sap_batch' }"></i>
                                            <p class="d-none d-sm-block">SAP Batch</p>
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
                                        <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addChartofAccount">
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

                            <!-- Chart of Accounts -->
                            <div class="table-responsive" v-if="currentTab === 'chart_of_account'">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="custom-th">Code</th>
                                            <th class="custom-th">Description</th>
                                            <th class="custom-th">Type</th>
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
                                        <tr v-else v-for="c in data.data" :key="c.code">
                                            <td>
                                                <div v-if="edit.id !== c.id">{{ c.code }}</div>
                                                <div v-else>
                                                    <input id="code" type="text" class="form-control" v-model="edit.code" />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== c.id">{{ c.desc }}</div>
                                                <div v-else>
                                                    <input id="coa_desc" type="text" class="form-control" v-model="edit.coa_desc" />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== c.id">{{ c.type }}</div>
                                                <div v-else>
                                                    <CSelect 
                                                        v-model="edit.type"
                                                        :options="[
                                                            {value: 'Asset', label: 'Asset'}, 
                                                            {value: 'Expense', label: 'Expense'}, 
                                                            {value: 'Liability', label: 'Liability'}]" 
                                                        :placeholder="'Select Type'"
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="edit.id !== c.id">
                                                    <span class="status-indicator"
                                                        :class="{
                                                                'status-active': c.statname === 'Active',
                                                                'status-disabled': c.statname === 'Disable'
                                                            }">
                                                            {{ c.statname }}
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
                                                    <template v-if="edit.id === c.id">
                                                        <a class="action-button save" href="javascript:;" @click="saveChartofAccount" title="Save">
                                                            <i class="mdi mdi-check"></i>
                                                        </a>
                                                        <a class="action-button cancel" href="javascript:;" @click="cancelEdit" title="Cancel">
                                                            <i class="mdi mdi-close"></i>
                                                        </a>
                                                    </template>
                                                    <template v-else>
                                                        <a class="action-button edit" href="javascript:;" @click="edit.id === columnCount.id ? saveChartofAccount() : editChartofAccount(c)" title="Update">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </a>
                                                        <a class="action-button delete" href="javascript:;" @click="deleteChartofAccount(c)" title="Delete">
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
                                    <div class="mb-3">
                                        <CSelect :options="filterOptions.coa_desc" v-model="filter.coa_desc" :placeholder="'Select Description'" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <CSelect 
                                            v-model="filter.type"
                                            :options="[
                                                {value: 'Asset', label: 'Asset'}, 
                                                {value: 'Expense', label: 'Expense'}, 
                                                {value: 'Liability', label: 'Liability'}]" 
                                            :placeholder="'Select Type'" 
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
            <div class="modal fade" id="addChartofAccount" tabindex="-1" aria-labelledby="addChartofAccountLabel" aria-hidden="true">
                <div class="modal-dialog draggable-header">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addChartofAccountLabel">Create Chart of Accounts</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="handleAddChartofAccount">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="mb-3" style="text-align: center;">
                                        <input type="text"
                                            class="form-control"
                                            v-model="add.coa_desc"
                                            :placeholder="'Enter Chart of Account Description'"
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
                                            v-model="add.type"
                                            :options="[
                                                {value: 'Asset', label: 'Asset'}, 
                                                {value: 'Expense', label: 'Expense'}, 
                                                {value: 'Liability', label: 'Liability'}]" 
                                            :placeholder="'Select Type'" 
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
                        <button type="button" class="btn btn-primary btn-icon-text btn-success" @click="handleAddChartofAccount">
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
                        Chart of Accounts
                    </p>
                </div><br>
                <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                    <thead>
                        <tr>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 200px">Code</th>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Description</th>
                            <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in data.data" :key="c.code">
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.code }}</td>
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.desc }}</td>
                            <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ c.type }}</td>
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

    const currentTab = ref('chart_of_account');
    const isDisabled = ref({
        'chart_of_account': true,
        'sap_code': true,
        'sap_batch': true,
    });

    const getCurrentTabLabel = (tab) => {
        switch (tab) {
            case 'chart_of_account':
                return 'Chart of Accounts';
            case 'sap_code':
                return 'SAP Codes';
            default:
                return 'SAP Batch';
        }
    };

    const printContent = inject('printContent');
    
    const add = ref({
        code : '',
        coa_desc : '',
        type : '',
        status : '',
    });
    
    const edit = ref({
      id : '',
      code : '',
      coa_desc:  '',
      type : '',
      status : ''
    });
    
    const errors = ref({
        code: '',
        coa_desc: '',
        type: '',
        status: ''
    });
    
    const filter = ref([]);
    
    const filterOptions = ref({
        coa_desc : [],
    });
    
    async function getChartofAccount(params = {}) {
        isLoading.value = true;
    
        await axios.get("api/payroll/chartOfAccount", { params }).then((res) => {
            data.value = res.data.coa;
            filterOptions.value = res.data.filter;
            totalItems.value = res.data.list;
            columnCount.value = res.data.column;
            $("#searchFilter").modal("hide");
            isLoading.value = false;
        })
    }
    
    onMounted(async () => {
        getChartofAccount();

        const instance = getCurrentInstance();
        const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

        const searchModal = document.getElementById('searchFilter');
        const addModal = document.getElementById('addChartofAccount');

        if (searchModal) {
            makeDraggable(searchModal);
        }
        if (addModal) {
            makeDraggable(addModal);
        }
    });
    
    const exportTable = () => {
        const table = document.getElementById("printTable");
    
        if (table) {
            const workbook = XLSX.utils.table_to_book(table, { sheet: "coa" });
            
            XLSX.writeFile(workbook, "ChartofAccount.xlsx");
        } else {
            console.error("Table element not found!");
        }
    };

    const changeTab = (tab) => {
        currentTab.value = tab;
        isDisabled.value[tab] = true;
        errors.value = {};
    }
    
    async function handleSearch() {
        const urlData = {
            desc: filter.value.coa_desc,
            type: filter.value.type,
            status: filter.value.status,
        };
        await getChartofAccount(urlData);
    }
    
    const handleAddChartofAccount = async () => {
        const fields = ['code', 'coa_desc', 'type'];
        errors.value = Object.fromEntries(fields.map(f => [f, '']));
    
        const valid = fields.every(field => {
            if (!add.value[field]) {
                // Set custom error messages for each field
                if (field === 'code') errors.value[field] = 'Code is required.';
                if (field === 'coa_desc') errors.value[field] = 'Description is required.';
                if (field === 'type') errors.value[field] = 'Type is required.';
            }
            return !!add.value[field];
        });
    
        if (!valid) {
            showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
            return;
        }
    
        try {
            const { data } = await axios.post("api/payroll/addChartofAccount", add.value);
            if (data.success) {
                add.value = { code: '',
                              coa_desc: '',
                              type: '',
                            };
                await getChartofAccount();
                $("#addChartofAccount").modal("hide");
                showAlert('success', 'Success!', data.message);
            } else {
                showAlert('error', 'Error!', data.message);
            }
        } catch (error) {
            showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the business unit. Please try again.');
        }
    };
    
    
    async function handleReset() {
        filter.value.coa_desc = '';
        filter.value.type = '';
        filter.value.status = '';
    };
    
    async function changePage(page) {
        let filterValue = filter.value;
        const urlData = { page, entries : entriesPerPage.value , ...filterValue };
        await getChartofAccount(urlData);
    }
    
    async function updateEntries(entries) {
        let filterValue = filter.value;
        const urlData = { entries , ...filterValue };
        await getChartofAccount(urlData);
    }
    
    let originalData = {};
    
    const editChartofAccount = (coa) => {
        originalData = { ...coa };
    
        edit.value.id = coa.id;
        edit.value.code = coa.code;
        edit.value.coa_desc = coa.desc;
        edit.value.type = coa.type;
        edit.value.status = coa.status;
    };
    
    const cancelEdit = () => {
        edit.value = {
            id: '',
            code: '',
            coa_desc: '',
            type: '',
            status: ''
        };
    };
    
    const saveChartofAccount = async () => {
        try {
            const response = await axios.post('/api/payroll/updateChartofAccount', {
                id: edit.value.id,
                code: edit.value.code,
                coa_desc: edit.value.coa_desc,
                type: edit.value.type,
                status: edit.value.status
            });
    
            if (response.data.success) {
                edit.value = {
                    id: '',
                    code: '',
                    coa_desc: '',
                    type: '',
                    status: ''
                };
                await getChartofAccount();
                $('#editChartofAccount').modal('hide');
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
    
    const deleteChartofAccount = async (coa) => {
        const confirmDelete = await Swal.fire({
            title: 'Are you sure?',
            text: `You want to delete the "${coa.desc}" business unit?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        });
    
        if (confirmDelete.isConfirmed) {
            try {
                const response = await axios.post('/api/payroll/deleteChartofAccount', {
                    id: coa.id,
                    coa_desc: coa.desc
                });
    
                if (response.data.success) {
                    await getChartofAccount();
                    showAlert('success', 'Deleted!', response.data.message);
                } else {
                    showAlert('error', 'Error!', response.data.message);
                }
            } catch (error) {
                console.error('Error deleting chart of account:', error);
                showAlert('error', 'Error', 'An error occurred while deleting the chart of account.');
            }
        }
    };
    
    </script>