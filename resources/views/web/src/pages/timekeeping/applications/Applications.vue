<style lang="scss">
    @use '/public/assets/scss/employee/change_req.scss';
</style>
<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/tk_application.webp" width="40" alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Applications</h4>
                            <h6 class="mb-1 text-primary">Applications Report</h6>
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
                    <div class="d-flex justify-content-start justify-content-sm-end gap-2">
                        <!-- <TooltipBtn
                            :tooltip="!isGridViewVisible ? 'Switch to List View' : 'Switch to Card View'"
                            :iconClass="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'"
                            :onClick="toggleGridView"
                            /> -->
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <!-- <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportChangeRequest" /> -->
                    </div>
                </div>
            </div>
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col d-flex align-items-center">
                        <!-- Filter Dropdown -->
                        <div class="dropdown font-sans-serif">
                            <button
                                class="btn btn-falcon-default text-600 btn-sm dropdown-toggle dropdown-caret-none ms-2"
                                type="button"
                                id="email-filter"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span class="fas fa-sliders-h"></span>
                            </button>
                            <div class="dropdown-menu border py-0" aria-labelledby="email-filter">
                                <div class="bg-body-quaternary py-2">
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('all')">
                                        All
                                        <span v-if="filter == 'all'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('cs')">
                                        Change Shift
                                        <span v-if="filter == 'cs'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('aa')">
                                        Attendance Adjustment
                                        <span v-if="filter == 'aa'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('ot')">
                                        Overtime
                                        <span v-if="filter == 'ot'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('obt')">
                                        Official Business Trip
                                        <span v-if="filter == 'obt'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                    <a class="dropdown-item d-flex justify-content-between" href="#!" @click.prevent="setFilter('leave')">
                                        Leaves
                                        <span v-if="filter == 'leave'" class="fas fa-check ms-3" data-fa-transform="down-4 shrink-4"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <period-component
                            :data="{ period: applications.period, selectedCutoffPeriod: selectedCutoffPeriod }"
                            @periodChanged="getApplication"
                        ></period-component>
                    </div>
                </div>
            </div>
            <div class="card-body fs-10 border-top border-200 p-0">
                <div v-if="applications && applications.data && applications.data.length === 0"  class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                    <img src="/public/assets/images/illustrations/empty.png" alt="No Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                    <h5 class="mb-1">No Applications</h5>
                    <p class="mb-0">There are currently no Application for this period.</p>
                </div>
                <div v-else>
                    <div>
                        <div class="table-responsive mb-3">
                            <table class="table widget-26 mb-0 fs-10">
                                <thead class="bg-body-tertiary">
                                    <tr>
                                        <!-- Employee Name -->
                                        <th class="text-800 position-relative">
                                            Employee Name
                                            <button class="filter-btn" @click="toggleFilter('empname')">🔍</button>

                                            <div v-if="activeFilter === 'empname'" class="filter-popup">
                                                <c-select 
                                                    v-model="filter.empname"
                                                    :options="options.employees"
                                                    placeholder="Select Status"
                                                    searchable
                                                />
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('empname')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('empname')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Document Number -->
                                        <th class="text-800 position-relative">
                                            Document Number
                                            <button class="filter-btn" @click="toggleFilter('docnumber')">🔍</button>

                                            <div v-if="activeFilter === 'docnumber'" class="filter-popup">
                                                <input type="text" class="form-control" v-model="filter.docnumber" placeholder="Enter Action Keyword">
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('docnumber')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('docnumber')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Actual Time -->
                                        <th class="text-800 position-relative">
                                            Actual Time
                                            <button class="filter-btn" @click="toggleFilter('actualtime')">🔍</button>

                                            <div v-if="activeFilter === 'actualtime'" class="filter-popup">
                                                <input type="text" class="form-control" v-model="filter.actualtime" placeholder="Enter Actual Time">
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('actualtime')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('actualtime')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Date Create -->
                                        <th class="text-800 position-relative">
                                            Date Create
                                            <button class="filter-btn" @click="toggleFilter('datecreate')">🔍</button>

                                            <div v-if="activeFilter === 'datecreate'" class="filter-popup">
                                                <v-date-picker
                                                    v-model:value="filter.datecreate"
                                                    valueType="format"
                                                    format="YYYY-MM-DD"
                                                    inputClass="inline-bottom"
                                                    placeholder="Select Date Create"
                                                />
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('datecreate')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('datecreate')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Date Applied -->
                                        <th class="text-800 position-relative">
                                            Date Applied
                                            <button class="filter-btn" @click="toggleFilter('dateapplied')">🔍</button>

                                            <div v-if="activeFilter === 'dateapplied'" class="filter-popup">
                                                <v-date-picker
                                                    v-model:value="filter.dateapplied"
                                                    valueType="format"
                                                    format="YYYY-MM-DD"
                                                    inputClass="inline-bottom"
                                                    placeholder="Select Date Applied"
                                                />
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('dateapplied')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('dateapplied')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Reason -->
                                        <th class="text-800 position-relative">
                                            Reason
                                            <button class="filter-btn" @click="toggleFilter('reason')">🔍</button>

                                            <div v-if="activeFilter === 'reason'" class="filter-popup">
                                                <input type="text" class="form-control" v-model="filter.reason" placeholder="Enter Reason">
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('reason')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('reason')">Apply</button>
                                                </div>
                                            </div>
                                        </th>

                                        <!-- Status -->
                                        <th class="text-800 position-relative">
                                            Status
                                            <button class="filter-btn" @click="toggleFilter('status')">🔍</button>

                                            <div v-if="activeFilter === 'status'" class="filter-popup">
                                                <c-select 
                                                    v-model="filter.status"
                                                    :options="statusOptions"
                                                    placeholder="Select Status"
                                                    searchable
                                                />
                                                <div class="mt-2 d-flex justify-content-between">
                                                    <button class="btn btn-sm btn-secondary" @click="clearFilter('status')">Clear</button>
                                                    <button class="btn btn-sm btn-primary" @click="applyFilter('status')">Apply</button>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in applications.data" :key="index">
                                        <td class="text-start align-middle text-800">
                                            <div class="d-flex position-relative">
                                                <div class="avatar avatar-s">
                                                    <img class="rounded-soft" :src="`${ item.pic && item.pic !== undefined ? '/assets/images/profile/'+item.pic : '/assets/images/profile/default.webp' }`" alt="" />
                                                </div>
                                                <div class="d-flex flex-column ms-2">
                                                    <span class="fw-bold stretched-link inbox-link" href="#">{{ item.name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-start align-middle text-800">{{ item.docnumber }}</td>
                                        <td class="text-start align-middle text-800">
                                            <div class="d-block inbox-link">
                                                <ul class="list-unstyled m-0" v-html="item.actualtime"></ul>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle text-800">{{ item.date_created }}</td>
                                        <td class="text-center align-middle text-800">{{ formatDate(item.date) }}</td>
                                        <td class="text-center align-middle text-800">{{ item.remarks }}</td>
                                        <td class="text-center align-middle text-800">{{ item.message }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row g-0 align-items-center mb-3 mx-3">
                            <div class="col-sm-6">
                                <div class="mb-2 mb-sm-0 text-center text-sm-start">
                                    Showing: <b>{{ applications.from ?? 0 }}-{{ applications.to ?? 0 }}</b> of <b>{{ applications.total ?? 0 }}</b> result
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex justify-content-center justify-content-sm-end">
                                    <center-pagination 
                                        :data="{ from: applications.from, to: applications.to, total: applications.total }"
                                        :currentPage="applications.current_page || 1" 
                                        :totalPages="applications.last_page || 1" 
                                        :limit="3"
                                        @page-changed="changePage">
                                    </center-pagination>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="modalDissapprove" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Reason for Dissapproval</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body fs-9">
                       <textarea class="form-control" rows="3" placeholder="Enter Reason for Dissapproval" v-model="dissapproveRequest.data.cancel_reason"></textarea>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4" @click="saveApprovalRequest(dissapproveRequest.data, dissapproveRequest.stat)">Dissapprove</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue';
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { useToast } from "primevue/usetoast";
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
const toast = useToast();

const applications = ref({
  data: [],
  from: 0,
  to: 0,
  total: 0,
  current_page: 1,
  last_page: 1,
  period: {}
});

const options = ref({
    employees : []
});

const filter = reactive({
    empname: '',
    docnumber: '',
    type: '',
    actualtime: '',
    datecreate: '',
    dateapplied: '',
    reason: '',
    status: ''
})

const activeFilter = ref(null) 

const typeOptions = [
    { id: 'cs', text: 'Change Shift' },
    { id: 'aa', text: 'Attendance Adjustment' },
    { id: 'ot', text: 'Overtime' },
    { id: 'ob', text: 'Official Business Trip' },
    { id: 'lv', text: 'Leaves' }
]

const statusOptions = [
    { id: 0, text: 'Pending' },
    { id: 1, text: 'Approved' },
    { id: 2, text: 'Disapproved' }
]

function toggleFilter(field) {
  activeFilter.value = activeFilter.value === field ? null : field
}

async function applyFilter(field) {
  activeFilter.value = null;
  await getApplication({ entries: entriesPerPage.value, page: applications.value.current_page });
}

async function clearFilter(field) {
  filter[field] = '';
  await applyFilter(field);
}

// const filter = ref('all');
const selectAll = ref(false);
const countChecked = ref(0);

const selectedCutoffPeriod = ref([]);

async function getApplication(params = {}) {
    if (Object.keys(params).length === 0) {
        params.filter = 'all';
    }else{
        params.filter = filter.value;
    }
    
    await axios.get("api/timekeeping/application", { params }).then((res) => {
        applications.value = res.data.data;
        options.value = res.data.data.filter;
        
        const sdate = applications.value.period.period_start;
        const edate = applications.value.period.period_end;

        selectedCutoffPeriod.value = [
            new Date(`${sdate}T00:00:00+08:00`),
            new Date(`${edate}T00:00:00+08:00`)
        ];
    }).catch((error) => {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: error.original.response.data.message,
            life: 3000
        });
    });
}

const entriesPerPage = ref('10');
const filterData = ref({});

async function updateEntries(entries) {
    let filterValue = filterData.value;
    const urlData = { entries , ...filterValue };
    await getApplication(urlData);
}

async function changePage(page) {
    let filterValue = filterData.value;
    const urlData = {
        page,
        entries: entriesPerPage.value,
        ...filterValue
    };
    await getApplication(urlData);
}

const searchChangeRequest = async (filter, type) => {
    filterData.value[type] = filter;
    let filterValue = filterData.value;

    await getApplication({ ...filterValue });
}

const setFilter = (newFilter) => { 
    filter.value = newFilter;

    const params = { filter: newFilter };
    params['id'] = applications.value.period.id;
    
    if (selectedCutoffPeriod.value.length === 2) {
        params.period = selectedCutoffPeriod.value.map(date => date.toISOString().split('T')[0]);
    }

    if (newFilter === 'all') {
        getApplication(params.period ? params : {});
    } else {
        getApplication(params);
    }
};

function formatDate(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

const dissapproveRequest = ref({ 
    data: { cancel_reason: '' }, 
    stat: 0 
});

const approveRequest = (data, stat, type = null) => {
    
    let selectedApprovals = [];
    if(type == 'multiple'){
        selectedApprovals = data.data.filter(item => item.pending === 1 && item.selected);
    } else {
        selectedApprovals  = [data];
    }
    
    if(stat == 1){
         Swal.fire({
            title: "Are you sure",
            text: 'You want to Approve this '+ data.type +' Request?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                saveApprovalRequest(selectedApprovals, stat);
            }
        });   
    }
    
    if(stat == 2){
        dissapproveRequest.value.data = selectedApprovals;
        dissapproveRequest.value.stat = stat;
                
        $('#modalDissapprove').modal('show');
    }
}

const saveApprovalRequest = async (data, stat) => {
    
    let approvals = [];
    approvals = Array.isArray(data) ? data : [data];
    
    approvals.forEach(item => {
        item.approvers.forEach(approver => {
            const isMainApprover = approver.approver === item.idacct;
            const isSubApprover = Array.isArray(approver.sub_approver) && approver.sub_approver[0] === item.idacct;
            if (isMainApprover || isSubApprover) {
                approver.status = stat;
                approver.date_approve = new Date().toISOString();
            }
        });
    });
    
    const params = {
        data: approvals,
        status: stat,
    }
    
    if (typeof data.cancel_reason !== 'undefined' && data.cancel_reason && stat === 2) {
        params.cancel_reason = data.cancel_reason;
    }
    
    await axios.post("api/manager/approveRequest", params).then(() => {
        getApplication().then(() => {
            if (stat === 2) {
                $('#modalDissapprove').modal('hide');
            }
            selectAll.value = false;
            countChecked.value = 0;
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'File Request approved successfully!',
                life: 3000
            });
        })
    }).catch((error) => {
        console.error("Error fetching approval requests:", error);
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Failed to fetch approval requests.',
            life: 3000
        });
    });
}

onMounted(() => {
    getApplication();
});
</script>