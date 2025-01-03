<style scoped>
.modal-content {
    margin-top: 150px;
}

.status-indicator {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 15px;
    color: white;
    font-weight: 600;
}

.status-indicator-grid {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 15px;
    color: white;
    font-weight: 600;
}

.status-approved {
    background-color: green;
}

.status-disapproved {
    background-color: red;
}

.status-pending {
    background-color: #FBBC06;
}

.approvers-approved {
    color: green;
}

.approvers-disapproved {
    color: red;
}

.approvers-pending {
    color: #FBBC06;
}

.transition-fade {
    transition: opacity 0.4s ease-in-out;
}

.transition-fade-enter-active,
.transition-fade-leave-active {
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
}

.transition-fade-enter,
.transition-fade-leave-to {
    opacity: 0;
}

.highlighted-row {
  background-color: #5856d1;
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <div class="row align-items-center">
            <div class="col-md-6">
                <nav class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">EMPLOYEE ACCESS</a></li>
                        <li class="breadcrumb-item"><a href="#">Status</a></li>
                        <li class="breadcrumb-item"><a href="#">Application Status</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Logsheet</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="goBack">
                        <i class="icon-lg mdi mdi-arrow-left-bold-circle"></i>
                        Back
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-icon-text" @click="isGridViewVisible = !isGridViewVisible">
                        <i class="icon-lg" :class="isGridViewVisible ? 'mdi mdi-view-list' : 'mdi mdi-view-grid'"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <transition name="transition-fade">
                    <div v-if="!isGridViewVisible" class="card list-view transition-fade">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <h6 class="card-title mb-0">Logsheet</h6>
                                <div class="dropdown">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printContent('printTable')"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                        <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-file-excel-outline"></span> &nbsp; Export to Excel</a>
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
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="custom-th sticky-column">Date Applied</th>
                                            <th class="custom-th">Actual Time Logs</th>
                                            <th class="custom-th">Reason</th>
                                            <th class="custom-th">Approver 1</th>
                                            <th class="custom-th">Approver 2</th>
                                            <th class="custom-th">Approver 3</th>
                                            <th class="custom-th">Approver 4</th>
                                            <th class="custom-th">Approver 5</th>
                                            <th class="custom-th" style="text-align: center;">Date Approve<br>(Last Approver)</th>
                                            <th class="custom-th">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="isLoading">
                                            <td style="text-align: center"></td>
                                        </tr>
                                        <tr v-else-if="totalItems == 0">
                                            <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                        </tr>
                                        <tr v-else v-for="l in data.data" :key="l.id">
                                            <td class="sticky-column">{{ l.date }}</td>
                                            <td>{{ l.stime }} - {{ l.etime }}</td>
                                            <td>{{ l.remarks }}</td>
                                            <td>
                                                <div>
                                                    <span :class="{
                                                        'approvers-approved': l.approver1_stat === 1,
                                                        'approvers-disapproved': l.approver1_stat === 2,
                                                        'approvers-pending': l.approver1_stat === 3
                                                        }">
                                                        {{ l.approver1_name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <span :class="{
                                                        'approvers-approved': l.approver2_stat === 1,
                                                        'approvers-disapproved': l.approver2_stat === 2,
                                                        'approvers-pending': l.approver2_stat === 3
                                                        }">
                                                        {{ l.approver2_name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <span :class="{
                                                        'approvers-approved': l.approver3_stat === 1,
                                                        'approvers-disapproved': l.approver3_stat === 2,
                                                        'approvers-pending': l.approver3_stat === 3
                                                        }">
                                                        {{ l.approver3_name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <span :class="{
                                                        'approvers-approved': l.approver4_stat === 1,
                                                        'approvers-disapproved': l.approver4_stat === 2,
                                                        'approvers-pending': l.approver4_stat === 3
                                                        }">
                                                        {{ l.approver4_name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <span :class="{
                                                        'approvers-approved': l.approver5_stat === 1,
                                                        'approvers-disapproved': l.approver5_stat === 2,
                                                        'approvers-pending': l.approver5_stat === 3
                                                        }">
                                                        {{ l.approver5_name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{ l.date_approve }}</td>
                                            <td>
                                                <div>
                                                    <span class="status-indicator"
                                                            :class="{
                                                                'status-approved': l.statname === 'Approved',
                                                                'status-disapproved': l.statname === 'Disapproved',
                                                                'status-pending': l.statname.includes('Pending')
                                                            }">
                                                            {{ l.statname }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </transition>
                <transition name="transition-fade">
                    <div v-if="isGridViewVisible" class="card grid-view transition-fade">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <h6 class="card-title mb-0">Logsheet</h6>
                            </div>
                            <div class="row position-relative">
                                <div class="col-lg-4 chat-aside border-end-lg">
                                    <div class="aside-content">
                                        <div class="aside-header">
                                            <div class="d-flex justify-content-between align-items-center pb-2 mb-2">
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
                                                <div>
                                                    <button class="btn btn-link p-0" type="button" aria-haspopup="true" aria-expanded="false" title="Search" data-bs-toggle="modal" data-bs-target="#searchFilter">
                                                        <i class="icon-lg text-muted pb-3px mdi mdi-magnify"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="2" class="custom-th" style="text-align: center; vertical-align: middle;">Filing</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-group-divider">
                                                        <tr v-if="isLoading">
                                                            <td style="text-align: center"></td>
                                                        </tr>
                                                        <tr v-else-if="totalItems == 0">
                                                            <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                                        </tr>
                                                        <tr v-else v-for="l in data.data" :key="l.id" @click="viewFiling(l)">
                                                            <td :class="{ 'highlighted-row': l.id === selectedFilingId }">
                                                                <div style="margin-bottom: 10px;">{{ l.date }}</div>
                                                                <div style="font-size: 9px;">
                                                                    <span class="status-indicator-grid"
                                                                            :class="{
                                                                                'status-approved': l.statname === 'Approved',
                                                                                'status-disapproved': l.statname === 'Disapproved',
                                                                                'status-pending': l.statname.includes('Pending')
                                                                            }">
                                                                            {{ l.statname }}
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td :class="{ 'highlighted-row': l.id === selectedFilingId }">
                                                                <div style="margin-bottom: 10px;">{{ l.stime }} - {{ l.etime }}</div>
                                                                <div style="font-size: 10px;">Date Approve : {{ l.date_approve }}</div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 chat-content">
                                    <div class="chat-header border-bottom pb-2">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i data-feather="corner-up-left" id="backToChatList" class="icon-lg me-2 ms-n2 text-secondary d-lg-none"></i>
                                                <div>
                                                    <span style="font-size: 34px;" class="mdi mdi-information-slab-circle-outline"></span>
                                                    <span style="font-size: 24px; padding-left: 10px;">Logsheet Info</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center me-n1">
                                                <a class="me-3" type="button" data-bs-toggle="tooltip" data-bs-title="Print Info" @click="printContent('printInfo')">
                                                    <span style="font-size: 34px;" class="mdi mdi-printer-outline"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="chat-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="custom-th">Info</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-group-divider">
                                                    <tr v-if="isLoading">
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <tr v-else-if="totalItems == 0">
                                                        <td :colspan="columnCount" style="text-align: center">"No Records Found."</td>
                                                    </tr>
                                                    <tr v-else v-for="li in selectedFiling?.data" :key="li.id">
                                                        <td>
                                                            <div>{{ li.stime }} - {{ li.etime }}</div>
                                                            <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                                                                <li><span style="font-weight: 700; text-decoration: underline;">Date:</span> {{ li.date }}</li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </transition>
            </div>
        </div>

        <!-- Pagination -->
        <Pagination
            :data="{ from: data.from, to: data.to, total: data.total }"
            :currentPage="data.current_page || 1"
            :totalPages="data.last_page || 1"
            :limit="3"
            :isLoading="isLoading"
            @page-changed="changePage"
        />

        <!-- Search Modal -->
        <div class="modal fade" id="searchFilter" tabindex="-1" aria-labelledby="searchFilterLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchFilterLabel">Search :</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <CSelect 
                                        v-model="filter.status"
                                        :options="[
                                            {value: 1, label: 'Approved'}, 
                                            {value: 2, label: 'Disapproved'}, 
                                            {value: 0, label: 'Pending'}]" 
                                        :placeholder="'Select Status'" 
                                    />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.datefilefrom" class="form-control inline-bottom" :placeholder="'Date Filed From'" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <flat-pickr type="text" v-model="filter.datefileto" class="form-control inline-bottom" :placeholder="'Date Filed To'" />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" @click="handleReset">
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

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br><br>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    {{ employee }}
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Logsheet Status
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 80px;">Date Applied</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Actual Time Logs</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Reason</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Approver 1</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Approver 2</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Approver 3</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Approver 4</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Approver 5</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Date Approve</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="l in data.data" :key="l.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.date }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.stime }} - {{ l.etime }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.remarks }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.approver1_name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.approver2_name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.approver3_name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.approver4_name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.approver5_name }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.date_approve }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ l.statname }}</td>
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

const data = ref([]);
const selectedFiling = ref(null);
const selectedFilingId = ref(null);
const employee = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref(10);

const totalItems = ref([]);
const columnCount = ref([]);
const isGridViewVisible = ref(true);

const printContent = inject('printContent');

const filter = ref({
    datefilefrom : '',
    datefileto : ''
});
const filterOptions = ref({
    status : [],
});

const goBack = () => {
    router.back();
};

const viewFiling = (filing) => {
    selectedFiling.value = filing;
    console.log('Select Filing: ', selectedFiling.value);
    selectedFilingId.value = filing.id;
};

async function getLogsheet(params = {}) {
    isLoading.value = true;

    await axios.get("api/employee/logsheet", { params }).then((res) => {
        data.value = res.data.logsheet;
        employee.value = res.data.empname;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;

        $("#searchFilter").modal("hide");
        isLoading.value = false;
    })
}

onMounted(async () => {
    getLogsheet();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const searchModal = document.getElementById('searchFilter');

    if (searchModal) {
        makeDraggable(searchModal);
    }
});

function getStatusColor(status) {
    if (status === "Active") {
        return "green";
    } else if (status === "Inactive") {
        return "yellow";
    } else {
        return "red";
    }
}

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "logsheet" });
        
        XLSX.writeFile(workbook, "logsheet.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        status: filter.value.status,
        datefilefrom: filter.value.datefilefrom,
        datefileto: filter.value.datefileto
    };
    await getLogsheet(urlData);
}

async function handleReset() {
    filter.value.status = '';
    filter.value.datefilefrom = '';
    filter.value.datefileto = '';
    await getLogsheet();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getLogsheet(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getLogsheet(urlData);
}
</script>