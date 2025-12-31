<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
</style>

<template>
    <div class="page-content">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-xl-3 mb-3 order-2 order-md-1 pe-xl-0">
                <div class="card fs-10">
                    <div class="row">
                        <!-- Cutoff Period -->
                        <div class="col-md-12">
                            <div class="card-body pb-0">
                                <div class="form-group">
                                    <div class="calendar_plan">
                                        <div class="cl_plan">
                                            <div class="cl_title">Cutoff Period</div>
                                            <div class="cl_copy">{{ formattedPeriod }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <!-- Upcoming Holidays -->
                        <div class="col-md-12">
                            <simplebar class="card-body pt-0" style="max-height: calc(30vh); overflow: auto;">
                                <div class="form-group">
                                    <h6>Upcoming Holiday</h6>
                                    <div class="row">
                                        <div class="col-md-12 h-100" v-for="(holiday, index) in scheduleData.holidays" :key="index">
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
                                                    <div v-if="index !== scheduleData.holidays.length - 1" class="border-bottom border-dashed my-3"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </simplebar>
                        </div>

                        <!-- Application Status & Leave Credits -->
                        <div class="col-md-12">
                            <div class="card-body pt-0">
                                <hr>
                                <!-- Application Status Accordion -->
                                <div class="form-group mb-2">
                                    <h6>Applications Status</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionApplication">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" 
                                            v-for="(status, index) in scheduleData.appStatus" :key="index">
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
                                                <div class="accordion-collapse collapse" 
                                                    :id="`collapseLeaveAccordion${index}`" 
                                                    :aria-labelledby="`AppHeading${index}`" 
                                                    data-parent="#accordionApplication">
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
                                <!-- Leave Credits Accordion -->
                                <div class="form-group mb-2">
                                    <h6>Available Leaves</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionLeave">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" 
                                            v-for="(credit, index) in scheduleData.leaveCredits.data" :key="index">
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
                                                <div class="accordion-collapse collapse" 
                                                    :id="`collapseAppAccordion${index}`" 
                                                    :aria-labelledby="`LeaveHeading${index}`" 
                                                    data-parent="#accordionLeave">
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

            <!-- Calendar -->
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="sticky-sidebar">
                    <CalendarComponent
                        ref="calendarRef"
                        calendar-id="appCalendar"
                        :loading="isLoading"
                        :event-sources="eventSources || []"
                        :height="800"
                        :day-max-events="3"
                        :editable="true"
                        :selectable="true"
                        :droppable="true"
                        :date-validator="dateValidator"
                        :event-content-renderer="eventContentRenderer"
                        @date-select="handleDateSelect"
                        @event-click="handleEventClick"
                        @event-drop="handleEventDrop"
                    />
                </div>
            </div>
        </div>

        <!-- Desktop: Regular Modal -->
        <ApplicationModal 
            v-if="!isMobile()"
            v-model:show="store.showApplicationModal.value" 
            :is-loading="store.isLoading.value"
            :app-view="store.appview.value" 
            :period="formattedPeriod" 
            :cutoff-period="scheduleData.cutoffPeriod"
            :selected-date="store.selectedDate.value"
            :selected-file="selectedFile"
            :option="scheduleData.options"
            :new-request-form="store.showNewRequestForm.value"
            :app-details="store.appDetails.value"
            :event-details="store.eventDetails.value"
            :tab="currentTab"
            :current-text="store.currentText.value"
            :available-leaves="store.availableLeaves.value"
            :leaves-credit="store.appleaves.value"
            :leave-info="leaveInfo"
            :disable-date="handleDisableDate"
            @refresh-schedule="loadSchedule"
            @add-new-request="handleAddNewRequest"
            @back-to-list="handleBackToList"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab"
            @page-changed="handlePageChanged"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
        />
        
        <!-- Mobile: Sheet Modal (Drawer) -->
        <ApplicationMobileDrawer 
            v-if="isMobile()"
            v-model:show="store.showApplicationModal.value"
            :is-loading="store.isLoading.value"
            :is-loading-more="store.isLoadingMore.value"
            :app-view="store.appview.value" 
            :period="formattedPeriod" 
            :cutoff-period="scheduleData.cutoffPeriod"
            :selected-date="store.selectedDate.value"
            :selected-file="selectedFile"
            :option="scheduleData.options"
            :event-details="eventState.details"
            :tab="currentTab"
            :current-text="store.currentText.value"
            :available-leaves="store.availableLeaves.value"
            :leaves-credit="store.appleaves.value"
            :leave-info="leaveInfo"
            :disable-date="handleDisableDate"
            :event-click="eventState.isEventClick"
            @refresh-schedule="loadSchedule"
            @add-new-request="handleAddNewRequest"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab"
            @page-changed="handlePageChanged"
            @load-more="handleLoadMore"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
            @reset-event-click="resetEventClick"
        />
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useCalendar } from "@/src/composables/useCalendar.js";
import { useResponsive } from "@/src/composables/useResponsive.js";
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from "../script/useTimekeepingApplication";
import { useApiRequest } from '../script/useApiRequest';
import simplebar from 'simplebar-vue';

// Components
import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import ApplicationModal from '../components/modals/ApplicationModal.vue';
import ApplicationMobileDrawer from '../components/mobile/ApplicationMobileDrawer.vue';

// Composables & Utils
const toast = useToast();
const store = useTimekeepingApplication();
const apiRequest = useApiRequest();
const { isMobile } = useResponsive();
const { eventSources, setEventSources } = useCalendar();

// Constants
const LOADING_DELAY = 200;
const TOAST_TIMEOUT = 3000;

// Refs
const calendarRef = ref(null);
const currentTab = ref('cs');
const isLoading = ref(false);
const selectedFile = ref(null);
const leaveInfo = ref({});
const currentEventInfo = ref({});

// Consolidated schedule data
const scheduleData = reactive({
    options: {},
    cutoffPeriod: {},
    holidays: [],
    appStatus: [],
    leaveCredits: { data: [] },
    applications: []
});

// Event click state
const eventState = reactive({
    isEventClick: false,
    details: {}
});

// Computed
const formattedPeriod = computed(() => {
    const { period_start, period_end } = scheduleData.cutoffPeriod;
    if (!period_start || !period_end) return '';
    return `${store.setFormattedDate(period_start)} to ${store.setFormattedDate(period_end)}`;
});

const dateValidator = computed(() => (info) => {
    if (!scheduleData.cutoffPeriod.period_start) return true;
    const selectedDate = new Date(info.startStr);
    const cutoffStart = new Date(scheduleData.cutoffPeriod.period_start);
    return !(scheduleData.cutoffPeriod.status === 0 && selectedDate < cutoffStart);
});

// Helper: Stop loading after delay
const stopLoading = (delay = LOADING_DELAY) => {
    setTimeout(() => { store.isLoading.value = false; }, delay);
};

// Helper: Execute viewApplication with loading management
const executeViewApplication = async (info, tab, page, mode, appendData = false) => {
    const result = await store.viewApplication(info, tab, page, scheduleData.cutoffPeriod, mode, appendData);
    stopLoading();
    return result;
};

// API: Load shift schedule
const loadSchedule = async () => {
    const fallbackData = {
        schedule: [{
            id: '1',
            title: 'Morning Shift',
            start: `${new Date().toISOString().split('T')[0]}T08:00:00`,
            end: `${new Date().toISOString().split('T')[0]}T17:00:00`,
            backgroundColor: '#007bff'
        }],
        application: [],
        options: {},
        cutoff_period: {
            period_start: new Date().toISOString().split('T')[0],
            period_end: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
            status: 1
        },
        holidays: [],
        app_stat: [],
        leaves: { data: [] }
    };

    try {
        isLoading.value = true;
        const response = await apiRequest.getShiftSchedule().catch(() => fallbackData);
        
        // Update schedule data
        Object.assign(scheduleData, {
            applications: response.application || [],
            options: response.options || {},
            cutoffPeriod: response.cutoff_period || fallbackData.cutoff_period,
            holidays: response.holidays || [],
            appStatus: response.app_stat || [],
            leaveCredits: response.leaves || { data: [] }
        });

        // Set calendar event sources
        setEventSources([
            { events: response.schedule || [], color: '#007bff' },
            { events: scheduleData.applications, color: '#28a745' }
        ]);
    } catch (error) {
        console.error('Error loading schedule:', error);
    } finally {
        isLoading.value = false;
    }
};

// Calendar Handlers
const handleDateSelect = async (info) => {
    currentEventInfo.value = info;
    
    if (isMobile()) {
        store.showApplicationModal.value = true;
        const startDate = new Date(info.startStr);
        const endDate = new Date(info.end ?? info.startStr);
        store.selectedDate.value = { 
            startDate: startDate.toISOString().split("T")[0],
            endDate: endDate.toISOString().split("T")[0]
        };
        return;
    }
    
    await executeViewApplication(info, currentTab.value, 1, 'selectDate');
};

const handleEventClick = async ({ event }) => {
    if (!event.extendedProps?.isApplication) return;
    
    currentTab.value = event.extendedProps.type;
    eventState.isEventClick = true;
    
    const result = await executeViewApplication(event, currentTab.value, 1, 'eventClick');
    eventState.details = result;
    currentEventInfo.value = event;
};

const handleEventDrop = (info) => info.revert();

// Application Handlers
const handleAddNewRequest = (type) => {
    store.checkExistingApplication(type, store.selectedDate.value).then(stopLoading);
};

const handleBackToList = () => {
    store.showNewRequestForm.value = false;
    store.appDetails.value = false;
    store.isLoading.value = true;
    stopLoading();
};

const handleAppSelected = (app) => {
    store.setAppSelected(app, currentTab.value);
    eventState.details = store.eventDetails.value;
    stopLoading();
};

const handleCancelApplication = (type) => {
    store.cancelApplication(type)
        .then((res) => {
            if (store.eventDetails.value.status === 0) {
                loadSchedule().then(() => toast.success(res.message, { timeout: TOAST_TIMEOUT }));
            }
        })
        .catch((error) => toast.error(error.message, { timeout: TOAST_TIMEOUT }));
};

const handleChangeTab = async (tab, title) => {
    currentTab.value = tab;
    store.currentText.value = title;
    store.showNewRequestForm.value = false;
    store.appDetails.value = false;
    await executeViewApplication(currentEventInfo.value, tab, 1);
};

const handlePageChanged = async (page) => {
    if (!currentEventInfo.value || !Object.keys(currentEventInfo.value).length) return;
    await executeViewApplication(currentEventInfo.value, currentTab.value, page);
};

const handleLoadMore = async (page) => {
    if (!currentEventInfo.value || !Object.keys(currentEventInfo.value).length) return;
    await executeViewApplication(currentEventInfo.value, currentTab.value, page, undefined, true);
};

const handleLeaveSelected = (leave) => {
    store.isLoading.value = true;
    
    if (leave.balance === 0) {
        toast.warning('You have no available leave credit for this leave type.', { timeout: TOAST_TIMEOUT });
        stopLoading();
        return;
    }
    
    leaveInfo.value = {
        idleave: leave.idleave,
        color: leave.color,
        title: leave.leavetype
    };
    store.availableLeaves.value = false;
    stopLoading();
};

const handleDisableDate = (date) => {
    const cutoffDate = new Date(scheduleData.cutoffPeriod.period_start);
    cutoffDate.setDate(cutoffDate.getDate() - 1);
    return new Date(date) <= cutoffDate;
};

const resetEventClick = (value) => {
    eventState.isEventClick = value;
    eventState.details = {};
};

const handleFileUpload = (event) => {
    selectedFile.value = event.target.files[0] || null;
};

// Event content renderer
const eventContentRenderer = (arg) => {
    const icon = arg.event.extendedProps?.icon || '';
    const title = arg.event.title;
    return { html: `<div class="fc-event-title fc-sticky">${icon ? `${icon} ` : ''}${title}</div>` };
};

// Lifecycle
onMounted(loadSchedule);
</script>