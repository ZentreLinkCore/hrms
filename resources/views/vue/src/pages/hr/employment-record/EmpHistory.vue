<style scoped>
.modal-content {
    margin-top: 150px;
}

.table-responsive {
    height: 740px;
}

.status-circle {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin-right: 5px;
}

.transition-fade {
    transition: opacity 0.4s ease-in-out;
}

.transition-fade-enter-active,
.transition-fade-leave-active {
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
}

.transition-fade-enter,
.transition-fade-leave-to {
    opacity: 0;
}

.highlighted-row {
  background-color: #5856d1;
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
                        <li class="breadcrumb-item"><a href="#">Employment Record</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Employment History</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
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
                                <h6 class="card-title mb-0">Employment History</h6>
                                <div class="dropdown">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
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
                                            <th class="custom-th sticky-column" style="text-align: center;">EmpID</th>
                                            <th class="custom-th sticky-column" style="text-align: center;">Employee Name</th>
                                            <th class="custom-th">Job Level</th>
                                            <th class="custom-th">Position</th>
                                            <th class="custom-th">Company</th>
                                            <th class="custom-th">Address</th>
                                            <th class="custom-th">From</th>
                                            <th class="custom-th">To</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider">
                                        <tr v-if="isLoading">
                                            <td style="text-align: center"></td>
                                        </tr>
                                        <tr v-else-if="totalItems == 0">
                                            <td :colspan="columnCount + 4" style="text-align: center">"No Records Found."</td>
                                        </tr>
                                        <tr v-else v-for="eh in data.data" :key="eh.id">
                                            <td class="sticky-column">{{ eh.empid }}</td>
                                            <td class="sticky-column">{{ eh.fullname }}</td>
                                            <td>{{ eh.joblvl }}</td>
                                            <td>
                                                <div v-for="em in eh.experience" :key="em.company">
                                                    {{ em.position }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="em in eh.experience" :key="em.company">
                                                    {{ em.company }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="em in eh.experience" :key="em.company">
                                                    {{ em.address }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="em in eh.experience" :key="em.company">
                                                    {{ em.from }}
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="em in eh.experience" :key="em.company">
                                                    {{ em.to }}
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
                                <h6 class="card-title mb-0">Employment History</h6>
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
                                                <div class="dropdown">
                                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')">
                                                            <span class="mdi mdi-printer-outline"></span> &nbsp; Print
                                                        </a>
                                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable">
                                                            <span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel
                                                        </a>
                                                        <!-- <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportToPDF">
                                                            <span class="mdi mdi-file-pdf-box"></span> &nbsp; Export to PDF
                                                        </a> -->
                                                        <a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                                            <span class="mdi mdi-magnify"></span> &nbsp; Search
                                                        </a>
                                                    </div>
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
                                                        <tr v-else v-for="eh in data.data" :key="eh.id" @click="viewEmployee(eh)">
                                                            <td :class="{ 'highlighted-row': eh.id === selectedEmployeeId }">
                                                                <div>{{ eh.empid }}</div>
                                                                <div style="font-size: 10px;">
                                                                    <span class="status-circle" 
                                                                        :style="{ backgroundColor: getStatusColor(eh.status) }">
                                                                    </span>{{ eh.status }}
                                                                </div>
                                                            </td>
                                                            <td :class="{ 'highlighted-row': eh.id === selectedEmployeeId }">
                                                                <div>{{ eh.fullname }}</div>
                                                                <div style="font-size: 10px;">{{ eh.unitsname }} - {{ eh.positionname }}</div>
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
                                                    <span style="font-size: 34px;" class="mdi mdi-briefcase-outline"></span>
                                                    <span style="font-size: 24px; padding-left: 10px;">Experience</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center me-n1">
                                                <a class="me-3" type="button" data-bs-toggle="tooltip" data-bs-title="Print Experience" @click="printContent('printExperience')">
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
                                                        <th class="custom-th">Position</th>
                                                        <th class="custom-th">Company</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-group-divider">
                                                    <tr v-if="isLoading">
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <tr v-else-if="totalItems == 0">
                                                        <td :colspan="columnCount + 4" style="text-align: center">"No Records Found."</td>
                                                    </tr>
                                                    <tr v-else v-for="em in selectedEmployee?.experience || []" :key="em.company">
                                                        <td>
                                                            <div>{{ em.position }}</div>
                                                        </td>
                                                        <td>
                                                            <div>{{ em.company }}</div>
                                                            <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Address:</span> {{ em.address }}</li>
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Year:</span> {{ em.from }} - {{ em.to }}</li>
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
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control"  v-model="filter.company" :placeholder="'Enter Company'">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3" style="text-align: center;">
                                    <input type="text" class="form-control"  v-model="filter.prev_position" :placeholder="'Enter Previous Position'">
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
                    Employment History Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;">Job Level</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;" colspan="5">Employment History</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="eh in data.data" :key="eh.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ eh.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ eh.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ eh.joblvl }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Position</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Company</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Address</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">From</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">To</td>
                                        </tr>
                                        <tr v-for="em in eh.experience" :key="em.company" style="padding-bottom: 10px;">
                                            <td style="padding: 3px; text-align: left;">{{ em.position }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ em.company }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ em.address }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ em.from }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ em.to }}</td>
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
        <div id="printExperience" class="print-only" v-if="selectedEmployee">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p>
                <p style="text-align: center; font-weight: 600; font-size: 16px;">
                    Employment History
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    {{ selectedEmployee.empid }} - {{ selectedEmployee.fullname }}
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Position</th>
                        <th style="padding: 15px; text-align: center;border: 1px solid black; width: 500px;">Company</th>
                    </tr>
                    <tr v-for="em in selectedEmployee?.experience || []" :key="em.company">
                        <td style="border: 1px solid black; padding: 15px;">{{ em.position }}</td>
                        <td style="border: 1px solid black; padding: 15px;">
                            <div>{{ em.company }}</div>
                            <div>
                                <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                    <li><span style="font-weight: 700; text-decoration: underline;">Address:</span> {{ em.address }}</li>
                                </ul>
                            </div>
                            <div style="display: flex; justify-content: right;">{{ em.from }} - {{ em.to }}</div>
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
import { onMounted, ref } from "vue";
import * as XLSX from "xlsx";
// import jsPDF from "jspdf";  // Import jsPDF
// import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

const data = ref([]);
const selectedEmployee = ref(null);
const selectedEmployeeId = ref(null);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);
const isGridViewVisible = ref(true);

const filter = ref({
    company : '',
    prev_position : '',
});
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

const viewEmployee = (employee) => {
    selectedEmployee.value = employee;
    selectedEmployeeId.value = employee.id;

    console.log(selectedEmployee.value);
};

async function getEmpHistory(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/employmentHistory", { params }).then((res) => {
        data.value = res.data.emphistory;
        console.log(data.value);
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getEmpHistory();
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

const printContent = (elementId) => {
  const printContent = document.getElementById(elementId);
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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "emp_history" });
        
        XLSX.writeFile(workbook, "employmenthistory.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

// const exportToPDF = () => {
//     const table = document.getElementById("empHistoryTable");

//     // Capture the table as an image using html2canvas
//     html2canvas(table).then(canvas => {
//         const imgData = canvas.toDataURL("image/png");

//         const pdf = new jsPDF('p', 'pt', 'a4');
//         const pageWidth = pdf.internal.pageSize.getWidth();
//         const pageHeight = pdf.internal.pageSize.getHeight();

//         // Calculate dimensions to fit the image within PDF page
//         const imgWidth = pageWidth;
//         const imgHeight = (canvas.height * pageWidth) / canvas.width;

//         pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
//         pdf.save("employment_history.pdf");
//     });
// };

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
        company: filter.value.company,
        prev_position: filter.value.prev_position,
    };
    await getEmpHistory(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units = '';
    filter.value.company = '';
    filter.value.prev_position = '';
    await getEmpHistory();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getEmpHistory(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getEmpHistory(urlData);
}
</script>