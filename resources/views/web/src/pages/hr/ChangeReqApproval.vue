<style scoped>
.max-height {
  max-height: 200px;
}

.fade-enter-active, .fade-leave-active {
  transition: all 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
  max-height: 0;
}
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
                            <img class="img-fluid" src="/public/assets/images/illustrations/hr_change_req_apprv.webp" width="45" alt="" />
                        </div>
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Change <span class="text-info fw-medium">Request for Approval</span></h4>
                            <h6 class="mb-1 text-primary">A vital system for documenting change requests made by employees,
                                <br>ensuring that all information modifications are tracked, maintaining data 
                                <br>integrity, and enabling efficient recovery and auditing processes.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="search-result mb-2">
            <div class="card fs-10 mb-2">
                <div class="card-header bg-body-tertiary">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="me-2">Show</span>
                            <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                                <option value="5">5</option>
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
                            <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                            <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportChangeRequest" />
                            <TooltipBtn tooltip="Search" label="Search" iconClass="fas fa-search" :onClick="() => showModal('searchModal')"/>
                        </div>
                    </div>
                </div>
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col d-flex align-items-center">
                            <div class="form-check mb-0 d-none d-sm-block">
                                <input
                                    class="form-check-input checkbox-bulk-select"
                                    type="checkbox"
                                    v-model="selectAll"
                                    @change="toggleAll"
                                />
                            </div>
                        </div>
                        <div v-if="countChecked > 0" class="col-auto">
                            <button class="btn btn-success btn-sm me-2" @click.prevent="approveRequest(pendingApprovals, 1, 'multiple')">
                                Approve
                            </button>
                            <button class="btn btn-danger btn-sm" @click.prevent="approveRequest(pendingApprovals, 2, 'multiple')">
                                Dissapprove
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body fs-10 border-top border-200 p-0">
                    <h5 class="fs-9 px-3 pt-3 pb-2 mb-0 border-bottom border-200">Pending Change Request</h5>
                    <div v-if="changereq.data.length === 0" class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                        <img src="/public/assets/images/illustrations/empty.png" alt="No Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                        <h5 class="mb-1">No Pending for Approvals</h5>
                        <p class="mb-0">There are currently no Application requests awaiting your approval.</p>
                    </div>
                    <div v-else>
                        <div v-for="(item, index) in changereq.data" :key="index" class="row border-bottom border-200 hover-actions-trigger hover-shadow py-2 px-3 mx-0 bg-white dark__bg-dark">
                            <div class="col-auto d-none d-sm-block">
                                <div class="d-flex bg-white dark__bg-dark">
                                    <div class="form-check mb-0 fs-9">
                                        <input v-if="item.status === 0" class="form-check-input" type="checkbox" id="checkbox-2" v-model="item.selected" @change="checkIfAllSelected" />
                                        <input v-else class="form-check-input" type="checkbox" id="checkbox-2" disabled />
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-8 col-xxl-9">
                                <div class="row">
                                    <div class="col-md-5 col-xl-4 col-xxl-3 ps-md-0 mb-3 mb-md-0">
                                        <div class="d-flex align-items-center position-relative">
                                            <div class="avatar avatar-xl">
                                                <img class="rounded-soft" :src="`${ item.pic && item.pic !== undefined ? '/assets/images/profile/'+item.pic : '/assets/images/profile/default.webp' }`" alt="" />
                                            </div>
                                            <div class="d-flex flex-column ms-2">
                                                <span class="fw-bold text-warning" href="#">{{ item.docnumber }}</span>
                                                <span class="fw-bold" href="#">{{ item.empid }} {{ item.empname }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-block inbox-link">
                                            <span>
                                                <ul class="list-unstyled m-0">
                                                    <span class="fw-bold">Created at</span>
                                                    <span class="mx-1">&ndash;</span>
                                                    <span>{{ item.created_at_formatted }}</span>
                                                </ul>
                                            </span>
                                        </div>
                                        <div class="d-block inbox-link">
                                            <span class="fw-bold">Reason</span>
                                            <span class="mx-1">&ndash;</span>
                                            <span>{{ item.remarks }}</span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-block inbox-link">
                                            <button class="btn btn-link btn-sm p-0 ms-2" @click="item.expanded = !item.expanded">
                                            <i :class="item.expanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                                            {{ item.expanded ? 'Hide changes' : 'Show changes' }}
                                            </button>
                                        </div>

                                        <transition name="fade">
                                            <div v-if="item.expanded" class="mt-2">
                                            <div class="row">
                                                <div class="col">
                                                    <span class="fw-bold text-secondary">FROM</span>
                                                    <ul class="list-unstyled m-0">
                                                        <li v-for="(field, index) in item.old_data" :key="index">
                                                        <span class="fw-bold text-secondary">{{ field.field }}: </span class="fw-bold">
                                                        <ul v-if="Array.isArray(field.change_request)" class="mb-0 ps-4">
                                                            <li v-for="(dep, depIndex) in field.change_request" :key="depIndex">
                                                            <div v-for="(value, key) in dep" :key="key">
                                                                <strong>{{ key }}:</strong> {{ value }}
                                                            </div>
                                                            </li>
                                                        </ul>
                                                        <span v-else>{{ field.change_request ?? 'N/A' }}</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="col">
                                                    <span class="fw-bold text-secondary">TO</span>
                                                    <ul class="list-unstyled m-0">
                                                        <li v-for="(field, index) in item.new_data" :key="index">
                                                        <span class="fw-bold text-secondary">{{ field.field }}: </span>
                                                        <ul v-if="Array.isArray(field.change_request)" class="mb-0 ps-4">
                                                            <li v-for="(dep, depIndex) in field.change_request" :key="depIndex">
                                                            <div v-for="(value, key) in dep" :key="key">
                                                                <strong>{{ key }}:</strong> {{ value }}
                                                            </div>
                                                            </li>
                                                        </ul>
                                                        <span v-else>{{ field.change_request ?? 'N/A' }}</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            </div>
                                        </transition>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto ms-auto d-flex flex-column align-items-end">
                                <span
                                    class="badge fs-10 w-80 mb-3"
                                    :class="{
                                        'badge-subtle-warning': item.status == 0,
                                        'badge-subtle-success': item.status == 1,
                                        'badge-subtle-danger': item.status != 0 && item.status != 1
                                    }">
                                    {{ item.status == 0 ? 'Pending' : item.status == 1 ? 'Approved' : 'Disapproved' }}
                                </span>
                                <div class="d-flex align-items-center h-100 inbox-link">
                                    <template v-if="item.file">
                                        <i v-if="item.file.endsWith('.pdf')" class="fa fa-file-pdf text-danger fa-lg me-2"></i>
                                        <i v-else-if="item.file.endsWith('.doc') || item.file.endsWith('.docx')" class="fa fa-file-word text-primary fa-lg me-2"></i>
                                        <i v-else-if="item.file.endsWith('.jpg') || item.file.endsWith('.jpeg') || item.file.endsWith('.png')" class="fa fa-file-image text-info fa-lg me-2"></i>
                                        <i v-else class="fa fa-paperclip text-secondary fa-lg me-2" ></i>

                                        <a class="text-primary"
                                            :href="getFilePath(item.file)"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            :download="item.file"
                                            :title="`Download ${item.file}`">
                                            {{ truncateFilename(item.file) }}
                                        </a>
                                    </template>
                                </div>
                            </div>
                            <div class="border-bottom mt-2 mb-2"></div>
                            <div>
                                <div class="d-flex justify-content-end" v-if="item.status === 0">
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
            <div class="row g-0 align-items-center">
                <div class="col-sm-6">
                    <div class="mb-2 mb-sm-0 text-center text-sm-start">
                        Showing: <b>{{ changereq.from ?? 0 }}-{{ changereq.to ?? 0 }}</b> of <b>{{ changereq.total ?? 0 }}</b> result
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="d-flex justify-content-center justify-content-sm-end">
                        <center-pagination
                            :data="changereq.data"
                            :changereq="{ 
                                from: changereq.from ?? 0, 
                                to: changereq.to ?? 0, 
                                total: changereq.total ?? 0
                            }"
                            :currentPage="changereq.current_page ?? 0" 
                            :totalPages="changereq.last_page ?? 0" 
                            :limit="3"
                            @page-changed="changePage">
                        </center-pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Disapprove Modal -->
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
                        <button type="button" class="btn btn-primary px-4">Dissapprove</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Modal -->
        <div class="modal fade" id="searchModal" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title" id="searchModalLabel">Search Change Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-2">
                                <label for="position">Employee Name</label>
                                <c-select
                                    v-model="search.empname"
                                    :options="options.empname" 
                                    :placeholder="'Select Employee Name'" 
                                    searchable
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="bunit">Business Unit</label>
                                <!-- <c-select
                                    v-model="search.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'" 
                                    searchable
                                /> -->
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2">
                                <label for="status">Status</label>
                                <!-- <c-select 
                                    v-model="edit.status"
                                    :options="[
                                        {id: 1, text: 'Active'}, 
                                        {id: 2, text: 'Inactive'}]" 
                                    :placeholder="'Select Status'" 
                                /> -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                        <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                    </button>
                    <button class="btn btn-success me-1 mb-1" type="button" @click="searchChangeRequest">
                        <span class="fas fa-search me-1" data-fa-transform="shrink-3"></span>Search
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
                    <tr v-for="p in changereq.data" :key="p.id">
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
import { useToast } from "primevue/usetoast";
import TooltipBtn from '@/src/components/custom/TooltipButtonComponent.vue';
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
const toast = useToast();
import '@fortawesome/fontawesome-free/css/all.min.css';

const isLoading = ref(false);
const changereq = ref({data:[]});
const filter = ref('all');
const selectAll = ref(false);
const countChecked = ref(0);
const data = ref([]);

const toggleAll = () => {
    changereq.value.data.forEach(item => {
        if (item.status === 0) {
            item.selected = selectAll.value;
        }
    });
    countChecked.value = changereq.value.data.filter(item => item.status === 0 && item.selected).length;
};

const checkIfAllSelected = () => {
    countChecked.value = changereq.value.data
        .filter(item => item.status === 0 && item.selected).length;
    const totalPending = changereq.value.data
        .filter(item => item.status === 0).length;
    selectAll.value = countChecked.value === totalPending && totalPending > 0;
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportChangeRequest = () => proxy.$exportTable("printTable", "Change Request.xlsx", "change_request");

async function getChangeReqforApproval(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/changeReqApproval", { params }).then((res) => {
        changereq.value = {
            ...res.data.changereq,
            data: res.data.changereq.data.map(item => {
                let parsedOldData = {};
                let parsedNewData = {};

                try {
                    parsedOldData = JSON.parse(item.old_data);
                } catch (e) {
                    parsedOldData = item.old_data;
                }

                try {
                    parsedNewData = JSON.parse(item.new_data);
                } catch (e) {
                    parsedNewData = item.new_data;
                }

                return {
                    ...item,
                    old_data: parsedOldData,
                    new_data: parsedNewData,
                    selected: false,
                    expanded: false
                };
            })
        };
        options.value = res.data.filter;
        isLoading.value = false;
    });
}

const entriesPerPage = ref('5');
const filterData = ref({});

async function updateEntries(entries) {
    let filterValue = filterData.value;
    const urlData = { entries , ...filterValue };
    await getChangeReqforApproval(urlData);
}

async function changePage(page) {
    let filterValue = filterData.value;
    await getChangeReqforApproval({ page, ...filterValue });
}

const showModal = (type, col) => {
    if(type === 'searchModal'){
        $("#searchModal").modal("show");
    }
}

const dissapproveRequest = ref({ 
    data: { cancel_reason: '' }, 
    stat: 0 
});

const approveRequest = (data, stat, type = null) => {
    let selectedApprovals = [];
    if(type == 'multiple'){
        selectedApprovals = data.data.filter(item => item.status === 0 && item.selected);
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

const getFilePath = (filename) => {
  return `/assets/documents/activity_events/${filename}`
};

function truncateFilename(filename, maxLength = 25) {
  const dotIndex = filename.lastIndexOf('.');
  if (dotIndex === -1) return filename;

  const name = filename.substring(0, dotIndex);
  const ext = filename.substring(dotIndex);

  return name.length > maxLength
    ? name.substring(0, maxLength) + '...' + ext
    : filename;
}

const options = ref({
    empname : []
});

const search = ref({});

const handleReset = () => {
    search.value = {
        empname: []
    };
};

const searchChangeRequest = async () => {
  await getChangeReqforApproval({
    ...filter.value,
    entries: entriesPerPage.value,
    page: 1,
  });
};

onMounted(async () => {
    getChangeReqforApproval();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['searchModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});

// Alert for add and update
const showAlert = (icon, title, text) => {
    Swal.fire({
        icon,
        title,
        text,
        width: '250px',
        timer: 3000,
        didOpen: () => Object.assign(Swal.getPopup().style, {
            position: 'fixed',
            top: '175px',
            borderRadius: '8px',
            fontSize: '12px',
            zIndex: '9999'
        })
    });
};

</script>