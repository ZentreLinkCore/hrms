<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/employees.png" alt="" />
                        <div class="ms-x1">
                        <h4 class="mb-0 text-primary fw-bold">Employee <span class="text-info fw-medium">Masterlist</span></h4>
                        <h6 class="mb-1 text-primary">Is a centralized database containing key information about all employees, <br> including names, job titles, departments, and contact details. It supports <br> HR management by streamlining communication and record-keeping.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2">Show</span>
                        <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="printContent('printTable')">
                            <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Print</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportEmployeeMasterlist">
                            <span class="fas fa-file-excel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Export</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Employee Masterlist'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Last Name', 'First Name', 'Middle Name', 'Job Level', 'Gender', 'Position',
                                'Pay Group', 'Hire Date', 'Regularization Date', 'Separation Date', 'Years in Service',
                                'Classification', 'Superior', 'SSS No.', 'PhilHealth No.', 'Pag-ibig No.', 'TIN No.',
                                'Payroll Account', 'Employment Type', 'Employment Status'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'empid', 'lname', 'fname', 'mname', 'joblvl', 'gender', 'position', 'paygroup', 'hire_date', 'regular_date',
                            'separation_date', 'years_of_service', 'unit', 'head_name', 'sss_no', 'philhealth_no', 'hdmf_no', 'tin_no',
                            'bank_acc_no', 'emp_stat',
                            { 
                                type: 'custom',
                                custom: function(row) {
                                    let color = row.status === 1 ? ('badge-subtle-success') : 'badge-subtle-danger';
                                    let text = row.status === 1 ? 'Active' : 'Inactive';
                                    return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                }
                            }
                        ]
                    }"
                    :data="masterlist"
                    :highlight="filterMasterlist.search"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterEmpMasterlist(filter, type)">
                </table-component>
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
                    Employee's Masterlist Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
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
                    <tr v-for="emp in masterlist.data" :key="emp.id">
                        <td style="text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.lname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.fname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.mname }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.gender }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.paygroup }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.hire_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.regular_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.separation_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.years_of_service }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="text-align: center;border: 1px solid black;"></td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.sss_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.philhealth_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.hdmf_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.tin_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.bank_acc_no }}</td>
                        <td style="text-align: center;border: 1px solid black;"> {{ emp.emp_stat }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.status_name }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import { exportTable } from '@/src/components/js/exportExcel.js';

const isLoading = ref(false);
const masterlist = ref({data:[]});
const options = ref({
    units : []
});

const printContent = inject('printContent');

const exportEmployeeMasterlist = () => exportTable("printTable", "Employee Masterlist.xlsx", "masterlist");

async function fetchEmployeeMasterlist(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/employeeMasterlist", { params }).then((res) => {
        masterlist.value = res.data.empmasterlists;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterMasterlist = ref({});

async function updateEntries(entries) {
    let filterValue = filterMasterlist.value;
    const urlData = { entries , ...filterValue };
    await fetchEmployeeMasterlist(urlData);
}

async function changePage(page) {
    let filterValue = filterMasterlist.value;
    await fetchEmployeeMasterlist({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterEmpMasterlist = async (filter, type) => {
    
    filterMasterlist.value[type] = filter;
    const params = {};
    params[type] = filterMasterlist.value[type];
    
    await fetchEmployeeMasterlist(params);
}

onMounted(async () => {
    fetchEmployeeMasterlist();
});
</script>