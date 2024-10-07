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
    #deviceListTable, #deviceListTable * {
        visibility: visible;
    }
    #deviceListTable {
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
                <li class="breadcrumb-item"><a href="#">Uploader</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Uploader</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-baseline mb-3">
                        <h6 class="card-title mb-0">Data Uploader</h6>
                        <div class="dropdown">
                            <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="downloadTemplate"><span class="mdi mdi-download"></span> &nbsp; Download Template</a>
                            </div>
                        </div>
                    </div>
                    <form class="forms-sample">
                        <div class="mb-3">
                            <label for="exampleFormControlSelect1" class="form-label">Excel Template</label>
                            <select class="form-select" id="exampleFormControlSelect1">
                            <option selected disabled>Select Template</option>
                            <option>Employee</option>
                            <option>Position</option>
                            <option>Job Level</option>
                            <option>Classification</option>
                            <option>Leaves</option>
                            <option>Wage Increase</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="formFile">File upload</label>
                            <input class="form-control" type="file" id="formFile">
                        </div>
                            <button type="submit" class="btn btn-primary me-2"><i class="mdi mdi-upload"></i> Upload</button>
                    </form>
                </div>
                </div>
            </div>
            <div class="col-md-8 grid-margin stretch-card">
                <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-3">
                        Error Logs
                    </p>
                    <div class="table-responsive" style="height: 200px !important;">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Row</th>
                                    <th style="text-align: center;">Error</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-primary">
                                    <td>Row 1</td>
                                    <td>Duplicate Effectivity Date</td>
                                </tr>
                                <tr class="table-primary">
                                    <td>Row 1</td>
                                    <td>Duplicate Effectivity Date</td>
                                </tr>
                                <tr class="table-primary">
                                    <td>Row 1</td>
                                    <td>Duplicate Effectivity Date</td>
                                </tr>
                                <tr class="table-primary">
                                    <td>Row 1</td>
                                    <td>Duplicate Effectivity Date</td>
                                </tr>
                                <tr class="table-primary">
                                    <td>Row 1</td>
                                    <td>Duplicate Effectivity Date</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div class="dt-row">
            <div class="col-lg-12 stretch-card">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Preview
                        </p>
                        <div class="table-responsive pt-3 mb-3" style="height: 320px;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">EmpID</th>
                                        <th style="text-align: center;">Employee Name</th>
                                        <th style="text-align: center;">Salary Increase</th>
                                        <th style="text-align: center;">Effectivity Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-danger me-2"><i class="mdi mdi-refresh"></i> Reset</button>
                        <button type="submit" class="btn btn-success me-2"><i class="mdi mdi-upload-circle-outline"></i> Insert</button>
                    </div>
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

const entriesPerPage = ref('10');

const printTable = () => {
    window.print();
};

const exportTable = () => {
    const table = document.getElementById("deviceListTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Device List" });
        
        XLSX.writeFile(workbook, "device_list.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

const exportToPDF = () => {
    const table = document.getElementById("deviceListTable");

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
        pdf.save("device_list.pdf");
    });
};

</script>