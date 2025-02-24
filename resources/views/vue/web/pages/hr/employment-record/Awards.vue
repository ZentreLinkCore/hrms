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
                        <li class="breadcrumb-item active" aria-current="page">Employee Awards</li>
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
                                <h6 class="card-title mb-0">Employee Awards</h6>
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
                                            <th class="custom-th">Awards</th>
                                            <th class="custom-th">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="isLoading">
                                            <td style="text-align: center"></td>
                                        </tr>
                                        <tr v-else-if="totalItems === 0">
                                            <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                        </tr>
                                        <tr v-else v-for="a in data.data" :key="a.id">
                                            <td class="sticky-column">{{ a.empid }}</td>
                                            <td class="sticky-column">{{ a.fullname }}</td>
                                            <td>
                                                <div v-for="aw in a.title" :key="aw.title">
                                                    {{ aw.title }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="aw in a.title" :key="aw.title">
                                                    {{ aw.date }}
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
                                <h6 class="card-title mb-0">Employee Awards</h6>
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
                                                        <tr v-else v-for="a in data.data" :key="a.id" @click="viewEmployee(a)">
                                                            <td :class="{ 'highlighted-row': a.id === selectedEmployeeId }">
                                                                <div>{{ a.empid }}</div>
                                                                <div style="font-size: 10px;">
                                                                    <span class="status-circle" 
                                                                        :style="{ backgroundColor: getStatusColor(a.status) }">
                                                                    </span>{{ a.status }}
                                                                </div>
                                                            </td>
                                                            <td :class="{ 'highlighted-row': a.id === selectedEmployeeId }">
                                                                <div>{{ a.fullname }}</div>
                                                                <div style="font-size: 10px;">{{ a.unitsname }} - {{ a.positionname }}</div>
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
                                                    <span style="font-size: 34px;" class="mdi mdi-license"></span>
                                                    <span style="font-size: 24px; padding-left: 10px;">Awards</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center me-n1">
                                                <a class="me-3" type="button" data-bs-toggle="tooltip" data-bs-title="Print Awards" @click="printContent('printAwards')">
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
                                                        <th class="custom-th">Awards</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-group-divider">
                                                    <tr v-if="isLoading">
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <tr v-else-if="totalItems == 0">
                                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                                    </tr>
                                                    <tr v-else v-for="aw in selectedEmployee?.title || []" :key="aw.title">
                                                        <td>
                                                            <div>{{ aw.title }}</div>
                                                            <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Date:</span> {{ aw.date }}</li>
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
                                <div class="mb-3"> 
                                    <input type="text" class="form-control"  v-model="filter.title" :placeholder="'Enter Award'">
                                </div>
                            </div>
                            <div class="col-sm-6" v-if="!isGridViewVisible">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.from" class="form-control inline-bottom" :placeholder="'Enter Start Date'" />
                                </div>
                            </div>
                            <div class="col-sm-6" v-if="!isGridViewVisible">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.to" class="form-control inline-bottom" :placeholder="'Enter End Date'" />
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
                    Employee Awards
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;" colspan="2">Awards</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in data.data" :key="a.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ a.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ a.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline;">Title</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline;">Date</td>
                                        </tr>
                                        <tr v-for="aw in a.title" :key="aw.title" style="padding-bottom: 10px;">
                                            <td style="padding: 3px; text-align: left;">{{ aw.title }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ aw.date }}</td>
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
        <div id="printAwards" class="print-only" v-if="selectedEmployee">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p>
                <p style="text-align: center; font-weight: 600; font-size: 16px;">
                    Employee Award Report
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    {{ selectedEmployee.empid }} - {{ selectedEmployee.fullname }}
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Awards</th>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Date</th>
                    </tr>
                    <tr v-for="aw in selectedEmployee?.title || []" :key="aw.title">
                        <td style="border: 1px solid black; padding: 15px;">{{ aw.title }}</td>
                        <td style="border: 1px solid black; padding: 15px; text-align: center;">{{ aw.date }}</td>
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
    title : '',
    from : '',
    to : ''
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

async function getAwards(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/awards", { params }).then((res) => {
        data.value = res.data.award;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getAwards();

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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "awards" });
        
        XLSX.writeFile(workbook, "employeeawards.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
        title: filter.value.title,
        from: filter.value.from,
        to: filter.value.to,
    };
    await getAwards(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units = '';
    filter.value.title = '';
    filter.value.from = '';
    filter.value.to = '';
    await getAwards();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getAwards(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getAwards(urlData);
}

</script>