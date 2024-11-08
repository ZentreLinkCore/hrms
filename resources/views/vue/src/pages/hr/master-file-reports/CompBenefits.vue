<style scoped>
.avatar-md {
    height: 5rem;
    width: 5rem;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #f1f3f7;
    border: 1px solid #eff0f2;
    border-radius: 0.75rem;
}

.avatar-title {
    align-items: center;
    background-color: #3b76e1;
    color: #fff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.active-dot {
  color: green;
}

.inactive-dot {
  color: grey;
}

.resign-dot {
  color: red;
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Reports</a></li>
                <li class="breadcrumb-item"><a href="#">Masterfile Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Compensation and Benefits</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Compensation and Benefits</h6>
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
                                    <option value="all">All</option>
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
                                    <th class="custom-th">Position</th>
                                    <th class="custom-th">Classification</th>
                                    <th class="custom-th">Hire Date</th>
                                    <th class="custom-th">Regular Date</th>
                                    <th class="custom-th">Salary</th>
                                    <th class="custom-th">Allowances</th>
                                    <th class="custom-th">Monthly Compensation</th>
                                    <th class="custom-th">Annual Gross Income</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <tr v-if="isLoading">
                                    <td style="text-align: center"></td>
                                </tr>
                                <tr v-else-if="totalItems == 0">
                                    <td :colspan="columnCount + 3" style="text-align: center">"No Records Found."</td>
                                </tr>
                                <tr v-else v-for="cb in data.data" :key="cb.id">
                                   <td class="sticky-column">{{ cb.empid }}</td>
                                   <td class="sticky-column">{{ cb.fullname }}</td>
                                   <td>{{ cb.joblvl }}</td>
                                   <td>{{ cb.position }}</td>
                                   <td>{{ cb.bunits }}</td>
                                   <td>{{ cb.hire_date }}</td>
                                   <td>{{ cb.regular_date }}</td>
                                   <td>{{ cb.salary }}</td>
                                   <td>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>Type Of Allowance</td>
                                                    <td>Amount</td>
                                                </tr>
                                                <tr>
                                                    <td>OT Allowance</td>
                                                    <td>0.00</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                   </td>
                                   <td>65000</td>
                                   <td>3000000</td>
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
                    <h5 class="modal-title" id="searchFilterLabel">Search : Compensation and Benefits</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <custom-select :options="filterOptions.employees" v-model="filter.employee" :placeholder="'Select Employee'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <custom-select :options="filterOptions.positions" v-model="filter.position" :placeholder="'Select Position'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <custom-select :options="filterOptions.units" v-model="filter.units" :placeholder="'Select Classification'" />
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
                    Employee Compensation and Benefits Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 80px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Job Level</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Classification</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Hired Date</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Regular Date</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Salary</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Allowances</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Monthly Compensation</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Annual Gross Income</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="cb in data.data" :key="cb.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.joblvl }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.bunits }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.hire_date }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.regular_date }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ cb.salary }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <table style="font-size: 11px;">
                                <tbody>
                                    <tr>
                                        <td>Type Of Allowance</td>
                                        <td>Amount</td>
                                    </tr>
                                    <tr>
                                        <td>OT Allowance</td>
                                        <td>0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">65000</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">3000000</td>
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
const isLoading = ref(false);
const entriesPerPage = ref('10');

const totalItems = ref([]);
const columnCount = ref([]);

const filter = ref([]);
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

async function getCompBen(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/compensationAndBenefits", { params }).then((res) => {
        data.value = res.data.compbenefits;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getCompBen();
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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "compben" });
        
        XLSX.writeFile(workbook, "compensation&benefits.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

// const exportToPDF = () => {
//     const table = document.getElementById("compBenTable");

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
//         pdf.save("comp&benefits.pdf");
//     });
// };

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        units: filter.value.units,
    };
    await getCompBen(urlData);
}

async function handleReset() {
    filter.value.employee = '';
    filter.value.position = '';
    filter.value.units= '';
    await getCompBen();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getCompBen(urlData);
}

async function updateEntries() {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getCompBen(urlData);
}
</script>