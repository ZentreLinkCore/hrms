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
                        <TooltipBtn
                            :tooltip="!isGridViewVisible ? 'Switch to List View' : 'Switch to Card View'"
                            :iconClass="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'"
                            :onClick="toggleGridView"
                            />
                        <TooltipBtn tooltip="Print" label="Print" iconClass="fas fa-print" :onClick="() => printContent('printTable')"/>
                        <TooltipBtn tooltip="Export" label="Export" iconClass="fas fa-file-excel" :onClick="exportChangeRequest" />
                    </div>
                </div>
            </div>
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between">
                        <form class="row gx-2">
                            <div class="col-auto">
                                <span class="me-2">Sort By:</span>
                            </div>
                            <div class="col-auto">
                                <select class="form-select form-select-sm" v-model="filter.sort" @change="searchChangeRequest(filter.sort, 'sort')">
                                    <option value="">Relevance</option>
                                    <option value="ASC">Names (A-Z)</option>
                                    <option value="DESC">Names (Z-A)</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <form @submit.prevent="searchChangeRequest(filter.search, 'search')" class="d-flex align-items-center justify-content-between justify-content-lg-end">
                            <div class="input-group input-search-width">
                                <input class="form-control form-control-sm shadow-none search" v-model="filter.search" type="search" placeholder="Search..." aria-label="search" />
                                <button type="submit" class="btn btn-sm btn-outline-secondary border-300 hover-border-secondary">
                                    <span class="fa fa-search fs-10"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body bg-body-tertiary">
                <div class="row mb-2">
                    <div class="col-lg-4 col-xl-12 mb-3">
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
                                <button class="btn btn-success btn-sm me-2" @click.prevent="approveRequest(null, 1, 'multiple')">
                                    Approve
                                </button>
                                <button class="btn btn-danger btn-sm" @click.prevent="approveRequest(null, 2, 'multiple')">
                                    Dissapprove
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body fs-10 border-top border-200 p-0" v-if="!isGridViewVisible">
                        <div class="row">
                            <h5 class="fs-9 px-3 pt-3 pb-2 mb-0 border-bottom border-200 mb-2">Pending Change Request</h5>
                            <div v-if="changereq.data.length === 0" class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                                <img src="/public/assets/images/illustrations/empty.png" alt="No Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                                <h5 class="mb-1">No Pending for Approvals</h5>
                                <p class="mb-0">There are currently no Application requests awaiting your approval.</p>
                            </div>
                            <div v-else class="col-lg- col-xl-4 mb-3" v-for="(item, index) in changereq.data" :key="index">
                                <div :class="['bg-body-card border rounded-4 h-100 p-4 d-flex flex-column', { 'highlight-card': item.selected }]">
                                    <div class="mt-3 pt-1">
                                        <div class="d-flex">
                                            <template v-if="item.status === 0">
                                                <input v-if="item.status === 0" class="form-check-input" type="checkbox" id="checkbox-2" v-model="item.selected" @change="checkIfAllSelected" />
                                            </template>
                                            <template v-else>
                                                <span v-if="item.status === 1" class="pi pi-check-circle text-success fs-12" title="Approved"></span>
                                                <span v-else class="pi pi-times-circle text-danger fs-12" title="Approved"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="avatar avatar-4xl text-center">                                                
                                            <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm" :src="item.profile ? `/assets/images/profile/${item.profile}` : '/assets/images/profile/default.webp'" alt="Profile" />
                                        </div>
                                    </div>
                                    <div class="text-center mt-2">
                                        <h5 class="mb-1 text-800 fs-9" v-html="highlightMatch(item.empid)"></h5>
                                        <h5 class="mb-1 text-800 fs-9" v-html="highlightMatch(item.empname)"></h5>
                                    </div>
                                    <div class="text-center mt-2">
                                        <span class="fw-bold text-warning" v-html="highlightMatch(item.docnumber)"></span>
                                    </div>
                                    <div class="mt-3 pt-1">
                                        <p class="fs-10 mb-1 d-flex align-items-center"><strong class="fw-bold">Created at:</strong>&nbsp;<span v-html="highlightMatch(item.created_at_formatted)"></span></p>
                                        <p class="fs-10 mb-1 d-flex align-items-center"><strong class="fw-bold">Reason:</strong>&nbsp;<span v-html="highlightMatch(item.remarks)"></span></p>
                                        <p>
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
                                        </p>
                                    </div>
                                    <div class="mt-3 pt-1">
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
                                    <div class="mt-3 pt-1">
                                        <span v-if="item.status == 0"
                                            class="badge fs-10 w-80 mb-3 badge-subtle-warning" v-html="highlightMatch('Pending')">
                                        </span>
                                        <span v-else-if="item.status == 1"
                                            class="d-block fs-10 w-80 mb-3 rounded-3 bg-success-subtle text-success-emphasis py-2 px-3 text-start">
                                            <strong>Approved By: </strong>
                                            <span v-html="highlightMatch(item.approver_name)"></span><br>
                                            <strong>Date Approved: </strong>
                                            <span v-html="highlightMatch(item.date_app_formatted)"></span>
                                        </span>
                                        <span v-else
                                            class="d-block fs-10 w-80 mb-3 rounded-3 bg-danger-subtle text-danger-emphasis py-2 px-3 text-start">
                                            <strong>Disapproved By: </strong> 
                                            <span v-html="highlightMatch(item.canceled_name)"></span><br>
                                            <strong>Date Disapproved: </strong>
                                            <span v-html="highlightMatch(item.date_canceled_formatted)"></span><br>
                                            <strong>Reason: </strong> <span v-html="highlightMatch(item.cancel_reason)"></span>
                                        </span>
                                    </div>
                                    <div class="mt-auto pt-3">
                                        <div>
                                            <div class="d-flex justify-content-end" v-if="item.status === 0">
                                                <button class="btn btn-success btn-sm m-1" @click.prevent="approveRequest(item, 1)">Approve</button>
                                                <button class="btn btn-danger btn-sm m-1" @click.prevent="approveRequest(item, 2)">Disapprove</button>
                                            </div>
                                            <div class="d-flex justify-content-end" v-else>
                                                <button class="btn btn-secondary disabled btn-sm m-1">{{ item.status == 1 ? 'Approved' : 'Disapproved' }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body fs-10 border-top border-200 p-0" v-else>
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
                                        <template v-if="item.status === 0">
                                            <input v-if="item.status === 0" class="form-check-input" type="checkbox" id="checkbox-2" v-model="item.selected" @change="checkIfAllSelected" />
                                        </template>
                                        <template v-else>
                                            <span v-if="item.status === 1" class="pi pi-check-circle text-success fs-12" title="Approved"></span>
                                            <span v-else class="pi pi-times-circle text-danger fs-12" title="Approved"></span>
                                        </template>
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
                                                    <span class="fw-bold text-warning" href="#" v-html="highlightMatch(item.docnumber)"></span>
                                                    <span class="fw-bold" href="#" v-html="highlightMatch(item.empid + ' ' + item.empname)"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="d-block inbox-link">
                                                <span>
                                                    <ul class="list-unstyled m-0">
                                                        <span class="fw-bold">Created at</span>
                                                        <span class="mx-1">&ndash;</span>
                                                        <span v-html="highlightMatch(item.created_at_formatted)"></span>
                                                    </ul>
                                                </span>
                                            </div>
                                            <div class="d-block inbox-link">
                                                <span class="fw-bold">Reason</span>
                                                <span class="mx-1">&ndash;</span>
                                                <span v-html="highlightMatch(item.remarks)"></span>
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
                                    <span v-if="item.status == 0"
                                        class="badge fs-10 w-80 mb-3 badge-subtle-warning" v-html="highlightMatch('Pending')">
                                    </span>
                                    <span v-else-if="item.status == 1"
                                        class="d-block fs-10 w-100 mb-2 rounded-2 bg-success-subtle text-success-emphasis py-2 px-3 text-start">
                                        <strong>Approved By: </strong>
                                        <span v-html="highlightMatch(item.approver_name)"></span><br>
                                        <strong>Date Approved: </strong>
                                        <span v-html="highlightMatch(item.date_app_formatted)"></span>
                                    </span>
                                    <span v-else
                                        class="d-block fs-10 w-100 mb-2 rounded-2 bg-danger-subtle text-danger-emphasis py-2 px-3 text-start">
                                        <strong>Disapproved By: </strong> 
                                        <span v-html="highlightMatch(item.canceled_name)"></span><br>
                                        <strong>Date Disapproved: </strong>
                                        <span v-html="highlightMatch(item.date_canceled_formatted)"></span><br>
                                        <strong>Reason: </strong> <span v-html="highlightMatch(item.cancel_reason)"></span>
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
                                        <button class="btn btn-secondary disabled btn-sm m-1">{{ item.status == 1 ? 'Approved' : 'Disapproved' }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <Pagination :data="{ from: changereq.from, to: changereq.to, total: changereq.total }"
                :currentPage="changereq.current_page || 1" :totalPages="changereq.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
            </div>
        </div>

        <!-- Disapprove Modal -->
        <div class="modal fade" id="modalDissapprove" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header draggable-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Reason for Disapproval</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body fs-9">
                       <textarea class="form-control" rows="3" placeholder="Enter Reason for Disapproval" v-model="disapproveRequest.data.cancel_reason"></textarea>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4" @click="saveApprovalRequest(disapproveRequest.data, disapproveRequest.stat)">Disapprove</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    {{ companyinfo.companyname }}
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: 21px;">
                    {{ companyinfo.address }}
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Change Request
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 100px">Reference No.</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 500px;">Employee Name</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 200px;">Created at</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 300px;">Reason</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 500px;">From</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 500px;">To</th>
                        <th style="padding: 5px; text-align: center;border: 1px solid black; width: 100px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="cr in changereq.data" :key="cr.id">
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ cr.docnumber }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ cr.empid }} {{ cr.empname }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ cr.created_at_formatted }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ cr.remarks }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">
                            <ul class="list-unstyled m-0" style="text-align: left;">
                                <li v-for="(field, index) in cr.old_data" :key="index">
                                    <span class="fw-bold text-secondary"><strong>{{ field.field }}:</strong> </span>

                                    <template v-if="Array.isArray(field.change_request)">
                                        <ul class="mb-0 ps-4">
                                        <li v-for="(dep, depIndex) in field.change_request" :key="depIndex">
                                            <div v-for="(value, key) in dep" :key="key">
                                            <strong>{{ key }}:</strong> {{ value }}
                                            </div>
                                        </li>
                                        </ul>
                                    </template>

                                    <template v-else-if="typeof field.change_request === 'object' && field.change_request !== null">
                                        <div v-for="(value, key) in field.change_request" :key="key">
                                        <strong>{{ key }}:</strong> {{ value }}
                                        </div>
                                    </template>

                                    <template v-else>
                                        <span>{{ field.change_request ?? 'N/A' }}</span>
                                    </template>
                                </li>
                            </ul>
                        </td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">
                            <ul class="list-unstyled m-0" style="text-align: left;">
                                <li v-for="(field, index) in cr.new_data" :key="index">
                                    <span class="fw-bold text-secondary"><strong>{{ field.field }}:</strong> </span>

                                    <template v-if="Array.isArray(field.change_request)">
                                        <ul class="mb-0 ps-4">
                                        <li v-for="(dep, depIndex) in field.change_request" :key="depIndex">
                                            <div v-for="(value, key) in dep" :key="key">
                                            <strong>{{ key }}:</strong> {{ value }}
                                            </div>
                                        </li>
                                        </ul>
                                    </template>

                                    <template v-else-if="typeof field.change_request === 'object' && field.change_request !== null">
                                        <div v-for="(value, key) in field.change_request" :key="key">
                                        <strong>{{ key }}:</strong> {{ value }}
                                        </div>
                                    </template>

                                    <template v-else>
                                        <span>{{ field.change_request ?? 'N/A' }}</span>
                                    </template>
                                </li>
                            </ul>
                        </td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">
                            {{ cr.status === 0 ? 'Pending' : (cr.status === 1) ? 'Approved' : 'Disapproved' }}
                        </td>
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
const toast = useToast();
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'primeicons/primeicons.css';

const isLoading = ref(false);
const changereq = ref({data:[]});
const selectAll = ref(false);
const countChecked = ref(0);
const companyinfo = ref({data:[]});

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
        companyinfo.value = res.data.company;
        isLoading.value = false;
    });
}

const entriesPerPage = ref('10');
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

const disapproveRequest = ref({ 
    data: { cancel_reason: '' }, 
    stat: 0 
});

const approveRequest = (data, stat, type = null) => {
    let selectedApprovals = [];
    if(type == 'multiple'){
        selectedApprovals = changereq.value.data.filter(item => item.status === 0 && item.selected);
    } else {
        selectedApprovals  = [data];
    }
    
    if(stat == 1){
         Swal.fire({
            title: "Are you sure",
            text: 'You want to Approve this Request?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                saveApprovalRequest(selectedApprovals, stat);
                changereq.value.data.forEach(item => item.selected = false);
            }
        });   
    }
    
    if(stat == 2){
        disapproveRequest.value.data = selectedApprovals;
        disapproveRequest.value.stat = stat;
                
        $('#modalDissapprove').modal('show');
    }
}

const saveApprovalRequest = async (data, stat) => {
    let approvals = [];
    approvals = Array.isArray(data) ? data : [data];
    
    const params = {
        data: approvals,
        status: stat,
    }
    
    if (typeof data.cancel_reason !== 'undefined' && data.cancel_reason && stat === 2) {
        params.cancel_reason = data.cancel_reason;
    }
    
    await axios.post("api/hr/approveRequest", params).then(() => {
        getChangeReqforApproval().then(() => {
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

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
})

const searchChangeRequest = async (filter, type) => {
    filterData.value[type] = filter;
    let filterValue = filterData.value;

    await getChangeReqforApproval({ ...filterValue });
}

const isGridViewVisible = ref(true);

function toggleGridView() {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
}

function highlightMatch(text) {
    const search = filter.value.search;
    if (!search) return text;

    const escapedSearch = search.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    const pattern = new RegExp(`(${escapedSearch})`, 'gi');
    return text.replace(pattern, '<mark>$1</mark>');
}

onMounted(async () => {
    getChangeReqforApproval();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['modalDissapprove'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });
});
</script>