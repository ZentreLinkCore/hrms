<style lang="scss">
@use '/public/assets/scss/employee/profile.scss';
</style>

<template>
    <!-- Mobile View -->
    <EmployeeDetailsMobile v-if="isMobile" />

    <!-- Desktop View -->
    <div v-else class="page-content">
        <Toast />
        <div class="mb-3 card">
            <div class="position-relative min-vh-25 mb-5 card-header">
                <div class="bg-holder rounded-3 rounded-bottom-0 bg-holder-blue"></div>
                <div class="avatar avatar-5xl avatar-profile position-relative"
                    @mouseenter="isHover = true"
                    @mouseleave="isHover = false"
                    @click="showModal('profileImageModal')"
                    style="cursor:pointer">
                    <img
                        class="rounded-circle img-thumbnail shadow-sm"
                        :src="profileImage"
                        alt="Profile"
                    >
                    <transition name="fade">
                        <div
                            v-if="isHover"
                            class="camera-hover-overlay d-flex justify-content-center align-items-center"
                            style="cursor:pointer"
                        >
                            <i class="fa fa-camera camera-icon"></i>
                        </div>
                    </transition>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <h4 class="mb-1">{{ data.fullname }}</h4>
                        <h5 class="fs-9 fw-normal">{{ data.position }}</h5>
                        <p class="text-500">{{ data.address }}</p>
                        <div class="border-dashed border-bottom my-4 d-lg-none"></div>
                    </div>
                </div>
            </div>
            <div class="update-info-btn d-grid gap-2">
                <button type="button" class="btn btn-falcon-default btn-sm" @click="showModal('changeReqModal')">
                    <span class="fas fa-pencil" data-fa-transform="shrink-3"></span>
                    <span class="ms-1">Apply Change Request</span>
                </button>
                <button type="button" class="btn btn-falcon-default btn-sm" @click="showModal('changeReqHistModal')">
                    <span class="fas fa-history" data-fa-transform="shrink-3"></span>
                    <span class="ms-1">Show Change Request History</span>
                </button>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-xl-9">
                <div class="form-group">
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">General Information</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Personal Details</h4>
                                            <div class="row">
                                                <div v-for="f in personalFields" :key="f.key" class="col-3 mb-3">
                                                <div
                                                    class="fw-medium text-muted"
                                                    :class="{'clickable': f.key === 'dependents'}"
                                                    @click="f.key === 'dependents' && showModal('dependentsModal')"
                                                    style="user-select: none"
                                                >
                                                    <i :class="f.icon + ' me-2'" v-if="f.icon"></i>
                                                    <span>{{ f.label }}</span>
                                                    <div class="text-secondary me-1">
                                                    <template v-if="f.format">
                                                        {{ f.format(data[f.key]) }}
                                                    </template>
                                                    <template v-else>
                                                        {{ data[f.key] }}
                                                    </template>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                        <h4 class="fs-8 fw-bold mb-2">Contact Information</h4>
                                        <div class="row">
                                            <div v-for="f in contactFields" :key="f.key" :class="f.col || 'col-6 mb-3'">
                                            <div class="fw-medium text-muted">
                                                <i :class="f.icon + ' me-2'" v-if="f.icon"></i>
                                                <span>{{ f.label }}</span>
                                                <div class="text-secondary me-1">{{ data[f.key] }}</div>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="fs-9 fw-bold mb-2">ID Numbers</div>
                                            <div class="row">
                                                <div v-for="f in idFields" :key="f.key" class="col-6 mb-3">
                                                <div class="fw-medium text-muted">
                                                    <i :class="f.icon + ' me-2'" v-if="f.icon"></i>
                                                    <span>{{ f.label }}</span>
                                                    <span class="text-secondary me-1">{{ data[f.key] }}</span>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">Background</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Educational Background</h4>
                                            <table-component
                                                :title="'Educational Background'"
                                                :type="'table-bordered'"
                                                :header="{
                                                    column: ['#', 'Educational<br>Attainment', 'School', 'School Year<br>(From - To)']  
                                                }"
                                                :body="
                                                {
                                                    addClass: { index:'text-center', custom:'text-center', button:'text-center' },
                                                    column:
                                                    ['index', 'lvl', 'school',
                                                        { 
                                                            type: 'custom',
                                                            custom: function(row) {
                                                                return row.from + '-' + row.to;
                                                            }
                                                        }
                                                    ]
                                                }"
                                                :addClass="{ 
                                                    header : {thead: 'table-bg-200', th: 'border'},
                                                    body : {td: 'border-start border-end border-bottom'}
                                                }"
                                                :data="background.education"
                                                :forms="{'sort': true, 'search': true}"
                                                @page_changed="(page) => changePage(page, 'educational_background')"
                                                @search="(filter, type) => filterDataTable(filter, type, 'educational_background')"
                                                :isLoading="isLoading.education">
                                            </table-component>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Employment History</h4>
                                            <table-component
                                                :title="'Employment History'"
                                                :type="'table-bordered'"
                                                :header="{
                                                    column: ['#', 'Company', 'Position', 'Year<br>(From - To)']  
                                                }"
                                                :body="
                                                {
                                                    addClass: { index:'text-center', custom:'text-center', button:'text-center' },
                                                    column:
                                                    ['index', 'company', 'position', 'from_to'
                                                    ]
                                                }"
                                                :addClass="{ 
                                                    header : {thead: 'table-bg-200', th: 'border'},
                                                    body : {td: 'border-start border-end border-bottom'}
                                                }"
                                                :data="background.experience"
                                                :forms="{'sort': true, 'search': true}"
                                                @page_changed="(page) => changePage(page, 'employment_history')"
                                                @search="(filter, type) => filterDataTable(filter, type, 'employment_history')"
                                                :isLoading="isLoading.experience">
                                            </table-component>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Trainings Taken</h4>
                                            <table-component
                                                :title="'Trainings Taken'"
                                                :type="'table-bordered'"
                                                :header="{
                                                    column: ['#', 'Date', 'Organization', 'Description', 'Location', 'Facilitator']  
                                                }"
                                                :body="
                                                {
                                                    addClass: { index:'text-center', custom:'text-center', button:'text-center' },
                                                    column:
                                                    ['index', 'date', 'issueorg', 'description', 'location', 'facilitator'
                                                    ]
                                                }"
                                                :addClass="{ 
                                                    header : {thead: 'table-bg-200', th: 'border'},
                                                    body : {td: 'border-start border-end border-bottom'}
                                                }"
                                                :data="background.training"
                                                :forms="{'sort': true, 'search': true}"
                                                @page_changed="(page) => changePage(page, 'trainings_taken')"
                                                @search="(filter, type) => filterDataTable(filter, type, 'trainings_taken')"
                                                :isLoading="isLoading.training">
                                            </table-component>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Exams Taken</h4>
                                            <table-component
                                                :title="'Exams Taken'"
                                                :type="'table-bordered'"
                                                :header="{
                                                    column: ['#', 'Date', 'Organization', 'Description', 'Location', 'Facilitator']  
                                                }"
                                                :body="
                                                {
                                                    addClass: { index:'text-center', custom:'text-center', button:'text-center' },
                                                    column:
                                                    ['index', 'date', 'issueorg', 'description', 'location', 'facilitator'
                                                    ]
                                                }"
                                                :addClass="{ 
                                                    header : {thead: 'table-bg-200', th: 'border'},
                                                    body : {td: 'border-start border-end border-bottom'}
                                                }"
                                                :data="background.exams"
                                                :forms="{'sort': true, 'search': true}"
                                                @page_changed="(page) => changePage(page, 'exams_taken')"
                                                @search="(filter, type) => filterDataTable(filter, type, 'exams_taken')"
                                                :isLoading="isLoading.exams">
                                            </table-component>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Awards</h4>
                                            <table-component
                                                :title="'Awards'"
                                                :type="'table-bordered'"
                                                :header="{
                                                    column: ['#', 'Title', 'Date']  
                                                }"
                                                :body="
                                                {
                                                    addClass: { index:'text-center', custom:'text-center', button:'text-center' },
                                                    column:
                                                    ['index', 'title', 'date'
                                                    ]
                                                }"
                                                :addClass="{ 
                                                    header : {thead: 'table-bg-200', th: 'border'},
                                                    body : {td: 'border-start border-end border-bottom'}
                                                }"
                                                :data="background.award"
                                                :forms="{'sort': true, 'search': true}"
                                                @page_changed="(page) => changePage(page, 'award')"
                                                @search="(filter, type) => filterDataTable(filter, type, 'award')"
                                                :isLoading="isLoading.award">
                                            </table-component>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 pe-xl-0">
                <div class="sticky-top sticky-sidebar" style="top: 1rem;">
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">Assignment</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Job Information</h4>
                                            <div class="row">
                                                <div v-for="f in jobFields" :key="f.key" class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i :class="f.icon + ' me-2'" v-if="f.icon"></i>
                                                        <span>{{ f.label }}</span>
                                                        <div class="text-secondary me-1">
                                                        <template v-if="f.format">
                                                            {{ f.format(data[f.key]) }}
                                                        </template>
                                                        <template v-else>
                                                            {{ data[f.key] }}
                                                        </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <h4 class="fs-8 fw-bold mb-2">Company Location</h4>
                                            <div class="row">
                                                <div v-for="f in comLocFields" :key="f.key" class="col-12 mb-3">
                                                    <div class="fw-medium text-muted">
                                                        <i :class="f.icon + ' me-2'" v-if="f.icon"></i>
                                                        <span>{{ f.label }}</span>
                                                        <div class="text-secondary me-1">
                                                            <template v-if="f.format">
                                                                {{ f.format(getFieldValue(data, f.key)) }}
                                                            </template>
                                                            <template v-else>
                                                                {{ getFieldValue(data, f.key) }}
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card overflow-hidden mb-3">
                        <div class="card-header border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <h5 class="mb-0">Compensation and Benefits</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    <div class="row g-3 mx-0 border-bottom p-3">
                                    <div class="form-group mb-2">
                                        <h6>Leaves Entitlement</h6>
                                        <div v-if="leave.length === 0" class="text-secondary">
                                            No leave entitlements assigned.
                                        </div>
                                        <div v-else class="accordion border rounded overflow-hidden" id="accordionLeaveEntitlement">
                                            <div
                                                class="card shadow-none rounded-bottom-0 border-bottom"
                                                v-for="(lv, index) in leave.data"
                                                :key="lv.leavetype"
                                            >
                                                <div class="accordion-item border-0">
                                                <!-- Header -->
                                                <div class="card-header p-0" :id="`LeaveEntitlementHeading${index}`">
                                                    <button
                                                    class="accordion-button btn btn-link text-decoration-none d-block w-100 py-2 px-3 collapsed border-0 text-start rounded-0 shadow-none border-bottom"
                                                    data-bs-toggle="collapse"
                                                    :data-bs-target="`#collapseEntitlement${index}`"
                                                    aria-expanded="false"
                                                    :aria-controls="`collapseEntitlement${index}`"
                                                    >
                                                    <span class="fas fa-caret-right accordion-icon me-3" data-fa-transform="shrink-2"></span>
                                                    <span class="fw-medium font-sans-serif text-900">{{ lv.leavetype }}</span>
                                                    </button>
                                                </div>

                                                <!-- Collapsible Body -->
                                                <div
                                                    :id="`collapseEntitlement${index}`"
                                                    class="accordion-collapse collapse"
                                                    :aria-labelledby="`LeaveEntitlementHeading${index}`"
                                                    data-bs-parent="#accordionLeaveEntitlement"
                                                >
                                                    <div class="accordion-body p-0">
                                                    <div class="card-body pt-2">
                                                        <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                            <span>Entitlements</span>
                                                            <span class="badge bg-secondary fw-bolder">{{ lv.entitle }}</span>
                                                        </div>
                                                        <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                            <span>Used</span>
                                                            <span class="badge bg-warning fw-bolder">{{ lv.used }}</span>
                                                        </div>
                                                        <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                            <span>Pending</span>
                                                            <span class="badge bg-primary fw-bolder">{{ lv.pending }}</span>
                                                        </div>
                                                        <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                            <span>Balance</span>
                                                        <span
                                                            class="badge fw-bolder"
                                                            :class="lv.balance > 0 ? 'bg-success' : 'bg-danger'"
                                                        >
                                                            {{ lv.balance }}
                                                        </span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                            <div class="text-end mt-3">
                                                <button type="button" class="btn btn-falcon-default btn-sm" @click="showModal('modalDetails')">
                                                    <span class="fas fa-eye" data-fa-transform="shrink-3"></span>
                                                    <span class="ms-1">View Compensation and Other Benefits</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Image Modal -->
        <div class="modal fade" id="profileImageModal" tabindex="-1" aria-labelledby="profileImageModalLabel" aria-hidden="true">
            <div class="modal-dialog draggable-header">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profileImageModalLabel">Profile Image Options</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-center align-items-center">
                            <img
                                :src="profileImage"
                                class="img-thumbnail mb-3 profile-modal-img"
                                alt="Profile"
                                @click="triggerFileInput"
                                style="cursor:pointer"
                            >
                        </div>
                        <div>
                            <input type="file" ref="fileInput" accept="image/png,image/jpeg,image/jpg,image/webp" class="d-none" @change="onProfileImageChange" />
                        </div>
                        <small class="text-muted d-block mt-2 text-center">Click the image to change your profile picture.</small>
                        <div v-if="fileError" class="alert alert-danger mt-2 text-center py-2 px-3" style="font-size:0.95em;">
                            {{ fileError }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger me-1 mb-1" @click="removeProfileImage">
                            <span class="fas fa-trash me-1" data-fa-transform="shrink-3"></span>Remove
                        </button>
                        <button type="button" class="btn btn-primary me-1 mb-1" @click="saveProfile">
                            <span class="fas fa-pencil me-1" data-fa-transform="shrink-3"></span>Change
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for View Compensation and Other Benefits -->
        <div class="modal fade" id="modalDetails" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title">Compensation and Other Benefits</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <h5>Compensation</h5>

                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <p class="fw-bold m-0">Salary:</p>
                            <ul class="list-unstyled m-0">
                                <li class="d-flex align-items-center">
                                    <span>₱{{ formatToDecimal(data.salary) }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="fw-bold m-0">Bank Account #:</p>
                            <ul class="list-unstyled m-0">
                                <li class="d-flex align-items-center">
                                    <span>{{ data.bank_acc_no }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <p class="fw-bold m-0">Paygroup:</p>
                            <ul class="list-unstyled m-0">
                                <li class="d-flex align-items-center">
                                    <span>{{ data.paygroupname }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="fw-bold m-0">Days in a Month:</p>
                            <ul class="list-unstyled m-0">
                                <li class="d-flex align-items-center">
                                    <span>{{ data.daysmonth }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <h5>Other Benefits</h5>
                    <div class="row mt-3">
                        <div class="col-md-12 mb-3">
                            <p class="fw-bold m-0">Benefits:</p>
                            <div class="d-flex flex-wrap gap-2">
                            <div v-for="allw in allowance.data" :key="allw.idtype" class="border rounded p-3" style="min-width: 220px;">
                                <div class="fw-bold">{{ allw.type }}</div>
                                <div class="mt-1 text-muted medium">
                                <div><strong>Method:</strong> {{ allw.method }}</div>
                                <div><strong>Amount:</strong> ₱{{ formatToDecimal(allw.amount) }}</div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger me-1 mb-1" type="button" data-bs-dismiss="modal">
                        <span class="fa fa-cancel" data-fa-transform="shrink-3"></span>
                        <span class="ms-1">Close</span>
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Change Request Modal -->
        <div class="modal fade" id="changeReqModal" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header draggable-header">
                        <h5 class="modal-title" id="changeReqModalLabel">Change Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="border rounded p-3 mb-2">
                                    <h5 class="fw-bold mb-3">Personal Details</h5>
                                    <div class="row">
                                        <div class="col-sm-4 mb-2">
                                            <label for="fname">First Name</label>
                                            <input id="fname" type="text" class="form-control fs-10" v-model="changereq.fname" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="lname">Last Name</label>
                                            <input id="lname" type="text" class="form-control fs-10" v-model="changereq.lname" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="mname">Middle Name</label>
                                            <input id="mname" type="text" class="form-control fs-10" v-model="changereq.mname" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="suffix">Suffix</label>
                                            <input id="suffix" type="text" class="form-control fs-10" v-model="changereq.suffix" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="nickname">Nickname</label>
                                            <input id="nickname" type="text" class="form-control fs-10" v-model="changereq.nickname" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="mstatus">Marital Status</label>
                                            <!-- <input id="mstatus" type="text" class="form-control fs-10" v-model="changereq.mstatus" /> -->
                                            <c-select 
                                                v-model="changereq.mstatus"
                                                :options="[
                                                    {id: 'Single', text: 'Single'}, 
                                                    {id: 'Married', text: 'Married'}, 
                                                    {id: 'Widowed', text: 'Widowed'}, 
                                                    {id: 'Live In', text: 'Live In'}, 
                                                    {id: 'Separated', text: 'Separated'}]" 
                                                :placeholder="'Select Status'" 
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="border rounded p-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold mb-0">Dependents</h5>
                                        <button class="btn btn-sm btn-outline-primary" @click="addDependent" title="Add Child">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    <div v-for="(child, index) in changereq.children" :key="index" class="row align-items-end mb-2">
                                        <div class="col-sm-4">
                                            <label>Child's Name</label>
                                            <input type="text" class="form-control fs-10" v-model="child.name" />
                                        </div>
                                        <div class="col-sm-4">
                                            <label>Child's Birth Date</label>
                                            <VDatePicker
                                                v-model:value="child.birthdate"
                                                :value-type="'format'"
                                                format="YYYY-MM-DD"
                                                input-class="form-control fs-10"
                                                @change="updateAge(child)"
                                                placeholder="Select Date"
                                            />
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Child's Age</label>
                                            <input type="number" class="form-control fs-10" v-model="child.age" readonly />
                                        </div>
                                        <div class="col-sm-1 text-end">
                                            <button class="btn btn-sm btn-danger" @click="removeDependent(index)" title="Remove">
                                            <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="border rounded p-3 mb-2">
                                    <h5 class="fw-bold mb-3">Address</h5>
                                    <div class="row">
                                        <div class="col-sm-12 mb-2">
                                            <label for="street">Street</label>
                                            <input id="street" type="text" class="form-control fs-10" v-model="changereq.street" />
                                        </div>
                                        <div class="col-sm-8 mb-2">
                                            <label for="area">Area</label>
                                            <input id="area" type="text" class="form-control fs-10" v-model="changereq.area" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="city">City</label>
                                            <input id="city" type="text" class="form-control fs-10" v-model="changereq.city" />
                                        </div>
                                        <div class="col-sm-9 mb-2">
                                            <label for="province">Province</label>
                                            <input id="province" type="text" class="form-control fs-10" v-model="changereq.province" />
                                        </div>
                                        <div class="col-sm-3 mb-2">
                                            <label for="code">Code</label>
                                            <input id="code" type="text" class="form-control fs-10" v-model="changereq.code" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="border rounded p-3">
                                    <h5 class="fw-bold mb-3">Contact</h5>
                                    <div class="row">
                                        <div class="col-sm-4 mb-2">
                                            <label for="contact_number">Mobile Number</label>
                                            <input id="contact_number" type="text" class="form-control fs-10" v-model="changereq.contact_number" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="phone_number">Phone Number</label>
                                            <input id="phone_number" type="text" class="form-control fs-10" v-model="changereq.phone_number" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="fax_number">Fax Number</label>
                                            <input id="fax_number" type="text" class="form-control fs-10" v-model="changereq.fax_number" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="email_add">Email Address</label>
                                            <input id="email_add" type="text" class="form-control fs-10" v-model="changereq.email_add" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="emer_cont_name">Emergency Contact Name</label>
                                            <input id="emer_cont_name" type="text" class="form-control fs-10" v-model="changereq.emer_cont_name" />
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label for="emer_cont_num">Emergency Contact Number</label>
                                            <input id="emer_cont_num" type="text" class="form-control fs-10" v-model="changereq.emer_cont_num" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="border rounded p-3 mb-2">
                                        <h5 class="fw-bold mb-3">Attachment</h5>
                                        <div class="row">
                                            <div class="col-sm-6 mb-2">
                                                <label for="street">File <span class="text-danger">*</span></label>
                                                <input
                                                    id="file"
                                                    type="file"
                                                    class="form-control fs-10"
                                                    :class="{ 'is-invalid': fileRequiredError }"
                                                    placeholder="Enter File"
                                                    @change="handleFileChange"
                                                    ref="changeReqFileInput"
                                                />
                                                <div v-if="fileRequiredError" class="invalid-feedback" style="display:block">
                                                    File is required!
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-2">
                                                <label for="remarks">Remarks <span class="text-danger">*</span></label>
                                                <input id="remarks" type="text" class="form-control fs-10" v-model="changereq.remarks"
                                                    :class="{ 'is-invalid': remarksRequiredError }" />
                                                <div v-if="remarksRequiredError" class="invalid-feedback" style="display:block">
                                                    Remarks is required!
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary me-1 mb-1" type="button" data-bs-dismiss="modal" @click="handleReset">
                            <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>Cancel
                        </button>
                        <button class="btn btn-primary me-1 mb-1" type="button" @click="applyChangeRequest">
                            <span class="fas fa-paper-plane" data-fa-transform="shrink-3"></span>Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Change Request History Modal -->
        <div class="modal fade" id="changeReqHistModal" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header draggable-header">
                        <h5 class="modal-title" id="changeReqHistModalLabel">Change Request History</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="border rounded p-3 mb-2" style="max-height: 500px; overflow: auto;">
                                    <table-component
                                        :title="'Change Request'"
                                        :type="'table-bordered'"
                                        :header="{
                                            column: ['#', 'Document Number', 'Created On', 'Request', 'Remarks', 'Status', 'Approved By', 'Date Approve', 'File']  
                                        }"
                                        :body="
                                        {
                                            addClass: { index:'text-center',
                                                        custom: {
                                                            0: 'text-left',
                                                            1: 'text-center'
                                                        },
                                                        button:'text-center'
                                                      },
                                            column:
                                            ['index', 'docnumber', 'created_at_formatted',
                                                { 
                                                    type: 'custom',
                                                    custom: renderRequestCell
                                                },
                                                'remarks',
                                                { 
                                                    type: 'custom',
                                                    custom: function(row) {
                                                        let color = row.status == 0 ? 'badge-subtle-warning' : (row.status == 2 ? 'badge-subtle-danger' : 'badge-subtle-success');
                                                        let text = row.status === 0 ? 'Pending' : (row.status == 2 ? 'Rejected' : (row.status == 1 ? 'Approved' : 'Canceled'));
                                                        return `<span class='badge fs-10 w-100 ${color}'>${text}</span>`;
                                                    }
                                                },
                                                'approver_name', 'date_app_formatted'
                                            ]
                                        }"
                                        :addClass="{ 
                                            header : {thead: 'table-bg-200', th: 'border'},
                                            body : {td: 'border-start border-end border-bottom'}
                                        }"
                                        :data="background.change_req"
                                        :forms="{'sort': true, 'search': true}"
                                        @page_changed="(page) => changePage(page, 'change_req')"
                                        @search="(filter, type) => filterDataTable(filter, type, 'change_req')"
                                        :isLoading="isLoading.change_req">
                                    </table-component>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger me-1 mb-1" type="button" data-bs-dismiss="modal">
                            <span class="fas fa-cancel me-1" data-fa-transform="shrink-3"></span>close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dependents Modal -->
        <div class="modal fade" id="dependentsModal" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog fs-10">
                <div class="modal-content">
                <div class="modal-header draggable-header">
                    <h5 class="modal-title">Dependents</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mt-3">
                        <div class="col-md-12 mb-3">
                            <div class="d-flex flex-wrap gap-2">
                                <div
                                    v-for="dep in dependents"
                                    :key="dep.name"
                                    class="border rounded p-3"
                                    style="min-width: 220px;"
                                >
                                    <div class="fw-bold">{{ dep.name }}</div>
                                    <div class="mt-1 text-muted medium">
                                    <div><strong>Birthdate:</strong> {{ dep.birthdate ? format(new Date(dep.birthdate), 'MMMM d, yyyy') : 'N/A' }}</div>
                                    <div><strong>Age:</strong> {{ dep.age }}</div>
                                    </div>
                                </div>
                                <div v-if="!dependents || dependents.length === 0" class="text-secondary">
                                    No dependents found.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger me-1 mb-1" type="button" data-bs-dismiss="modal">
                        <span class="fa fa-cancel" data-fa-transform="shrink-3"></span>
                        <span class="ms-1">Close</span>
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, computed, getCurrentInstance, reactive } from "vue";
import { useToast } from "primevue/usetoast";
import TableComponent from '@/src/components/custom/TableComponent.vue';
import { format } from 'date-fns';
import VDatePicker from 'vue-datepicker-next';

import EmployeeDetailsMobile from "@mobile/src/module/employee/employee_details/pages/EmployeeDetailsMobile.vue";

// Inject isMobile from DashboardLayout
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
const toast = useToast();

const data = ref([]);
const isLoading = ref(false);
const selectedFile = ref(null);
const edit = ref({});
const changereq = reactive({
  children: [],
  file: null,
});
const showProfileModal = ref(false);
const isHover = ref(false);
const fileError = ref("");
const fileRequiredError = ref(false);
const remarksRequiredError = ref(false);
const isEditingProfile = ref(false);
const isUploading = ref(false);
const isSaved = ref(false);
const changeReqFileInput = ref(null);

const background = ref({});
const leave = ref({});
const allowance = ref({});
const dependents = ref({});

function renderRequestCell(row) {
  const id = 'req_' + (row.docnumber || Math.random().toString(36).substr(2, 9));

  const content = row.new_data.map(e => {
    if (e.field === 'Dependents' && Array.isArray(e.change_request)) {
      return `<strong>${e.field}</strong>:<br>` +
        e.change_request.map(d =>
          Object.entries(d)
            .map(([key, value]) => `&nbsp;&nbsp;&bull; <strong>${key}</strong>: ${value}`)
            .join('<br>')
        ).join('<br><br>');
    } else {
      return `<strong>${e.field}</strong>: ${e.change_request}`;
    }
  }).join('<br><br>');

  return `
    <div id="${id}" class="request-content" style="max-height: 100px; overflow: hidden; position: relative;">
      ${content}
    </div>
    <a href="javascript:void(0)" onclick="toggleRequestContent('${id}', this)">Show More</a>
  `;
}

function getFieldValue(obj, key) {
    if (!obj || !key) return '';
    if (key.includes('.')) {
        return key.split('.').reduce((o, i) => (o && o[i] !== undefined ? o[i] : ''), obj);
    }
    return obj[key] !== undefined ? obj[key] : '';
}

function formatToDecimal(value, decimals = 2) {
  const number = Number(value)
  return isNaN(number) ? '0.00' : number.toFixed(decimals)
}

async function getEmployeeProfile(params = {}) {
    isLoading.value = true;
    await http.get("api/employee/profileDetails", { params }).then((res) => {
        data.value = res.data.user;
        background.value = res.data.background;
        leave.value = res.data.leave;
        allowance.value = res.data.allowance;
        dependents.value = res.data.dependents;
        edit.value = { ...data.value };
        isLoading.value = false;
    });
}

const personalFields = [
    { key: 'empid', icon: 'bx bx-id-card', label: 'Empid:' },
    { key: 'lname', icon: 'bx bx-user', label: 'Last Name:' },
    { key: 'fname', icon: 'bx bx-user', label: 'First Name:' },
    { key: 'mname', icon: 'bx bx-user', label: 'Middle Name:' },
    { key: 'salutation', icon: 'bx bx-user-circle', label: 'Salutation:' },
    { key: 'nickname', icon: 'bx bx-user-circle', label: 'Nickname:' },
    { key: 'gender', icon: 'bx bx-male-sign', label: 'Gender:' },
    { key: 'birth_place', icon: 'bx bx-street-view', label: 'Birth Place:' },
    { key: 'bdate', icon: 'bx bx-calendar', label: 'Birthday:', format: v => v ? format(new Date(v), 'MMMM d, yyyy') : 'N/A' },
    { key: 'age', icon: 'bx bx-user-plus', label: 'Age:' },
    { key: 'civil_status', icon: 'bx bx-check', label: 'Marital Status:' },
    { key: 'dependents', icon: 'bx bx-group', label: 'Dependents:' },
    { key: 'spouse', icon: 'bx bx-male', label: 'Spouse:' },
    { key: 'nationalityname', icon: 'bx bx-flag', label: 'Nationality:' },
    { key: 'religion', icon: 'bx bx-group', label: 'Religion:' },
    { key: 'bloodtype', icon: 'bx bx-plus', label: 'Bloodtype:' },
    { key: 'height_ft', icon: 'bx bx-move-vertical', label: 'Height (ft):' },
    { key: 'weight', icon: 'mdi mdi-weight', label: 'Weight:' }
];

const contactFields = [
    { key: 'address', icon: 'mdi mdi-map-marker-outline', label: 'Current Address:', col: 'col-12 mb-3' },
    { key: 'email', icon: 'bx bx-envelope', label: 'Email:' },
    { key: 'contact_number', icon: 'bx bx-phone', label: 'Contact #:' },
    { key: 'emergency_name', icon: 'mdi mdi-card-account-phone', label: 'Contact Person:' },
    { key: 'emergency_number', icon: 'mdi mdi-card-account-phone-outline', label: 'Emergency Contact #:' },
];

const idFields = [
    { key: 'tin_no', icon: 'mdi mdi-id-card', label: 'TIN #: ' },
    { key: 'passport', icon: 'mdi mdi-card-account-details-outline', label: 'Passport #: ' },
    { key: 'sss_no', icon: 'mdi mdi-id-card', label: 'SSS #: ' },
    { key: 'prc_license', icon: 'mdi mdi-card-account-details-outline', label: 'PRC License: ' },
    { key: 'hdmf_no', icon: 'mdi mdi-id-card', label: 'PAG-IBIG #: ' },
    { key: 'driver_licence', icon: 'mdi mdi-card-account-details-outline', label: "Driver's License: " },
    { key: 'philhealth_no', icon: 'mdi mdi-id-card', label: 'PhilHealth #: ' },
];

const jobFields = [
    { key: 'employee_type', icon: 'bx bx-info-circle', label: 'Employment Status:' },
    { key: 'classification', icon: 'bx bx-building', label: 'Classification:' },
    { key: 'position', icon: 'bx bx-user', label: 'Position:' },
    { key: 'joblevel', icon: 'bx bx-user', label: 'Job Level:' },
    { key: 'head', icon: 'bx bx-user-circle', label: 'Reporting To:' },
    { key: 'wshift', icon: 'bx bx-refresh', label: 'Work Shift:' },
    { key: 'laborname', icon: 'bx bx-group', label: 'Labor Type:' },
    { key: 'shifttypename', icon: 'bx bx-group', label: 'Shift Type:' },
    { key: 'hire_date', icon: 'bx bx-calendar', label: 'Date Hired:', format: v => v ? format(new Date(v), 'MMMM d, yyyy') : 'N/A' }
];

const comLocFields = [
    { key: 'site_info.name', icon: 'mdi mdi-office-building', label: 'Company:' },
    { key: 'site_info.regDesc', icon: 'mdi mdi-map-marker-outline', label: 'Region:' },
    { key: 'site_info.provDesc', icon: 'mdi mdi-map-marker-outline', label: 'Province:' },
    { key: 'site_info.citymunDesc', icon: 'mdi mdi-map-marker-outline', label: 'City/Musnisipality:' }
];

async function changePage(page, type) {
    const idacct = edit.value.id;
    await fetchTableData({ page, idacct, type });
}

async function filterDataTable(filter, filterType, type) {
    const idacct = edit.value.id;
    const params = { idacct };
    params[filterType] = filter;
    params['type'] = type;
        
    await fetchTableData(params);
}

const fetchTableData = async (params = {}) => {
    await http.post("api/employee/empOtherDetails", params).then((res) => {
        if(params.type === 'educational_background'){            
            background.value.education = res.data.dataTable;
        }
        
        if(params.type === 'employment_history'){            
            background.value.experience = res.data.dataTable;
        }

        if(params.type === 'trainings_taken'){            
            background.value.training = res.data.dataTable;
        }

        if(params.type === 'exams_taken'){            
            background.value.exams = res.data.dataTable;
        }

        if(params.type === 'awards'){            
            background.value.award = res.data.dataTable;
        }

        if(params.type === 'change_req'){            
            background.value.change_req = res.data.dataTable;
        }
    })
}

const showModal = (type, col) => {
    if(type === 'profileImageModal'){
        $("#profileImageModal").modal("show");
    }

    if (type === 'modalDetails') {
        $("#modalDetails").modal("show");
    }

    if (type === 'changeReqModal') {
        $("#changeReqModal").modal("show");
    }

    if (type === 'changeReqHistModal') {
        $("#changeReqHistModal").modal("show");
    }

    if (type === 'dependentsModal') {
        $("#dependentsModal").modal("show");
    }
}

const profileImage = computed(() => {
  if (selectedFile.value) {
    return URL.createObjectURL(selectedFile.value);
  }
  const profile = edit.value.profile;
  if (!profile || profile.trim() === '') {
    return '/assets/images/profile/default.webp';
  }
  if (profile.startsWith('http://') || profile.startsWith('https://') || profile.startsWith('/') || profile.startsWith('data:')) {
    return profile;
  }
  return `/assets/images/profile/${profile}`;
});

const fileInput = ref(null);

function triggerFileInput() {
    fileInput.value && fileInput.value.click();
}

function onProfileImageChange(event) {
    fileError.value = "";
    const file = event.target.files && event.target.files[0];
    if (file) {
        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        const isAllowedType = allowedTypes.includes(file.type);
        const maxSize = 5 * 1024 * 1024;
        if (!isAllowedType) {
            fileError.value = "Only PNG, JPG, JPEG, or WEBP images are allowed.";
            event.target.value = "";
            return;
        }
        if (file.size > maxSize) {
            fileError.value = "Maximum file size allowed is 5MB.";
            event.target.value = "";
            return;
        }
        selectedFile.value = file;
        showProfileModal.value = false;
    }
}

const handleFileChange = (event) => {
    changereq.file = event.target.files[0];
    if (changereq.file) {
        fileRequiredError.value = false;
    }
};

function addDependent() {
    changereq.children.push({
        name: '',
        birthdate: '',
        age: ''
    })
}

function removeDependent(index) {
    changereq.children.splice(index, 1)
}

function updateAge(child) {
    if (child.birthdate) {
        const birth = new Date(child.birthdate)
        const today = new Date()
        let age = today.getFullYear() - birth.getFullYear()
        const m = today.getMonth() - birth.getMonth()
        if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
        age--
        }
        child.age = age
    }
}

const buildChangePayload = () => {
    const changes = [];

    const fields = [
        "fname", "lname", "mname", "suffix", "nickname", "mstatus",
        "street", "area", "city", "province", "code", "contact_number",
        "phone_number", "fax_number", "email_add", "emer_cont_name",
        "emer_cont_num"
    ];

    fields.forEach(field => {
        if (changereq[field] && changereq[field] !== data.value[field]) {
        changes.push({
            field: field,
            change_request: changereq[field]
        });
        }
    });

    if (changereq.children && changereq.children.length > 0) {
        changes.push({
            field: 'dependents',
            change_request: JSON.stringify(changereq.children)
        });
    }

    return changes;
};

const applyChangeRequest = async () => {
    remarksRequiredError.value = false;
    if (!changereq.remarks || !changereq.remarks.trim()) {
        remarksRequiredError.value = true;
        document.getElementById('remarks').focus();
        return;
    }

    if (!changereq.file) {
        fileRequiredError.value = true;
        fileInput.value && fileInput.value.focus();
        return;
    }

    const changes = buildChangePayload();

    const formData = new FormData();
    formData.append('changes', JSON.stringify(changes));
    formData.append('remarks', changereq.remarks || '');
    if (changereq.file) {
        formData.append('file', changereq.file);
    }

    formData.append('date_approve', new Date().toISOString().slice(0, 10));

    await http.post('api/employee/profileDetails', formData, {
        headers: {"Content-Type": "multipart/form-data"}
    })
    .then((res) => {
        if (res.data.success) {
            $("#changeReqModal").modal("hide");
            toast.add({
                severity: 'success', 
                summary: 'Success', 
                detail: 'Change Request Submitted Successfully', 
                life: 3000
            });

            handleReset();
            getEmployeeProfile();
            
            $("#changeReqModal").modal("hide");
        }
    })
    .catch((error) => {
        const errorMsg = error.original.response.data.message || "Error submitting change request";
        showAlert('warning', 'Warning!', errorMsg);
    });
};

const uploadProfileImage = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  
  formData.append('pic', selectedFile.value);

  await http.post("api/employee/uploadProfileImage", formData).then((res) => {
    showAlert('success', 'Update Image Successful', 'Account profile image updated!');
    
        isSpinner.value = true;
        getEmployeeProfile();
        isEditingProfile.value = false;
        selectedFile.value = null;
    })
};

const saveProfile = () => {
  isUploading.value = true;

  uploadProfileImage();

  $("#profileImageModal").modal("hide");

  setTimeout(() => {
    isUploading.value = false;
    isSaved.value = true;
  }, 2000);
};

const removeProfileImage = async () => {
    isUploading.value = true;

    await http.post("api/employee/uploadProfileImage", { remove: true });

    selectedFile.value = null;
    if (edit.value && edit.value.profile !== undefined) {
        edit.value.profile = "";
    }
    showAlert('success', 'Image Removed', 'Profile image has been removed.');
    getEmployeeProfile();
    $("#profileImageModal").modal("hide");

    isUploading.value = false;
};

onMounted(() => {
    if(!isMobile){
     getEmployeeProfile();   
    }

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['profileImageModal', 'modalDetails', 'changeReqModal', 'changeReqHistModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });

    window.toggleRequestContent = (id, el) => {
        const elem = document.getElementById(id);
        const expanded = elem.classList.toggle('expanded');

        if (expanded) {
        elem.style.maxHeight = 'none';
        el.textContent = 'Show Less';
        } else {
        elem.style.maxHeight = '100px';
        el.textContent = 'Show More';
        }
    };
});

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