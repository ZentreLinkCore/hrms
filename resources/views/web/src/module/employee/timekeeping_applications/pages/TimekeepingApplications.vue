<template>
    <!-- Mobile View -->
    <TimekeepingApplicationsMobile v-if="isMobile()" />

    <!-- Desktop View -->
    <TimekeepingApplicationsDesktop v-else />
</template>

<script setup>
import { ref, reactive, computed, onMounted, provide } from "vue";
import { useCalendar } from "@/src/composables/useCalendar.js";
import { useResponsive } from "@/src/composables/useResponsive.js";
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from "../script/useTimekeepingApplication";
import { useApiRequest } from '../script/useApiRequest';

// Components
import TimekeepingApplicationsMobile from './TimekeepingApplicationsMobile.vue';
import TimekeepingApplicationsDesktop from './TimekeepingApplicationsDesktop.vue';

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
    applications: [],
    schedule: []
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
            leaveCredits: response.leaves || { data: [] },
            schedule: response.schedule || []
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
        
        // Use local date formatting to avoid timezone issues
        const formatLocalDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };
        
        store.selectedDate.value = { 
            startDate: formatLocalDate(startDate),
            endDate: formatLocalDate(endDate)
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
    store.cancelApplication(type).then((res) => {
        if (store.eventDetails.value.status == 0) {
            loadSchedule().then(() => toast.success(res.message, { timeout: TOAST_TIMEOUT }));
        }
    }).catch((error) => toast.error(error.message, { timeout: TOAST_TIMEOUT }));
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

// Provide shared state and methods to child components
provide('timekeepingApp', {
    // State
    store,
    scheduleData,
    eventState,
    eventSources,
    calendarRef,
    currentTab,
    isLoading,
    selectedFile,
    leaveInfo,
    
    // Computed
    formattedPeriod,
    dateValidator,
    
    // Methods
    loadSchedule,
    handleDateSelect,
    handleEventClick,
    handleEventDrop,
    handleAddNewRequest,
    handleBackToList,
    handleAppSelected,
    handleCancelApplication,
    handleChangeTab,
    handlePageChanged,
    handleLoadMore,
    handleLeaveSelected,
    handleDisableDate,
    resetEventClick,
    handleFileUpload,
    eventContentRenderer
});

// Lifecycle
onMounted(loadSchedule);
</script>