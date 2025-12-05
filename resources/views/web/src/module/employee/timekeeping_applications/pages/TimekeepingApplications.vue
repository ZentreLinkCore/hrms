<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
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
        <ApplicationModal 
            v-model:show="timekeepingApplicationStore.showApplicationModal.value" 
            :app-view="timekeepingApplicationStore.appview.value" 
            :period="period" 
            :selected-date="timekeepingApplicationStore.selectedDate.value"
            :option="option"
            :new-request-form="timekeepingApplicationStore.showNewRequestForm.value"
            :app-details="timekeepingApplicationStore.appDetails.value"
            :event-details="timekeepingApplicationStore.eventDetails.value"
            :tab="currentTab"
            :current-text="timekeepingApplicationStore.currentText.value"
            @refresh-schedule="getShiftSchedule"
            @add-new-request="handleAddNewRequest"
            @back-to-list="handleBackToList"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab"
            @page-changed="handlePageChanged"
        />
    </div>
</template>

<script setup>
import { ref, inject, onMounted, onBeforeUnmount, computed } from "vue";
import { useCalendar } from "@/src/composables/useCalendar.js";
import simplebar from 'simplebar-vue';
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import { useToast } from "vue-toastification";
import { format, parse, parseISO } from 'date-fns';
import { useTimekeepingApplication } from "../script/useTimekeepingApplication";
import { useApiRequest } from '../script/useApiRequest';

// components
import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import ApplicationModal from '../components/modals/ApplicationModal.vue';

const toast = useToast();
const isLoading = ref(false);
const isLoadingFormSetup = ref(null);
const leaveinfo = ref({});

const user = inject('user');

const timekeepingApplicationStore = useTimekeepingApplication();
const apiRequest = useApiRequest();
        
// Initialize calendar composable
const { 
    calendarEvents, 
    eventSources, 
    setEvents, 
    setEventSources,
    createDateValidator,
    createEventContentRenderer
} = useCalendar();

const calendarRef = ref(null);

const currentTab = ref('cs');
const currentText = ref('Change Shift');
const tabCollapse = ref('hide');
const tabCollapseRef = ref(null);

const showApplicationModal = ref(false);

const changeTab = async (tab, text) => {
    currentTab.value = tab;
    currentText.value = text;
    timekeepingApplicationStore.currentTab.value = tab;
    
    if (eventsInfo.value && Object.keys(eventsInfo.value).length > 0) {
        await timekeepingApplicationStore.viewApplication(eventsInfo.value, 1, 'selectDate', cutoff_period.value);
    }
    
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

const applicationEvents = ref([]);
const option = ref([]);
const cutoff_period = ref({});
const upcoming_holiday = ref([]);
const app_status = ref([]);
const leave_credits = ref([]);
const period = ref('');
const eventsInfo = ref({});
const viewApp = ref(false);
const getShiftSchedule = async () => {
    isLoadingFormSetup.value = 'calendar';
    try {
        console.log('Loading shift schedule...');
        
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
            const response = await http.get("api/employee/shift_schedule");
            responseData = response.data;
            console.log('API response received:', responseData);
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

        let formattedPeriod = cutoff_period.value.period_start + ' - ' + cutoff_period.value.period_end;
        const [startDate, endDate] = formattedPeriod.split(' - ').map(parseISO);

        const getFormattedDate = (date) => format(date, "MMM d, yyyy");
        period.value = `${getFormattedDate(startDate)} to ${getFormattedDate(endDate)}`;
        
        // Use eventSources only - this prevents duplication
        setEventSources([
            { events: responseData.schedule || [], color: '#007bff' },
            { events: applicationEvents.value, color: '#28a745' }
        ]);
        
        console.log('Calendar data loaded successfully');
    } catch (error) {
        console.error('Error loading schedule:', error);
    } finally {
        isLoading.value = false;       
    }
}

// Calendar event handlers
const handleDateSelect = async (info) => {
    await timekeepingApplicationStore.viewApplication(info, currentTab.value, 1, cutoff_period.value, 'selectDate');
    eventsInfo.value = info;
};

const handleEventClick = async ({ event }) => {
    if (event.extendedProps && event.extendedProps.isApplication) {
        currentTab.value = event.extendedProps.type;
        await timekeepingApplicationStore.viewApplication(event, currentTab.value, 1, cutoff_period.value, 'eventClick');
        eventsInfo.value = event;
    }
};

const handleEventDrop = (info) => {
    info.revert();
};

const handleAddNewRequest = (type) => {
    timekeepingApplicationStore.checkExistingApplication(type);

    if(type === 'leave'){
        availableLeaves.value = true;
        timekeepingApplicationStore.showNewRequestForm.value = true;
        timekeepingApplicationStore.appDetails.value = false;
        isLoading.value = true;
        isLoadingFormSetup.value = 'app';
        http.post("api/employee/getLeavesCredit").then((res) => {
            appleaves.value = res.data;
            isLoading.value = false;
        });
    }
};

const handleBackToList = (type) => {
    timekeepingApplicationStore.showNewRequestForm.value = false;
    timekeepingApplicationStore.appDetails.value = false;
};

const handleAppSelected = async (application) => {
    timekeepingApplicationStore.appDetails.value = true;
    timekeepingApplicationStore.showNewRequestForm.value = true;

    timekeepingApplicationStore.eventDetails.value = {
        'id': application.id,
        'docnumber': application.docnumber,
        'date': application.date,
        'remarks': application.remarks,
        'status': application.status,
        'approver': application.approver,
    }
    
    if(currentTab.value === 'cs'){
        timekeepingApplicationStore.eventDetails.value['old_shift'] = application.oldshift_str;
        timekeepingApplicationStore.eventDetails.value['new_shift'] = application.newshift_str;
    }
    
    if(currentTab.value === 'aa'){
        timekeepingApplicationStore.eventDetails.value['timein'] = application.stime;
        timekeepingApplicationStore.eventDetails.value['timeout'] = application.etime;
        timekeepingApplicationStore.eventDetails.value['hrs'] = application.hrs;
    }

    if(currentTab.value === 'ot'){
        timekeepingApplicationStore.eventDetails.value['stime'] = application.stime;
        timekeepingApplicationStore.eventDetails.value['etime'] = application.etime;
        timekeepingApplicationStore.eventDetails.value['planhrs'] = application.planhrs;
    }

    if(currentTab.value === 'obt'){    
        timekeepingApplicationStore.eventDetails.value['obt_type'] = application.obt_type;
        timekeepingApplicationStore.eventDetails.value['hrs'] = application.hrs;
    }

    if(currentTab.value === 'leave'){    
        timekeepingApplicationStore.eventDetails.value['shift'] = application.shift_str;
        timekeepingApplicationStore.eventDetails.value['stime'] = application.stime;
        timekeepingApplicationStore.eventDetails.value['etime'] = application.etime;
        timekeepingApplicationStore.eventDetails.value['hrs'] = application.hrs;
        timekeepingApplicationStore.eventDetails.value['type'] = application.type;
    }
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
    await timekeepingApplicationStore.viewApplication(eventsInfo.value, currentTab.value, 1, cutoff_period.value);
};

const handlePageChanged = async (page) => {
    if (eventsInfo.value && Object.keys(eventsInfo.value).length > 0) {
        await timekeepingApplicationStore.viewApplication(eventsInfo.value, currentTab.value, page, cutoff_period.value);
    }
}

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

const disableDate = (date) => {
    if(currentTab.value == 'ot') {
        if (!timekeepingApplicationStore.selectedDate.value.startDate) return true;

        const startDate = new Date(timekeepingApplicationStore.selectedDate.value.startDate);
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

const isNewRequest = ref({
    cs: false,
    aa: false,
    ot: false,
    obt: false,
    leave: false
});

const appDetails = ref(false);

const changePage = async (page) => {
    if (eventsInfo.value && Object.keys(eventsInfo.value).length > 0) {
        timekeepingApplicationStore.currentTab.value = currentTab.value;
        await timekeepingApplicationStore.viewApplication(eventsInfo.value, page, 'selectDate', cutoff_period.value);
    }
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
        const startDate = new Date(timekeepingApplicationStore.selectedDate.value.startDate);
        const endDate = new Date(timekeepingApplicationStore.selectedDate.value.endDate);
        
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
            'date' : timekeepingApplicationStore.selectedDate.value,
            'type' : 'ot',
        }
        
        http.post("api/employee/checkExistingLogs", params).then((res) => {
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
            'date' : timekeepingApplicationStore.selectedDate.value,
            'type' : 'aa',
        }

        http.post("api/employee/checkExistingLogs", params).then((res) => {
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
        http.post("api/employee/getLeavesCredit").then((res) => {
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

    await http.post("api/employee/generate_schedule", params).then((res) => {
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
    isModalOpen.value.hide();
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
    
    http.post("api/employee/submit_application", params).then((res) => {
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
    if(timekeepingApplicationStore.eventDetails.value.status === 0){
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
                showApplicationModal.value = false;
                isLoading.value = true;
                isLoadingFormSetup.value = 'calendar';

                const params = {
                    'id' : timekeepingApplicationStore.eventDetails.value.id,
                    'type' : type,
                }

                http.post("api/employee/cancel_application", params).then((res) => {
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

    timekeepingApplicationStore.eventDetails.value = {
        'id': data.id,
        'docnumber': data.docnumber,
        'date': data.date,
        'remarks': data.remarks,
        'status': data.status,
        'approver': data.approver,
    }
    
    if(type === 'cs'){
        timekeepingApplicationStore.eventDetails.value['old_shift'] = data.oldshift_str;
        timekeepingApplicationStore.eventDetails.value['new_shift'] = data.newshift_str;
    }
    
    if(type === 'aa'){
        timekeepingApplicationStore.eventDetails.value['timein'] = data.stime;
        timekeepingApplicationStore.eventDetails.value['timeout'] = data.etime;
        timekeepingApplicationStore.eventDetails.value['hrs'] = data.hrs;
    }

    if(type === 'ot'){
        timekeepingApplicationStore.eventDetails.value['stime'] = data.stime;
        timekeepingApplicationStore.eventDetails.value['etime'] = data.etime;
        timekeepingApplicationStore.eventDetails.value['planhrs'] = data.planhrs;
    }

    if(type === 'obt'){    
        timekeepingApplicationStore.eventDetails.value['obt_type'] = data.obt_type;
        timekeepingApplicationStore.eventDetails.value['hrs'] = data.hrs;
    }

    if(type === 'leave'){    
        timekeepingApplicationStore.eventDetails.value['shift'] = data.shift_str;
        timekeepingApplicationStore.eventDetails.value['stime'] = data.stime;
        timekeepingApplicationStore.eventDetails.value['etime'] = data.etime;
        timekeepingApplicationStore.eventDetails.value['hrs'] = data.hrs;
        timekeepingApplicationStore.eventDetails.value['type'] = data.type;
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

onMounted(async () => {
    await getShiftSchedule();
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<script>
export default {
    components: {
        CalendarComponent,
        simplebar,
        SmallSpinner,
        Loading: SmallSpinner,
        ApplicationModal,
        Toast: () => import('primevue/toast')
    }
}
</script>