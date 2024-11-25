<style scoped>
.modal-content {
    margin-top: 150px;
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
                <li class="breadcrumb-item active" aria-current="page">Company</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-8 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Address</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton7">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="toggleEdit('id_numbers')">
                                        <i class="icon-sm me-2 mdi mdi-pencil-outline"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                        <i class="icon-sm me-2 mdi mdi-printer-outline"></i> <span class="">Print</span></a>
                                </div>
                            </div>
                        </div>
                        <form>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Unit No. and Building</label>
                                    <p class="text-muted fw-medium mb-2 bottom-border"></p>
                                    <div v-for="c in data.data" :key="c.companyname">{{ c.addr_bldg }}</div>
                                    <!-- <span v-if="error.empid" class="error-message text-danger">Empid is Required</span> -->
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Employee Status<span class="text-danger"> *</span></label>
                                    <p class="text-muted fw-medium mb-2 bottom-border" style="text-transform: capitalize;"></p>
                                    <!-- <CSelect 
                                        :options="[{value:1, label:'Active'},{value:2, label:'Inactive'},{value:3, label:'Resign'}]"
                                        :placeholder="'Select Employee Status'"/> -->
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Account Type<span class="text-danger"> *</span></label>
                                    <p class="text-muted fw-medium mb-2 bottom-border"></p>                                                    
                                    <!-- <CSelect
                                        :options="options.acctype"
                                        :placeholder="'Select Account Type'"/> -->
                                    <!-- <span v-if="error.access_type_id" class='text-danger error-message'>{{ error.access_type_id }}</span> -->
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Salutation<span class="text-danger"> *</span></label>
                                    <p class="text-muted fw-medium mb-2 bottom-border"></p>
                                    <!-- <CSelect
                                        :options="['Mr.', 'Ms.', 'Dr.', 'Engr.', 'Attr.', 'Hon.', 'Sec.']"
                                        :placeholder="'Select Salutation'"/> -->
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printTable"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-file-excel-outline"></span> &nbsp; Export to Excel</a>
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
                        <!-- <div class="table-responsive">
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
                        </div> -->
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
import { onMounted, ref } from "vue";
import * as XLSX from "xlsx";
// import jsPDF from "jspdf";  // Import jsPDF
// import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref(10);

const totalItems = ref([]);
const columnCount = ref([]);

const filter = ref({
    hiredfrom : '',
    hiredto : '',
});
const filterOptions = ref({
    employees : [],
    positions : [],
    units : [],
});

const edit = ref([]);

async function fetchHiredDates(params = {}) {
    isLoading.value = true;

    await axios.get("api/hr/companyProfile", { params }).then((res) => {
        data.value = res.data.company;
        console.log(data.value);
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchHiredDates();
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
        const workbook = XLSX.utils.table_to_book(table, { sheet: "hired_dates" });
        
        XLSX.writeFile(workbook, "hireddate.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

// const exportToPDF = () => {
//     const table = document.getElementById("hdateTable");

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
//         pdf.save("hireddate.pdf");
//     });
// };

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