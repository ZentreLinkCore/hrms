<style lang="scss">
// Global mobile styles - applies to all mobile views
@use '/resources/views/web/assets/scss/mobile' as *;
</style>

<template>
    <div class="mobile-layout">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- Main Content Area -->
        <div class="mobile-content">
            <router-view />
        </div>

        <!-- Bottom Navigation - Employee Portal -->
        <nav v-if="isEmployeePortal" class="bottom-nav-ios">
            <router-link 
                to="/employee/dashboard" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/dashboard') }"
            >
                <i class="fas fa-home"></i>
                <span>Home</span>
            </router-link>

            <router-link 
                to="/employee/timesheet-details" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/timesheet-details') }"
            >
                <i class="fas fa-clock"></i>
                <span>Timesheet</span>
            </router-link>

            <button 
                type="button"
                class="nav-item nav-item-center" 
                @click="showApplySheet = true"
            >
                <div class="nav-fab">
                    <i class="fas fa-plus"></i>
                </div>
                <span>Apply</span>
            </button>

            <router-link 
                to="/employee/application-status" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/application-status') }"
            >
                <i class="fas fa-list-alt"></i>
                <span>Status</span>
            </router-link>

            <router-link 
                to="/employee/employee-details" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/employee-details') }"
            >
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </router-link>
        </nav>

        <!-- Apply Bottom Sheet -->
        <MobileSheetModal 
            v-model:show="showApplySheet" 
            title="New Application"
            :show-close="false"
        >
            <template #header>
                <div class="apply-sheet-header">
                    <h3>New Application</h3>
                    <p>What would you like to apply for?</p>
                </div>
            </template>
            
            <div class="sheet-options">
                <button 
                    v-for="option in applicationOptions" 
                    :key="option.type"
                    class="sheet-option"
                    @click="selectApplicationType(option.type)"
                >
                    <div class="option-icon" :class="option.type">
                        <i :class="option.icon"></i>
                    </div>
                    <div class="option-info">
                        <span class="option-name">{{ option.name }}</span>
                        <span class="option-desc">{{ option.description }}</span>
                    </div>
                    <i class="fas fa-chevron-right option-arrow"></i>
                </button>
            </div>
        </MobileSheetModal>

        <!-- Calendar Picker Modal -->
        <CalendarPickerModal 
            v-model:show="showCalendarPicker"
            :title="calendarPickerTitle"
            :range-mode="isRangeMode"
            :application-type="pendingAppType"
            :holidays="scheduleData.holidays"
            :applications="scheduleData.applications"
            :schedule="scheduleData.schedule"
            :show-legend="true"
            @confirm="handleCalendarConfirm"
        />

        <!-- Application Mobile Drawer -->
        <ApplicationMobileDrawer 
            v-model:show="showApplicationDrawer"
            :mode="drawerMode"
            :is-loading="isLoading"
            :app-view="store.appview.value" 
            :period="formattedPeriod" 
            :cutoff-period="scheduleData.cutoffPeriod"
            :selected-date="selectedDate"
            :selected-file="selectedFile"
            :option="scheduleData.options"
            :event-details="eventState.details"
            :tab="currentTab"
            :current-text="currentText"
            :available-leaves="store.availableLeaves.value"
            :leaves-credit="store.appleaves.value"
            :leave-info="leaveInfo"
            @refresh-schedule="loadScheduleData"
            @reload-list="handleReloadList"
            @add-new-request="handleAddNewRequest"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="onChangeTab"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
            @reset-event-click="handleResetEventClick"
        />
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import MobileSheetModal from '@/src/components/MobileSheetModal.vue';
import CalendarPickerModal from '@/src/module/employee/timekeeping_applications/components/mobile/CalendarPickerModal.vue';
import ApplicationMobileDrawer from '@/src/module/employee/timekeeping_applications/components/mobile/ApplicationMobileDrawer.vue';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/script/useTimekeepingApplication.js';
import { useApiRequest } from '@/src/module/employee/timekeeping_applications/script/useApiRequest.js';

const route = useRoute();
const router = useRouter();
const store = useTimekeepingApplication();
const apiRequest = useApiRequest();

// State
const isRefreshing = ref(false);
const showApplySheet = ref(false);
const showCalendarPicker = ref(false);
const calendarPickerTitle = ref('Select Date');
const pendingAppType = ref(null);

// Application drawer state
const showApplicationDrawer = ref(false);
const drawerMode = ref('create');
const currentTab = ref('cs');
const currentText = ref('Change Shift');
const selectedDate = ref({});
const isLoading = ref(false);
const selectedFile = ref(null);
const leaveInfo = ref({});

// Schedule data for the drawer
const scheduleData = reactive({
    options: {},
    cutoffPeriod: {},
    holidays: [],
    appStatus: [],
    leaveCredits: { data: [] },
    applications: [],
    schedule: []
});

// Event state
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

// Application options
const applicationOptions = [
    { 
        type: 'cs', 
        name: 'Change Shift', 
        description: 'Request to change your work schedule',
        icon: 'fas fa-exchange-alt' 
    },
    { 
        type: 'aa', 
        name: 'Attendance Adjustment', 
        description: 'Correct missing or incorrect attendance',
        icon: 'fas fa-clock' 
    },
    { 
        type: 'ot', 
        name: 'Overtime', 
        description: 'Apply for overtime work',
        icon: 'fas fa-user-clock' 
    },
    { 
        type: 'obt', 
        name: 'Official Business Trip', 
        description: 'Request for official business or travel',
        icon: 'fas fa-briefcase' 
    },
    { 
        type: 'leave', 
        name: 'Leave', 
        description: 'Apply for vacation, sick, or other leave',
        icon: 'fas fa-calendar-minus' 
    },
];

// Check if we're in employee portal
const isEmployeePortal = computed(() => route.path.startsWith('/employee'));

// Determine if range mode should be enabled based on app type
const isRangeMode = computed(() => {
    // Only leave and OBT support date ranges
    return ['leave', 'obt'].includes(pendingAppType.value);
});

// Check if current route matches or starts with the given path
const isActiveRoute = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};

// Get title for calendar picker based on app type
const getCalendarTitle = (type) => {
    const titles = {
        leave: 'Select Leave Dates',
        obt: 'Select OBT Dates',
        cs: 'Select Change Shift Date',
        ot: 'Select Overtime Date',
        aa: 'Select Adjustment Date'
    };
    return titles[type] || 'Select Date';
};

// Select application type and show calendar picker
const selectApplicationType = (type) => {
    showApplySheet.value = false;
    pendingAppType.value = type;
    calendarPickerTitle.value = getCalendarTitle(type);
    
    // Load schedule data in background if not loaded
    if (!scheduleData.holidays.length) {
        loadScheduleData();
    }
    
    // Show calendar picker immediately after sheet starts closing
    requestAnimationFrame(() => {
        showCalendarPicker.value = true;
    });
};

// Get type name for display
const getTypeName = (type) => {
    const names = {
        cs: 'Change Shift',
        ot: 'Overtime',
        obt: 'Official Business Trip',
        leave: 'Leave',
        aa: 'Attendance Adjustment'
    };
    return names[type] || 'Application';
};

// Load schedule data for the drawer
const loadScheduleData = async () => {
    try {
        const response = await apiRequest.getShiftSchedule();
        if (response) {
            scheduleData.options = response.options || {};
            scheduleData.cutoffPeriod = response.cutoff_period || {};
            scheduleData.holidays = response.holidays || [];
            scheduleData.schedule = response.schedule || [];
            scheduleData.applications = response.application || [];
            scheduleData.appStatus = response.app_status || [];
            scheduleData.leaveCredits = response.leavecredits || { data: [] };
        }
    } catch (error) {
        console.error('Failed to load schedule data:', error);
    }
};

// Handle calendar date selection confirmation - show drawer directly
const handleCalendarConfirm = async (dates) => {
    console.log('handleCalendarConfirm called', { dates, pendingAppType: pendingAppType.value });
    
    if (pendingAppType.value) {
        const appType = pendingAppType.value;
        pendingAppType.value = null;
        
        // Load schedule data if not loaded
        if (!scheduleData.cutoffPeriod.period_start) {
            await loadScheduleData();
        }
        
        // Set up drawer state
        currentTab.value = appType;
        currentText.value = getTypeName(appType);
        selectedDate.value = {
            startDate: dates.startDate,
            endDate: dates.endDate
        };
        drawerMode.value = 'create';
        
        console.log('Opening drawer with:', { currentTab: currentTab.value, selectedDate: selectedDate.value });
        
        // Show the drawer after a short delay
        setTimeout(() => {
            showApplicationDrawer.value = true;
            console.log('showApplicationDrawer set to true');
            
            if (appType === 'leave') {
                store.availableLeaves.value = true;
            }
        }, 300);
    }
};

// Drawer event handlers
const handleReloadList = async (tab) => {
    await loadScheduleData();
};

const handleAddNewRequest = (type) => {
    if (type === 'leave') {
        store.availableLeaves.value = true;
    }
};

const handleAppSelected = (app) => {
    // Handle application selection
};

const handleCancelApplication = () => {
    showApplicationDrawer.value = false;
};

const onChangeTab = (tab, title) => {
    currentTab.value = tab;
    currentText.value = title;
};

const handleLeaveSelected = (leave) => {
    leaveInfo.value = {
        idleave: leave.idleave,
        color: leave.color,
        title: leave.leavetype
    };
    store.availableLeaves.value = false;
};

const handleFileUpload = (event) => {
    selectedFile.value = event.target.files[0] || null;
};

const handleResetEventClick = () => {
    drawerMode.value = 'create';
    eventState.isEventClick = false;
    eventState.details = {};
};

// Load schedule data on mount if in employee portal
onMounted(() => {
    if (isEmployeePortal.value) {
        loadScheduleData();
    }
});
</script>
