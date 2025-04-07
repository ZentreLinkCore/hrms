<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
</style>
<template>
    <div class="page-content">
        <div class="row">
            <div class="col-xl-3 mb-3 order-2 order-md-1 pe-0">
                <div class="card fs-10">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card-body pb-0">
                                <div class="form-group">
                                    <div class="calendar_plan">
                                        <div class="cl_plan">
                                            <div class="cl_title">Cutoff Period</div>
                                            <div class="cl_copy">Apr 1, 2025 to Apr 15, 2025</div>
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
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" v-for="(credit, index) in leave_credits" :key="index">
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
                            <FullCalendar class="calendar-outline" id="appCalendar" :options="calendarOptions" ref="calendarRef" style="height: 70vh !important" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="applicationModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0">
                    <button type="button"  class="btn btn-falcon-default btn-sm button-close-icon" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fas fa-times fs-7"></span>
                    </button>
                    <div class="modal-body p-0">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-xxl-3 border-end-lg p-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="order-first">
                                            <h3 class="mb-0">Application</h3>
                                            <p class="text-secondary">John Lloyd Batican</p>
                                        </div>
                                    </div>
                                    <div class="email-aside-nav collapse">
                                        <ul class="nav flex-column">
                                            <li class="nav-item" :class="{ 'active': currentTab === 'cs' }" @click="changeTab('cs')">
                                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#">
                                                    <i class="fas fa-sync-alt me-2"></i>
                                                    Change Shift
                                                </a>
                                            </li>
                                            <li class="nav-item" :class="{ 'active': currentTab === 'aa' }" @click="changeTab('aa')">
                                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#">
                                                    <i class="fas fa-user-check me-2"></i>
                                                    Missed Logs
                                                </a>
                                            </li>
                                            <li class="nav-item" :class="{ 'active': currentTab === 'ot' }" @click="changeTab('ot')">
                                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#">
                                                    <i class="fas fa-user-clock me-2"></i>
                                                    Overtime
                                                </a>
                                            </li>
                                            <li class="nav-item" :class="{ 'active': currentTab === 'obt' }" @click="changeTab('obt')">
                                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#">
                                                    <i class="fas fa-business-time me-2"></i>
                                                    OBT
                                                </a>
                                            </li>
                                            <li class="nav-item" :class="{ 'active': currentTab === 'leave' }" @click="changeTab('leave')">
                                                <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" href="#">
                                                    <i class="fas fa-house-user me-2"></i>
                                                    Leaves
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-9 col-xxl-9 p-3">
                                    <div class="tab-content">
                                        <div class="fs-9" v-if="currentTab === 'cs'">
                                            <div v-if="!isNewRequest.cs">
                                                <div class="d-flex align-items-center justify-content-between p-2 border-bottom fs-16px">
                                                    <div class="d-flex align-items-center">
                                                        <span class="fw-bolder">Change Shift</span>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <p class="text-secondary fw-bolder mb-0">Mar 1, 2025 to Mar 15, 2025</p>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <button class="btn btn-falcon-primary btn-sm" type="button" @click.prevent="addNewRequest('cs');">
                                                            <span class="fas fa-plus me-1" data-fa-transform="shrink-3"></span>Add Request
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="p-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                                                    <div class="d-none d-md-flex align-items-center flex-wrap">
                                                        <div class="search-box" data-list='{"valueNames":["title"]}'>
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
                                                            <small>2 of 354</small>
                                                            <button class="btn btn-falcon-default btn-sm ms-2" type="button">
                                                                <span class="fas fa-chevron-left"></span>
                                                            </button>
                                                            <button class="btn btn-falcon-default btn-sm ms-2" type="button">
                                                                <span class="fas fa-chevron-right"></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <simplebar class="app-list" style="max-height: calc(40vh); overflow: auto;">
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-warning mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Pending</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-success mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Approved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-danger mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Dissapproved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-danger mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Dissapproved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-danger mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Dissapproved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-danger mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Dissapproved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                    <div class="app-list-item border-bottom">
                                                        <div class="app-list-actions">
                                                            <i class="text-danger mdi mdi-circle"></i>
                                                        </div>
                                                        <a href="#" class="app-list-detail">
                                                            <div class="app-content">
                                                                <span class="from text-1000">Dissapproved</span>
                                                                <p class="msg">Approver: John Lloyd Batican</p>
                                                            </div>
                                                            <span class="date">Mar 26</span>
                                                        </a>
                                                    </div>
                                                </simplebar>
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
                                                        <button class="btn btn-warning btn-sm" type="button">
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
                                                            <button type="button" class="btn btn-cs btn-sm">Generate</button>
                                                        </div>
                                                        <div class="col-12">
                                                            <ul class="responsive-table">
                                                                <li class="table-header table-header-cs">
                                                                    <div class="col col-date-cs text-center">Date</div>
                                                                    <div class="col col-shift-cs text-center">Shift</div>
                                                                    <div class="col col-action-cs text-center">Action</div>
                                                                </li>
                                                                <li class="table-row">
                                                                    <div class="col col-date-cs text-center"><span class="col-text">2025-04-07</span></div>
                                                                    <div class="col col-shift-cs text-center"><span class="col-text">CWW 7:30AM - 4:30PM</span></div>
                                                                    <div class="col col-action-cs text-center">OP 12:00AM - 8:00AM</div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-12">
                                                            <span>Remarks</span>
                                                            <textarea class="form-control" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="currentTab === 'aa'">
                                            <h5>Missed Logs</h5>
                                            <p>Content for Missed Logs</p>
                                        </div>
                                        <div v-if="currentTab === 'ot'">
                                            <h5>Overtime</h5>
                                            <p>Content for Overtime</p>
                                        </div>
                                        <div v-if="currentTab === 'obt'">
                                            <h5>OBT</h5>
                                            <p>Content for OBT</p>
                                        </div>
                                        <div v-if="currentTab === 'leave'">
                                            <h5>Leaves</h5>
                                            <p>Content for Leaves</p>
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
import { ref, onMounted, computed } from "vue";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin from "@fullcalendar/interaction";
import simplebar from 'simplebar-vue';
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
const changeTab = (tab) => {
    currentTab.value = tab;
    viewApplication(eventsInfo.value);
}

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
        leave_credits.value = res.data.leaves.data;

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
        $('#applicationModal').modal('show');
    },
    eventReceive(eventInfo) {
        
        console.log(eventInfo);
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

const addNewRequest = (type) => {
    if(type === 'cs'){
        isNewRequest.value[type] = true;
        appDetails.value[type] = false;
    }
}

onMounted(() => {
    updateTitle();
    getShiftSchedule();
});
</script>