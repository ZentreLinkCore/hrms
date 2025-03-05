<style>
    @import '/public/assets/css/employee/tkapp.css';
    .app-loader {
        top: 40% !important;
        left: 25% !important;
        width: 75% !important;
        height: 60% !important;
    }
    .mx-datepicker svg {
        fill: #ccc;
    }
</style>

<template>
    <div class="page-content">
        <Toast />
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Application</li>
            </ol>
        </nav>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sidebarModal">Test</button>        
        <div class="modal fade" id="sidebarModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content" style="border: none;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color:var(--bs-body-color); background: var(--bs-body-bg); border: none; z-index: 1000;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="row inbox-wrapper row-tk">
                        <div class="col-lg-3 col-xxl-3 border-end-lg p-3">
                            <div class="aside-content">
                                <div class="d-flex align-items-center justify-content-between">
                                    <button class="navbar-toggle btn btn-icon border d-block d-lg-none"
                                        data-bs-target=".email-aside-nav" data-bs-toggle="collapse" type="button">
                                        <span class="icon"><i data-feather="chevron-down"></i></span>
                                    </button>
                                    <div class="order-first">
                                        <h4>Application</h4>
                                        <p class="text-secondary">John Lloyd Batican</p>
                                    </div>
                                </div>
                                <div class="my-3 email-aside-nav collapse">
                                    <ul class="nav flex-column">
                                        <li class="nav-item" :class="{ 'active': currentTab === 'cs' }" @click="changeTab('cs')">
                                            <a class="nav-link nav-link-tk d-flex align-items-center" href="#">
                                                <i class="mdi mdi-account-sync icon-lg me-2"></i>
                                                Change Shift
                                            </a>
                                        </li>
                                        <li class="nav-item" :class="{ 'active': currentTab === 'aa' }" @click="changeTab('aa')">
                                            <a class="nav-link nav-link-tk d-flex align-items-center" href="#">
                                                <i class="mdi mdi-account-check icon-lg me-2"></i>
                                                Missed Logs
                                            </a>
                                        </li>
                                        <li class="nav-item" :class="{ 'active': currentTab === 'ot' }" @click="changeTab('ot')">
                                            <a class="nav-link nav-link-tk d-flex align-items-center" href="#">
                                                <i class="mdi mdi-clock-plus icon-lg me-2"></i>
                                                Overtime
                                            </a>
                                        </li>
                                        <li class="nav-item" :class="{ 'active': currentTab === 'obt' }" @click="changeTab('obt')">
                                            <a class="nav-link nav-link-tk d-flex align-items-center" href="#">
                                                <i class="mdi mdi-airplane-clock icon-lg me-2"></i>
                                                OBT
                                            </a>
                                        </li>
                                        <li class="nav-item" :class="{ 'active': currentTab === 'leave' }" @click="changeTab('leave')">
                                            <a class="nav-link nav-link-tk d-flex align-items-center" href="#">
                                                <i class="mdi mdi-layers-plus icon-lg me-2"></i>
                                                Leaves
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9 col-xxl-9 p-2">
                            <div v-if="currentTab === 'cs'">
                                <div v-if="!isNewRequest.cs">
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span>Change Shift</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="text-secondary fs-6 fw-bolder">{{ period }}</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="bx bxs-edit text-secondary icon-lg cursor-pointer" @click.prevent="addNewRequest('cs');">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-none d-md-flex align-items-center flex-wrap">
                                            <div class="input-group">
                                                <input class="form-control" type="text" placeholder="Search...">
                                                <button class="btn btn-icon border bg-transparent" type="button" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-grow-1">
                                            <span class="me-2">{{ appview.from+'-'+appview.to+' of '+appview.total }}</span>
                                            <div class="btn-group">
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                                            </div>
                                        </div>
                                    </div>                                      
                                    <div class="app-list">
                                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'app'" class="app-loader" />
                                        <div class="app-list-item" v-for="(cs, index) in appview.data" :key="index">
                                            <div class="app-list-actions">
                                                <i :class="`${cs.status == 1 ? 'text-success' : cs.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                            </div>
                                            <a href="#" class="app-list-detail">
                                                <div class="content">
                                                    <span class="from">{{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                    <p class="msg">Approver: John Lloyd Batican</p>
                                                </div>
                                                <span class="date">
                                                    {{ format(cs.date, "d MMM") }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.cs = false"></span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-6">Change Shift</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-7 fw-bolder cursor-pointer" @click="submitApplication()">Submit</span>
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <v-date-picker style="width: 100% !important;"
                                                    v-model:value="selectedDate.startDate"
                                                    format="YYYY-MM-DD"
                                                    valueType="format"
                                                    placeholder="Date From"
                                                    inputClass="form-control inline-bottom"
                                                    :disabled-date="disableDate"
                                                />  
                                            </div>
                                            <div class="col-6 mb-3">
                                                <v-date-picker style="width: 100% !important;"
                                                    v-model:value="selectedDate.endDate"
                                                    format="YYYY-MM-DD"
                                                    valueType="format"
                                                    placeholder="Date To"
                                                    inputClass="form-control inline-bottom"
                                                    :disabled-date="disableDate"
                                                />  
                                            </div>
                                            <div class="col-12 mb-3 d-flex justify-content-between">
                                                <button type="button" class="button-cs" @click="resetGeneratedData">Reset</button>
                                                <button type="button" class="button-cs" @click="generateSchedule(selectedDate)">Generate</button>
                                            </div>
                                            <div class="col-12" v-if="showGeneratedData">
                                                <ul class="responsive-table">
                                                    <li class="table-header table-header-cs">
                                                        <div class="col col-date-cs text-center">Date</div>
                                                        <div class="col col-shift-cs text-center">Shift</div>
                                                        <div class="col col-action-cs text-center">Action</div>
                                                    </li>
                                                    <li class="table-row" v-if="isSmallSpinner">
                                                        <div class="loader-container">
                                                            <SmallSpinner :isVisible="isSmallSpinner" style="color: #40e0d0;" />
                                                        </div>
                                                    </li>
                                                    <li class="table-row" v-else v-for="(cs, index) in generated_events" :key="index">
                                                        <div class="col col-date-cs text-center" data-label="Date:"><span class="col-text">{{ cs.start }}</span></div>
                                                        <div class="col col-shift-cs text-center" data-label="Shift:"><span class="col-text">{{ cs.title }}</span></div>
                                                        <div class="col col-action-cs text-center" data-label="Action:">
                                                            <c-select class="w-100"
                                                                v-model="cs.newshift"
                                                                :options="option.shift"
                                                                :placeholder="'Select Shift'"
                                                            />
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-black-50">Remarks</span>
                                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="currentTab === 'aa'">
                                <div v-if="!isNewRequest.aa">
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span>Missed Logs</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="text-secondary fs-6 fw-bolder">{{ period }}</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="bx bxs-edit text-secondary icon-lg cursor-pointer" @click.prevent="addNewRequest('aa');">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-none d-md-flex align-items-center flex-wrap">
                                            <div class="input-group">
                                                <input class="form-control" type="text" placeholder="Search...">
                                                <button class="btn btn-icon border bg-transparent" type="button" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-grow-1">
                                            <span class="me-2">{{ appview.from+'-'+appview.to+' of '+appview.total }}</span>
                                            <div class="btn-group">
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                                            </div>
                                        </div>
                                    </div>                                      
                                    <div class="app-list">
                                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'app'" class="app-loader" />
                                        <div class="app-list-item" v-for="(aa, index) in appview.data" :key="index">
                                            <div class="app-list-actions">
                                                <i :class="`${aa.status == 1 ? 'text-success' : aa.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                            </div>
                                            <a href="#" class="app-list-detail">
                                                <div class="content">
                                                    <span class="from">{{ aa.status == 1 ? 'Approved' : aa.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                    <p class="msg">Approver: John Lloyd Batican</p>
                                                </div>
                                                <span class="date">
                                                    {{ format(aa.date, "d MMM") }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.aa = false"></span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-6">Attendance Adjustment</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-7 fw-bolder cursor-pointer" @click="submitApplication()">Submit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="currentTab === 'ot'">
                                <div v-if="!isNewRequest.ot">
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span>Overtime</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="text-secondary fs-6 fw-bolder">{{ period }}</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="bx bxs-edit text-secondary icon-lg cursor-pointer" @click.prevent="addNewRequest('ot');">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-none d-md-flex align-items-center flex-wrap">
                                            <div class="input-group">
                                                <input class="form-control" type="text" placeholder="Search...">
                                                <button class="btn btn-icon border bg-transparent" type="button" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-grow-1">
                                            <span class="me-2">{{ appview.from+'-'+appview.to+' of '+appview.total }}</span>
                                            <div class="btn-group">
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                                            </div>
                                        </div>
                                    </div>                                      
                                    <div class="app-list">
                                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'app'" class="app-loader" />
                                        <div class="app-list-item" v-for="(ot, index) in appview.data" :key="index">
                                            <div class="app-list-actions">
                                                <i :class="`${ot.status == 1 ? 'text-success' : ot.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                            </div>
                                            <a href="#" class="app-list-detail">
                                                <div class="content">
                                                    <span class="from">{{ ot.status == 1 ? 'Approved' : ot.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                    <p class="msg">Approver: John Lloyd Batican</p>
                                                </div>
                                                <span class="date">
                                                    {{ format(ot.date, "d MMM") }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.ot = false"></span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-6">Overtime</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-7 fw-bolder cursor-pointer" @click="submitApplication()">Submit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="currentTab === 'obt'">
                                <div v-if="!isNewRequest.obt">
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span>Official Business Trip</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="text-secondary fs-6 fw-bolder">{{ period }}</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="bx bxs-edit text-secondary icon-lg cursor-pointer" @click.prevent="addNewRequest('obt');">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-none d-md-flex align-items-center flex-wrap">
                                            <div class="input-group">
                                                <input class="form-control" type="text" placeholder="Search...">
                                                <button class="btn btn-icon border bg-transparent" type="button" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-grow-1">
                                            <span class="me-2">{{ appview.from+'-'+appview.to+' of '+appview.total }}</span>
                                            <div class="btn-group">
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                                            </div>
                                        </div>
                                    </div>                                      
                                    <div class="app-list">
                                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'app'" class="app-loader" />
                                        <div class="app-list-item" v-for="(obt, index) in appview.data" :key="index">
                                            <div class="app-list-actions">
                                                <i :class="`${obt.status == 1 ? 'text-success' : obt.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                            </div>
                                            <a href="#" class="app-list-detail">
                                                <div class="content">
                                                    <span class="from">{{ obt.status == 1 ? 'Approved' : obt.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                    <p class="msg">Approver: John Lloyd Batican</p>
                                                </div>
                                                <span class="date">
                                                    {{ format(obt.date, "d MMM") }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.obt = false"></span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-6">Official Business Trip</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-7 fw-bolder cursor-pointer" @click="submitApplication()">Submit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="currentTab === 'leave'">
                                <div v-if="!isNewRequest.leave">
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span>Leaves</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="text-secondary fs-6 fw-bolder">{{ period }}</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="bx bxs-edit text-secondary icon-lg cursor-pointer" @click.prevent="addNewRequest('leave');">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="d-none d-md-flex align-items-center flex-wrap">
                                            <div class="input-group">
                                                <input class="form-control" type="text" placeholder="Search...">
                                                <button class="btn btn-icon border bg-transparent" type="button" id="button-search-addon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-grow-1">
                                            <span class="me-2">{{ appview.from+'-'+appview.to+' of '+appview.total }}</span>
                                            <div class="btn-group">
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                                                <button class="btn btn-outline-secondary btn-icon" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                                            </div>
                                        </div>
                                    </div>                                      
                                    <div class="app-list">
                                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'app'" class="app-loader" />
                                        <div class="app-list-item" v-for="(leave, index) in appview.data" :key="index">
                                            <div class="app-list-actions">
                                                <i :class="`${leave.status == 1 ? 'text-success' : leave.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                            </div>
                                            <a href="#" class="app-list-detail">
                                                <div class="content">
                                                    <span class="from">{{ leave.status == 1 ? 'Approved' : leave.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                    <p class="msg">Approver: John Lloyd Batican</p>
                                                </div>
                                                <span class="date">
                                                    {{ format(leave.date, "d MMM") }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                        <div class="d-flex align-items-center">
                                            <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.leave = false"></span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-6">Leaves</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-7 fw-bolder cursor-pointer" @click="submitApplication()">Submit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="row spacing">
            <div class="col-xl-3 mb-3 order-2 order-md-1">
                <div class="card">
                    <div class="card-body">
                        <div class="calendar_plan">
                            <div class="cl_plan">
                                <div class="cl_title">Cutoff Period</div>
                                <div class="cl_copy">{{ period }}</div>
                            </div>
                        </div>
                        <div class="calendar_events mb-3">
                            <p class="ce_title mb-3">Applications Status</p>
                            
                            <div class="accordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingCS">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCS" aria-expanded="true" aria-controls="collapseCS">
                                            Change Shift
                                        </button>
                                    </h2>
                                    <div id="collapseCS" class="accordion-collapse collapse" aria-labelledby="headingOBT" data-bs-parent="#FaqAccordion" style="">
                                        <div class="accordion-body">
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Pending</span>
                                                <span class="badge bg-warning fw-bolder">{{ app_stat.cshift?.pending ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Approved</span>
                                                <span class="badge bg-success fw-bolder">{{ app_stat.cshift?.approved ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                <span>Declined</span>
                                                <span class="badge bg-danger fw-bolder">{{ app_stat.cshift?.declined ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Total</span>
                                                <span class="badge bg-secondary fw-bolder">{{ app_stat.cshift?.total ?? 0 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingAA">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAA" aria-expanded="true" aria-controls="collapseAA">
                                            Attendance Adjustment
                                        </button>
                                    </h2>
                                    <div id="collapseAA" class="accordion-collapse collapse" aria-labelledby="headingOBT" data-bs-parent="#FaqAccordion" style="">
                                        <div class="accordion-body">
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Pending</span>
                                                <span class="badge bg-warning fw-bolder">{{ app_stat.adjustment?.pending ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Approved</span>
                                                <span class="badge bg-success fw-bolder">{{ app_stat.adjustment?.approved ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                <span>Declined</span>
                                                <span class="badge bg-danger fw-bolder">{{ app_stat.adjustment?.declined ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Total</span>
                                                <span class="badge bg-secondary fw-bolder">{{ app_stat.adjustment?.total ?? 0 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOT">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOT" aria-expanded="true" aria-controls="collapseOT">
                                            Overtime
                                        </button>
                                    </h2>
                                    <div id="collapseOT" class="accordion-collapse collapse" aria-labelledby="headingOBT" data-bs-parent="#FaqAccordion" style="">
                                        <div class="accordion-body">
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Pending</span>
                                                <span class="badge bg-warning fw-bolder">{{ app_stat.overtime?.pending ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Approved</span>
                                                <span class="badge bg-success fw-bolder">{{ app_stat.overtime?.approved ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                <span>Declined</span>
                                                <span class="badge bg-danger fw-bolder">{{ app_stat.overtime?.declined ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Total</span>
                                                <span class="badge bg-secondary fw-bolder">{{ app_stat.overtime?.total ?? 0 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOBT">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOBT" aria-expanded="true" aria-controls="collapseOBT">
                                            Official Business Trip
                                        </button>
                                    </h2>
                                    <div id="collapseOBT" class="accordion-collapse collapse" aria-labelledby="headingOBT" data-bs-parent="#FaqAccordion" style="">
                                        <div class="accordion-body">
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Pending</span>
                                                <span class="badge bg-warning fw-bolder">{{ app_stat.obtrip?.pending ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Approved</span>
                                                <span class="badge bg-success fw-bolder">{{ app_stat.obtrip?.approved ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                <span>Declined</span>
                                                <span class="badge bg-danger fw-bolder">{{ app_stat.obtrip?.declined ?? 0 }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Total</span>
                                                <span class="badge bg-secondary fw-bolder">{{ app_stat.obtrip?.total ?? 0 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="calendar_events">
                            <p class="ce_title mb-3" v-if="available_leaves.length > 0">Available Leaves</p>
                            <div class="accordion">
                                <div class="accordion-item" v-for="(leave, index) in available_leaves" :key="index">
                                    <h2 class="accordion-header" :id="`heading${index}`">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="`#collapse${index}`" aria-expanded="true" :aria-controls="`collapse${index}`">
                                            {{ leave.leavetype }}
                                        </button>
                                    </h2>
                                    <div :id="`collapse${index}`" class="accordion-collapse collapse" :aria-labelledby="`heading${index}`" data-bs-parent="#FaqAccordion" style="">
                                        <div class="accordion-body">
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Pending for Approval</span>
                                                <span class="badge bg-warning fw-bolder">{{ leave.pending }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Used Leaves</span>
                                                <span class="badge bg-success fw-bolder">{{ leave.used }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                <span>Leave Balanced</span>
                                                <span class="badge bg-primary fw-bolder">{{ leave.balance }}</span>
                                            </div>
                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                <span>Total</span>
                                                <span class="badge bg-secondary fw-bolder">{{ leave.entitle }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="card">
                    <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'calendar'" />
                    <div class="card-body">
                        <!-- Full Calendar -->
                        <FullCalendar :options="calendarOptions" ref="calendarRef"/>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="changeShiftModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header">
                        <h5 class="modal-title">Apply Change Shift</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-12 mb-3 d-flex justify-content-between">
                                <button type="button" class="button-cs" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-cs" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">
                                <ul class="responsive-table">
                                    <li class="table-header table-header-cs">
                                        <div class="col col-date-cs text-center">Date</div>
                                        <div class="col col-shift-cs text-center">Shift</div>
                                        <div class="col col-action-cs text-center">Action</div>
                                    </li>
                                    <li class="table-row" v-if="isSmallSpinner">
                                        <div class="loader-container">
                                            <SmallSpinner :isVisible="isSmallSpinner" style="color: #40e0d0;" />
                                        </div>
                                    </li>
                                    <li class="table-row" v-else v-for="(cs, index) in generated_events" :key="index">
                                        <div class="col col-date-cs text-center" data-label="Date:"><span class="col-text">{{ cs.start }}</span></div>
                                        <div class="col col-shift-cs text-center" data-label="Shift:"><span class="col-text">{{ cs.title }}</span></div>
                                        <div class="col col-action-cs text-center" data-label="Action:">
                                            <c-select class="w-100"
                                                v-model="cs.newshift"
                                                :options="option.shift"
                                                :placeholder="'Select Shift'"
                                            />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between w-100">
                        <button type="button" class="button-submit" @click="backApplication">Back</button>
                        <button type="button" class="button-submit" :disabled="isSubmitDisabled" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="attendanceAdjustmentModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border: 3px solid #8a2be2;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #8a2be2; border: 3px solid #8a2be2;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header" style="background-color: #8a2be2;">
                        <h5 class="modal-title">Apply Attendance Adjustment</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-12 mb-3 d-flex justify-content-between">
                                <button type="button" class="button-aa" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-aa" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">

                                <ul class="responsive-table">
                                    <li class="table-header table-header-aa">
                                        <div class="col col-date-aa text-center">Date</div>
                                        <div class="col col-shift-aa text-center">Shift</div>
                                        <div class="col col-time-aa text-center">In</div>
                                        <div class="col col-time-aa text-center">Out</div>
                                        <div class="col text-center">Hours</div>
                                    </li>
                                    <li class="table-row" v-if="isSmallSpinner">
                                        <div class="loader-container">
                                            <SmallSpinner :isVisible="isSmallSpinner" style="color: #8a2be2;" />
                                        </div>
                                    </li>
                                    <li class="table-row" v-else v-for="(aa, index) in generated_events" :key="index">
                                        <div class="col col-date-aa text-center" data-label="Date:"><span class="col-text">{{ aa.start }}</span></div>
                                        <div class="col col-shift-aa text-center" data-label="Shift:"><span class="col-text">{{ aa.title }}</span></div>
                                        <div class="col col-time-aa text-center" data-label="In:">
                                            <v-date-picker style="width: 100% !important;"
                                                v-model:value="aa.timein"
                                                format="hh:mm a"
                                                value-type="format"
                                                type="time"
                                                placeholder="time in"
                                                inputClass="form-control inline-bottom font-size-aa"
                                            />
                                        </div>
                                        <div class="col col-time-aa text-center" data-label="Out:">
                                            <v-date-picker style="width: 100% !important;"
                                                v-model:value="aa.timeout"
                                                    format="hh:mm a"
                                                    value-type="format"
                                                    type="time"
                                                    placeholder="time out"
                                                    inputClass="form-control inline-bottom font-size-aa"
                                                />
                                        </div>
                                        <div class="col text-center" data-label="Hours:"><span class="col-text">{{ calculateHours(aa.break, aa.timein, aa.timeout) }}</span></div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <span class="text-black-50">File</span>
                                    <input class="form-control" 
                                        type="file" id="formFile" ref="fileInput"
                                        style="background-color: #fff; border: 1px solid #e9ecef; color: #000;"
                                        accept="image/*,application/pdf"
                                        @change="handleFileChange">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between w-100" style="background-color: #8a2be2;">
                        <button type="button" class="button-submit" @click="backApplication">Back</button>
                        <button type="button" class="button-submit" :disabled="isSubmitDisabled" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="overtimeModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border: 3px solid #8d6e63;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #8d6e63; border: 3px solid #8d6e63;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header" style="background-color: #8d6e63;">
                        <h5 class="modal-title">Apply Overtime</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                    disabled
                                />  
                            </div>
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-12 mb-3 d-flex justify-content-between">
                                <button type="button" class="button-ot" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-ot" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">

                                <ul class="responsive-table">
                                    <li class="table-header table-header-ot">
                                        <div class="col text-center">Shift</div>
                                        <div class="col text-center">Start Time</div>
                                        <div class="col text-center">End Time</div>
                                        <div class="col text-center">Planhours</div>
                                    </li>
                                    <li class="table-row" v-if="isSmallSpinner">
                                        <div class="loader-container">
                                            <SmallSpinner :isVisible="isSmallSpinner" style="color: #8d6e63;" />
                                        </div>
                                    </li>
                                    <li class="table-row" v-else>
                                        <div class="col text-center" data-label="Shift:">{{ generated_events.title }}</div>
                                        <div class="col text-center" data-label="Start Time:">
                                            <input type="time" v-model="generated_events.stime" class="form-control inline-bottom font-size-aa" disabled/>
                                        </div>
                                        <div class="col text-center" data-label="End Time:">
                                            <input type="time" v-model="generated_events.etime" class="form-control inline-bottom font-size-aa"/>
                                        </div>
                                        <div class="col text-center" data-label="Planhours:"><span class="col-text">{{ planhrs }} hrs</span></div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between w-100" style="background-color: #8d6e63;">
                        <button type="button" class="button-submit" @click="backApplication">Back</button>
                        <button type="button" class="button-submit" :disabled="isSubmitDisabled" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="obtModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border: 3px solid #00bbf0;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #00bbf0; border: 3px solid #00bbf0;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header" style="background-color: #00bbf0;">
                        <h5 class="modal-title">Apply Official Business Trip</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-12 mb-3 d-flex justify-content-between">
                                <button type="button" class="button-obt" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-obt" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">

                                <ul class="responsive-table">
                                    <li class="table-header table-header-obt">
                                        <div class="col col-date-aa text-center">Date</div>
                                        <div class="col col-shift-aa text-center">Shift</div>
                                        <div class="col col-hrs-obt text-center">Hours</div>
                                        <div class="col col-action-obt text-center">Action</div>
                                        <div class="col text-center">Start Time</div>
                                        <div class="col text-center">End Time</div>
                                    </li>
                                    <li class="table-row" v-if="isSmallSpinner">
                                        <div class="loader-container">
                                            <SmallSpinner :isVisible="isSmallSpinner" style="color: #00bbf0;" />
                                        </div>
                                    </li>
                                    <li class="table-row" v-else v-for="(obt, index) in generated_events" :key="index">
                                        <div class="col col-date-aa text-center" data-label="Date:"><span class="col-text">{{ obt.start }}</span></div>
                                        <div class="col col-shift-aa text-center" data-label="Shift:"><span class="col-text">{{ obt.title }}</span></div>
                                        <div class="col col-hrs-obt text-center" data-label="Hours:"><span class="col-text">{{ obt.reghrs }}</span></div>
                                        <div class="col col-action-obt text-center" data-label="Action:">
                                            <c-select class="w-100"
                                                v-model="obt.period"
                                                :options="[
                                                    {value:1, label:'Whole'},
                                                    {value:2, label:'1st Half'},
                                                    {value:3, label:'2nd Half'}
                                                ]"
                                                :placeholder="'Select Period'"
                                                @change="changePeriod(obt, 'obt')"
                                            />
                                        </div>
                                        <div class="col text-center" data-label="Start Time:"><span class="col-text">{{ obt.stime }}</span></div>
                                        <div class="col text-center" data-label="End Time:"><span class="col-text">{{ obt.ftime }}</span></div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-black-50">OBT Type</span>
                                <c-select class="w-100"
                                    v-model="generated_events.type"
                                    :options="['Convension','Exhibitions','Meeting','Out of Town','Out of Country','Product Expo','Seminar','Training','Others']"
                                    :placeholder="'Select Type'"
                                />
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between w-100" style="background-color: #00bbf0;">
                        <button type="button" class="button-submit" @click="backApplication">Back</button>
                        <button type="button" class="button-submit" :disabled="isSubmitDisabled" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="leaveModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" :style="`border: 3px solid ${leaveinfo.color}`">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" :style="`color: ${leaveinfo.color}; border: 3px solid ${leaveinfo.color};`">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-header" :style="`background-color: ${leaveinfo.color}`">
                        <h5 class="modal-title">Apply {{ leaveinfo.title }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date From"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-6 mb-3">
                                <v-date-picker style="width: 100% !important;"
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Date To"
                                    inputClass="form-control inline-bottom"
                                    :disabled-date="disableDate"
                                />  
                            </div>
                            <div class="col-12 mb-3 d-flex justify-content-between">
                                <button type="button" class="button-leave" @click="resetGeneratedData">Reset</button>
                                <button type="button" class="button-leave" @click="generateSchedule(selectedDate)">Generate</button>
                            </div>
                            <div class="col-12" v-if="showGeneratedData">

                                <ul class="responsive-table">
                                    <li class="table-header table-header-leave" :style="{'--leavebg-color': leaveinfo.color}">
                                        <div class="col text-center">Date</div>
                                        <div class="col text-center">Shift</div>
                                        <div class="col text-center">Days</div>
                                        <div class="col text-center">Action</div>
                                    </li>
                                    <li class="table-row" v-if="isSmallSpinner">
                                        <div class="loader-container">
                                            <SmallSpinner :isVisible="isSmallSpinner" :style="`color: ${leaveinfo.color}`" />
                                        </div>
                                    </li>
                                    <li class="table-row" v-else v-for="(leave, index) in generated_events" :key="index">
                                        <div class="col text-center" data-label="Date:"><span class="col-text">{{ leave.start }}</span></div>
                                        <div class="col text-center" data-label="Shift:"><span class="col-text">{{ leave.title }}</span></div>
                                        <div class="col text-center" data-label="Days:"><span class="col-text">{{ leave.days }}</span></div>
                                        <div class="col text-center" data-label="Action:">
                                            <c-select class="w-100"
                                             v-model="leave.period"
                                                :options="[
                                                    {value:1, label:'Whole'},
                                                    {value:2, label:'1st Half'},
                                                    {value:3, label:'2nd Half'}
                                                ]"
                                                :placeholder="'Select Period'"
                                                @change="changePeriod(leave, 'leave')"
                                            />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-black-50">Remarks</span>
                                <textarea class="form-control" v-model="generated_events.remarks" style="background-color: #fff; border-color: #7987a166; color: #00000080;" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <span class="text-black-50">File</span>
                                    <input class="form-control" 
                                        type="file" id="formFile" ref="fileInput"
                                        style="background-color: #fff; border: 1px solid #e9ecef; color: #000;"
                                        accept="image/*,application/pdf"
                                        @change="handleFileChange">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between w-100" :style="`background-color: ${leaveinfo.color};`">
                        <button type="button" class="button-submit" @click="backApplication">Back</button>
                        <button type="button" class="button-submit" :disabled="isSubmitDisabled" @click="submitApplication()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="cancelEventsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content" style="border: 3px solid #33528d;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #33528d; border: 3px solid #33528d;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-body" style="background-color: #33528d;">
                        <div v-if="!viewApp">
                            <div class="box-content left">
                                <div class="icon-document">
                                    <i class="mdi mdi-file-document-edit"></i>
                                </div>
                                <h4 class="title mb-3">View File Application</h4>
                                <button type="button" class="button-submit" @click="viewApp = true">View</button>
                            </div>
                            <div class="box-content right" style="border-left: 4px dashed #dcdcdc;">
                                <div class="icon-document">
                                    <i class="mdi mdi-file-cancel"></i>
                                </div>
                                <h4 class="title mb-3">Cancel File Application</h4>
                                <button type="button" class="button-submit" @click="cancelApplication">Cancel</button>
                            </div>
                        </div>
                        <div v-else>
                            <div class="header-wrapper">
                                <span class="icon-lg mdi mdi-arrow-left arrow-icon cursor-pointer" @click="viewApp = false"></span>
                                <h3 class="title">{{ eventDetails.title }}</h3>
                            </div>

                            <div class="mt-3">
                                <div class="ms-1 nav-item-leave">
                                    <p class="text-muted fw-medium mb-2">Docnumber: {{ eventDetails.docnumber }}</p>
                                    <p class="text-muted fw-medium mb-2" v-if="eventDetails.type != 'ot'">Date: {{ eventDetails.date }}</p>
                                    <p class="text-muted fw-medium mb-2" v-if="eventDetails.newshift">Shift: {{ eventDetails.newshift }}</p>
                                    <p class="text-muted fw-medium mb-2">Remarks: {{ eventDetails.remarks }}</p>
                                    <p class="text-muted fw-medium mb-2">Status: {{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                    <p class="text-muted fw-medium mb-2">Approver: John Lloyd</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="applicationModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content" style="border: 3px solid #33528d;">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #33528d; border: 3px solid #33528d;">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="modal-body" style="background-color: #33528d;">
                        <div v-if="!viewApp">
                            <div class="header-wrapper mb-3">
                                <h3 class="title">Filing Application</h3>
                            </div>
                            <div class="container">
                                <div class="row">
                                    <div :class="`${app.class} mb-3`" v-for="(app, index) in applications" :key="index">
                                        <div :class="`card box-application ${app.params}`" @click="showApplication(app.params)">
                                            <div class="card-body d-flex justify-content-center p-0">
                                                <div class="text-center">
                                                    <div class="icon-document">
                                                        <i :class="`mdi ${app.icon} display-4`" :style="`color: ${app.color}`"></i>
                                                    </div>
                                                    <h4 class="title mb-3" v-html="app.text"></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="fade-in">
                            <div class="header-wrapper">
                                <span class="icon-lg mdi mdi-arrow-left arrow-icon cursor-pointer" @click="viewApp = false"></span>
                                <h3 class="title">Select Leave</h3>
                            </div>
                            <div class="mt-3">
                                <ul class="nav flex-column">
                                    <li class="nav-item-leave" v-for="(leave, index) in available_leaves" 
                                        :key="index" 
                                        :style="{color: '#fff', '--hover-color': leave.color}"
                                        @click="showLeaveApp(leave)">
                                        <a class="nav-link d-flex align-items-center hover-effect" href="#">
                                            {{ leave.leavetype }}
                                            <span class="badge bg-secondary fw-bolder ms-auto">{{ leave.balance }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, reactive } from "vue";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin from "@fullcalendar/interaction";
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import { useToast } from "primevue/usetoast";
import { format, parseISO } from 'date-fns';

const toast = useToast();
const isLoading = ref(false);
const isLoadingFormSetup = ref(null);
const leaveinfo = ref({});

const applications = ref([
    { id:'1', text: "Change <br> Shift", class: 'col-md-6', params: 'cs', icon: 'mdi-account-sync', color: '#40e0d0'},
    { id:'2', text: "Attendance Adjustment", class: 'col-md-6', params: 'aa', icon: 'mdi-account-check', color: '#8a2be2'},
    { id:'3', text: "Overtime", class: 'col-md-6', params: 'ot', icon: 'mdi-clock-plus', color: '#6571ff'},
    { id:'4', text: "OBT", class: 'col-md-6', params: 'obt', icon: 'mdi-airplane-clock', color: '#00bbf0'},
    { id:'6', text: "Leaves", class: 'col-md-12', params: 'leave', icon: 'mdi-layers-plus', color: '#fbbc06'},
]);

const currentTab = ref('cs');
const changeTab = (tab) => {
    currentTab.value = tab;
    viewApplication(eventsInfo.value);
}
const isNewRequest = ref({
    cs: false,
    aa: false,
    ot: false,
    obt: false,
    leave: false
});
const addNewRequest = (type) => {
    generated_events.value = {};
    isNewRequest.value[type] = true;
}

const selectedApplication = ref();
const calendarEvents = ref({});
const applicationEvents = ref([]);
const option = ref([]);
const app_stat = ref({});
const available_leaves = ref({});
const cutoff_period = ref({});
const period = ref('');
const getShiftSchedule = async () => {
    isLoading.value = true;
    isLoadingFormSetup.value = 'calendar';
    
    await axios.get("api/employee/shift_schedule").then((res) => {
        calendarEvents.value = res.data.schedule;
        applicationEvents.value = res.data.application;
        option.value = res.data.options;
        app_stat.value = res.data.app_stat;
        available_leaves.value = res.data.leaves;
        cutoff_period.value = res.data.cutoff_period;

        let formattedPeriod = cutoff_period.value.period_start + ' - ' + cutoff_period.value.period_end;
        const [startDate, endDate] = formattedPeriod.split(' - ').map(parseISO);

        const getFormattedDate = (date) => format(date, "MMM d, yyyy");
        period.value = `${getFormattedDate(startDate)} to ${getFormattedDate(endDate)}`;
        
        calendarOptions.value.eventSources = [
            { events: calendarEvents.value },
            { events: applicationEvents.value }
        ];
        isLoading.value = false;
    });
}

const selectedDate = ref({
    startDate: null,
    endDate: null
});
const eventDetails = ref({});
const calendarRef = ref(null);
const viewApp = ref(false);
const eventsInfo = ref({});
const calendarOptions = ref({
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: "dayGridMonth",
    editable: true,
    droppable: true,
    selectable: true,
    selectMirror: true,
    selectLongPressDelay: 0,
    eventLongPressDelay: 0,
    longPressDelay: 0,
    headerToolbar: {
        left: "title",
        right: "prev,today,next",
    },
    dayMaxEvents: 3,
    events: [],
    eventSources: [],
    eventOrder: (a, b) => {
        const isCalendarEventA = a.extendedProps && a.extendedProps.isApplication !== true;
        const isCalendarEventB = b.extendedProps && b.extendedProps.isApplication !== true;

        if (isCalendarEventA && !isCalendarEventB) {
            return -1;
        }

        if (!isCalendarEventA && isCalendarEventB) {
            return 1;
        }
        
        return a.start - b.start;
    },
    eventResize(info) {
        const startDate = info.event.start;
        const endDate = info.event.end;
        
        if (endDate && startDate.toDateString() !== endDate.toDateString()) {
            info.revert();
        }
    },
    eventContent(arg) {
        if (arg.event.extendedProps && arg.event.extendedProps.icon) {
            const icon = arg.event.extendedProps.icon;
            return { html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>`};
        }
        return { html: `<div class="fc-event-title fc-sticky">${arg.event.title}</div>` };
    },
    eventClick(info) {
        const event = info.event;
        if (event.extendedProps && event.extendedProps.isApplication && event.extendedProps.status === 0) {
            viewApp.value = false;
            const popover = document.querySelector('.fc-theme-standard .fc-popover');
            if (popover) {
                popover.style.display = 'none';
            }
            eventDetails.value = {
                'id': event.extendedProps.id,
                'docnumber': event.extendedProps.docnumber,
                'date': event.startStr,
                'title': event.title,
                'remarks': event.extendedProps.remarks,
                'status': event.extendedProps.status,
                'type': event.extendedProps.type,
            };
            
            if(event.extendedProps.type == 'cs'){
                eventDetails.value.newshift = event.extendedProps.newshift;
            };
            
            $('#cancelEventsModal').modal('show');
        }
    },
    select(info){
        
        if(cutoff_period.value.period_start > info.startStr && cutoff_period.value.status === 0){
            toast.add({ 
                severity: 'warn', 
                summary: 'Warning', 
                detail: 'Filing is not allowed as the cutoff period has already been closed.', 
                life: 3000 
            });
            return;
        }
        
        viewApplication(info);
        // $('#applicationModal').modal('show');
        viewApp.value = false;
        eventsInfo.value = info;
    },
    eventMouseEnter(info) {
        const tooltip = document.createElement("div");
        tooltip.id = "event-tooltip";
        tooltip.style.position = "absolute";
        tooltip.style.background = "rgba(0, 0, 0, 0.8)";
        tooltip.style.color = "#fff";
        tooltip.style.padding = "10px";
        tooltip.style.borderRadius = "8px";
        tooltip.style.fontSize = "14px";
        tooltip.style.boxShadow = "0 4px 8px rgba(0, 0, 0, 0.2)";
        tooltip.style.pointerEvents = "none";
        tooltip.style.zIndex = 1000;
        tooltip.innerHTML = `
            <div style="text-align: left;">
                <strong>${info.event.title}</strong>
                <div style="margin-top: 5px;">
                    ${info.event.extendedProps.h_flag == 1 ? `<span style="opacity: 0.8;"></span> ${info.event.extendedProps.description}<br>` : ''}
                </div>
            </div>
        `;
        document.body.appendChild(tooltip);

        const eventEl = info.el.getBoundingClientRect();
        tooltip.style.top = `${eventEl.top + window.scrollY + 20}px`;
        tooltip.style.left = `${eventEl.left + window.scrollX + 10}px`;

        info.el.addEventListener("mouseleave", () => {
            const tooltip = document.getElementById("event-tooltip");
            if (tooltip) tooltip.remove();
        });
    },
    eventReceive(eventInfo) {
        calendarEvents.value.push({
            title: eventInfo.event.title,
            start: eventInfo.event.start,
        });
    },
    eventDrop(info) {
        info.revert();
    },
});

const appview = ref([]);
const viewApplication = (info) => {
    generated_events.value = {};
    isNewRequest.value[currentTab.value] = false;
    showGeneratedData.value = false;
    
    $('#sidebarModal').modal('show');
    
    const params = {
        'cutoff' : cutoff_period.value,
        'type' : currentTab.value,
    }
    
    const startDate = new Date(info.startStr);
    const endDate = new Date(info.end);

    selectedDate.value = { 
        startDate: startDate.toISOString().split("T")[0],
        endDate: endDate.toISOString().split("T")[0]
    };
    
    isLoading.value = true;
    isLoadingFormSetup.value = 'app';
    axios.post("api/employee/view_application", params).then((res) => {
        appview.value = res.data;
        isLoading.value = false;
    });
}

const disableDate = (date) => {
    if(selectedApplication.value == 'ot') {
        if (!selectedDate.value.startDate) return true;

        const startDate = new Date(selectedDate.value.startDate);
        startDate.setHours(0, 0, 0, 0);

        const currentDate = new Date(date);
        currentDate.setHours(0, 0, 0, 0);
        
        const diffInTime = currentDate.getTime() - startDate.getTime();
        const diffInDays = diffInTime / (1000 * 3600 * 24);

        return diffInDays < 0 || diffInDays > 1;
    } else { 
        const cutoffDate = new Date(cutoff_period.value.period_start);
        cutoffDate.setDate(cutoffDate.getDate() - 1);

        const currentDate = new Date(date);
        return currentDate <= cutoffDate;
    }
}

const showGeneratedData = ref(false);
const generated_events = ref({});
const isSmallSpinner = ref(false);
const generateSchedule = async (date) => {
    showGeneratedData.value = true;
    isSmallSpinner.value = true;

    const params = {
        'type' : currentTab.value,
        'date' : date,
    }

    await axios.post("api/employee/generate_schedule", params).then((res) => {
        generated_events.value = res.data.generated_events;
        isSmallSpinner.value = false;
        if(selectedApplication.value == 'obt'){
            generated_events.value.forEach((obt) => {
                obt.period = 1;
                obt.origstime = obt.stime;
                obt.origftime = obt.ftime;
                obt.origreghrs = obt.reghrs;
            });
        }
        if(selectedApplication.value == 'ot'){
            generated_events.value = res.data.generated_events;
        }
        if(selectedApplication.value == 'leave'){
            generated_events.value.forEach((leave) => {
                leave.period = 1;
                leave.origreghrs = leave.reghrs;
                leave.origdays = leave.days;
                leave.origstime = leave.stime;
                leave.origetime = leave.etime;
            });
        }
    });
}

const planhrs = computed(() => {
    if (!generated_events.value.stime || !generated_events.value.etime) {
    return 0;
    }
    
    const [startHours, startMinutes] = generated_events.value.stime.split(":").map(Number);
    const [endHours, endMinutes] = generated_events.value.etime.split(":").map(Number);

    const startDate = new Date(0, 0, 0, startHours, startMinutes, 0);
    const endDate = new Date(0, 0, 0, endHours, endMinutes, 0);
    
    const diff = endDate - startDate;

    if (diff < 0) {
        return 0;
    }
    
    const diffHours = Math.floor(diff / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

    return diffHours;
});

const resetGeneratedData = () => {
    showGeneratedData.value = false;
}

const selectedFile = ref(null);
const fileInput = ref(null);
const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        selectedFile.value = file;
    }
}

const isSubmitDisabled = computed(() => {
    if(selectedApplication.value == 'cs'){
        return !generated_events.value.length || !generated_events.value.remarks ||
        generated_events.value.some(cs => !cs.newshift);
    }
    if(selectedApplication.value == 'aa'){
        return !generated_events.value.length || !generated_events.value.remarks ||
            generated_events.value.some(aa => !aa.timein || !aa.timeout);   
    }
    if(selectedApplication.value == 'ot'){
        return !generated_events.value || !generated_events.value.remarks;   
    }
    if(selectedApplication.value == 'obt'){
        return !generated_events.value.length || !generated_events.value.remarks || 
            !generated_events.value.type || generated_events.value.some(obt => !obt.period);   
    }
    if(selectedApplication.value == 'leave'){
        return !generated_events.value.length || !generated_events.value.remarks;   
    }
});

const submitApplication = () => {
    $('#sidebarModal').modal('hide');
    isLoading.value = true;
    isLoadingFormSetup.value = 'calendar';
    const additional = {
        'type' : currentTab.value,
        'remarks' : generated_events.value.remarks,
    };
    
    if(currentTab.value == 'aa') {
        generated_events.value.forEach((aa) => {
            aa.hrs = calculateHours(aa.break, aa.timein, aa.timeout);
        });
    }
    
    if(currentTab.value == 'ot') {
        generated_events.value.planhrs = planhrs.value;
    }
    
    if(currentTab.value == 'obt'){
        additional['obt_type'] = generated_events.value.type;
    }

    if(currentTab.value == 'leave') {
        generated_events.value.forEach((leave) => {
            leave.idleave = leaveinfo.value.idleave;
        });
    }

    const params = {
        'additional' : additional,
        'data' : generated_events.value,
        'file' : selectedFile.value,
    }
    
    axios.post("api/employee/submit_application", params).then((res) => {
        getShiftSchedule().then(() => {
            isLoading.value = false;
            toast.add({ 
                severity: 'success', 
                summary: 'Success Message', 
                detail: res.data.message, 
                life: 3000 
            });
        });
    }).catch((e) => {
        isLoading.value = false;
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: e.original.response.data.message, 
            life: 3000 
        });
    });
}

const calculateHours = (breakDuration, timein, timeout) => {
    if (!timein || !timeout) return "0.00";

    const parseTime = (time) => {
        const [hour, minute, period] = time.match(/(\d+):(\d+)\s*(AM|PM)/i).slice(1);
        let hours = parseInt(hour, 10);
        if (period.toUpperCase() === "PM" && hours !== 12) hours += 12;
        if (period.toUpperCase() === "AM" && hours === 12) hours = 0;
        return { hours, minutes: parseInt(minute, 10) };
    };

    const timeIn = parseTime(timein);
    const timeOut = parseTime(timeout);

    // Convert to minutes
    const timeInMinutes = timeIn.hours * 60 + timeIn.minutes;
    const timeOutMinutes = timeOut.hours * 60 + timeOut.minutes;

    // Calculate duration in minutes
    let totalMinutes = timeOutMinutes - timeInMinutes;
    if (totalMinutes < 0) totalMinutes += 24 * 60;

    // Convert back to hours and subtract break duration
    const totalHours = totalMinutes / 60 - breakDuration;

    return totalHours > 0 ? totalHours.toFixed(2) : "0.00";
}

const changePeriod = (data, type) => {
    if(type == 'obt'){
        if(data.period == 2){
            data.reghrs = data.origreghrs / 2;
            data.ftime = data.breakin;
            data.stime = data.origstime;
        }else if(data.period == 3){
            data.reghrs = data.origreghrs / 2;
            data.stime = data.breakout;
            data.ftime = data.origftime;
        }else{
            data.reghrs = data.origreghrs;
            data.stime = data.origstime;
            data.ftime = data.origftime;
        }
    }

    if(type == 'leave'){
        if(data.period == 2){
            data.reghrs = data.origreghrs / 2;
            data.days = data.origdays / 2;
            data.etime = data.breakin;
            data.stime = data.origstime;
        }else if(data.period == 3){
            data.reghrs = data.origreghrs / 2;
            data.days = data.origdays / 2;
            data.stime = data.breakout;
            data.etime = data.origetime;
        }else{
            data.days = data.origdays;
            data.stime = data.origstime;
            data.etime = data.origetime;
        }
    }
}

const cancelApplication = () => {
    Swal.fire({
        title: 'Are you sure?',
        text: 'you want to cancel this Application?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, cancel it!',
        cancelButtonText: 'Cancel',
    }).then( async (result) => {
        if (result.isConfirmed) {
            $('#cancelEventsModal').modal('hide');
            isLoading.value = true;
            isLoadingFormSetup.value = 'calendar';
            axios.post("api/employee/cancel_application", eventDetails.value).then((res) => {
                getShiftSchedule().then(() => {
                    isLoading.value = false;
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success Message', 
                        detail: res.data.message, 
                        life: 3000 
                    });
                })
            });
        }
    });
}

const showApplication = (type) => {
    showGeneratedData.value = false;
    generated_events.value = {};
    
    const startDate = new Date(eventsInfo.value.startStr);
    const endDate = new Date(eventsInfo.value.end);

    selectedDate.value = { 
        startDate: startDate.toISOString().split("T")[0],
        endDate: endDate.toISOString().split("T")[0]
    };
    
    if(type === 'cs'){
        selectedApplication.value = 'cs';
        $('#changeShiftModal').modal('show');
        $('#applicationModal').modal('hide');
    }

    if(type === 'aa'){
        selectedApplication.value = 'aa';
        $('#applicationModal').modal('hide');
        if (fileInput.value) fileInput.value.value = '';
        selectedFile.value = null;
        
        const params = {
            'date' : selectedDate.value,
            'type' : 'aa',
        }

        axios.post("api/employee/checkExistingLogs", params).then((res) => {
            if(res.data.status){
                toast.add({ 
                    severity: 'warn', 
                    summary: 'Warning', 
                    detail: res.data.message, 
                    life: 3000 
                });
            }else{
                $('#attendanceAdjustmentModal').modal('show');
            }
        });
    }

    if(type === 'ot'){
        selectedApplication.value = 'ot';
        
        const diffInTime = endDate.getTime() - startDate.getTime();
        const diffInDays = diffInTime / (1000 * 3600 * 24);
        
        if (diffInDays > 2) {
            toast.add({ 
                severity: 'warn', 
                summary: 'Warning', 
                detail: 'Not allowed to file more than 2 days', 
                life: 3000 
            });
            return;
        }
        
        const params = {
            'date' : selectedDate.value,
            'type' : 'ot',
        }
        
        $('#applicationModal').modal('hide');
        axios.post("api/employee/checkExistingLogs", params).then((res) => {
            if(res.data.status){
                toast.add({ 
                    severity: 'warn', 
                    summary: 'Warning', 
                    detail: res.data.message, 
                    life: 3000 
                });
            }else{
                $('#overtimeModal').modal('show');
            }
        });
    }

    if(type === 'obt'){        
        selectedApplication.value = 'obt';
        $('#obtModal').modal('show');
        $('#applicationModal').modal('hide');
    }

    if(type === 'leave'){
        viewApp.value = true;
    }
}

const showLeaveApp = (leave) => {
    showGeneratedData.value = false;
    generated_events.value = {};
    selectedApplication.value = 'leave';

    if(leave.balance == 0){
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Insufficient '+leave.leavetype, 
            life: 3000 
        });
        $('#applicationModal').modal('hide');
        return;
    }

    leaveinfo.value = {
        idleave : leave.idleave,
        color : leave.color,
        title : leave.leavetype,
    };

    $('#leaveModal').modal('show');
    $('#applicationModal').modal('hide');
}

const backApplication = () => {
    $('#changeShiftModal').modal('hide');
    $('#attendanceAdjustmentModal').modal('hide');
    $('#overtimeModal').modal('hide');
    $('#obtModal').modal('hide');
    $('#leaveModal').modal('hide');
    $('#applicationModal').modal('show');
}

onMounted(() => {
    getShiftSchedule();
});
</script>