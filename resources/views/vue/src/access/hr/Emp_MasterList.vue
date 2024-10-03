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
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Reports</a></li>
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
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><span class="mdi mdi-magnify"></span> &nbsp; Search</a>
                                    <!-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a> -->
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
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>EmpID</th>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Job Level</th>
                                        <th>Gender</th>
                                        <th>Position</th>
                                        <th>Pay Group</th>
                                        <th>Hire Date</th>
                                        <th>Regularization Date</th>
                                        <th>Separation Date</th>
                                        <th>Years in Service</th>
                                        <th>Classification</th>
                                        <th>Superior</th>
                                        <th>SSS No.</th>
                                        <th>PhilHealth No.</th>
                                        <th>Pag-ibig No.</th>
                                        <th>TIN No.</th>
                                        <th>Payroll Account</th>
                                        <th>Employment Type</th>
                                        <th>Employment Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00002</td>
                                    <td>Testing</td>
                                    <td>Admin</td>
                                    <td>Snippet</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Junior Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
                                    </tr>
                                    <tr>
                                    <td>00001</td>
                                    <td>Test</td>
                                    <td>Admin</td>
                                    <td>Heart</td>
                                    <td>Rank and File</td>
                                    <td>Male</td>
                                    <td>Software Developer</td>
                                    <td>Monthlies</td>
                                    <td>January 1, 2024</td>
                                    <td>June 1, 2024</td>
                                    <td>&nbsp;</td>
                                    <td>6 months</td>
                                    <td>Information Technology</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>000000000000</td>
                                    <td>Active</td>
                                    <td>Regular</td> 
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
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { ref } from "vue";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";  // Import jsPDF
import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

const isLoading = ref(true);

const entriesPerPage = ref('10');

const printTable = () => {
    window.print();
};

const exportTable = () => {
    const table = document.getElementById("employeeTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Employee Masterlist" });
        
        XLSX.writeFile(workbook, "employee_masterlist.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

const exportToPDF = () => {
    const table = document.getElementById("employeeTable");

    // Capture the table as an image using html2canvas
    html2canvas(table).then(canvas => {
        const imgData = canvas.toDataURL("image/png");

        const pdf = new jsPDF('p', 'pt', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Calculate dimensions to fit the image within PDF page
        const imgWidth = pageWidth;
        const imgHeight = (canvas.height * pageWidth) / canvas.width;

        pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
        pdf.save("employee_masterlist.pdf");
    });
};
</script>