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
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/birthday.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Birth <span class="text-info fw-medium">Date</span></h4>
                            <h6 class="mb-1 text-primary">A birthday celebrates the anniversary of a person's birth, often marked by gatherings, <br> cake, gifts, and traditions. It’s a time for reflection and joy with loved ones.</h6>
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
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportBirthDate">
                            <span class="fas fa-file-excel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Export</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Birth Date'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Employee Name', 'Job Level', 'Classification', 'Position', 'Birth Date'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'empid', 'fullname', 'joblvl', 'unit', 'position', 'bdate'
                        ]
                    }"
                    :data="birthdate"
                    :highlight="filterBirthdate.search"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterEmpBirthDate(filter, type)">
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
                    Employee's Birth Date
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Employee Name</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Classification</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Position</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Hired Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in birthdate.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.bdate }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject } from "vue";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import { exportTable } from '@/src/components/js/exportExcel.js';
import { useRouter } from "vue-router";

const router = useRouter();

const isLoading = ref(false);
const birthdate = ref({data:[]});
const options = ref({
    units : []
});

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const exportBirthDate = () => exportTable("printTable", "Employee Birthday.xlsx", "birthday");

async function getBirthDate(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/employeeMasterlist", { params }).then((res) => {
        birthdate.value = res.data.empmasterlists;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterBirthdate = ref({});

async function updateEntries(entries) {
    let filterValue = filterBirthdate.value;
    const urlData = { entries , ...filterValue };
    await getBirthDate(urlData);
}

async function changePage(page) {
    let filterValue = filterBirthdate.value;
    await getBirthDate({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterEmpBirthDate = async (filter, type) => {
    
    filterBirthdate.value[type] = filter;
    const params = {};
    params[type] = filterBirthdate.value[type];
    
    await getBirthDate(params);
}

onMounted(async () => {
    getBirthDate();
});
</script>