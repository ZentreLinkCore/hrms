<style scoped>
@import '/public/assets/css/hr/employment_record.css';
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <div class="row align-items-center">
            <div class="col-md-6">
                <nav class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                        <li class="breadcrumb-item"><a href="#">Reports</a></li>
                        <li class="breadcrumb-item"><a href="#">Employment Record</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Trainings Taken</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="goBack">
                        <i class="icon-lg mdi mdi-arrow-left-bold-circle"></i>
                        Back
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="isGridViewVisible = !isGridViewVisible">
                        <i class="icon-lg" :class="isGridViewVisible ? 'mdi mdi-view-list' : 'mdi mdi-view-grid'"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <transition name="transition-fade">
                    <div v-if="!isGridViewVisible" class="card list-view transition-fade">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <h6 class="card-title mb-0">Trainings Taken</h6>
                                <div class="dropdown">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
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
                                            <th class="custom-th sticky-column" style="text-align: center;">EmpID</th>
                                            <th class="custom-th sticky-column" style="text-align: center;">Employee Name</th>
                                            <th class="custom-th">Organization</th>
                                            <th class="custom-th">Training</th>
                                            <th class="custom-th">Location</th>
                                            <th class="custom-th">Facilitator</th>
                                            <th class="custom-th">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider">
                                        <tr v-if="isLoading">
                                            <td style="text-align: center"></td>
                                        </tr>
                                        <tr v-else-if="totalItems == 0">
                                            <td :colspan="columnCount + 4" style="text-align: center">"No Records Found."</td>
                                        </tr>
                                        <tr v-else v-for="t in data.data" :key="t.id">
                                            <td class="sticky-column">{{ t.empid }}</td>
                                            <td class="sticky-column">{{ t.fullname }}</td>
                                            <td>
                                                <div v-for="td in t.training" :key="td.description">
                                                    {{ td.issueorg }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="td in t.training" :key="td.description">
                                                    {{ td.description }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="td in t.training" :key="td.description">
                                                    {{ td.location }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="td in t.training" :key="td.description">
                                                    {{ td.facilitator }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="td in t.training" :key="td.description">
                                                    {{ td.date }}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </transition>
                <transition name="transition-fade">
                    <div v-if="isGridViewVisible" class="card grid-view transition-fade">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <h6 class="card-title mb-0">Trainings Taken</h6>
                            </div>
                            <div class="row position-relative">
                                <div class="col-lg-4 chat-aside border-end-lg">
                                    <div class="aside-content">
                                        <div class="aside-header">
                                            <div class="d-flex justify-content-between align-items-center pb-2 mb-2">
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
                                                <div>
                                                    <button class="btn btn-link p-0" type="button" aria-haspopup="true" aria-expanded="false" title="Search" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                                        <i class="icon-lg text-muted pb-3px mdi mdi-magnify"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th class="custom-th" style="text-align: center; vertical-align: middle">EmpID</th>
                                                            <th class="custom-th" style="text-align: center; vertical-align: middle">Employee Name</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-group-divider">
                                                        <tr v-if="isLoading">
                                                            <td style="text-align: center"></td>
                                                        </tr>
                                                        <tr v-else-if="totalItems == 0">
                                                            <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                                        </tr>
                                                        <tr v-else v-for="tr in data.data" :key="tr.id" @click="viewEmployee(tr)">
                                                            <td :class="{ 'highlighted-row': tr.id === selectedEmployeeId }">
                                                                <div>{{ tr.empid }}</div>
                                                                <div style="font-size: 10px;">
                                                                    <span class="status-circle" 
                                                                        :style="{ backgroundColor: getStatusColor(tr.status) }">
                                                                    </span>{{ tr.status }}
                                                                </div>
                                                            </td>
                                                            <td :class="{ 'highlighted-row': tr.id === selectedEmployeeId }">
                                                                <div>{{ tr.fullname }}</div>
                                                                <div style="font-size: 10px;">{{ tr.unitsname }} - {{ tr.positionname }}</div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 chat-content">
                                    <div class="chat-header border-bottom pb-2">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i data-feather="corner-up-left" id="backToChatList" class="icon-lg me-2 ms-n2 text-secondary d-lg-none"></i>
                                                <div>
                                                    <span style="font-size: 34px;" class="mdi mdi-account-supervisor-circle-outline"></span>
                                                    <span style="font-size: 24px; padding-left: 10px;">Trainings</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center me-n1">
                                                <a class="me-3" type="button" data-bs-toggle="tooltip" data-bs-title="Print Training" @click="printContent('printTraining')">
                                                    <span style="font-size: 34px;" class="mdi mdi-printer-outline"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="chat-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="custom-th">Organization</th>
                                                        <th class="custom-th">Description</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-group-divider">
                                                    <tr v-if="isLoading">
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <tr v-else-if="totalItems == 0">
                                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                                    </tr>
                                                    <tr v-else v-for="tt in selectedEmployee?.training || []" :key="tt.issueorg">
                                                        <td>
                                                            <div>{{ tt.issueorg }}</div>
                                                        </td>
                                                        <td>
                                                            <div>{{ tt.description }}</div>
                                                            <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Facilitator:</span> {{ tt.facilitator }}</li>
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Location:</span> {{ tt.location }}</li>
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Date:</span> {{ tt.date }}</li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </transition>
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
                                    <CSelect :options="filterOptions.employees" v-model="filter.employee" :placeholder="'Select Employee'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.positions" v-model="filter.position" :placeholder="'Select Position'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <CSelect :options="filterOptions.units" v-model="filter.units" :placeholder="'Select Classification'" />
                                </div>
                            </div>
                            <div class="col-sm-12" v-if="!isGridViewVisible">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control"  v-model="filter.description" :placeholder="'Enter Training'">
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
                    Trainings Taken Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;" colspan="5">Trainings Taken Summary</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="t in data.data" :key="t.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ t.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ t.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Organization</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Training</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Location</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Facilitator</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Date</td>
                                        </tr>
                                        <tr v-for="td in t.training" :key="td.description" style="padding-bottom: 10px;">
                                            <td style="padding: 3px; text-align: left;">{{ td.issueorg }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ td.description }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ td.location }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ td.facilitator }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ td.date }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- For Print Per Employee -->
        <div id="printTraining" class="print-only" v-if="selectedEmployee">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p>
                <p style="text-align: center; font-weight: 600; font-size: 16px;">
                    Trainings Taken Reports
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    {{ selectedEmployee.empid }} - {{ selectedEmployee.fullname }}
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Organization</th>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Description</th>
                    </tr>
                    <tr v-for="tt in selectedEmployee?.training || []" :key="tt.issueorg">
                        <td style="border: 1px solid black; padding: 15px;">{{ tt.issueorg }}</td>
                        <td style="border: 1px solid black; padding: 15px;">
                            <div>{{ tt.description }}</div>
                            <div>
                                <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                    <li><span style="font-weight: 700; text-decoration: underline;">Facilitator:</span> {{ tt.facilitator }}</li>
                                    <li><span style="font-weight: 700; text-decoration: underline;">Location:</span> {{ tt.location }}</li>
                                </ul>
                            </div>
                            <div style="display: flex; justify-content: right;">{{ tt.date }}</div>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const data = ref([]);
const selectedEmployee = ref(null);
const selectedEmployeeId = ref(null);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);
const isGridViewVisible = ref(true);

const printContent = inject('printContent');

const filter = ref({
    description : '',
});
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

const goBack = () => {
    router.back();
};

const viewEmployee = (employee) => {
    selectedEmployee.value = employee;
    selectedEmployeeId.value = employee.id;
};

async function getTraining(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/trainings", { params }).then((res) => {
        data.value = res.data.training;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getTraining();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const searchModal = document.getElementById('searchFilter');

    if (searchModal) {
        makeDraggable(searchModal);
    }
});

function getStatusColor(status) {
    if (status === "Active") {
        return "green";
    } else if (status === "Inactive") {
        return "yellow";
    } else {
        return "red";
    }
}

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "training" });
        
        XLSX.writeFile(workbook, "trainingstaken.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
        description : filter.value.description,
    };
    await getTraining(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units = '';
    filter.value.description = '';
    await getTraining();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getTraining(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getTraining(urlData);
}
</script>