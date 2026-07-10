<style lang="scss">
@use '/resources/views/mobile/assets/scss/module/employee/home-tab';
</style>

<template>
    <div class="home-tab-content">
        <!-- Modern Gradient Header -->
        <div class="tk-hero-header">
            <div class="hero-bg-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
            <div class="hero-content">
                <!-- Greeting Section with Avatar -->
                <div class="hero-greeting-section">
                    <div class="greeting-left">
                        <div class="user-avatar" @click="navigateTo('/employee/employee-details')">
                            <img v-if="user?.profile" :src="user.profile" alt="Profile" />
                            <i v-else class="fas fa-user"></i>
                        </div>
                        <div class="greeting-text">
                            <span class="greeting-name">Hi, {{ user?.fname || 'Employee' }}! {{ greetingEmoji }}</span>
                            <span class="greeting-empid">ID: {{ user?.empid || '---' }}</span>
                        </div>
                    </div>
                    <div class="live-clock">
                        <span class="clock-time">{{ currentTime }}</span>
                        <span class="clock-date">{{ currentDate }}</span>
                    </div>
                </div>

                <!-- Period Card -->
                <div class="period-card" @click="navigateTo('/employee/timesheet-details')">
                    <div class="period-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="period-info">
                        <span class="period-label">Current Cutoff Period</span>
                        <span class="period-value">{{ formattedPeriod || 'Loading...' }}</span>
                    </div>
                    <div class="period-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading State - Skeleton -->
        <template v-if="isScheduleLoading">
            <!-- Stats Skeleton -->
            <div class="stats-hours-card">
                <div v-for="i in 3" :key="i" class="hours-stat skeleton-stat">
                    <div class="skeleton-circle"></div>
                    <div class="hours-info">
                        <div class="skeleton-text skeleton-value"></div>
                        <div class="skeleton-text skeleton-label"></div>
                    </div>
                </div>
            </div>

            <!-- Holiday Skeleton -->
            <div class="section-title">
                <h3>🎉 Upcoming Holidays</h3>
            </div>
            <div class="holiday-scroll">
                <div v-for="i in 3" :key="i" class="holiday-card skeleton-card">
                    <div class="skeleton-date">
                        <div class="skeleton-text"></div>
                        <div class="skeleton-text"></div>
                    </div>
                    <div class="skeleton-text skeleton-name"></div>
                    <div class="skeleton-text skeleton-type"></div>
                </div>
            </div>

            <!-- App Types Skeleton -->
            <div class="section-title">
                <h3>📝 New Application</h3>
            </div>
            <div class="app-types">
                <div v-for="i in 5" :key="i" class="app-type-card skeleton-card">
                    <div class="skeleton-circle"></div>
                    <div class="skeleton-text skeleton-name"></div>
                    <div class="skeleton-text skeleton-count"></div>
                </div>
            </div>

            <!-- Leave Credits Skeleton -->
            <div class="section-title">
                <h3>🏖️ Leave Credits</h3>
            </div>
            <div class="leave-credits">
                <div v-for="i in 2" :key="i" class="leave-card skeleton-card">
                    <div class="leave-header">
                        <div class="skeleton-row">
                            <div class="skeleton-circle small"></div>
                            <div class="skeleton-text"></div>
                        </div>
                        <div class="skeleton-text skeleton-balance"></div>
                    </div>
                    <div class="skeleton-progress"></div>
                    <div class="skeleton-row stats">
                        <div class="skeleton-text"></div>
                        <div class="skeleton-text"></div>
                        <div class="skeleton-text"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Apps Skeleton -->
            <div class="section-title">
                <h3>📋 Recent Applications</h3>
            </div>
            <div class="recent-apps mx-3">
                <div v-for="i in 4" :key="i" class="app-item skeleton-card">
                    <div class="skeleton-circle"></div>
                    <div class="app-info">
                        <div class="skeleton-text skeleton-title"></div>
                        <div class="skeleton-text skeleton-date"></div>
                    </div>
                    <div class="skeleton-text skeleton-status"></div>
                </div>
            </div>
        </template>

        <!-- Actual Content -->
        <template v-else>
            <!-- Quick Stats - Animated Cards -->
            <div class="stats-hours-card">
                <div class="hours-stat" :class="{ 'has-items': totalStats.pending > 0 }" @click="showStatDetails('pending')">
                    <div class="hours-icon pending">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="hours-info">
                        <span class="hours-value" :class="{ 'animate-number': isLoaded }">{{ totalStats.pending }}</span>
                        <span class="hours-label">Pending</span>
                    </div>
                </div>
                <div class="hours-stat" :class="{ 'has-items': totalStats.approved > 0 }" @click="showStatDetails('approved')">
                <div class="hours-icon approved">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="hours-info">
                    <span class="hours-value" :class="{ 'animate-number': isLoaded }">{{ totalStats.approved }}</span>
                    <span class="hours-label">Approved</span>
                </div>
            </div>
            <div class="hours-stat" :class="{ 'has-items': totalStats.declined > 0 }" @click="showStatDetails('declined')">
                <div class="hours-icon declined">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="hours-info">
                    <span class="hours-value" :class="{ 'animate-number': isLoaded }">{{ totalStats.declined }}</span>
                    <span class="hours-label">Declined</span>
                </div>
            </div>
        </div>

        <!-- Upcoming Holidays -->
        <div class="section-title">
            <h3>🎉 Upcoming Holidays</h3>
            <span v-if="scheduleData.holidays.length > 3" class="view-all" @click="showAllHolidays">
                View All
            </span>
        </div>
        <div class="holiday-scroll">
            <template v-if="scheduleData.holidays.length > 0">
                <div 
                    v-for="(holiday, index) in scheduleData.holidays.slice(0, 5)" 
                    :key="index" 
                    class="holiday-card"
                >
                    <div class="holiday-date">
                        <span class="month">{{ holiday.monthname }}</span>
                        <span class="day">{{ holiday.day }}</span>
                    </div>
                    <div class="holiday-name">{{ holiday.title }}</div>
                    <div class="holiday-type">{{ holiday.type }}</div>
                </div>
            </template>
            <div v-else class="empty-state">
                <i class="fas fa-umbrella-beach"></i>
                <span>No upcoming holidays</span>
            </div>
        </div>

        <!-- Application Types -->
        <div class="section-title">
            <h3>📝 New Application</h3>
        </div>
        <div class="app-types">
            <div class="app-type-card" v-for="(item, index) in applicationType" :key="index" @click="navigateTo(item.location, item.value)">
                <div :class="'app-icon ' + item.value">
                    <i :class="item.icon"></i>
                </div>
                <div class="app-name">{{ item.title }}</div>
                <div class="app-count">{{ getAppCount(item.value) }} applications</div>
            </div>
        </div>

        <!-- Leave Credits -->
        <div class="section-title">
            <h3>🏖️ Leave Credits</h3>
            <span v-if="scheduleData.leaveCredits.data.length > 2" class="view-all" @click="showAllLeaves">
                View All
            </span>
        </div>
        <div class="leave-credits">
            <template v-if="scheduleData.leaveCredits.data.length > 0">
                <div 
                    v-for="(credit, index) in scheduleData.leaveCredits.data.slice(0, 3)" 
                    :key="index" 
                    class="leave-card"
                >
                    <div class="leave-header">
                        <div class="leave-type">
                            <div class="leave-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <span class="leave-name">{{ credit.leavetype }}</span>
                        </div>
                        <div class="leave-balance">
                            <div class="balance-value">{{ credit.balance }}</div>
                            <div class="balance-label">Available</div>
                        </div>
                    </div>
                    <div class="leave-progress">
                        <div 
                            class="progress-bar" 
                            :style="{ width: getLeaveProgress(credit) + '%' }"
                        ></div>
                    </div>
                    <div class="leave-stats">
                        <div class="stat-item">
                            <div class="stat-value">{{ credit.entitle }}</div>
                            <div class="stat-label">Entitled</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">{{ credit.used }}</div>
                            <div class="stat-label">Used</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">{{ credit.pending }}</div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                </div>
            </template>
            <div v-else class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <span>No leave credits available</span>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="section-title">
            <h3>📋 Recent Applications</h3>
            <span v-if="recentApplications.length > 0" class="view-all" @click="showAllApplications">
                View All
            </span>
        </div>
        <div class="recent-apps mx-3">
            <template v-if="recentApplications.length > 0">
                <div 
                    v-for="(app, index) in recentApplications" 
                    :key="index" 
                    class="app-item"
                    @click="viewApplicationDetails(app)"
                >
                    <div class="app-type-icon" :class="app.type">
                        <i :class="getAppIcon(app.type)"></i>
                    </div>
                    <div class="app-info">
                        <div class="app-title">{{ app.str_type }}</div>
                        <div class="app-date">{{ app.date }}</div>
                    </div>
                    <div class="app-status" :class="app.statusText">
                        {{ app.statusText }}
                    </div>
                </div>
            </template>
            <div v-else class="empty-apps">
                <i class="fas fa-folder-open"></i>
                <p>No recent applications</p>
            </div>
        </div>
        </template>
        
        <!-- Details Full Page Modal -->
        <ApplicationDetails
            v-model:show="showDetailsView"
            :selected-app="selectedApp"
            :is-loading-details="isLoadingDetails"
            :event-details="eventDetails"
            @cancel-application="handleCancelApplication"
        />
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, inject } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import { useAppRefresh } from '@mobile/src/composables/useAppRefresh.js';
import { TYPE_NAMES, TYPE_ICONS } from '@/src/utils/constants';
import { useMobileTimekeepingApplication } from '@mobile/src/module/employee/timekeeping_applications/script/useMobileTimekeepingApplication';
import { useTimekeepingApplicationsApi } from '@/src/module/employee/timekeeping_applications/api/timekeeping_applications.api';

// Components
import ApplicationDetails from '../components/ApplicationDetails.vue';

const router = useRouter();
const user = inject('user');
const toast = useToast();
const apiRequest = useTimekeepingApplicationsApi();
const { cancelApplication } = useMobileTimekeepingApplication();

// Constants
const TOAST_TIMEOUT = 3000;

// Inject shared data from EmployeeMobileLayout
const scheduleData = inject('scheduleData');
const formattedPeriod = inject('formattedPeriod');
const refreshSchedule = inject('refreshSchedule');
const isScheduleLoading = inject('isScheduleLoading', ref(false));

// App-wide refresh listener
const { onRefresh } = useAppRefresh();

// Register refresh listener at setup top level and store unsubscribe function
const unsubscribeRefresh = onRefresh(async (source) => {
    await refreshSchedule();  // Use injected refresh function
});

const isLoaded = ref(false);
const showDetailsView = ref(false);
const selectedApp = ref(null);
const isLoadingDetails = ref(false);
const eventDetails = ref({});

// Live clock
const currentTime = ref('');
const clockInterval = ref(null);

const updateClock = () => {
    const now = new Date();
    currentTime.value = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: true 
    });
};

// Current date
const currentDate = computed(() => {
    const now = new Date();
    return now.toLocaleDateString('en-US', { 
        weekday: 'short', 
        month: 'short', 
        day: 'numeric' 
    });
});

// Application Type
const applicationType = computed(() => {
    const app_type = [
        { value: 'cs', title: TYPE_NAMES.cs, icon: TYPE_ICONS.cs, location: 'employee/timekeeping-applications' },
        { value: 'aa', title: TYPE_NAMES.aa, icon: TYPE_ICONS.aa, location: 'employee/timekeeping-applications' },
        { value: 'ot', title: TYPE_NAMES.ot, icon: TYPE_ICONS.ot, location: 'employee/timekeeping-applications' },
        { value: 'obt', title: TYPE_NAMES.obt, icon: TYPE_ICONS.obt, location: 'employee/timekeeping-applications' },
        { value: 'leave', title: TYPE_NAMES.leave, icon: TYPE_ICONS.leave, location: 'employee/timekeeping-applications' }
    ]
    
    return app_type;
});

// Greeting emoji based on time of day
const greetingEmoji = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return '🌅';
    if (hour < 17) return '☀️';
    return '🌙';
});

// Computed
const totalStats = computed(() => {
    const stats = { pending: 0, approved: 0, declined: 0 };
    scheduleData.appStatus.forEach(status => {
        stats.pending += parseInt(status.pending) || 0;
        stats.approved += parseInt(status.approved) || 0;
        stats.declined += parseInt(status.declined) || 0;
    });
    return stats;
});

const recentApplications = computed(() => {
    const statusTextMap = {
        0: 'pending',
        1: 'approved',
        2: 'declined'
    };
    
    const apps = scheduleData.application_status.data || [];
    return apps.map(app => ({
        ...app,
        statusText: statusTextMap[app.status] || 'unknown'
    }));
});

const viewApplicationDetails = async (app) => {
    showDetailsView.value = true;
    selectedApp.value = app;
    isLoadingDetails.value = true;
    
    await apiRequest.getApplicationDetails(app.id, app.type).then(details => {
        eventDetails.value = details;
    }).catch(error => {
        console.error('Failed to load details:', error);
        eventDetails.value = { ...app };
    }).finally(() => {
        isLoadingDetails.value = false;
    });
};

const handleCancelApplication = async(type) => {
    if (eventDetails.value?.status !== 0) {
        toast.warning('Only pending applications can be cancelled.', { timeout: 3000 });
        return;
    }
    
    const params = {
        id: eventDetails.value.id,
        type: type
    };
    
    await cancelApplication(params).then(() => {
        showDetailsView.value = false;
    }).catch((error) => {
        toast.warning(error.original?.response?.data?.message || 'An error occurred', { timeout: 3000 });
    });
};

// Methods
const getAppCount = (type) => {
    const typeToText = {
        cs: 'Change Shift',
        ot: 'Overtime',
        obt: 'Official Business Trip',
        leave: 'Leave',
        aa: 'Attendance Adjustment'
    };
    const textName = typeToText[type];
    const status = scheduleData.appStatus.find(s => s.text === textName);
    return status?.total || 0;
};

const getLeaveProgress = (credit) => {
    if (!credit.entitle || credit.entitle === 0) return 0;
    return Math.round((credit.balance / credit.entitle) * 100);
};

const getAppIcon = (type) => {
    return TYPE_ICONS[type] || 'fas fa-file-alt';
};

const navigateTo = (path, type = null) => {
    if (type) {
        router.push({ path, query: { type } });
    } else {
        router.push(path);
    }
};

const showStatDetails = (status) => {
    toast.info(`Showing ${status} applications...`, { timeout: TOAST_TIMEOUT });
    router.push({ path: '/employee/application-status', query: { status } });
};

const showAllHolidays = () => {
    toast.info('Showing all holidays...', { timeout: TOAST_TIMEOUT });
    router.push('/employee/calendar');
};

const showAllLeaves = () => {
    toast.info('Showing all leaves...', { timeout: TOAST_TIMEOUT });
    router.push({ path: '/employee/timekeeping-applications', query: { type: 'leave' } });
};

const showAllApplications = () => {
    toast.info('Showing all applications...', { timeout: TOAST_TIMEOUT });
    router.push('/employee/application-status');
};

// Initialize on mount
onMounted(async () => {
    // Start live clock
    updateClock();
    clockInterval.value = setInterval(updateClock, 1000);
    
    // Data is already initialized by EmployeeMobileLayout
    // Trigger animation after a short delay
    setTimeout(() => {
        isLoaded.value = true;
    }, 300);
});

// Cleanup on unmount
onUnmounted(() => {
    if (clockInterval.value) {
        clearInterval(clockInterval.value);
    }
    // Unsubscribe from refresh events
    unsubscribeRefresh();
});
</script>