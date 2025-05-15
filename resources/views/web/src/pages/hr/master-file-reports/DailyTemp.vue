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
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/hr_daily_temp.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Daily <span class="text-info fw-medium">Temperature</span></h4>
                            <h6 class="mb-1 text-primary">Informs employees of the current temperature, expected highs and lows, <br> and significant weather events, helping them plan their attire and activities for the day.</h6>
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
                        <div class="d-flex align-items-end flex-wrap gap-3 px-1" style="max-width: 100%;">
                            <div class="d-flex flex-column">
                                <VDatePicker
                                    v-model:value="dateFrom"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                    :placeholder="'Select Date From'"
                                />
                            </div>
                            <div class="d-flex flex-column justify-content-end pb-1">
                                <label class="form-label text-white mb-1">-</label>
                            </div>
                            <div class="d-flex flex-column">
                                <VDatePicker
                                    v-model:value="dateTo"
                                    valueType="format"
                                    format="YYYY-MM-DD"
                                    inputClass="inline-bottom"
                                    :placeholder="'Select Date To'"
                                />
                            </div>
                            <button class="btn btn-falcon-primary btn-sm" @click="applyDateFilter">
                                <span class="fa fa-filter me-1"></span>
                                Apply
                            </button>
                        </div>
                        <div class="d-flex gap-2 ms-lg-5">
                            <button class="btn btn-falcon-default btn-sm" type="button" @click="printContent('printTable')">
                                <span class="fas fa-print me-1" data-fa-transform="shrink-3"></span>
                                Print
                            </button>
                            <button class="btn btn-falcon-default btn-sm" type="button" @click="exportDailyTemperature">
                                <span class="fas fa-file-excel me-1" data-fa-transform="shrink-3"></span>
                                Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table-component
                    :title="'Daily Temperature'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Employee Name', 'Classification',  'Date', 'Temperature'] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'empid', 'fullname', 'unit', 'date', 'temp'
                        ]
                    }"
                    :data="dailytemp"
                    :highlight="filterDailyTemp.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterDailyTemperature(filter, type)">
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
                    Daily Temperature
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Employee Name</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Classification</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Date</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Temperature</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in dailytemp.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.date }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.temp }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>


<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import VDatePicker from 'vue-datepicker-next';
import { useRouter } from "vue-router";

const router = useRouter();

const isLoading = ref(false);
const dailytemp = ref({data:[]});
const options = ref({
    units : []
});

const goBack = () => {
    router.back();
};

const searchKeyword = ref('');

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportDailyTemperature = () => proxy.$exportTable("printTable", "Daily Temperature.xlsx", "daily_temp");

async function getDailyTemperature(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/dailyTemperature", { params }).then((res) => {
        dailytemp.value = res.data.dailytemp;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterDailyTemp = ref({});

async function updateEntries(entries) {
    let filterValue = filterDailyTemp.value;
    const urlData = { entries , ...filterValue };
    await getDailyTemperature(urlData);
}

async function changePage(page) {
    let filterValue = filterDailyTemp.value;
    await getDailyTemperature({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterDailyTemperature = async (filter, type) => {
    
    filterDailyTemp.value[type] = filter;
    searchKeyword.value = filter;
    const params = {};
    params[type] = filterDailyTemp.value[type];
    
    await getDailyTemperature(params);
}

const today = new Date().toISOString().slice(0, 10);
const dateFrom = ref(today);
const dateTo = ref(today);

const applyDateFilter = async () => {
  filterDailyTemp.value.datefrom = dateFrom.value;
  filterDailyTemp.value.dateto = dateTo.value;

  const params = {
    entries: entriesPerPage.value,
    datefrom: dateFrom.value,
    dateto: dateTo.value,
  };

  await getDailyTemperature(params);
};

onMounted(async () => {
    getDailyTemperature();
});
</script>