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
        <header class="app-header">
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
                <button class="header-action-btn" @click="showSupportChat" title="Support Chat">
                    <i class="fas fa-headset"></i>
                </button>
                <button class="header-action-btn" @click="showNotifications">
                    <i class="fas fa-bell"></i>
                    <span v-if="unreadNotifications > 0" class="action-badge">{{ unreadNotifications }}</span>
                </button>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="mobile-content has-header">
            <router-view />
        </div>

        <!-- Bottom Navigation - Employee Portal -->
        <nav class="bottom-nav-ios">
            <router-link 
                to="/employee/dashboard" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/dashboard') }"
            >
                <div class="icon-wrapper">
                    <i class="fas fa-home"></i>
                </div>
                <span>Home</span>
            </router-link>

            <router-link 
                to="/employee/timesheet-details" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/timesheet-details') }"
            >
                <div class="icon-wrapper">
                    <i class="fas fa-clock"></i>
                </div>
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
                to="/employee/messages" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/messages') }"
            >
                <div class="icon-wrapper">
                    <i class="fas fa-comments"></i>
                    <span v-if="unreadMessages > 0" class="nav-badge">{{ unreadMessages }}</span>
                </div>
                <span>Messages</span>
            </router-link>

            <router-link 
                to="/employee/employee-details" 
                class="nav-item" 
                :class="{ active: isActiveRoute('/employee/employee-details') }"
            >
                <div class="icon-wrapper">
                    <i class="fas fa-user"></i>
                </div>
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

        <!-- AI Assistant Floating Action Button - Hidden for now
        <div class="ai-fab-container" :class="{ 'expanded': showAiChat }">
            <button 
                class="ai-fab" 
                @click="toggleAiChat"
                :class="{ 'active': showAiChat }"
            >
                <i class="fas fa-robot" v-if="!showAiChat"></i>
                <i class="fas fa-times" v-else></i>
            </button>
        </div>
        -->

        <!-- AI Chat Panel -->
        <div class="ai-chat-panel" :class="{ 'show': showAiChat }">
            <div class="ai-chat-header">
                <div class="ai-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="ai-info">
                    <span class="ai-name">HR Assistant</span>
                    <span class="ai-status">Online • Ready to help</span>
                </div>
                <button class="ai-close-btn" @click="showAiChat = false">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div class="ai-chat-messages" ref="aiChatMessagesRef">
                <div class="ai-message received">
                    <div class="message-bubble">
                        <p>👋 Hi! I'm your HR Assistant. I can help you with:</p>
                        <ul>
                            <li>Leave balance inquiries</li>
                            <li>Payslip questions</li>
                            <li>Policy information</li>
                            <li>Application status</li>
                        </ul>
                        <p>How can I assist you today?</p>
                    </div>
                </div>
                <div 
                    v-for="message in aiMessages" 
                    :key="message.id"
                    class="ai-message"
                    :class="{ 'sent': message.isSent, 'received': !message.isSent }"
                >
                    <div class="message-bubble">
                        <p>{{ message.text }}</p>
                        <span class="message-time">{{ message.time }}</span>
                    </div>
                </div>
                <div v-if="isAiTyping" class="ai-message received">
                    <div class="message-bubble typing">
                        <span class="typing-dot"></span>
                        <span class="typing-dot"></span>
                        <span class="typing-dot"></span>
                    </div>
                </div>
            </div>
            <div class="ai-quick-actions">
                <button @click="sendQuickAction('What is my leave balance?')">📅 Leave Balance</button>
                <button @click="sendQuickAction('Show my pending applications')">📋 Pending Apps</button>
                <button @click="sendQuickAction('When is the next holiday?')">🎉 Holidays</button>
            </div>
            <div class="ai-chat-input">
                <input 
                    type="text" 
                    v-model="aiMessage" 
                    placeholder="Ask me anything..."
                    @keyup.enter="sendAiMessage"
                />
                <button @click="sendAiMessage" :disabled="!aiMessage.trim()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>

        <!-- Support Chat Sheet -->
        <MobileSheetModal 
            v-model:show="showSupportSheet" 
            title="Support"
            :show-close="true"
            size="large"
        >
            <template #header>
                <div class="support-header">
                    <div class="support-avatar">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="support-info">
                        <h3>HR Support</h3>
                        <p class="support-status">Usually responds within 1 hour</p>
                    </div>
                </div>
            </template>
            
            <div class="support-chat-messages" ref="supportChatRef">
                <div class="support-message received">
                    <div class="message-bubble">
                        <p>Hello! How can we help you today?</p>
                        <span class="message-time">Support Team</span>
                    </div>
                </div>
                <div 
                    v-for="message in supportMessages" 
                    :key="message.id"
                    class="support-message"
                    :class="{ 'sent': message.isSent, 'received': !message.isSent }"
                >
                    <div class="message-bubble">
                        <p>{{ message.text }}</p>
                        <span class="message-time">{{ message.time }}</span>
                    </div>
                </div>
            </div>

            <template #footer>
                <div class="support-input-container">
                    <input 
                        type="text" 
                        v-model="supportMessage" 
                        placeholder="Describe your issue..."
                        @keyup.enter="sendSupportMessage"
                    />
                    <button @click="sendSupportMessage" :disabled="!supportMessage.trim()">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </template>
        </MobileSheetModal>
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
const unreadMessages = ref(3); // Connect to your messages API
const isDarkMode = ref(true); // Dark mode state

// AI Assistant state
const showAiChat = ref(false);
const aiMessage = ref('');
const aiMessages = ref([]);
const isAiTyping = ref(false);
const aiChatMessagesRef = ref(null);

// Support Chat state
const showSupportSheet = ref(false);
const supportMessage = ref('');
const supportMessages = ref([]);
const supportChatRef = ref(null);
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

const showMessages = () => {
    router.push('/employee/messages');
};

// Support Chat
const showSupportChat = () => {
    showSupportSheet.value = true;
};

const sendSupportMessage = () => {
    if (!supportMessage.value.trim()) return;
    
    const now = new Date();
    const time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    
    supportMessages.value.push({
        id: Date.now(),
        text: supportMessage.value,
        isSent: true,
        time: time
    });
    
    supportMessage.value = '';
    // TODO: Send to support API
};

// AI Assistant
const toggleAiChat = () => {
    showAiChat.value = !showAiChat.value;
};

const sendAiMessage = () => {
    if (!aiMessage.value.trim()) return;
    
    const now = new Date();
    const time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    
    aiMessages.value.push({
        id: Date.now(),
        text: aiMessage.value,
        isSent: true,
        time: time
    });
    
    const userQuestion = aiMessage.value;
    aiMessage.value = '';
    
    // Simulate AI response
    isAiTyping.value = true;
    setTimeout(() => {
        isAiTyping.value = false;
        aiMessages.value.push({
            id: Date.now() + 1,
            text: getAiResponse(userQuestion),
            isSent: false,
            time: time
        });
    }, 1500);
};

const sendQuickAction = (question) => {
    aiMessage.value = question;
    sendAiMessage();
};

const getAiResponse = (question) => {
    const q = question.toLowerCase();
    if (q.includes('leave balance')) {
        return '📅 Based on your records, you have:\n• Vacation Leave: 10 days\n• Sick Leave: 5 days\n• Emergency Leave: 3 days\n\nWould you like to apply for a leave?';
    } else if (q.includes('pending')) {
        return '📋 You have 2 pending applications:\n1. Leave Request (Jan 15-16)\n2. Overtime Request (Jan 20)\n\nYou can check the status in the Application Status page.';
    } else if (q.includes('holiday')) {
        return '🎉 The next upcoming holiday is:\n• February 25, 2026 - EDSA Revolution Anniversary\n\nWould you like to see all holidays this year?';
    } else if (q.includes('payslip')) {
        return '💰 Your latest payslip for January 2026 is available. You can view it in the Payslip section under your Profile.';
    } else {
        return "I understand you're asking about \"" + question + "\". Let me connect you with our HR team for more specific assistance. In the meantime, you can also check our FAQ section or use the Support Chat for urgent matters.";
    }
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

// Load schedule data on mount
onMounted(() => {
    // Check saved theme preference using theme utility
    const savedTheme = getStoredTheme();
    if (savedTheme) {
        isDarkMode.value = savedTheme === 'dark';
        setTheme(savedTheme);
    }
    
    loadScheduleData();
});
</script>
