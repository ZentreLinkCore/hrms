<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-1" type="button" @click="goBack">
                            <span class="fa fa-arrow-left" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Back</span>
                        </button>
                    </div>
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/emp_logsheet.webp" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Log <span class="text-info fw-medium">Sheet</span></h4>
                            <h6 class="mb-1 text-primary">This form is a document used to report and rectify <br> incomplete or missing entries in a logsheet.</h6>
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
                        <select v-model="entriesPerPage" @change="filterAppAdjustment(entriesPerPage, 'entries')" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-lg-end gap-2">
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportAppAdjustment" />
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Log Sheet'"
                    :type="'table-bordered'"
                    :header="{ column: ['Date Applied', 'Actual Time Logs', 'Date Approve', 'Status', 'Details'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'date', 'actuallogs', 'date_approve', 'status_name', 'position'
                        ]
                    }"
                    :data="appadjust"
                    :highlight="filterAdjustment.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterAppAdjustment(filter, type)">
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
                   Log Sheet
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
                    <tr v-for="emp in appadjust.data" :key="emp.id">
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
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';

const router = useRouter();

const isLoading = ref(false);
const appadjust = ref({data:[]});

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportAppAdjustment = () => proxy.$exportTable("printTable", "Employee Logsheet.xlsx", "logsheet");

async function getLogsheet(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/employee/logSheet", { params }).then((res) => {
        appadjust.value = res.data.logsheetstat;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterAdjustment = ref({});

async function changePage(page) {
    let filterValue = filterAdjustment.value;
    await getLogsheet({ page, ...filterValue });
}

const filterAppAdjustment = async (filter, type) => {
    filterAdjustment.value[type] = filter;
    let filterValue = filterAdjustment.value;
    await getLogsheet({ ...filterValue });
}

onMounted(async () => {
    getLogsheet();
});
</script>