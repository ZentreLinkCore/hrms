<style lang="scss">
@use '/resources/views/mobile/assets/scss/module/employee' as *;
</style>

<template>
    <div class="mobile-layout">
        <!-- Pull to Refresh Indicator -->
        <div v-if="isRefreshing" class="pull-indicator">
            <div class="spinner"></div>
            <span>Refreshing...</span>
        </div>

        <!-- Top Header -->
        <AppHeader :is-dark-mode="isDarkMode" :is-theme-animating="isThemeAnimating"
            :show-portal-switch="Array.isArray(user.portal_access) && Number(user.portal_access.length) > 1"
            :unread-notifications="unreadNotifications" @toggle-theme="toggleTheme"
            @show-portal-sheet="showPortalSheet = true" @show-support="showSupportSheet = true"
            @show-notifications="showNotifications" />

        <!-- Main Content Area -->
        <div class="mobile-content has-header">
            <router-view />
        </div>

        <!-- Bottom Navigation -->
        <BottomNavigation :unread-messages="unreadMessages" @show-apply="showApplySheet = true" />

        <!-- Apply Bottom Sheet -->
        <MobileSheetModal v-model:show="showApplySheet" title="New Application" :show-close="false">
            <template #header>
                <div class="apply-sheet-header">
                    <h3>New Application</h3>
                    <p>What would you like to apply for?</p>
                </div>
            </template>

            <div class="sheet-options">
                <button v-for="option in applicationOptions" :key="option.type" class="sheet-option"
                    @click="selectApplicationType(option.type)">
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
        <MobileSheetModal v-model:show="showPortalSheet" title="Portal Access" :show-close="false">
            <template #header>
                <div class="apply-sheet-header">
                    <h3>Portal Access</h3>
                    <p>Switch to another portal</p>
                </div>
            </template>

            <div class="sheet-options">
                <button v-for="(portal, index) in user.portal_access" :key="index" class="sheet-option"
                    @click="goToDashboard(portal.dashboardPath)">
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
        <CalendarPickerModal v-model:show="showCalendarPicker" :title="calendarPickerTitle" :range-mode="isRangeMode"
            :application-type="pendingAppType" :holidays="scheduleData.holidays"
            :applications="scheduleData.applications" :schedule="scheduleData.schedule" :show-legend="true"
            @confirm="handleCalendarConfirm" />

        <!-- Application Drawer -->
        <ApplicationMobileDrawer v-model:show="showApplicationDrawer" :is-loading="isLoading" :tab="currentTab"
            :current-text="currentText" :mode="drawerMode" :selected-date="selectedDate"
            :event-details="eventState.details" :option="scheduleData.options"
            :cutoff-period="scheduleData.cutoffPeriod" :period="formattedPeriod"
            :available-leaves="scheduleData.leaveCredits" :leaves-credit="scheduleData.leaveCredits"
            :leave-info="leaveInfo" :selected-file="selectedFile" :event-click="eventState.isEventClick"
            @refresh-schedule="handleRefreshSchedule" @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication" @reset-event-click="handleResetEventClick" />

        <!-- AI Chat Panel (Hidden for now) -->
        <!-- <AiChatPanel v-model:show="showAiChat" /> -->

        <!-- Support Chat Sheet -->
        <SupportChatSheet v-model:show="showSupportSheet" />
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, inject, provide } from "vue";
import { useRouter } from "vue-router";
import { getStoredTheme, setTheme } from '@/src/utils/theme.js';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/script/useTimekeepingApplication.js';
import { useMobileTimekeeping } from '@/src/module/employee/composables/useMobileTimekeeping.js';
import { TYPE_NAMES, TYPE_ICONS } from '@/src/utils/constants';

// Components
import AppHeader from './components/AppHeader.vue';
import BottomNavigation from './components/BottomNavigation.vue';
import AiChatPanel from './components/AiChatPanel.vue';
import SupportChatSheet from './components/SupportChatSheet.vue';
import MobileSheetModal from '@mobile/src/components/MobileSheetModal.vue';
import CalendarPickerModal from '@mobile/src/module/employee/timekeeping_applications/components/CalendarPickerModal.vue';
import ApplicationMobileDrawer from '@mobile/src/module/employee/timekeeping_applications/components/ApplicationMobileDrawer.vue';

const router = useRouter();
const store = useTimekeepingApplication();

// Use shared mobile timekeeping composable
const {
    scheduleData: sharedScheduleData,
    formattedPeriod: sharedFormattedPeriod,
    isLoading: isScheduleLoading,
    initialize: initializeSchedule,
    refresh: refreshSchedule
} = useMobileTimekeeping();

// Provide timekeeping data to child components
provide('scheduleData', sharedScheduleData);
provide('formattedPeriod', sharedFormattedPeriod);
provide('refreshSchedule', refreshSchedule);
provide('isScheduleLoading', isScheduleLoading);

// Inject user from parent layout
const user = inject('user', ref({}));

// State
const isRefreshing = ref(false);
const showApplySheet = ref(false);
const showPortalSheet = ref(false);
const showSupportSheet = ref(false);
const showAiChat = ref(false);
const unreadNotifications = ref(5);
const unreadMessages = ref(3);
const isDarkMode = ref(true);
const isThemeAnimating = ref(false);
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

// Use shared schedule data from composable
const scheduleData = sharedScheduleData;
const formattedPeriod = sharedFormattedPeriod;

// Event state
const eventState = reactive({
    isEventClick: false,
    details: {}
});

// Application options
const applicationOptions = [
    { type: 'cs', name: TYPE_NAMES.cs, description: 'Request to change your work schedule', icon: TYPE_ICONS.cs },
    { type: 'aa', name: TYPE_NAMES.aa, description: 'Correct missing or incorrect attendance', icon: TYPE_ICONS.aa },
    { type: 'ot', name: TYPE_NAMES.ot, description: 'Apply for overtime work', icon: TYPE_ICONS.ot },
    { type: 'obt', name: TYPE_NAMES.obt, description: 'Request for official business or travel', icon: TYPE_ICONS.obt },
    { type: 'leave', name: TYPE_NAMES.leave, description: 'Apply for vacation, sick, or other leave', icon: TYPE_ICONS.leave },
];

// Computed
const isRangeMode = computed(() => ['aa', 'leave', 'obt'].includes(pendingAppType.value));

// Methods
const toggleTheme = () => {
    isThemeAnimating.value = true;
    setTimeout(() => {
        isDarkMode.value = !isDarkMode.value;
        setTheme(isDarkMode.value ? 'dark' : 'light');
    }, 150);
    setTimeout(() => {
        isThemeAnimating.value = false;
    }, 500);
};

const showNotifications = () => {
    router.push('/employee/notifications');
};

const goToDashboard = (path) => {
    showPortalSheet.value = false;
    window.location.href = path;
};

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

const selectApplicationType = (type) => {
    showApplySheet.value = false;
    pendingAppType.value = type;
    calendarPickerTitle.value = getCalendarTitle(type);

    if (!scheduleData.holidays.length) {
        initializeSchedule();
    }

    requestAnimationFrame(() => {
        showCalendarPicker.value = true;
    });
};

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

const handleCalendarConfirm = async (dates) => {
    if (pendingAppType.value) {
        const appType = pendingAppType.value;
        pendingAppType.value = null;

        if (!scheduleData.cutoffPeriod.period_start) {
            await initializeSchedule();
        }

        currentTab.value = appType;
        currentText.value = getTypeName(appType);
        selectedDate.value = {
            startDate: dates.startDate,
            endDate: dates.endDate
        };
        drawerMode.value = 'create';

        setTimeout(() => {
            showApplicationDrawer.value = true;
            if (appType === 'leave') {
                store.availableLeaves.value = true;
            }
        }, 300);
    }
};

// Drawer event handlers
const handleAppSelected = (app) => {
    eventState.details = app;
    drawerMode.value = 'view';
};

const handleCancelApplication = () => {
    showApplicationDrawer.value = false;
    refreshSchedule();
};

const handleRefreshSchedule = async () => {
    await refreshSchedule();
};

const handleResetEventClick = () => {
    drawerMode.value = 'create';
    eventState.isEventClick = false;
    eventState.details = {};
};

// Initialize
onMounted(() => {
    const savedTheme = getStoredTheme();
    if (savedTheme) {
        isDarkMode.value = savedTheme === 'dark';
        setTheme(savedTheme);
    }
    initializeSchedule();
});
</script>