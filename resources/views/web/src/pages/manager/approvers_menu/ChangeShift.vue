<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <div class="icon-item icon-item-xl shadow-none bg-primary-subtle">
                            <img class="img-fluid" src="/public/assets/images/illustrations/change-shift.png" width="55"
                                alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Change <span class="text-info fw-medium">Shift</span>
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
                        <div class="form-check mb-0 d-none d-sm-block">
                            <input class="form-check-input checkbox-bulk-select" type="checkbox" v-model="selectAll" @change="toggleAll" />
                        </div>
                        <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button"onclick="location.reload()">
                            <span class="fas fa-redo"></span>
                        </button>
                        <div class="dropdown font-sans-serif"><button
                                class="btn btn-falcon-default text-600 btn-sm dropdown-toggle dropdown-caret-none ms-2"
                                type="button" id="email-filter" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false"><span class="fas fa-sliders-h"></span></button>
                            <div class="dropdown-menu border py-0" aria-labelledby="email-filter">
                                <div class="bg-body-quaternary py-2"><a
                                        class="dropdown-item d-flex justify-content-between" href="#!">All<span
                                            class="fas fa-check" data-fa-transform="down-4 shrink-4"></span></a><a
                                        class="dropdown-item" href="#!">Unread</a><a class="dropdown-item" href="#!">To
                                        me</a><a class="dropdown-item" href="#!">Flagged</a><a class="dropdown-item"
                                        href="#!">Mentions</a><a class="dropdown-item" href="#!">Attachments</a></div>
                            </div>
                        </div>
                        <div class="border-start ms-3 ps-3 d-none" id="emails-actions">
                            <div class="btn-group btn-group-sm"><button class="btn btn-falcon-default" type="button"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Archive"><span
                                        class="fas fa-archive"></span></button><button class="btn btn-falcon-default"
                                    type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><span
                                        class="fas fa-trash-alt"></span></button><button class="btn btn-falcon-default"
                                    type="button" data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="Mark as unread"><span class="fas fa-envelope"></span></button><button
                                    class="btn btn-falcon-default" type="button" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Snooze"><span class="fas fa-clock"></span></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto"><a class="btn btn-falcon-primary btn-sm" href="compose.html"><span
                                class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Compose</a></div>
                </div>
            </div>
            <div class="card-body fs-10 border-top border-200 p-0">
                <h5 class="fs-9 px-3 pt-3 pb-2 mb-0 border-bottom border-200">Pending Request</h5>
                <div v-for="(item, index) in pendingApprovals" :key="index" class="row border-bottom border-200 hover-actions-trigger hover-shadow py-2 px-3 mx-0 bg-white dark__bg-dark"
                    data-href="email-detail.html">
                    <div class="col-auto d-none d-sm-block">
                        <div class="d-flex bg-white dark__bg-dark">
                            <div class="form-check mb-0 fs-9">
                                <input class="form-check-input" type="checkbox" id="checkbox-2" v-model="item.selected" @change="checkIfAllSelected" />
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-8 col-xxl-9">
                        <div class="row"> <!-- Added gy-3 for vertical spacing between rows -->
                            <div class="col-md-5 col-xl-4 col-xxl-3 ps-md-0 mb-3 mb-md-0"> <!-- Increased mb-1 to mb-3 for more bottom margin -->
                                <div class="d-flex position-relative">
                                    <div class="avatar avatar-s">
                                        <img class="rounded-soft" :src="`${ item.pic && item.pic !== undefined ? '/assets/images/profile/'+item.pic : '/assets/images/profile/default.webp' }`" alt="" />
                                    </div>
                                    <div class="flex-1 ms-2">
                                        <a class="fw-bold stretched-link inbox-link" href="#">{{ item.name }}</a>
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
                                <!-- <a class="d-inline-flex align-items-center border rounded-pill px-3 py-1 me-2 mt-2 inbox-link" href="#!">
                                    <span class="fas fa-file-archive text-warning" data-fa-transform="grow-4"></span>
                                    <span class="ms-2">syllabus</span>
                                </a> -->
                            </div>
                        </div>
                    </div>                    
                    <div class="col-auto ms-auto d-flex flex-column align-items-end">
                        <span class="fw-bold text-warning">{{ item.type }}</span>
                        <span class="text-muted small">{{ formatDate(item.date) }}</span>
                    </div>
                    <div class="border-bottom mt-2 mb-2"></div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-success btn-sm m-1">Approve</button>
                        <button class="btn btn-danger btn-sm m-1">Disapprove</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import TableComponent from '@/src/components/custom/TableComponent.vue';

const pendingApprovals = ref([]);
const selectAll = ref(false);
const toggleAll = () => {
    pendingApprovals.value.forEach(item => {
        item.selected = selectAll.value;
    });
};

const checkIfAllSelected = () => {
  selectAll.value = pendingApprovals.value.every(item => item.selected);
};

async function getApprovalRequest(params = {}) {
    await axios.get("api/manager/getApprovalRequest", { params }).then((res) => {
        pendingApprovals.value = res.data;
    })
}

function formatDate(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

onMounted(() => {
    getApprovalRequest();
});
</script>