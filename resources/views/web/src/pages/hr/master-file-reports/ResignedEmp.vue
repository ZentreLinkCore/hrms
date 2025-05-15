<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-1" type="button" @click="goBack">
                            <span class="fa fa-arrow-left" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Back</span>
                        </button>
                    </div>
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/hr_resigned_emp.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Resigned & <span class="text-info fw-medium">Employees</span></h4>
                            <h6 class="mb-1 text-primary">Individuals who have voluntarily left their positions within a company, <br> often to pursue new opportunities or personal goals.</h6>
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
                        <button class="btn btn-falcon-default btn-sm ms-4" type="button" @click="printContent('printTable')">
                            <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Print</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportResignedEmp">
                            <span class="fas fa-file-excel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Export</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Resigned Employees'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Employee Name', 'Job Level', 'Position', 'Classification',  'Hire Date', 'Separation Date'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'empid', 'fullname', 'joblvl', 'position', 'unit', 'hire_date', 'separation_date'
                        ]
                    }"
                    :data="resigned"
                    :highlight="filterResigned.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterEmpResigned(filter, type)">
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
                    Resigned Employees
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Employee Name</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Position</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Classification</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Hire Date</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Separation Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in resigned.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.hire_date }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.separation_date }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>


<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const isLoading = ref(false);
const resigned = ref({data:[]});
const options = ref({
    units : []
});

const goBack = () => {
    router.back();
};

const searchKeyword = ref('');

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportResignedEmp = () => proxy.$exportTable("printTable", "Resigned Employees.xlsx", "resigned");

async function getResigned(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/resignee", { params }).then((res) => {
        resigned.value = res.data.resigned;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterResigned = ref({});

async function updateEntries(entries) {
    let filterValue = filterResigned.value;
    const urlData = { entries , ...filterValue };
    await getResigned(urlData);
}

async function changePage(page) {
    let filterValue = filterResigned.value;
    await getResigned({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterEmpResigned = async (filter, type) => {
    
    filterResigned.value[type] = filter;
    searchKeyword.value = filter;
    const params = {};
    params[type] = filterResigned.value[type];
    
    await getResigned(params);
}

onMounted(async () => {
    getResigned();
});
</script>