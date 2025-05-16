<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/applications.png" width="40"
                                alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Applications <span class="text-info fw-medium">Request</span>
                            </h4>
                            <h6 class="mb-1 text-primary">Approvals list</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col d-flex align-items-center">
                        <!-- Bulk Select Checkbox -->
                        <div class="form-check mb-0 d-none d-sm-block">
                            <input
                                class="form-check-input checkbox-bulk-select"
                                type="checkbox"
                                v-model="selectAll"
                                @change="toggleAll"
                            />
                        </div>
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

                        <!-- Date Picker -->
                        <div class="mx-2">
                            <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2" type="button" 
                                @click="getApprovalRequest({ prev: 'prev', id: pendingApprovals.period.id, filter: filter })" 
                                :disabled="change_period_flg">
                                <span class="fas fa-chevron-left"></span>
                            </button>
                            <v-date-picker
                                style="width: 15rem;"
                                class="me-2"
                                v-model:value="selectedCutoffPeriod"
                                type="date"
                                range
                                placeholder="Select date range"
                                inputClass="form-control inline-bottom"
                                @change="getApprovalRequest({ period: selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]), filter: filter })"
                            ></v-date-picker>
                            <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button" 
                                @click="getApprovalRequest({ next: 'next', id: pendingApprovals.period.id, filter: filter })"
                                :disabled="change_period_flg">
                                <span class="fas fa-chevron-right"></span>
                            </button>
                        </div>
                        
                        <!-- Reload Button -->
                        <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button" @click="change_period_flg = false; filter = 'all'; getApprovalRequest()">
                            <span class="fas fa-redo"></span>
                        </button>
                    </div>
                    <div v-if="selectAll" class="col-auto">
                        <button class="btn btn-success btn-sm me-2" @click.prevent="approveRequest(pendingApprovals, 1)">
                            Approve
                        </button>
                        <button class="btn btn-danger btn-sm">
                            Dissapprove
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body fs-10 border-top border-200 p-0">
                <h5 class="fs-9 px-3 pt-3 pb-2 mb-0 border-bottom border-200">Pending Request</h5>
                <div v-if="pendingApprovals && pendingApprovals.data && pendingApprovals.data.length === 0"  class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                    <img src="/public/assets/images/illustrations/empty.png" alt="No Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                    <h5 class="mb-1">No Pending Approvals</h5>
                    <p class="mb-0">There are currently no Application requests awaiting your approval.</p>
                </div>
                <div v-else>
                    <div v-for="(item, index) in pendingApprovals.data" :key="index" class="row border-bottom border-200 hover-actions-trigger hover-shadow py-2 px-3 mx-0 bg-white dark__bg-dark"
                        data-href="email-detail.html">
                        <div class="col-auto d-none d-sm-block">
                            <div class="d-flex bg-white dark__bg-dark">
                                <div class="form-check mb-0 fs-9">
                                    <template v-if="item.pay_period_status === 1">
                                        <span class="fas fa-lock text-muted" title="Locked"></span>
                                    </template>
                                    <template v-else>
                                        <input v-if="item.pending === 1" class="form-check-input" type="checkbox" id="checkbox-2" v-model="item.selected" @change="checkIfAllSelected" />
                                        <input v-else class="form-check-input" type="checkbox" id="checkbox-2" disabled />
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-8 col-xxl-9">
                            <div class="row">
                                <div class="col-md-5 col-xl-4 col-xxl-3 ps-md-0 mb-3 mb-md-0">
                                    <div class="d-flex position-relative">
                                        <div class="avatar avatar-s">
                                            <img class="rounded-soft" :src="`${ item.pic && item.pic !== undefined ? '/assets/images/profile/'+item.pic : '/assets/images/profile/default.webp' }`" alt="" />
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="fw-bold stretched-link inbox-link" href="#">{{ item.name }}</span>
                                            <span class="fw-bold" href="#">{{ item.docnumber }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <a class="d-block inbox-link" href="#">
                                        <span>
                                            <ul class="list-unstyled m-0" v-html="item.content"></ul>
                                        </span>
                                    </a>
                                    <a class="d-block inbox-link" href="#">
                                        <span class="fw-bold">Reason</span>
                                        <span class="mx-1">&ndash;</span>
                                        <span>{{ item.remarks }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>                    
                        <div class="col-auto ms-auto d-flex flex-column align-items-end">
                            <span class="fw-bold text-warning">{{ item.type }}</span>
                            <span class="text-muted small">{{ formatDate(item.date) }}</span>
                        </div>
                        <div class="border-bottom mt-2 mb-2"></div>
                        <div v-if="item.pay_period_status === 1" class="d-flex justify-content-end">
                            <button class="btn btn-secondary disabled btn-sm m-1">Locked</button>
                        </div>
                        <div v-else>
                            <div class="d-flex justify-content-end" v-if="item.pending === 1">
                                <button class="btn btn-success btn-sm m-1" @click.prevent="approveRequest(item, 1)">Approve</button>
                                <button class="btn btn-danger btn-sm m-1" @click.prevent="approveRequest(item, 2)">Disapprove</button>
                            </div>
                            <div class="d-flex justify-content-end" v-else>
                                <button class="btn btn-secondary disabled btn-sm m-1">{{ item.message }}</button>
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
import { ref, onMounted } from 'vue';
import TableComponent from '@/src/components/custom/TableComponent.vue';
import { useToast } from "primevue/usetoast";
const toast = useToast();

const pendingApprovals = ref([]);
const filter = ref('all');
const selectAll = ref(false);

const toggleAll = () => {
    pendingApprovals.value.data.forEach(item => {
        item.selected = selectAll.value;
    });
};

const checkIfAllSelected = () => {
  selectAll.value = pendingApprovals.value.data.every(item => item.selected);
};

const selectedCutoffPeriod = ref([]);
const change_period_flg = ref(false);

async function getApprovalRequest(params = {}) {
    if (params.period) {
        change_period_flg.value = selectedCutoffPeriod.value.length > 0 ? true : false;
    }
    await axios.get("api/manager/getApprovalRequest", { params }).then((res) => {
        pendingApprovals.value = res.data;
        
        const sdate = pendingApprovals.value.period.period_start;
        const edate = pendingApprovals.value.period.period_end;

        selectedCutoffPeriod.value = [
            new Date(`${sdate}T00:00:00+08:00`),
            new Date(`${edate}T00:00:00+08:00`)
        ];
    })
}

const setFilter = (newFilter) => { 
    filter.value = newFilter;
    change_period_flg.value = false;

    const params = { filter: newFilter };
    if (selectedCutoffPeriod.value.length === 2) {
        params.period = selectedCutoffPeriod.value.map(date => date.toISOString().split('T')[0]);
    }

    if (newFilter === 'all') {
        getApprovalRequest(params.period ? params : {});
    } else {
        getApprovalRequest(params);
    }
};

function formatDate(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

const dissapproveRequest = ref({ 
    data: { cancel_reason: '' }, 
    stat: 0 
});

const approveRequest = (data, stat) => {
    
    if(stat == 1){
        console.log("Approving request:", data);
        
        // Swal.fire({
        //     title: "Are you sure",
        //     text: 'You want to Approve this '+ data.type +' Request?',
        //     icon: 'warning',
        //     showCancelButton: true,
        //     confirmButtonColor: '#3085d6',
        //     cancelButtonColor: '#d33',
        //     confirmButtonText: 'Yes, approve it!',
        //     cancelButtonText: 'Cancel',
        // }).then((result) => {
        //     if (result.isConfirmed) {
        //         saveApprovalRequest(data, stat);
        //     }
        // });   
    }
    
    if(stat == 2){
        dissapproveRequest.value.data = data;
        dissapproveRequest.value.stat = stat;
        
        $('#modalDissapprove').modal('show');
    }
}

const saveApprovalRequest = async (data, stat) => {    
    data.approvers.map(item => {
        if (item.approver === data.idacct || (Array.isArray(item.sub_approver) && item.sub_approver[0] === data.idacct)) {
            item.status = stat;
            item.date_approve = new Date().toISOString();
        }
    });
    
    const params = {
        id: data.id,
        data: data.approvers,
        alias: data.alias,
        count: data.count,
        status: stat,
    }
    
    if (typeof data.cancel_reason !== 'undefined' && data.cancel_reason && stat === 2) {
        params.cancel_reason = data.cancel_reason;
    }
    
    await axios.post("api/manager/approveRequest", params).then(() => {
        getApprovalRequest().then(() => {
            if (stat === 2) {
                $('#modalDissapprove').modal('hide');
            }
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: data.type+' Request approved successfully!',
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
    getApprovalRequest();
});
</script>