<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
</style>
<template>
    <div class="page-content">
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
            v-model:show="timekeepingApplicationStore.showApplicationModal.value" 
            :is-loading="timekeepingApplicationStore.isLoading.value"
            :app-view="timekeepingApplicationStore.appview.value" 
            :period="period" 
            :cutoff-period="cutoff_period"
            :selected-date="timekeepingApplicationStore.selectedDate.value"
            :selected-file="selectedFile"
            :option="option"
            :new-request-form="timekeepingApplicationStore.showNewRequestForm.value"
            :app-details="timekeepingApplicationStore.appDetails.value"
            :event-details="timekeepingApplicationStore.eventDetails.value"
            :tab="currentTab"
            :current-text="timekeepingApplicationStore.currentText.value"
            :available-leaves="timekeepingApplicationStore.availableLeaves.value"
            :leaves-credit="timekeepingApplicationStore.appleaves.value"
            :leave-info="leaveinfo"
            :disable-date="handleDisableDate"
            @refresh-schedule="getShiftSchedule"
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
            v-model:show="timekeepingApplicationStore.showApplicationModal.value"
            :is-loading="timekeepingApplicationStore.isLoading.value"
            :is-loading-more="timekeepingApplicationStore.isLoadingMore.value"
            :app-view="timekeepingApplicationStore.appview.value" 
            :period="period" 
            :cutoff-period="cutoff_period"
            :selected-date="timekeepingApplicationStore.selectedDate.value"
            :selected-file="selectedFile"
            :option="option"
            :new-request-form="timekeepingApplicationStore.showNewRequestForm.value"
            :app-details="timekeepingApplicationStore.appDetails.value"
            :event-details="timekeepingApplicationStore.eventDetails.value"
            :tab="currentTab"
            :current-text="timekeepingApplicationStore.currentText.value"
            :available-leaves="timekeepingApplicationStore.availableLeaves.value"
            :leaves-credit="timekeepingApplicationStore.appleaves.value"
            :leave-info="leaveinfo"
            :disable-date="handleDisableDate"
            @refresh-schedule="getShiftSchedule"
            @add-new-request="handleAddNewRequest"
            @back-to-list="handleBackToList"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab"
            @page-changed="handlePageChanged"
            @load-more="handleLoadMore"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
        />
    </div>
</template>

<script setup>
import { ref, inject, onMounted, computed } from "vue";
import { useCalendar } from "@/src/composables/useCalendar.js";
import { useResponsive } from "@/src/composables/useResponsive.js";
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from "../script/useTimekeepingApplication";
import { useApiRequest } from '../script/useApiRequest';
import simplebar from 'simplebar-vue';

// components
import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import ApplicationModal from '../components/modals/ApplicationModal.vue';
import ApplicationMobileDrawer from '../components/mobile/ApplicationMobileDrawer.vue';

const toast = useToast();

const timekeepingApplicationStore = useTimekeepingApplication();
const apiRequest = useApiRequest();
const { isMobile } = useResponsive();
        
// Initialize calendar composable
const { 
    calendarEvents, 
    eventSources, 
    setEvents, 
    setEventSources,
    createDateValidator,
    createEventContentRenderer
} = useCalendar();

const isLoading = ref(false);
const leaveinfo = ref({});
const calendarRef = ref(null);
const currentTab = ref('cs');
const applicationEvents = ref([]);
const option = ref([]);
const cutoff_period = ref({});
const upcoming_holiday = ref([]);
const app_status = ref([]);
const leave_credits = ref([]);
const period = ref('');
const eventsInfo = ref({});
const getShiftSchedule = async () => {
    try {
        
        // Fallback data if API fails
        const fallbackData = {
            schedule: [
                {
                    id: '1',
                    title: 'Morning Shift',
                    start: new Date().toISOString().split('T')[0] + 'T08:00:00',
                    end: new Date().toISOString().split('T')[0] + 'T17:00:00',
                    backgroundColor: '#007bff'
                }
            ],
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

        let responseData = fallbackData;
        
        try {
            isLoading.value = true;
            responseData = await apiRequest.getShiftSchedule();
        } catch (apiError) {
            console.warn('API call failed, using fallback data:', apiError);
        }

        // Don't use setEvents, only use eventSources to avoid duplication
        // setEvents(responseData.schedule || []);
        applicationEvents.value = responseData.application || [];
        option.value = responseData.options || {};
        cutoff_period.value = responseData.cutoff_period || fallbackData.cutoff_period;
        upcoming_holiday.value = responseData.holidays || [];
        app_status.value = responseData.app_stat || [];
        leave_credits.value = responseData.leaves || { data: [] };

        const startDate = cutoff_period.value.period_start;
        const endDate = cutoff_period.value.period_end;
        period.value = `${timekeepingApplicationStore.setFormattedDate(startDate)} to ${timekeepingApplicationStore.setFormattedDate(endDate)}`;
        
        // Use eventSources only - this prevents duplication
        setEventSources([
            { events: responseData.schedule || [], color: '#007bff' },
            { events: applicationEvents.value, color: '#28a745' }
        ]);
        
    } catch (error) {
        console.error('Error loading schedule:', error);
    } finally {
        isLoading.value = false;       
    }
}

// Calendar event handlers
const handleDateSelect = async (info) => {
    eventsInfo.value = info;
    
    // On mobile, just open the drawer and show the menu first
    // The API call will be triggered when the user selects a tab
    if (isMobile()) {
        timekeepingApplicationStore.showApplicationModal.value = true;
        
        // Store the selected date info for later use
        const startDate = new Date(info.startStr);
        const endDate = new Date(info.end ?? info.startStr);
        timekeepingApplicationStore.selectedDate.value = { 
            startDate: startDate.toISOString().split("T")[0],
            endDate: endDate.toISOString().split("T")[0]
        };
        return;
    }
    
    // Desktop: call viewApplication immediately
    await timekeepingApplicationStore.viewApplication(info, currentTab.value, 1, cutoff_period.value, 'selectDate').then(() => {
        setTimeout(() => {
           timekeepingApplicationStore.isLoading.value = false;
        }, 200);
    });
};

const handleEventClick = async ({ event }) => {
    if (event.extendedProps && event.extendedProps.isApplication) {
        currentTab.value = event.extendedProps.type;
        await timekeepingApplicationStore.viewApplication(event, currentTab.value, 1, cutoff_period.value, 'eventClick').then(() => {
            setTimeout(() => {
                timekeepingApplicationStore.isLoading.value = false;
            }, 200);
            eventsInfo.value = event;
        });
    }
};

const handleEventDrop = (info) => {
    info.revert();
};

const handleAddNewRequest = (type) => {
    timekeepingApplicationStore.checkExistingApplication(type).then(() => {
        setTimeout(() => {
            timekeepingApplicationStore.isLoading.value = false;
        }, 200);
    });
};

const handleBackToList = (type) => {
    timekeepingApplicationStore.showNewRequestForm.value = false;
    timekeepingApplicationStore.appDetails.value = false;
    timekeepingApplicationStore.isLoading.value = true;
    setTimeout(() => {
        timekeepingApplicationStore.isLoading.value = false;
    }, 200);
};

const handleAppSelected = (app) => {
    timekeepingApplicationStore.setAppSelected(app, currentTab.value);
    setTimeout(() => {
        timekeepingApplicationStore.isLoading.value = false;
    }, 200);
};

const handleCancelApplication = (type) => {
    timekeepingApplicationStore.cancelApplication(type).then((res) => {
        if(timekeepingApplicationStore.eventDetails.value.status === 0){
            getShiftSchedule().then(() => {
                toast.success(res.message, { timeout: 3000 });
            })
        }
    }).catch((error) => {
        toast.error(error.message, { timeout: 3000 });
    });
};

const handleChangeTab = async (tab, title) => {
    currentTab.value = tab;
    timekeepingApplicationStore.currentText.value = title;  
    timekeepingApplicationStore.showNewRequestForm.value = false;
    timekeepingApplicationStore.appDetails.value = false;
    await timekeepingApplicationStore.viewApplication(eventsInfo.value, currentTab.value, 1, cutoff_period.value).then(() => {
        setTimeout(() => {
           timekeepingApplicationStore.isLoading.value = false;
        }, 200);
    });
};

const handlePageChanged = async (page) => {
    if (eventsInfo.value && Object.keys(eventsInfo.value).length > 0) {
        await timekeepingApplicationStore.viewApplication(eventsInfo.value, currentTab.value, page, cutoff_period.value).then(() => {
            setTimeout(() => {
                timekeepingApplicationStore.isLoading.value = false;
            }, 200);
        });
    }
}

// For mobile infinite scroll - appends data instead of replacing
const handleLoadMore = async (page) => {
    if (eventsInfo.value && Object.keys(eventsInfo.value).length > 0) {
        await timekeepingApplicationStore.viewApplication(eventsInfo.value, currentTab.value, page, cutoff_period.value, undefined, true).then(() => {
            setTimeout(() => {
                timekeepingApplicationStore.isLoading.value = false;
            }, 200);
        });
    }
}

const handleLeaveSelected = async (leave) => {
    timekeepingApplicationStore.isLoading.value = true;
    if(leave.balance == 0){
        toast.warning('You have no available leave credit for this leave type.', { timeout: 3000 });
        setTimeout(() => {
            timekeepingApplicationStore.isLoading.value = false;
        }, 200);
        return;
    }
    
    leaveinfo.value = {
        idleave : leave.idleave,
        color : leave.color,
        title : leave.leavetype,
    };

    timekeepingApplicationStore.availableLeaves.value = false;
    setTimeout(() => {
        timekeepingApplicationStore.isLoading.value = false;
    }, 200);
};

const handleDisableDate = (date) => {
    const cutoffDate = new Date(cutoff_period.value.period_start);
    cutoffDate.setDate(cutoffDate.getDate() - 1);

    const currentDate = new Date(date);
    return currentDate <= cutoffDate;
};

// Create date validator for the calendar
const dateValidator = computed(() => {
    return (info) => {
        if (!cutoff_period.value.period_start) return true;
        
        const selectedDate = new Date(info.startStr);
        const cutoffStart = new Date(cutoff_period.value.period_start);
        
        if (cutoff_period.value.status === 0 && selectedDate < cutoffStart) {
            return false;
        }
        
        return true;
    };
});

// Create event content renderer
const eventContentRenderer = (arg) => {
    if (arg.event.extendedProps && arg.event.extendedProps.icon) {
        const icon = arg.event.extendedProps.icon;
        return { html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>` };
    }
    return { html: `<div class="fc-event-title fc-sticky">${arg.event.title}</div>` };
};

const selectedFile = ref(null);
const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        selectedFile.value = file;
    } else {
        selectedFile.value = null;
    }
}

onMounted(async () => {
    await getShiftSchedule();
});
</script>