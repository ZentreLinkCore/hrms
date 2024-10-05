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

@media print {
    body * {
        visibility: hidden;
    }
    #employeeTable, #employeeTable * {
        visibility: visible;
    }
    #employeeTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}

</style>

<template>
    <div class="page-content">
        <Spinner v-if="isLoading" />
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item active" aria-current="page">Employee Masterlist</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Employees Masterlist</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printTable"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportToPDF"><span class="mdi mdi-file-pdf-box"></span> &nbsp; Export to PDF</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#varyingModal" data-bs-whatever="@getbootstrap">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="varyingModal" tabindex="-1" aria-labelledby="varyingModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="varyingModalLabel">Search : Employee Masterlist</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                </div>
                                <div class="modal-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <custom-select :options="employeeNames" v-model="searchEmployee" :placeholder="'Employee Name'" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <custom-select :options="position" v-model="searchPosition" :placeholder="'Position'" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <custom-select :options="classification" v-model="searchClassification" :placeholder="'Classification'" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3"> <!-- v-model="searchAccountStat" -->
                                                    <custom-select :options="employeeNames"  :placeholder="'Account Status'" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <custom-select :options="empType" v-model="searchEmpType" :placeholder="'Employment Type'" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <custom-select :options="joblvl" v-model="searchJoblvl" :placeholder="'Job Level'" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" @click="resetFields">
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
                        <div class="d-flex">
                            <div class="d-flex align-items-center">
                                <select v-model="entriesPerPage" @change="updateEntries" class="form-select form-select-sm">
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
                            <table class="table table-striped" id="pdfTable">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">#</th>
                                        <th style="text-align: center;">EmpID</th>
                                        <th style="text-align: center;">Last Name</th>
                                        <th style="text-align: center;">First Name</th>
                                        <th style="text-align: center;">Middle Name</th>
                                        <th style="text-align: center;">Job Level</th>
                                        <th style="text-align: center;">Gender</th>
                                        <th style="text-align: center;">Position</th>
                                        <th style="text-align: center;">Pay Group</th>
                                        <th style="text-align: center;">Hire Date</th>
                                        <th style="text-align: center;">Regularization Date</th>
                                        <th style="text-align: center;">Separation Date</th>
                                        <th style="text-align: center;">Years in Service</th>
                                        <th style="text-align: center;">Classification</th>
                                        <th style="text-align: center;">Superior</th>
                                        <th style="text-align: center;">SSS No.</th>
                                        <th style="text-align: center;">PhilHealth No.</th>
                                        <th style="text-align: center;">Pag-ibig No.</th>
                                        <th style="text-align: center;">TIN No.</th>
                                        <th style="text-align: center;">Payroll Account</th>
                                        <th style="text-align: center;">Employment Type</th>
                                        <th style="text-align: center;">Employment Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(emp, index) in data" :key="emp.id">
                                        <td style="text-align: left">{{ index + 1 }}</td>
                                        <td style="text-align: left">{{ emp.empid }}</td>
                                        <td style="text-align: left">{{ emp.lname }}</td>
                                        <td style="text-align: left">{{ emp.fname }}</td>
                                        <td style="text-align: left">{{ emp.mname }}</td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center">{{ emp.gender }}</td>
                                        <td style="text-align: center">{{ emp.position }}</td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center">{{ emp.hire_date }}</td>
                                        <td style="text-align: center">{{ emp.regular_date }}</td>
                                        <td style="text-align: center">{{ emp.separation_date }}</td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center">{{ emp.unit }}</td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center">{{ emp.status }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-0 align-items-center pb-4">
            <div class="col-sm-6">
                <div><p class="mb-sm-0">Showing 1 to 10 of 57 entries</p></div>
            </div>
            <div class="col-sm-6">
                <div class="float-sm-end">
                    <ul class="pagination mb-sm-0">
                        <li class="page-item disabled">
                            <a href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></a>
                        </li>
                        <li class="page-item active"><a href="#" class="page-link">1</a></li>
                        <li class="page-item"><a href="#" class="page-link">2</a></li>
                        <li class="page-item"><a href="#" class="page-link">3</a></li>
                        <li class="page-item"><a href="#" class="page-link">4</a></li>
                        <li class="page-item"><a href="#" class="page-link">5</a></li>
                        <li class="page-item">
                            <a href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Employee's Masterlist Report
                </p>
            </div>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black;">#</th>
                        <th style="text-align: center;border: 1px solid black;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black;">Last Name</th>
                        <th style="text-align: center;border: 1px solid black;">First Name</th>
                        <th style="text-align: center;border: 1px solid black;">Middle Name</th>
                        <th style="text-align: center;border: 1px solid black;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black;">Gender</th>
                        <th style="text-align: center;border: 1px solid black;">Position</th>
                        <th style="text-align: center;border: 1px solid black;">Pay Group</th>
                        <th style="text-align: center;border: 1px solid black;">Hire Date</th>
                        <th style="text-align: center;border: 1px solid black;">Regularization Date</th>
                        <th style="text-align: center;border: 1px solid black;">Separation Date</th>
                        <th style="text-align: center;border: 1px solid black;">Years in Service</th>
                        <th style="text-align: center;border: 1px solid black;">Classification</th>
                        <th style="text-align: center;border: 1px solid black;">Superior</th>
                        <th style="text-align: center;border: 1px solid black;">SSS No.</th>
                        <th style="text-align: center;border: 1px solid black;">PhilHealth No.</th>
                        <th style="text-align: center;border: 1px solid black;">Pag-ibig No.</th>
                        <th style="text-align: center;border: 1px solid black;">TIN No.</th>
                        <th style="text-align: center;border: 1px solid black;">Payroll Account</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Type</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(emp, index) in data" :key="emp.id">
                        <td style="text-align: left;border: 1px solid black;">{{ index + 1 }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.lname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.fname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.mname }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.gender }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.hire_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.regular_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.separation_date }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { onMounted, ref } from "vue";
import Spinner from "@/src/components/Spinner.vue";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";  // Import jsPDF
import html2canvas from "html2canvas";  // Import html2canvas to capture HTML
import { getCache, setCache, hasCacheData } from '@/app/cache.js';
const data = ref([]);
const isLoading = ref(true);
const searchEmployee = ref('');
const searchPosition = ref('');
const searchClassification = ref('');
const searchJoblvl = ref('');
const searchEmpType = ref('')
const employeeNames = ref([]);
const position = ref([]);
const classification = ref([]);
const joblvl = ref([]);
const empType = ref([]);
const isCachedData = ref(false);

onMounted(async () => {
    if (hasCacheData()) {
        data.value = getCache();
        isCachedData.value = true;
    } else {
        await getEmployeeMasterlist();
    }
    isLoading.value = false;
});

const entriesPerPage = ref('10');

const resetFields = () => {
    searchEmployee.value = '';
    searchPosition.value = '';
    searchClassification.value = '';
    searchJoblvl.value = '';
    searchEmpType.value = '';
    isCachedData.value = false; // Reset the cache flag
    getEmployeeMasterlist(); // Fetch the employee masterlist again
};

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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Employee Masterlist" });
        
        XLSX.writeFile(workbook, "employee_masterlist.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

const exportToPDF = () => {
    const table = document.getElementById("pdfTable");

    // Wait for the DOM to fully render
    setTimeout(() => {
        html2canvas(table, { useCORS: true }).then(canvas => {
            const imgData = canvas.toDataURL("image/png", 1.0);

            const pdf = new jsPDF('p', 'pt', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            const imgWidth = pageWidth;
            const imgHeight = (canvas.height * pageWidth) / canvas.width;

            let position = 0;
            if (imgHeight > pageHeight) {
                let remainingHeight = imgHeight;
                while (remainingHeight > 0) {
                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    remainingHeight -= pageHeight;
                    position -= pageHeight;
                    if (remainingHeight > 0) {
                        pdf.addPage();
                    }
                }
            } else {
                pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            }

            pdf.save("employee_masterlist.pdf");
        });
    }, 500); // Delay to ensure all content is rendered
};

async function getEmployeeMasterlist() {
    if (isCachedData.value) return;

    try {
        const res = await axios.get('api/getEmployeeMasterlist', {
            params: {
                searchEmployee: searchEmployee.value,
                searchPosition: searchPosition.value,
                searchClassification: searchClassification.value,
                searchJoblvl: searchJoblvl.value,
                searchEmpType: searchEmpType.value,
            }
        });
        data.value = res.data.empmasterlist;
        setCache(res.data.empmasterlist);
    } catch (error) {
        console.error('Error fetching employee masterlist:', error);
    }
}

async function searchMasterList() {
    const [res1, res2, res3, res4, res5] = await Promise.all([
        axios.get('api/getEmployeeNames'),
        axios.get('api/getPosition'),
        axios.get('api/getClassification'),
        axios.get('api/getJoblvl'),
        axios.get('api/getEmpStat')
    ]);

    employeeNames.value = res1.data.employeeNames;
    position.value = res2.data.position;
    classification.value = res3.data.classification;
    joblvl.value = res4.data.joblvl;
    empType.value = res5.data.employeeStatus;
}

searchMasterList();

async function handleSearch() {
    isCachedData.value = false;
    await getEmployeeMasterlist();
    
    const modalElement = document.getElementById('varyingModal');
    const modalInstance = bootstrap.Modal.getInstance(modalElement);
    
    if (modalInstance) {
        modalInstance.hide();
    }
}
</script>