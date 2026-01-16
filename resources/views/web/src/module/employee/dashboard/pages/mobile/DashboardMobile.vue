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
            <div class="app-type-card" @click="navigateTo('/employee/timekeeping-applications', 'cs')">
                <div class="app-icon cs">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="app-name">Change Shift</div>
                <div class="app-count">{{ getAppCount('cs') }} applications</div>
            </div>
            <div class="app-type-card" @click="navigateTo('/employee/timekeeping-applications', 'aa')">
                <div class="app-icon aa">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="app-name">Attendance Adjustment</div>
                <div class="app-count">{{ getAppCount('aa') }} applications</div>
            </div>
            <div class="app-type-card" @click="navigateTo('/employee/timekeeping-applications', 'ot')">
                <div class="app-icon ot">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="app-name">Overtime</div>
                <div class="app-count">{{ getAppCount('ot') }} applications</div>
            </div>
            <div class="app-type-card" @click="navigateTo('/employee/timekeeping-applications', 'obt')">
                <div class="app-icon obt">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="app-name">Official Business Trip</div>
                <div class="app-count">{{ getAppCount('obt') }} applications</div>
            </div>
            <div class="app-type-card" @click="navigateTo('/employee/timekeeping-applications', 'leave')">
                <div class="app-icon leave">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="app-name">Leave</div>
                <div class="app-count">{{ getAppCount('leave') }} applications</div>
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
                    v-for="(app, index) in recentApplications.slice(0, 5)" 
                    :key="index" 
                    class="app-item"
                    @click="viewApplication(app)"
                >
                    <div class="app-type-icon" :class="app.type">
                        <i :class="getAppIcon(app.type)"></i>
                    </div>
                    <div class="app-info">
                        <div class="app-title">{{ app.title }}</div>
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
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, inject } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import { useMobileTimekeeping } from '@/src/module/employee/composables/useMobileTimekeeping';

// Router
const router = useRouter();

// Injected user from parent
const user = inject('user');

// Toast
const toast = useToast();

// Constants
const TOAST_TIMEOUT = 3000;

// Composable
const {
    store,
    scheduleData,
    formattedPeriod,
    initialize
} = useMobileTimekeeping();

const isLoaded = ref(false);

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

// Greeting emoji based on time of day
const greetingEmoji = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return '🌅';
    if (hour < 17) return '☀️';
    return '🌙';
});

// Emit to parent for apply modal
const emit = defineEmits(['show-apply']);
const showApplyModal = () => {
    emit('show-apply');
};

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
    const sortedApps = [...scheduleData.applications].sort((a, b) => {
        const dateA = new Date(a.start || a.date);
        const dateB = new Date(b.start || b.date);
        return dateB - dateA;
    });
    
    return sortedApps.slice(0, 5).map(app => ({
        ...app,
        ...app.extendedProps,
        type: app.extendedProps?.type || 'cs',
        statusText: app.extendedProps?.status === 0 ? 'pending' : 
                app.extendedProps?.status === 1 ? 'approved' : 'declined',
        date: store.setFormattedDate(app.start || app.date)
    }));
});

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
    const icons = {
        cs: 'fas fa-exchange-alt',
        ot: 'fas fa-user-clock',
        obt: 'fas fa-briefcase',
        leave: 'fas fa-calendar-minus',
        aa: 'fas fa-clock'
    };
    return icons[type] || 'fas fa-file-alt';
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

const viewApplication = (app) => {
    router.push({ 
        path: '/employee/timekeeping-applications', 
        query: { type: app.type, id: app.id } 
    });
};

// Initialize on mount
onMounted(async () => {
    // Start live clock
    updateClock();
    clockInterval.value = setInterval(updateClock, 1000);
    
    await initialize();
    
    // Trigger animation after data loads
    setTimeout(() => {
        isLoaded.value = true;
    }, 300);
});

// Cleanup on unmount
onUnmounted(() => {
    if (clockInterval.value) {
        clearInterval(clockInterval.value);
    }
});
</script>