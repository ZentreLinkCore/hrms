<style scoped>
.modal-content {
    margin-top: 150px;
}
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
                        <li class="breadcrumb-item"><a href="#">Masterfile Reports</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Hired Dates</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="goBack">
                        <i class="icon-lg mdi mdi-arrow-left-bold-circle"></i>
                        Back
                    </button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Hired Dates</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-file-excel-outline"></span> &nbsp; Export to Excel</a>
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
                                        <th class="custom-th sticky-column">EmpID</th>
                                        <th class="custom-th sticky-column">Employee Name</th>
                                        <th class="custom-th">Job Level</th>
                                        <th class="custom-th">Classification</th>
                                        <th class="custom-th">Position</th>
                                        <th class="custom-th">Hired Date</th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    <tr v-if="isLoading">
                                        <td style="text-align: center"></td>
                                    </tr>
                                    <tr v-else-if="totalItems == 0">
                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                    </tr>
                                    <tr v-else v-for="hd in data.data" :key="hd.id">
                                        <td class="sticky-column">{{ hd.empid }}</td>
                                        <td class="sticky-column">{{ hd.fullname }}</td>
                                        <td>{{ hd.joblvl }}</td>
                                        <td>{{ hd.unit }}</td>
                                        <td>{{ hd.position }}</td>
                                        <td>{{ hd.hire_date }}</td> 
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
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
                    <h5 class="modal-title" id="searchFilterLabel">Search : Hired Employees</h5>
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
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.hiredfrom" class="form-control inline-bottom" :placeholder="'Hired From'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.hiredto" class="form-control inline-bottom" :placeholder="'Hired To'" />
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
                    Employee's Hire Dates Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 80px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Job Level</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Classification</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Hired Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="hd in data.data" :key="hd.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.joblvl }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.unit }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ hd.hire_date }}</td> 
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
const isLoading = ref(false);
const entriesPerPage = ref(10);

const totalItems = ref([]);
const columnCount = ref([]);

const printContent = inject('printContent');

const filter = ref({
    hiredfrom : '',
    hiredto : '',
});
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

const goBack = () => {
    router.back();
};

async function fetchHiredDates(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/hiredDate", { params }).then((res) => {
        data.value = res.data.hireddates;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchHiredDates();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const searchModal = document.getElementById('searchFilter');

    if (searchModal) {
        makeDraggable(searchModal);
    }
});

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "hired_dates" });
        
        XLSX.writeFile(workbook, "hireddate.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
        hiredfrom: filter.value.hiredfrom,
        hiredto: filter.value.hiredto
    };
    await fetchHiredDates(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units= '';
    filter.value.hiredfrom= '';
    filter.value.hiredto= '';
    await fetchHiredDates();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await fetchHiredDates(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await fetchHiredDates(urlData);
}

</script>