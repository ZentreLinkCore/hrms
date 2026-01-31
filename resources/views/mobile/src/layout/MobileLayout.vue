<style lang="scss">
// Global mobile styles - applies to all mobile views
@use '/resources/views/mobile/assets/scss/module/employee' as *;
</style>

<template>
    <div class="mobile-layout">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- Top Header - Employee Portal -->
        <header v-if="isEmployeePortal" class="app-header">
            <div class="header-left">
                <div class="app-logo">
                    <!-- SUBuilder Logo - Startup Builder -->
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" rx="10" fill="url(#subuilder-gradient)"/>
                        <path d="M12 26C12 26 12 22 16 22C20 22 20 18 20 18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <path d="M20 18C20 18 20 22 24 22C28 22 28 26 28 26" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <path d="M20 10V18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="20" cy="30" r="3" fill="white"/>
                        <defs>
                            <linearGradient id="subuilder-gradient" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#6366f1"/>
                                <stop offset="1" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="app-brand">
                    <span class="app-title">SUBuilder</span>
                    <span class="portal-badge">Employee Portal</span>
                </div>
            </div>
            <div class="header-right">
                <button 
                    class="header-action-btn theme-toggle-btn" 
                    :class="{ 'is-animating': isThemeAnimating }"
                    @click="toggleTheme" 
                    :title="isDarkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                >
                    <i class="fas fa-sun theme-icon sun-icon" :class="{ 'active': !isDarkMode }"></i>
                    <i class="fas fa-moon theme-icon moon-icon" :class="{ 'active': isDarkMode }"></i>
                </button>
                <button 
                    v-if="Array.isArray(user.portal_access) && Number(user.portal_access.length) > 1"
                    class="header-action-btn"
                    @click="showPortalSheet = true"
                    title="Switch Portal"
                >
                    <i class="fas fa-house-user"></i>
                </button>
                <button class="header-action-btn" @click="showNotifications">
                    <i class="fas fa-bell"></i>
                    <span v-if="unreadNotifications > 0" class="action-badge">{{ unreadNotifications }}</span>
                </button>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="mobile-content" :class="{ 'has-header': isEmployeePortal }">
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

        <!-- Portal Access Sheet -->
        <MobileSheetModal 
            v-model:show="showPortalSheet" 
            title="Portal Access"
            :show-close="false"
        >
            <template #header>
                <div class="apply-sheet-header">
                    <h3>Portal Access</h3>
                    <p>Switch to another portal</p>
                </div>
            </template>
            
            <div class="sheet-options">
                <button 
                    v-for="(portal, index) in user.portal_access" 
                    :key="index"
                    class="sheet-option"
                    @click="goToDashboard(portal.dashboardPath)"
                >
                    <div class="option-icon" :class="`bg-${portal.color}-subtle`">
                        <i :class="`${portal.icon} text-${portal.color}`"></i>
                    </div>
                    <div class="option-info">
                        <span class="option-name">{{ portal.text }}</span>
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
import { ref, reactive, computed, onMounted, inject } from "vue";
import { useRoute, useRouter } from "vue-router";
import { getStoredTheme, setTheme } from '@/src/utils/theme.js';
import MobileSheetModal from '@mobile/src/components/MobileSheetModal.vue';
import CalendarPickerModal from '@mobile/src/module/employee/timekeeping_applications/components/CalendarPickerModal.vue';
import ApplicationMobileDrawer from '@mobile/src/module/employee/timekeeping_applications/components/ApplicationMobileDrawer.vue';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/script/useTimekeepingApplication.js';
import { useApiRequest } from '@/src/module/employee/timekeeping_applications/script/useApiRequest.js';
import { TYPE_NAMES, TYPE_ICONS } from '@/src/utils/constants';

const route = useRoute();
const router = useRouter();
const store = useTimekeepingApplication();
const apiRequest = useApiRequest();

// Inject user from parent layout
const user = inject('user', ref({}));

// State
const isRefreshing = ref(false);
const showApplySheet = ref(false);
const showPortalSheet = ref(false);
const unreadNotifications = ref(5); // Connect to your notifications API
const isDarkMode = ref(true); // Dark mode state
const isThemeAnimating = ref(false); // Theme toggle animation state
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
        name: TYPE_NAMES.cs, 
        description: 'Request to change your work schedule',
        icon: TYPE_ICONS.cs 
    },
    { 
        type: 'aa', 
        name: TYPE_NAMES.aa, 
        description: 'Correct missing or incorrect attendance',
        icon: TYPE_ICONS.aa
    },
    { 
        type: 'ot', 
        name: TYPE_NAMES.ot, 
        description: 'Apply for overtime work',
        icon: TYPE_ICONS.ot 
    },
    { 
        type: 'obt', 
        name: TYPE_NAMES.obt, 
        description: 'Request for official business or travel',
        icon: TYPE_ICONS.obt 
    },
    { 
        type: 'leave', 
        name: TYPE_NAMES.leave, 
        description: 'Apply for vacation, sick, or other leave',
        icon: TYPE_ICONS.leave 
    },
];

// Check if we're in employee portal
const isEmployeePortal = computed(() => route.path.startsWith('/employee'));

// Determine if range mode should be enabled based on app type
const isRangeMode = computed(() => {
    // Only leave and OBT support date ranges
    return ['aa', 'leave', 'obt'].includes(pendingAppType.value);
});

// Check if current route matches or starts with the given path
const isActiveRoute = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};

// Header navigation
const toggleTheme = () => {
    // Start animation
    isThemeAnimating.value = true;
    
    // Toggle theme after brief delay for animation
    setTimeout(() => {
        isDarkMode.value = !isDarkMode.value;
        const theme = isDarkMode.value ? 'dark' : 'light';
        setTheme(theme);
    }, 150);
    
    // End animation
    setTimeout(() => {
        isThemeAnimating.value = false;
    }, 500);
};

const showNotifications = () => {
    router.push('/employee/notifications');
};

// Navigate to portal dashboard
const goToDashboard = (path) => {
    showPortalSheet.value = false;
    window.location.href = path;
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
    // Check saved theme preference using theme utility
    const savedTheme = getStoredTheme();
    if (savedTheme) {
        isDarkMode.value = savedTheme === 'dark';
        setTheme(savedTheme);
    }
    
    if (isEmployeePortal.value) {
        loadScheduleData();
    }
});
</script>
