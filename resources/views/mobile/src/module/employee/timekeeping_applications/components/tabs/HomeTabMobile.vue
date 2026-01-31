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
                <!-- Top Bar -->
                <div class="hero-topbar">
                    <div class="hero-brand">
                        <div class="brand-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="brand-text">Dashboard</span>
                    </div>
                    <div class="hero-greeting">
                        <span>Welcome back! 👋</span>
                    </div>
                </div>

                <!-- Period Card -->
                <div class="period-card">
                    <div class="period-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="period-info">
                        <span class="period-label">Cutoff Period</span>
                        <span class="period-value">{{ formattedPeriod || 'Loading...' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats - Hours Style -->
        <div class="stats-hours-card">
            <div class="hours-stat" @click="showStatDetails('pending')">
                <div class="hours-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="hours-info">
                    <span class="hours-value">{{ totalStats.pending }}</span>
                    <span class="hours-label">Pending</span>
                </div>
            </div>
            <div class="hours-stat" @click="showStatDetails('approved')">
                <div class="hours-icon approved">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="hours-info">
                    <span class="hours-value">{{ totalStats.approved }}</span>
                    <span class="hours-label">Approved</span>
                </div>
            </div>
            <div class="hours-stat" @click="showStatDetails('declined')">
                <div class="hours-icon declined">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="hours-info">
                    <span class="hours-value">{{ totalStats.declined }}</span>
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
            <div class="app-type-card" @click="quickApply('cs')">
                <div class="app-icon cs">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="app-name">Change Shift</div>
                <div class="app-count">{{ getAppCount('cs') }} applications</div>
            </div>
            <div class="app-type-card" @click="quickApply('aa')">
                <div class="app-icon aa">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="app-name">Attendance Adjustment</div>
                <div class="app-count">{{ getAppCount('aa') }} applications</div>
            </div>
            <div class="app-type-card" @click="quickApply('ot')">
                <div class="app-icon ot">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="app-name">Overtime</div>
                <div class="app-count">{{ getAppCount('ot') }} applications</div>
            </div>
            <div class="app-type-card" @click="quickApply('obt')">
                <div class="app-icon obt">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="app-name">Official Business Trip</div>
                <div class="app-count">{{ getAppCount('obt') }} applications</div>
            </div>
            <div class="app-type-card" @click="quickApply('leave')">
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
        </div>

        <!-- Calendar Preview -->
        <div class="calendar-preview">
            <MobileCalendarPicker
                ref="calendarPreviewRef"
                :holidays="scheduleData.holidays"
                :applications="scheduleData.applications"
                :schedule="scheduleData.schedule"
                :show-legend="false"
                :show-indicators="true"
                indicator-style="dot"
                :show-selected-dates="false"
                :show-quick-select="false"
                :range-mode="false"
                week-day-format="narrow"
                @day-click="handleCalendarDayClick"
            />
            <div class="view-full-calendar" @click="openFullCalendar">
                View Full Calendar <i class="fas fa-arrow-right"></i>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="section-title">
            <h3>📋 Recent Applications</h3>
            <span v-if="recentApplications.length > 0" class="view-all" @click="showAllApplications">
                View All
            </span>
        </div>
        <div class="recent-apps">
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

        <!-- FAB Menu Backdrop -->
        <div v-if="showFabMenu" class="fab-backdrop" @click="showFabMenu = false"></div>

        <!-- FAB Menu Options -->
        <div v-if="showFabMenu" class="fab-menu">
            <div class="fab-option" @click="quickApply('aa')">
                <span class="fab-option-label">Attendance Adjustment</span>
                <button class="fab-option-btn aa"><i class="fas fa-clock"></i></button>
            </div>
            <div class="fab-option" @click="quickApply('leave')">
                <span class="fab-option-label">Apply Leave</span>
                <button class="fab-option-btn leave"><i class="fas fa-calendar-minus"></i></button>
            </div>
            <div class="fab-option" @click="quickApply('obt')">
                <span class="fab-option-label">Official Business Trip</span>
                <button class="fab-option-btn obt"><i class="fas fa-briefcase"></i></button>
            </div>
            <div class="fab-option" @click="quickApply('ot')">
                <span class="fab-option-label">Overtime</span>
                <button class="fab-option-btn ot"><i class="fas fa-user-clock"></i></button>
            </div>
            <div class="fab-option" @click="quickApply('cs')">
                <span class="fab-option-label">Change Shift</span>
                <button class="fab-option-btn cs"><i class="fas fa-exchange-alt"></i></button>
            </div>
        </div>

        <!-- Floating Action Button -->
        <button class="fab" @click="toggleFabMenu">
            <i :class="showFabMenu ? 'fas fa-times' : 'fas fa-plus'"></i>
        </button>

        <!-- Application Mobile Drawer -->
        <ApplicationMobileDrawer 
            v-model:show="showApplicationModal"
            :mode="drawerMode"
            :is-loading="isLoading"
            :is-loading-more="isLoadingMore"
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
            :disable-date="handleDisableDate"
            :event-click="eventState.isEventClick"
            @refresh-schedule="refreshSchedule"
            @reload-list="handleReloadList"
            @add-new-request="handleAddNewRequest"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="onChangeTab"
            @page-changed="handlePageChanged"
            @load-more="onLoadMore"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
            @reset-event-click="handleResetEventClick"
        />

        <!-- Calendar Picker Modal for Leave/OBT -->
        <CalendarPickerModal 
            v-model:show="showCalendarPicker"
            :title="calendarPickerTitle"
            :range-mode="true"
            :holidays="scheduleData.holidays"
            :applications="scheduleData.applications"
            :application-type="pendingAppType"
            :schedule="scheduleData.schedule"
            :show-legend="true"
            :initial-dates="selectedDate"
            @confirm="handleCalendarConfirm"
        />

        <!-- Date Details Modal -->
        <DateDetailsModal
            v-model:show="showDateDetailsModal"
            :date="dateDetailsData.date"
            :date-string="dateDetailsData.dateString"
            :details="dateDetailsData.details"
            :applications="dateDetailsData.applications"
            :show-apply-button="true"
            @view-application="viewApplicationFromDetails"
            @apply="quickApplyFromDetails"
        />
    </div>
</template>

<script setup>
import { ref, computed, inject, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import MobileCalendarPicker from '@/src/components/MobileCalendarPicker.vue';
import ApplicationMobileDrawer from '../../mobile/ApplicationMobileDrawer.vue';
import CalendarPickerModal from '../../mobile/CalendarPickerModal.vue';
import DateDetailsModal from '../../mobile/DateDetailsModal.vue';

// Route
const route = useRoute();
const router = useRouter();

// Inject shared state and methods from parent
const {
    store,
    scheduleData,
    eventState,
    currentTab,
    isLoading,
    selectedFile,
    leaveInfo,
    formattedPeriod,
    loadSchedule,
    handleAddNewRequest,
    handleAppSelected,
    handleEventClick,
    handleCancelApplication,
    handleChangeTab,
    handlePageChanged,
    handleLoadMore,
    handleLeaveSelected,
    handleDisableDate,
    resetEventClick,
    handleFileUpload
} = inject('timekeepingApp');

// Toast
const toast = useToast();

// Constants
const TOAST_TIMEOUT = 3000;

// Refs
const calendarPreviewRef = ref(null);

// Local State
const isLoadingMore = ref(false);
const showFabMenu = ref(false);
const currentText = ref('Change Shift');
const showApplicationModal = ref(false);
const selectedDate = ref({});
const drawerMode = ref('create');
const showCalendarPicker = ref(false);
const calendarPickerTitle = ref('Select Date');
const pendingAppType = ref(null);
const showDateDetailsModal = ref(false);
const dateDetailsData = ref({
    date: null,
    dateString: '',
    details: {},
    applications: []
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

const getStatPercentage = (type) => {
    const total = totalStats.value.pending + totalStats.value.approved + totalStats.value.declined;
    if (total === 0) return 0;
    return Math.round((totalStats.value[type] / total) * 100);
};

// Donut chart helpers
const circumference = 2 * Math.PI * 40; // 251.327

const getDonutSegment = (type) => {
    const total = totalStats.value.pending + totalStats.value.approved + totalStats.value.declined;
    if (total === 0) return '0 251.327';
    const percentage = totalStats.value[type] / total;
    const segmentLength = percentage * circumference;
    return `${segmentLength} ${circumference}`;
};

const getDonutOffset = (type) => {
    const total = totalStats.value.pending + totalStats.value.approved + totalStats.value.declined;
    if (total === 0) return 0;
    
    // Calculate cumulative offset based on segment order
    let offset = circumference * 0.25; // Start at top (90 degrees)
    
    if (type === 'pending') {
        return offset;
    }
    
    if (type === 'approved') {
        const pendingPercent = totalStats.value.pending / total;
        return offset - (pendingPercent * circumference);
    }
    
    if (type === 'declined') {
        const pendingPercent = totalStats.value.pending / total;
        const approvedPercent = totalStats.value.approved / total;
        return offset - ((pendingPercent + approvedPercent) * circumference);
    }
    
    return offset;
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

const getTypeName = (type) => {
    const names = {
        cs: 'Change Shift',
        ot: 'Overtime',
        obt: 'Official Business',
        leave: 'Leave',
        aa: 'Attendance Adjustment'
    };
    return names[type] || 'Application';
};

const toggleFabMenu = () => {
    showFabMenu.value = !showFabMenu.value;
};

const showStatDetails = (status) => {
    toast.info(`Showing ${status} applications...`, { timeout: TOAST_TIMEOUT });
};

const showAllHolidays = () => {
    toast.info('Showing all holidays...', { timeout: TOAST_TIMEOUT });
};

const showAllLeaves = () => {
    toast.info('Showing all leaves...', { timeout: TOAST_TIMEOUT });
};

const showAllApplications = () => {
    toast.info('Showing all applications...', { timeout: TOAST_TIMEOUT });
};

const openFullCalendar = () => {
    toast.info('Opening full calendar...', { timeout: TOAST_TIMEOUT });
};

const openApplication = (type) => {
    currentTab.value = type;
    currentText.value = getTypeName(type);
    selectedDate.value = {
        startDate: new Date().toISOString().split('T')[0],
        endDate: new Date().toISOString().split('T')[0]
    };
    drawerMode.value = 'create';
    showApplicationModal.value = true;
};

const quickApply = (type) => {
    showFabMenu.value = false;
    
    const calendarTypes = ['leave', 'obt', 'cs', 'ot', 'aa'];
    if (calendarTypes.includes(type)) {
        pendingAppType.value = type;
        const titles = {
            leave: 'Select Leave Dates',
            obt: 'Select OBT Dates',
            cs: 'Select Change Shift Date',
            ot: 'Select Overtime Date',
            aa: 'Select Adjustment Date'
        };
        calendarPickerTitle.value = titles[type] || 'Select Date';
        showCalendarPicker.value = true;
        return;
    }
    
    openApplication(type);
};

const viewApplication = async (app) => {
    currentTab.value = app.type || 'cs';
    currentText.value = getTypeName(app.type);
    
    drawerMode.value = 'view';
    showApplicationModal.value = true;
    
    const eventLike = {
        event: {
            extendedProps: {
                id: app.id,
                type: app.type,
                isApplication: true
            },
            startStr: app.start,
            end: app.end
        }
    };
    
    await handleEventClick(eventLike);
};

const handleCalendarDayClick = ({ day, date }) => {
    if (day.isOtherMonth) return;
    
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const dayNum = String(date.getDate()).padStart(2, '0');
    const dateString = `${year}-${month}-${dayNum}`;
    
    const dateApps = scheduleData.applications.filter(app => {
        const appStart = app.start || app.date;
        const appEnd = app.end || app.start || app.date;
        return dateString >= appStart && dateString <= appEnd;
    }).map(app => ({
        ...app,
        ...app.extendedProps,
        type: app.extendedProps?.type || 'cs',
        statusText: app.extendedProps?.status === 0 ? 'Pending' : 
                app.extendedProps?.status === 1 ? 'Approved' : 'Declined',
        formattedDate: store.setFormattedDate(app.start || app.date)
    }));
    
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const displayDate = date.toLocaleDateString('en-US', options);
    
    const details = {
        isHoliday: day.isHoliday || false,
        holidayTitle: day.holidayTitle || day.holidayName || '',
        isRestDay: day.isRestDay || false,
        hasShift: day.hasShift || false,
        shiftTitle: day.shiftTitle || '',
        hasApplications: dateApps.length > 0
    };
    
    dateDetailsData.value = {
        date: date,
        dateString: dateString,
        displayDate: displayDate,
        details: details,
        applications: dateApps
    };
    
    showDateDetailsModal.value = true;
};

const viewApplicationFromDetails = (app) => {
    showDateDetailsModal.value = false;
    setTimeout(() => {
        viewApplication(app);
    }, 200);
};

const quickApplyFromDetails = () => {
    selectedDate.value = {
        startDate: dateDetailsData.value.dateString,
        endDate: dateDetailsData.value.dateString
    };
    showDateDetailsModal.value = false;
    setTimeout(() => {
        showFabMenu.value = true;
    }, 200);
};

const onChangeTab = (tab, title) => {
    currentText.value = title;
    handleChangeTab(tab, title);
};

const onLoadMore = (page) => {
    isLoadingMore.value = true;
    handleLoadMore(page).finally(() => {
        isLoadingMore.value = false;
    });
};

const refreshSchedule = async () => {
    await loadSchedule();
};

const handleReloadList = async (tab) => {
    if (!tab) return;
    
    const today = new Date().toISOString().split('T')[0];
    const info = {
        startStr: selectedDate.value?.startDate || today,
        end: selectedDate.value?.endDate || today
    };
    
    await store.viewApplication(info, tab, 1, scheduleData.cutoffPeriod, null, false);
    await loadSchedule();
};

const handleResetEventClick = () => {
    drawerMode.value = 'create';
    resetEventClick();
};

const handleCalendarConfirm = (dates) => {
    if (pendingAppType.value) {
        const appType = pendingAppType.value;
        pendingAppType.value = null;
        
        setTimeout(() => {
            currentTab.value = appType;
            currentText.value = getTypeName(appType);
            selectedDate.value = dates;
            drawerMode.value = 'create';
            showApplicationModal.value = true;
            
            if (appType === 'leave') {
                handleAddNewRequest('leave');
            }
        }, 350);
    }
};

// Handle query params from navigation (e.g., from bottom nav Apply button)
const handleQueryParams = () => {
    const { type, startDate, endDate } = route.query;
    
    if (type && startDate && endDate) {
        // Store values before clearing
        const appType = type;
        const start = startDate;
        const end = endDate;
        
        // Clear query params from URL to prevent re-triggering
        router.replace({ path: route.path, query: {} });
        
        // Open the application drawer with the selected type and dates
        setTimeout(() => {
            currentTab.value = appType;
            currentText.value = getTypeName(appType);
            selectedDate.value = {
                startDate: start,
                endDate: end
            };
            drawerMode.value = 'create';
            showApplicationModal.value = true;
            
            if (appType === 'leave') {
                handleAddNewRequest('leave');
            }
        }, 300);
    }
};

// Check on mount
onMounted(() => {
    // Delay slightly to ensure component is fully initialized
    setTimeout(() => {
        handleQueryParams();
    }, 100);
});

// Also watch for route changes (when already on the same page)
watch(() => route.query, (newQuery) => {
    if (newQuery.type && newQuery.startDate && newQuery.endDate) {
        handleQueryParams();
    }
}, { immediate: false });

// Expose calendar ref for parent access if needed
defineExpose({
    calendarPreviewRef
});
</script>
