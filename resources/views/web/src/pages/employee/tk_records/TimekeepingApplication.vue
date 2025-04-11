<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
.app-loader {
    top: 17vh !important;
    right: 0;
    width: 74% !important;
}

.chat-contact::after { 
    width: 100%;
}

.chat-contact:hover::after, .chat-contact:focus::after {
    background-color: rgba(121, 135, 161, 0.2);
}

.chat-contact.active::after {
    background-color: rgba(121, 135, 161, 0.2);
}

.chat-contact.active:not(:first-child), .chat-contact.active + .chat-contact {
    border: none;
}

@media (min-width: 576px) {
    .contacts-list {
        background-color: var(--falcon-emphasis-bg);
        height: 100%;
    }
}

@media (min-width: 992px) {
    .chat-sidebar {
        max-width: 14rem;
    }
}

.chat-sidebar.show {
    left: 0;
}

.card-chat {
    height: calc(100vh - var(--falcon-top-nav-height) - 10.5rem);
}

</style>
<template>
    <div class="page-content">
        <Toast />
        <div class="row">
            <div class="col-xl-3 mb-3 order-2 order-md-1 pe-xl-0">
                <div class="card fs-10">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card-body pb-0">
                                <div class="form-group">
                                    <div class="calendar_plan">
                                        <div class="cl_plan">
                                            <div class="cl_title">Cutoff Period</div>
                                            <div class="cl_copy">{{ period }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <simplebar class="card-body pt-0" style="max-height: calc(30vh); overflow: auto;">
                                <div class="form-group">
                                    <h6>Upcoming Holiday</h6>
                                    <div class="row">
                                        <div class="col-md-12 h-100" v-for="(holiday, index) in upcoming_holiday" :key="index">
                                            <div class="d-flex btn-reveal-trigger">
                                                <div class="calendar">
                                                    <span class="calendar-month">{{ holiday.monthname }}</span>
                                                    <span class="calendar-day">{{ holiday.day }}</span>
                                                </div>
                                                <div class="flex-1 position-relative ps-3">
                                                    <h6 class="fs-9 mb-0">
                                                        <a href="#">{{ holiday.title }}</a>
                                                    </h6>
                                                    <p class="text-1000 mb-0">Day: {{ holiday.dayname }}</p>
                                                    <p class="text-1000 mb-0">Type: {{ holiday.type }}</p>
                                                    <div v-if="index !== upcoming_holiday.length - 1" class="border-bottom border-dashed my-3"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </simplebar>
                        </div>
                        <div class="col-md-12">
                            <div class="card-body pt-0">
                                <hr>
                                <div class="form-group mb-2">
                                    <h6>Applications Status</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionApplication">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" v-for="(status, index) in app_status" :key="index">
                                            <div class="accordion-item border-0">
                                                <div class="card-header p-0" :id="`AppHeading${index}`">
                                                    <button class="accordion-button btn btn-link text-decoration-none d-block w-100 py-2 px-3 collapsed border-0 text-start rounded-0 shadow-none border-bottom" 
                                                        data-bs-toggle="collapse" 
                                                        :data-bs-target="`#collapseLeaveAccordion${index}`" 
                                                        aria-expanded="false" 
                                                        :aria-controls="`collapseLeaveAccordion${index}`">
                                                        <span class="fas fa-caret-right accordion-icon me-3" data-fa-transform="shrink-2"></span>
                                                        <span class="fw-medium font-sans-serif text-900">{{ status.text }}</span>
                                                    </button>
                                                </div>
                                                <div class="accordion-collapse collapse" :id="`collapseLeaveAccordion${index}`" :aria-labelledby="`AppHeading${index}`" data-parent="#accordionApplication">
                                                    <div class="accordion-body p-0">
                                                        <div class="card-body pt-2">
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Pending</span>
                                                                <span class="badge bg-warning fw-bolder">{{ status.pending }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Approved</span>
                                                                <span class="badge bg-success fw-bolder">{{ status.approved }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                                <span>Declined</span>
                                                                <span class="badge bg-danger fw-bolder">{{ status.declined }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Total</span>
                                                                <span class="badge bg-secondary fw-bolder">{{ status.total }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group mb-2">
                                    <h6>Available Leaves</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionLeave">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" v-for="(credit, index) in leave_credits.data" :key="index">
                                            <div class="accordion-item border-0">
                                                <div class="card-header p-0" :id="`LeaveHeading${index}`">
                                                    <button class="accordion-button btn btn-link text-decoration-none d-block w-100 py-2 px-3 collapsed border-0 text-start rounded-0 shadow-none border-bottom" 
                                                        data-bs-toggle="collapse" 
                                                        :data-bs-target="`#collapseAppAccordion${index}`" 
                                                        aria-expanded="false" 
                                                        :aria-controls="`collapseAppAccordion${index}`">
                                                        <span class="fas fa-caret-right accordion-icon me-3" data-fa-transform="shrink-2"></span>
                                                        <span class="fw-medium font-sans-serif text-900">{{ credit.leavetype }}</span>
                                                    </button>
                                                </div>
                                                <div class="accordion-collapse collapse" :id="`collapseAppAccordion${index}`" :aria-labelledby="`LeaveHeading${index}`" data-parent="#accordionLeave">
                                                    <div class="accordion-body p-0">
                                                        <div class="card-body pt-2">
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Pending for Approval</span>
                                                                <span class="badge bg-warning fw-bolder">{{ credit.pending }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Used Leaves</span>
                                                                <span class="badge bg-success fw-bolder">{{ credit.used }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                                <span>Leave Balanced</span>
                                                                <span class="badge bg-primary fw-bolder">{{ credit.balance }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Total</span>
                                                                <span class="badge bg-secondary fw-bolder">{{ credit.entitle }}</span>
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
                    </div>
                </div>
            </div>
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="sticky-sidebar">
                    <div class="card sticky-top">
                        <Loading :isVisible="isLoading" v-if="isLoadingFormSetup == 'calendar'" />
                        <div class="card-body scrollbar">
                            <div class="row gx-0 align-items-center mb-3">
                                <div class="col-auto d-flex justify-content-end order-md-1">
                                    <button class="btn icon-item icon-item-sm shadow-none p-0 me-1" type="button" title="Previous" 
                                        @click="prev">
                                        <span class="fas fa-arrow-left"></span>
                                    </button>
                                    <button class="btn icon-item icon-item-sm shadow-none p-0 me-1" type="button" title="Next"
                                        @click="next">
                                        <span class="fas fa-arrow-right"></span>
                                    </button>
                                </div>
                                <div class="col-auto col-md-auto order-md-2">
                                    <h4 class="mb-0 fs-9 fs-sm-8 fs-lg-7 calendar-title">{{ currentTitle }}</h4>
                                </div>
                                <div class="col col-md-auto d-flex justify-content-end order-md-3">
                                    <button class="btn btn-falcon-primary btn-sm" type="button" @click="today">Today</button>
                                </div>
                                <div class="col-md-auto d-md-none">
                                    <hr />
                                </div>
                                <div class="col d-flex justify-content-end order-md-2">
                                    <div class="dropdown font-sans-serif me-md-2">
                                        <button class="btn btn-falcon-default text-600 btn-sm drop down-toggle dropdown-caret-none" 
                                                type="button" 
                                                id="email-filter" 
                                                data-bs-toggle="dropdown" 
                                                data-boundary="viewport"
                                                aria-haspopup="true" 
                                                aria-expanded="false">
                                            <span data-view-title="data-view-title">Month View</span>
                                            <span class="fas fa-sort ms-2 fs-10"></span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end border py-2" 
                                            aria-labelledby="email-filter">
                                            <a class="active dropdown-item d-flex justify-content-between" href="#!" data-fc-view="dayGridMonth">Month View
                                                <span class="icon-check">
                                                    <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                                                </span>
                                            </a>
                                            <a class="dropdown-item d-flex justify-content-between" href="#!" data-fc-view="timeGridWeek">Week View
                                                <span class="icon-check">
                                                    <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                                                </span>
                                            </a>
                                            <a class="dropdown-item d-flex justify-content-between" href="#!" data-fc-view="timeGridDay">Day View
                                                <span class="icon-check">
                                                    <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                                                </span>
                                            </a>
                                                <a class="dropdown-item d-flex justify-content-between" href="#!" data-fc-view="listWeek">ListView
                                                <span class="icon-check">
                                                    <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                                                </span>
                                                </a>
                                                <a class="dropdown-item d-flex justify-content-between" href="#!" data-fc-view="listYear">YearView
                                                <span class="icon-check">
                                                    <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <FullCalendar class="calendar-outline" id="appCalendar" :options="calendarOptions" ref="calendarRef" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="applicationModal" role="dialog" tabindex="-1" data-bs-focus="false">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0">
                    <button type="button" class="btn btn-falcon-default btn-sm button-close-icon" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fas fa-times fs-7"></span>
                    </button>
                    <div class="modal-body p-0">
                        <div class="card card-chat overflow-hidden">
                            <div class="card-body d-flex p-0 h-100">
                                <div class="chat-sidebar" :class="`${ tabCollapse === 'show' ? 'show' : '' }`" ref="tabCollapseRef">
                                    <simplebar class="contacts-list">
                                        <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
                                            <div class="d-flex p-3 border-bottom">
                                                <div class="avatar avatar-xl status-online">
                                                    <img class="rounded-circle" src="/public/assets/images/team/2.jpg" alt="" />
                                                </div>
                                                <div class="flex-1 chat-contact-body ms-2 d-md-none d-lg-block">
                                                    <div class="d-flex justify-content-between">
                                                        <h6 class="mb-0 chat-contact-title">John Lloyd Batican</h6>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="chat-contact-content pe-3">Software Developer</div>
                                                        <div class="position-absolute bottom-0 end-0 hover-hide"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': currentTab === 'cs' }" @click="changeTab('cs')">
                                                    <div class="d-flex ms-2">
                                                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                                            <i class="fas fa-sync-alt me-2"></i>
                                                            <span class="d-md-none d-lg-block">Change Shift</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': currentTab === 'aa' }" @click="changeTab('aa')">
                                                    <div class="d-flex ms-2">
                                                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                                            <i class="fas fa-user-check me-2"></i>
                                                            <span class="d-md-none d-lg-block">Missed Logs</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': currentTab === 'ot' }" @click="changeTab('ot')">
                                                    <div class="d-flex ms-2">
                                                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                                            <i class="fas fa-user-clock me-2"></i>
                                                            <span class="d-md-none d-lg-block">Overtime</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': currentTab === 'obt' }" @click="changeTab('obt')">
                                                    <div class="d-flex ms-2">
                                                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                                            <i class="fas fa-business-time me-2"></i>
                                                            <span class="d-md-none d-lg-block">OBT</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="hover-actions-trigger chat-contact nav-item" :class="{ 'active': currentTab === 'leave' }" @click="changeTab('leave')">
                                                    <div class="d-flex ms-2">
                                                        <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                                            <i class="fas fa-house-user me-2"></i>
                                                            <span class="d-md-none d-lg-block">Leave</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </simplebar>
                                </div>
                                <div class="tab-content card-chat-content">
                                    <div class="tab-pane card-chat-pane active" id="chat-0" role="tabpanel" aria-labelledby="chat-link-0" style="height: 100%;">
                                        <div class="chat-content-header">
                                            <div class="row flex-between-center">
                                                <div class="col-6 col-sm-8 d-flex align-items-center"><a class="pe-3 text-700 d-md-none contacts-list-show" type="button" @click="openTabCollapse">
                                                    <div class="fas fa-chevron-left"></div>
                                                    </a>
                                                    <div class="min-w-0">
                                                    <h5 class="mb-0 text-truncate fs-9">Change Shift</h5>
                                                    <div class="fs-11 text-400">{{ period }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chat-content-body">
                                            <div class="fs-9 tab-content p-3 pt-0">
                                                <div v-if="currentTab === 'cs'">
                                                    <div v-if="!isNewRequest.cs">
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: 41vh">
                                                            <div class="app-list-item border-bottom" v-for="(cs, index) in appview.data" :key="index" @click="showAppDetails(cs, 'cs')">
                                                                <div class="app-list-actions">
                                                                    <i :class="`${cs.status == 1 ? 'text-success' : cs.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">{{ format(cs.date, "d MMM") }}</span>
                                                                </a>
                                                                <hr>
                                                            </div>
                                                            <div class="app-list-item border-bottom">
                                                                <div class="app-list-actions">
                                                                    <i class="text-warning mdi mdi-circle"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">Pending</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">4 Mar</span>
                                                                </a><hr>
                                                            </div>
                                                            <div class="app-list-item border-bottom">
                                                                <div class="app-list-actions">
                                                                    <i class="text-warning mdi mdi-circle"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">Pending</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">4 Mar</span>
                                                                </a><hr>
                                                            </div>
                                                            <div class="app-list-item border-bottom">
                                                                <div class="app-list-actions">
                                                                    <i class="text-warning mdi mdi-circle"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">Pending</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">4 Mar</span>
                                                                </a><hr>
                                                            </div>
                                                            <div class="app-list-item border-bottom">
                                                                <div class="app-list-actions">
                                                                    <i class="text-warning mdi mdi-circle"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">Pending</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">4 Mar</span>
                                                                </a><hr>
                                                            </div>
                                                            <div v-if="appview.data?.length === 0" class="text-center py-3 border-bottom">
                                                                <p class="mb-0">No application found.</p>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else-if="appDetails.cs">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.cs = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Change Shift</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('cs')">
                                                                    <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                                                                    <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-3">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Docnumber</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Date</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Old Shift</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.old_shift }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">New Shift</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.new_shift }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Remarks</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Status</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Approver</h6>
                                                                        <p class="mb-0 text-700 fs-10">John Lloyd Batican</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else>
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.cs = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Change Shift</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="pt-3">
                                                            <div class="row">
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.startDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date From"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.endDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date To"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-12 mb-3 d-flex justify-content-between">
                                                                    <button type="button" class="btn btn-cs btn-sm">Reset</button>
                                                                    <button type="button" class="btn btn-cs btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                                                                </div>
                                                                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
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
                                                                                    searchable
                                                                                ></c-select>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </simplebar>
                                                                <div class="col-12">
                                                                    <span>Remarks</span>
                                                                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="currentTab === 'aa'">
                                                    <div v-if="!isNewRequest.aa">                                                
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Missed Logs</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <p class="text-secondary fw-bolder mb-0">{{ period }}</p>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest('aa');">
                                                                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
                                                            <div class="app-list-item border-bottom" v-for="(aa, index) in appview.data" :key="index" @click="showAppDetails(aa, 'aa')">
                                                                <div class="app-list-actions">
                                                                    <i :class="`${aa.status == 1 ? 'text-success' : aa.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ aa.status == 1 ? 'Approved' : aa.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">{{ format(aa.date, "d MMM") }}</span>
                                                                </a>
                                                            </div>
                                                            <div v-if="appview.data?.length === 0" class="text-center py-3 border-bottom">
                                                                <p class="mb-0">No application found.</p>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else-if="appDetails.aa">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.aa = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Missed Logs</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('aa')">
                                                                    <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                                                                    <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-3">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Docnumber</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Date</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Timein</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.timein }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Timeout</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.timeout }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Remarks</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Hours</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.hrs }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Status</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Approver</h6>
                                                                        <p class="mb-0 text-700 fs-10">John Lloyd Batican</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else>
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.aa = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Missed Logs</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="pt-3">
                                                            <div class="row">
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.startDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date From"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.endDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date To"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-12 mb-3 d-flex justify-content-between">
                                                                    <button type="button" class="btn btn-aa btn-sm">Reset</button>
                                                                    <button type="button" class="btn btn-aa btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                                                                </div>
                                                                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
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
                                                                                    inputClass="form-control font-size-aa"
                                                                                ></v-date-picker>
                                                                            </div>
                                                                            <div class="col col-time-aa text-center" data-label="Out:">
                                                                                <v-date-picker style="width: 100% !important;"
                                                                                    v-model:value="aa.timeout"
                                                                                    format="hh:mm a"
                                                                                    value-type="format"
                                                                                    type="time"
                                                                                    placeholder="time out"
                                                                                    inputClass="form-control font-size-aa"
                                                                                ></v-date-picker>
                                                                            </div>
                                                                            <div class="col text-center" data-label="Hours:"><span class="col-text">{{ calculateHours(aa.break, aa.timein, aa.timeout) }}</span></div>
                                                                        </li>
                                                                    </ul>
                                                                </simplebar>
                                                                <div class="col-12">
                                                                    <span>Remarks</span>
                                                                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="currentTab === 'ot'">
                                                    <div v-if="!isNewRequest.ot">                                                
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Overtime</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <p class="text-secondary fw-bolder mb-0">{{ period }}</p>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest('ot');">
                                                                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
                                                            <div class="app-list-item border-bottom" v-for="(ot, index) in appview.data" :key="index" @click="showAppDetails(ot, 'ot')">
                                                                <div class="app-list-actions">
                                                                    <i :class="`${ot.status == 1 ? 'text-success' : ot.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ ot.status == 1 ? 'Approved' : ot.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">{{ format(ot.date, "d MMM") }}</span>
                                                                </a>
                                                            </div>
                                                            <div v-if="appview.data?.length === 0" class="text-center py-3 border-bottom">
                                                                <p class="mb-0">No application found.</p>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else-if="appDetails.ot">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.ot = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Overtime</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('ot')">
                                                                    <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                                                                    <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-3">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Docnumber</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Date</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Start Time</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.stime }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">End Time</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.etime }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Plan Hours</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.planhrs }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Remarks</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Status</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Approver</h6>
                                                                        <p class="mb-0 text-700 fs-10">John Lloyd Batican</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else>
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.ot = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Overtime</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="pt-3">
                                                            <div class="row">
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.startDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date From"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.endDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date To"
                                                                        inputClass="form-control inline-bottom"
                                                                    />  
                                                                </div>
                                                                <div class="col-12 mb-3 d-flex justify-content-between">
                                                                    <button type="button" class="btn btn-ot btn-sm">Reset</button>
                                                                    <button type="button" class="btn btn-ot btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                                                                </div>
                                                                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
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
                                                                                <input type="time" v-model="generated_events.stime" class="form-control font-size-aa" disabled/>
                                                                            </div>
                                                                            <div class="col text-center" data-label="End Time:">
                                                                                <input type="time" v-model="generated_events.etime" class="form-control font-size-aa"/>
                                                                            </div>
                                                                            <div class="col text-center" data-label="Planhours:"><span class="col-text">{{ planhrs }} hrs</span></div>
                                                                        </li>
                                                                    </ul>
                                                                </simplebar>
                                                                <div class="col-12 mb-3">
                                                                    <span>Remarks</span>
                                                                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="currentTab === 'obt'">
                                                    <div v-if="!isNewRequest.obt">                                                
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Official Business Trip</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <p class="text-secondary fw-bolder mb-0">{{ period }}</p>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest('obt');">
                                                                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">                                                    
                                                            <div class="app-list-item border-bottom" v-for="(obt, index) in appview.data" :key="index" @click="showAppDetails(obt, 'obt')">
                                                                <div class="app-list-actions">
                                                                    <i :class="`${obt.status == 1 ? 'text-success' : obt.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ obt.status == 1 ? 'Approved' : obt.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">{{ format(obt.date, "d MMM") }}</span>
                                                                </a>
                                                            </div>
                                                            <div v-if="appview.data?.length === 0" class="text-center py-3 border-bottom">
                                                                <p class="mb-0">No application found.</p>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else-if="appDetails.obt">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.obt = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Official Business Trip</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('obt')">
                                                                    <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                                                                    <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-3">                                                    
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Docnumber</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Date</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Type</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.obt_type }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Hours</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.hrs }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Remarks</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Status</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Approver</h6>
                                                                        <p class="mb-0 text-700 fs-10">John Lloyd Batican</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else>
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.obt = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Official Business Trip</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="pt-3">
                                                            <div class="row">
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.startDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date From"
                                                                        inputClass="form-control"
                                                                    />  
                                                                </div>
                                                                <div class="col-6 mb-3">
                                                                    <v-date-picker style="width: 100% !important;"
                                                                        v-model:value="selectedDate.endDate"
                                                                        format="YYYY-MM-DD"
                                                                        valueType="format"
                                                                        placeholder="Date To"
                                                                        inputClass="form-control"
                                                                    />  
                                                                </div>
                                                                <div class="col-12 mb-3 d-flex justify-content-between">
                                                                    <button type="button" class="btn btn-obt btn-sm">Reset</button>
                                                                    <button type="button" class="btn btn-obt btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                                                                </div>
                                                                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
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
                                                                                        {id:1, text:'Whole'},
                                                                                        {id:2, text:'1st Half'},
                                                                                        {id:3, text:'2nd Half'}
                                                                                    ]"
                                                                                    :placeholder="'Select Period'"
                                                                                    @change="changePeriod(obt, 'obt')"
                                                                                />
                                                                            </div>
                                                                            <div class="col text-center" data-label="Start Time:"><span class="col-text">{{ obt.stime }}</span></div>
                                                                            <div class="col text-center" data-label="End Time:"><span class="col-text">{{ obt.ftime }}</span></div>
                                                                        </li>
                                                                    </ul>
                                                                </simplebar>
                                                                <div class="col-12 mb-3">
                                                                    <span>OBT Type</span>
                                                                    <c-select class="w-100"
                                                                        v-model="generated_events.type"
                                                                        :options="['Convension','Exhibitions','Meeting','Out of Town','Out of Country','Product Expo','Seminar','Training','Others']"
                                                                        :placeholder="'Select Type'"
                                                                        searchable
                                                                    ></c-select>
                                                                </div>
                                                                <div class="col-12 mb-3">
                                                                    <span>Remarks</span>
                                                                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="currentTab === 'leave'">
                                                    <div v-if="!isNewRequest.leave">                                                
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Leaves</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <p class="text-secondary fw-bolder mb-0">{{ period }}</p>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest('leave');">
                                                                    <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appview.from+'-'+appview.to+' of '+appview.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page - 1)" :disabled="appview.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appview.current_page + 1)" :disabled="appview.last_page === appview.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
                                                            <div class="app-list-item border-bottom" v-for="(leave, index) in appview.data" :key="index" @click="showAppDetails(leave, 'leave')">
                                                                <div class="app-list-actions">
                                                                    <i :class="`${leave.status == 1 ? 'text-success' : leave.status == 2 ? 'text-danger' : 'text-warning' } mdi mdi-circle`"></i>
                                                                </div>
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ leave.status == 1 ? 'Approved' : leave.status == 2 ? 'Dissapprove' : 'Pending' }}</span>
                                                                        <p class="msg">Approver: John Lloyd Batican</p>
                                                                    </div>
                                                                    <span class="date">{{ format(leave.date, "d MMM") }}</span>
                                                                </a>
                                                            </div>
                                                            <div v-if="appview.data?.length === 0" class="text-center py-3 border-bottom">
                                                                <p class="mb-0">No application found.</p>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else-if="appDetails.leave">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.leave = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">{{ eventDetails.type }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-falcon-default btn-sm" type="button" @click="cancelApplication('leave')">
                                                                    <span class="fas fa-trash" data-fa-transform="shrink-3"></span>
                                                                    <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Cancel</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="p-3">                                                    
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Docnumber</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.docnumber }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Date</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.date }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Shift</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.shift }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">From</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.stime }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">To</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.etime }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Hours</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.hrs }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Remarks</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.remarks }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Status</h6>
                                                                        <p class="mb-0 text-700 fs-10">{{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Dissapproved' }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <h6 class="false false">Approver</h6>
                                                                        <p class="mb-0 text-700 fs-10">John Lloyd Batican</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else-if="availableLeaves">
                                                        <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="isNewRequest.leave = false"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">Select Leave</span>
                                                            </div>
                                                            <div></div>
                                                        </div>
                                                        <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="d-none d-md-flex align-items-center flex-wrap">
                                                                <div class="search-box" style="width: 100% !important;">
                                                                    <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                                                        class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
                                                                        aria-label="Search" />
                                                                        <span class="fas fa-search search-box-icon"></span>
                                                                    </form>
                                                                    <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
                                                                        data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="d-none d-md-block">
                                                                    <small>{{ appleaves.pagination?.from+'-'+appleaves.pagination?.to+' of '+appleaves.pagination?.total }}</small>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appleaves.pagination?.current_page - 1)" :disabled="appleaves.pagination?.current_page === 1">
                                                                        <span class="fas fa-chevron-left"></span>
                                                                    </button>
                                                                    <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click.prevent="changePage(appleaves.pagination?.current_page + 1)" :disabled="appleaves.pagination?.last_page === appleaves.pagination?.current_page">
                                                                        <span class="fas fa-chevron-right"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
                                                            <div class="app-list-item border-bottom" v-for="(leave, index) in appleaves.data" :key="index" @click="showLeaveApp(leave)">
                                                                <a type="button" class="app-list-detail">
                                                                    <div class="app-content">
                                                                        <span class="from text-1000">{{ leave.leavetype }}</span>
                                                                        <p class="msg">Pending: {{ leave.pending }} Used: {{ leave.used }}</p>
                                                                    </div>
                                                                    <span class="badge bg-secondary fw-bolder ms-auto">{{ leave.balance }}</span>
                                                                </a>
                                                            </div>
                                                        </simplebar>
                                                    </div>
                                                    <div v-else>
                                                        <div class="d-flex align-items-center justify-content-between p-3 border-bottom fs-16px">
                                                            <div class="d-flex align-items-center">
                                                                <span class='icon-xl bx bxs-chevron-left cursor-pointer' @click="availableLeaves = true"></span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="fw-bolder">{{ leaveinfo.title }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button :class="`btn ${ isSubmitDisabled ? 'btn-secondary' : 'btn-warning' } btn-sm`" type="button" :disabled="isSubmitDisabled" @click="submitApplication()">
                                                                    Submit
                                                                </button>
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
                                                                    <button type="button" class="btn btn-success btn-sm" @click="resetGeneratedData">Reset</button>
                                                                    <button type="button" class="btn btn-success btn-sm" @click="generateSchedule(selectedDate)">Generate</button>
                                                                </div>

                                                                <simplebar class="col-12" v-if="showGeneratedData" style="max-height: calc(30vh); overflow: auto;">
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
                                                                                        {id:1, text:'Whole'},
                                                                                        {id:2, text:'1st Half'},
                                                                                        {id:3, text:'2nd Half'}
                                                                                    ]"
                                                                                    :placeholder="'Select Period'"
                                                                                    @change="changePeriod(leave, 'leave')"
                                                                                />
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </simplebar>
                                                                <div class="col-12 mb-3">
                                                                    <span>Remarks</span>
                                                                    <textarea class="form-control" v-model="generated_events.remarks" rows="3"></textarea>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-group">
                                                                        <span>File</span>
                                                                        <input class="form-control" 
                                                                            type="file" id="formFile" ref="fileInput"
                                                                            accept="image/*,application/pdf"
                                                                            @change="handleFileChange">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from "vue";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin from "@fullcalendar/interaction";
import simplebar from 'simplebar-vue';
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import { useToast } from "primevue/usetoast";
import { format, parseISO } from 'date-fns';

const toast = useToast();
const isLoading = ref(false);
const isLoadingFormSetup = ref(null);
const leaveinfo = ref({});

const calendarRef = ref(null);
const currentTitle = ref("");

const updateTitle = () => {
    const api = calendarRef.value.getApi();
    currentTitle.value = api.view.title;
};

const currentTab = ref('cs');
const tabCollapse = ref('hide');
const tabCollapseRef = ref(null);

const changeTab = (tab) => {
    currentTab.value = tab;
    viewApplication(eventsInfo.value);
    tabCollapse.value = 'hide';
    document.removeEventListener('click', handleClickOutside);
}

const openTabCollapse = () => {
  tabCollapse.value = 'show';
  setTimeout(() => {
    document.addEventListener('click', handleClickOutside);
  }, 0);
};

const handleClickOutside = (event) => {
  const nav = tabCollapseRef.value;
  if (nav && !nav.contains(event.target)) {
    tabCollapse.value = 'hide';
    document.removeEventListener('click', handleClickOutside);
  }
};

const calendarEvents = ref({});
const appview = ref([]);
const applicationEvents = ref([]);
const option = ref([]);
const cutoff_period = ref({});
const upcoming_holiday = ref([]);
const app_status = ref([]);
const leave_credits = ref([]);
const period = ref('');
const eventsInfo = ref({});
const eventDetails = ref({});
const viewApp = ref(false);
const getShiftSchedule = async () => {
    isLoading.value = true;
    isLoadingFormSetup.value = 'calendar';
    
    await axios.get("api/employee/shift_schedule").then((res) => {
        calendarEvents.value = res.data.schedule;
        applicationEvents.value = res.data.application;
        option.value = res.data.options;
        cutoff_period.value = res.data.cutoff_period;
        upcoming_holiday.value = res.data.holidays;
        app_status.value = res.data.app_stat;
        leave_credits.value = res.data.leaves;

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
    headerToolbar: false,
    height: 800,
    dayMaxEvents: 3,
    events: [],
    eventSources: [],
    stickyHeaderDates: false,
    datesSet: () => {
        updateTitle();
    },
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
        if (event.extendedProps && event.extendedProps.isApplication) {
            const popover = document.querySelector('.fc-theme-standard .fc-popover');
            if (popover) {
                popover.style.display = 'none';
            }
            viewApplication(event, 1, 'eventClick');
            eventsInfo.value = event;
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
        
        viewApplication(info, 1, 'selectDate');
        viewApp.value = false;
        eventsInfo.value = info;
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
})

const prev = () => {
    calendarRef.value.getApi().prev();
};

const next = () => {
    calendarRef.value.getApi().next();
};

const today = () => {
    calendarRef.value.getApi().today();
};

const disableDate = (date) => {
    if(currentTab.value == 'ot') {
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
const selectedDate = ref({
    startDate: null,
    endDate: null
});

const isNewRequest = ref({
    cs: false,
    aa: false,
    ot: false,
    obt: false,
    leave: false
});

const appDetails = ref({
    cs :false,
    aa :false,
    ot :false,
    obt:false,
});

const viewApplication = (info, page = 1, event) => {    
    generated_events.value = {};
    isNewRequest.value[currentTab.value] = false;
    showGeneratedData.value = false;
    
    $('#applicationModal').modal('show');
    
    const params = {
        'cutoff' : cutoff_period.value,
        'type' : currentTab.value,
        'page' : page,
    }
    
    if (event === 'eventClick') {
        params['type'] = info.extendedProps.type;
        params['app_id'] = info.extendedProps.id;
    }
    
    const startDate = new Date(info.startStr);
    const endDate = new Date(info.end ?? info.startStr);

    selectedDate.value = { 
        startDate: startDate.toISOString().split("T")[0],
        endDate: endDate.toISOString().split("T")[0]
    };
    
    isLoading.value = true;
    isLoadingFormSetup.value = 'app';

    appview.value.from = 0;
    appview.value.to = 0;
    appview.value.total = 0;

    axios.post("api/employee/view_application", params).then((res) => {
        appview.value = res.data.data;

        if(appview.value.from === null && appview.value.to === null){
            appview.value.from = 0;
            appview.value.to = 0;
        }
        
        if (event === 'eventClick') {
            const app_details = res.data.app_details;
            
            isNewRequest.value[info.extendedProps.type] = true;
            appDetails.value[info.extendedProps.type] = true;
            currentTab.value = info.extendedProps.type;

            eventDetails.value = {
                'id': app_details.id,
                'docnumber': app_details.docnumber,
                'date': app_details.date,
                'remarks': app_details.remarks,
                'status': app_details.status,
            };
            
            if(info.extendedProps.type === 'cs'){
                eventDetails.value['old_shift'] = app_details.oldshift_str;
                eventDetails.value['new_shift'] = app_details.newshift_str;
            }
            
            if(info.extendedProps.type === 'aa'){     
                eventDetails.value['timein'] = app_details.stime;
                eventDetails.value['timeout'] = app_details.etime;
                eventDetails.value['hrs'] = app_details.hrs;
            }   

            if(info.extendedProps.type === 'ot'){    
                eventDetails.value['stime'] = app_details.stime;
                eventDetails.value['etime'] = app_details.etime;
                eventDetails.value['planhrs'] = app_details.planhrs;
            }

            if(info.extendedProps.type === 'obt'){    
                eventDetails.value['obt_type'] = app_details.obt_type;
                eventDetails.value['hrs'] = app_details.hrs;
            }

            if(info.extendedProps.type === 'leave'){    
                eventDetails.value['shift'] = app_details.shift_str;
                eventDetails.value['stime'] = app_details.stime;
                eventDetails.value['etime'] = app_details.etime;
                eventDetails.value['hrs'] = app_details.hrs;
                eventDetails.value['type'] = app_details.type;
            }
        }

        isLoading.value = false;
    });
}

const changePage = (page) => {
    viewApplication(eventsInfo.value, page);
}

const availableLeaves = ref(false);
const appleaves = ref([]);
const addNewRequest = (type) => {
    generated_events.value = {};

    if(type === 'cs'){
        isNewRequest.value[type] = true;
        appDetails.value[type] = false;
    }
    
    if(type === 'ot'){
        const startDate = new Date(selectedDate.value.startDate);
        const endDate = new Date(selectedDate.value.endDate);
        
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
        
        axios.post("api/employee/checkExistingLogs", params).then((res) => {
            if(res.data.status){
                toast.add({ 
                    severity: 'warn', 
                    summary: 'Warning', 
                    detail: res.data.message, 
                    life: 3000 
                });
            }else{
                isNewRequest.value[type] = true;
                appDetails.value[type] = false;
            }
        });
    }
    
    if(type === 'aa'){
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
                isNewRequest.value[type] = true;
            }
        });
    }

    if(type === 'obt'){
        isNewRequest.value[type] = true;
        appDetails.value[type] = false;
    }

    if(type === 'leave'){
        availableLeaves.value = true;
        isNewRequest.value[type] = true;
        appDetails.value[type] = false;
        isLoading.value = true;
        isLoadingFormSetup.value = 'app';
        axios.post("api/employee/getLeavesCredit").then((res) => {
            appleaves.value = res.data;
            isLoading.value = false;
        });
    }
}

const selectedFile = ref(null);
const fileInput = ref(null);
const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        selectedFile.value = file;
    }
}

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
        if(currentTab.value == 'obt'){
            generated_events.value.forEach((obt) => {
                obt.period = 1;
                obt.origstime = obt.stime;
                obt.origftime = obt.ftime;
                obt.origreghrs = obt.reghrs;
            });
        }
        if(currentTab.value == 'ot'){
            generated_events.value = res.data.generated_events;
        }
        if(currentTab.value == 'leave'){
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

const isSubmitDisabled = computed(() => {
    if(currentTab.value == 'cs'){        
        return !generated_events.value.length || !generated_events.value.remarks ||
        generated_events.value.some(cs => !cs.newshift);
    }
    if(currentTab.value == 'aa'){
        return !generated_events.value.length || !generated_events.value.remarks ||
            generated_events.value.some(aa => !aa.timein || !aa.timeout);   
    }
    if(currentTab.value == 'ot'){
        return !generated_events.value || !generated_events.value.remarks;   
    }
    if(currentTab.value == 'obt'){
        return !generated_events.value.length || !generated_events.value.remarks || 
            !generated_events.value.type || generated_events.value.some(obt => !obt.period);   
    }
    if(currentTab.value == 'leave'){
        return !generated_events.value.length || !generated_events.value.remarks;   
    }
});

const submitApplication = () => {
    $('#applicationModal').modal('hide');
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

const cancelApplication = (type) => {
    if(eventDetails.value.status === 0){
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
                $('#applicationModal').modal('hide');
                isLoading.value = true;
                isLoadingFormSetup.value = 'calendar';

                const params = {
                    'id' : eventDetails.value.id,
                    'type' : type,
                }

                axios.post("api/employee/cancel_application", params).then((res) => {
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
}

const showAppDetails = (data, type) => {
    appDetails.value[type] = true;
    isNewRequest.value[type] = true;

    eventDetails.value = {
        'id': data.id,
        'docnumber': data.docnumber,
        'date': data.date,
        'remarks': data.remarks,
        'status': data.status,
    }
    
    if(type === 'cs'){
        eventDetails.value['old_shift'] = data.oldshift_str;
        eventDetails.value['new_shift'] = data.newshift_str;
    }
    
    if(type === 'aa'){
        eventDetails.value['timein'] = data.stime;
        eventDetails.value['timeout'] = data.etime;
        eventDetails.value['hrs'] = data.hrs;
    }

    if(type === 'ot'){
        eventDetails.value['stime'] = data.stime;
        eventDetails.value['etime'] = data.etime;
        eventDetails.value['planhrs'] = data.planhrs;
    }

    if(type === 'obt'){    
        eventDetails.value['obt_type'] = data.obt_type;
        eventDetails.value['hrs'] = data.hrs;
    }

    if(type === 'leave'){    
        eventDetails.value['shift'] = data.shift_str;
        eventDetails.value['stime'] = data.stime;
        eventDetails.value['etime'] = data.etime;
        eventDetails.value['hrs'] = data.hrs;
        eventDetails.value['type'] = data.type;
    }
}

const showLeaveApp = (leave) => {
    if(leave.balance == 0){
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Insufficient '+leave.leavetype, 
            life: 3000 
        });
        return;
    }

    leaveinfo.value = {
        idleave : leave.idleave,
        color : leave.color,
        title : leave.leavetype,
    };

    availableLeaves.value = false;
}

onMounted(() => {
    updateTitle();
    getShiftSchedule();
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>