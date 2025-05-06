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
                        <h6 class="mb-1 text-primary">is a centralized database containing key information about all employees, <br> including names, job titles, departments, and contact details. It supports <br> HR management by streamlining communication and record-keeping.</h6>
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
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportPosition">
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
                            'separation_date', 'years_of_service', 'unit', '', 'sss_no', 'philhealth_no', 'hdmf_no', 'tin_no',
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
                    Positions
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in masterlist.data" :key="p.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.unitname }}</td>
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

const exportPosition = () => exportTable("printTable", "Position.xlsx", "position");

async function fetchEmployeeMasterlist(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/employeeMasterlist", { params }).then((res) => {
        masterlist.value = res.data.empmasterlists;
        console.log(masterlist.value);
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