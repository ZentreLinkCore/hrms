<style lang="scss">
@use '/resources/views/mobile/assets/scss/module/employee/timesheet-tab';
</style>

<template>
    <div class="timesheet-details-mobile">
       <div class="timesheet-tab-content">
            <!-- Modern Gradient Header -->
            <div class="ts-hero-header">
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
                                <i class="fas fa-clock"></i>
                            </div>
                            <span class="brand-text">Timesheet</span>
                        </div>
                        <div class="hero-actions">
                            <button class="action-btn logs-btn" @click="goToLogs" title="View Logs">
                                <i class="fas fa-clipboard-list"></i>
                            </button>
                            <button class="action-btn" @click="showFilterDrawer = true">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                            <button class="action-btn" @click="handleExport">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Period Card -->
                    <div class="period-card" @click="showPeriodPicker = true">
                        <div class="period-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="period-info">
                            <span class="period-label">Current Period</span>
                            <span class="period-value">{{ currentPeriod }}</span>
                        </div>
                        <div class="period-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Summary Card - Option 3: Stats with Icons -->
            <div class="ts-summary-container">
                <!-- Skeleton Loading for Summary -->
                <div v-if="isLoading" class="ts-summary-skeleton">
                    <div class="skeleton-main-stats">
                        <div class="skeleton-stat-box"></div>
                        <div class="skeleton-stat-divider"></div>
                        <div class="skeleton-stat-box"></div>
                    </div>
                    <div class="skeleton-chips-row">
                        <div class="skeleton-chip" v-for="i in 4" :key="i"></div>
                    </div>
                    <div class="skeleton-chips-row centered">
                        <div class="skeleton-chip" v-for="i in 3" :key="i"></div>
                    </div>
                </div>
                
                <div v-else class="ts-summary-card">
                    <!-- Main Hours Row -->
                    <div class="summary-main-row">
                        <div class="main-stat">
                            <div class="stat-icon-box blue">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-value">{{ summary.shiftHours }}</span>
                                <span class="stat-label">Shift Hours</span>
                            </div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="main-stat">
                            <div class="stat-icon-box green">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-value">{{ summary.actualHours }}</span>
                                <span class="stat-label">Actual Hours</span>
                            </div>
                        </div>
                    </div>

                    <!-- All Stats Row - Always show all columns -->
                    <div class="summary-stats-row">
                        <div class="stat-chip info">
                            <span class="chip-label">Excess</span>
                            <span class="chip-value">{{ summary.excess }}</span>
                        </div>
                        <div class="stat-chip warning">
                            <span class="chip-label">Late</span>
                            <span class="chip-value">{{ summary.late }}</span>
                        </div>
                        <div class="stat-chip danger">
                            <span class="chip-label">UT</span>
                            <span class="chip-value">{{ summary.undertime }}</span>
                        </div>
                        <div class="stat-chip dark">
                            <span class="chip-label">Absent</span>
                            <span class="chip-value">{{ summary.absent }}</span>
                        </div>
                    </div>
                    <!-- Second Row - Centered -->
                    <div class="summary-stats-row centered">
                        <div class="stat-chip success">
                            <span class="chip-label">OT</span>
                            <span class="chip-value">{{ summary.overtime }}</span>
                        </div>
                        <div class="stat-chip purple">
                            <span class="chip-label">NP</span>
                            <span class="chip-value">{{ summary.nightPremium }}</span>
                        </div>
                        <div class="stat-chip purple">
                            <span class="chip-label">NPOT</span>
                            <span class="chip-value">{{ summary.nightPremiumOT }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Pill Tab Switcher -->
            <div class="ts-tab-container">
                <div class="ts-tab-pills">
                    <button 
                        class="ts-pill" 
                        :class="{ active: activeTab === 'timesheet' }"
                        @click="activeTab = 'timesheet'"
                    >
                        <i class="fas fa-table"></i>
                        <span>Records</span>
                    </button>
                    <button 
                        class="ts-pill" 
                        :class="{ active: activeTab === 'applications' }"
                        @click="activeTab = 'applications'"
                    >
                        <i class="fas fa-paper-plane"></i>
                        <span>Applications</span>
                        <span class="pill-badge" v-if="applications.length">{{ applications.length }}</span>
                    </button>
                </div>
            </div>

            <!-- Timesheet Records -->
            <div class="ts-records-container" v-if="activeTab === 'timesheet'">
                <!-- Section Title -->
                <div class="ts-section-title">
                    <div class="title-left">
                        <i class="fas fa-list-ul"></i>
                        <span>Daily Attendance</span>
                    </div>
                    <span class="title-count">{{ timesheetRecords.length }} entries</span>
                </div>

                <!-- Skeleton Loading State -->
                <div v-if="isLoading" class="ts-skeleton-loading">
                    <div v-for="i in 6" :key="i" class="skeleton-record">
                        <div class="skeleton-date-box"></div>
                        <div class="skeleton-record-info">
                            <div class="skeleton-record-title"></div>
                            <div class="skeleton-record-shift"></div>
                            <div class="skeleton-record-time"></div>
                        </div>
                        <div class="skeleton-record-badge"></div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else-if="timesheetRecords.length === 0" class="ts-empty">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h4>No Records Found</h4>
                    <p>No timesheet data for this period</p>
                </div>

                <!-- Records List - Simple Card Style -->
                <div v-else class="ts-records-list">
                    <div 
                        v-for="(record, index) in timesheetRecords" 
                        :key="record.date" 
                        class="ts-record-item"
                        :style="{ animationDelay: `${index * 0.03}s` }"
                        @click="viewRecordDetails(record)"
                    >
                        <!-- Left Icon -->
                        <div class="record-icon" :class="DAILY_STATUS_CONFIG[record.status]['class']">
                            <i :class="DAILY_STATUS_CONFIG[record.status]['icon'] ?? 'fas fa-circle'"></i>
                        </div>

                        <!-- Content -->
                        <div class="record-content">
                            <div class="record-title">{{ record.dayName }}, {{ record.monthStr }} {{ record.dayNum }}</div>
                            <div class="record-meta">
                                <span class="meta-shift" v-if="record.status === 'W'">
                                    <i class="fas fa-briefcase"></i> Shift: {{ record.shift }}
                                </span>
                                <span class="meta-shift" v-else>
                                    <i v-if="record.status != 'H'" class="fas fa-clock"></i> {{ record.shift }}
                                </span>
                            </div>
                            <div class="record-times" v-if="record.status === 'W' && record.timeIn">
                                <span class="time-range">{{ record.timeIn }} - {{ record.timeOut || '--:--' }}</span>
                                <span class="hours-badge" v-if="record.actualHours && record.actualHours !== '-'">{{ record.actualHours }} hrs</span>
                            </div>
                            <!-- Tags below time info -->
                            <div class="record-tags" v-if="hasAnyTag(record)">
                                <span class="mini-tag late" v-if="record.late && record.late !== '-'">
                                    Late {{ record.late }}
                                </span>
                                <span class="mini-tag ut" v-if="record.undertime && record.undertime !== '-'">
                                    Undertime {{ record.undertime }}
                                </span>
                                <span class="mini-tag ot" v-if="record.overtime && record.overtime !== '-'">
                                    Overtime {{ record.overtime }}
                                </span>
                            </div>
                        </div>

                        <!-- Right Status -->
                        <div class="record-status">
                            <span class="status-badge" :class="DAILY_STATUS_CONFIG[record.status]['class']">
                                {{ DAILY_STATUS_CONFIG[record.status]['text'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications Tab -->
            <div class="ts-records-container" v-if="activeTab === 'applications'">
                <div class="ts-section-title">
                    <div class="title-left">
                        <i class="fas fa-paper-plane"></i>
                        <span>My Applications</span>
                    </div>
                    <span class="title-count">This Period</span>
                </div>

                <!-- Skeleton Loading for Applications -->
                <div v-if="isLoading" class="ts-skeleton-loading">
                    <div v-for="i in 4" :key="i" class="skeleton-app-item">
                        <div class="skeleton-app-icon"></div>
                        <div class="skeleton-app-info">
                            <div class="skeleton-app-title"></div>
                            <div class="skeleton-app-meta"></div>
                        </div>
                        <div class="skeleton-app-status"></div>
                    </div>
                </div>

                <!-- Applications List -->
                <div v-else class="ts-apps-list">
                    <div 
                        v-for="(app, index) in applications" 
                        :key="app.id" 
                        class="ts-app-item"
                        :class="'app-' + app.type"
                        :style="{ animationDelay: `${index * 0.05}s` }"
                    >
                        <div class="app-icon-wrap" :class="app.type">
                            <i :class="TYPE_ICONS[app.type] || 'fas fa-file-alt'"></i>
                        </div>
                        <div class="app-content">
                            <div class="app-title">{{ app.typeName }}</div>
                            <div class="app-meta">
                                <span class="meta-date"><i class="fas fa-calendar-day"></i> {{ app.date }}</span>
                                <span class="meta-info">{{ app.info }}</span>
                            </div>
                        </div>
                        <div class="app-status-wrap">
                            <span class="app-status-badge" :class="app.statusClass">
                                <i :class="STATUS_CONFIG[app.status]['icon'] || 'fas fa-info-circle'"></i>
                                {{ app.statusStr }}
                            </span>
                        </div>
                    </div>

                    <!-- Empty Applications -->
                    <div v-if="applications.length === 0" class="ts-empty compact">
                        <div class="empty-icon small">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <p>No applications this period</p>
                    </div>
                </div>
            </div>

            <!-- Modern Record Detail Sheet -->
            <Teleport to="body">
                <Transition name="sheet">
                    <div v-if="showRecordDetail" class="ts-detail-sheet" @click.self="showRecordDetail = false">
                        <div class="sheet-content">
                            <!-- Sheet Handle -->
                            <div class="sheet-handle"></div>
                            
                            <!-- Sheet Header -->
                            <div class="sheet-header">
                                <div class="sheet-date-display">
                                    <div class="date-big">{{ selectedRecord?.dayNum }}</div>
                                    <div class="date-info">
                                        <span class="date-month-year">{{ selectedRecord?.monthStr }} {{ getRecordYear(selectedRecord) }}</span>
                                        <span class="date-day-name">{{ selectedRecord?.dayName }}</span>
                                    </div>
                                </div>
                                <button class="sheet-close" @click="showRecordDetail = false">
                                    <i class="fas fa-xmark"></i>
                                </button>
                            </div>

                            <!-- Sheet Body -->
                            <div class="sheet-body" v-if="selectedRecord">
                                <!-- Status Banner -->
                                <div class="detail-status-banner" :class="DAILY_STATUS_CONFIG[selectedRecord.status]['class']">
                                    <i :class="DAILY_STATUS_CONFIG[selectedRecord.status]['icon'] ?? 'fas fa-circle'"></i>
                                    <span>{{ DAILY_STATUS_CONFIG[selectedRecord.status]['text'] }}</span>
                                </div>

                                <!-- Time Card -->
                                <div class="detail-time-card" v-if="selectedRecord.status === 'W'">
                                    <div class="time-slot in">
                                        <div class="slot-icon"><i class="fas fa-arrow-right-to-bracket"></i></div>
                                        <div class="slot-info">
                                            <span class="slot-label">Time In</span>
                                            <span class="slot-value">{{ selectedRecord.timeIn || '--:--' }}</span>
                                        </div>
                                    </div>
                                    <div class="time-divider">
                                        <div class="divider-line"></div>
                                        <span class="divider-hours">{{ selectedRecord.actualHours || '-' }}</span>
                                    </div>
                                    <div class="time-slot out">
                                        <div class="slot-icon"><i class="fas fa-arrow-right-from-bracket"></i></div>
                                        <div class="slot-info">
                                            <span class="slot-label">Time Out</span>
                                            <span class="slot-value">{{ selectedRecord.timeOut || '--:--' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Details Grid -->
                                <div class="detail-grid-modern">
                                    <div class="detail-cell">
                                        <span class="cell-icon"><i class="fas fa-briefcase"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Shift</span>
                                            <span class="cell-value">{{ selectedRecord.shift }}</span>
                                        </div>
                                    </div>
                                    <div class="detail-cell">
                                        <span class="cell-icon"><i class="fas fa-stopwatch"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Shift Hours</span>
                                            <span class="cell-value">{{ selectedRecord.shiftHours || '8:00' }}</span>
                                        </div>
                                    </div>
                                    <div class="detail-cell warning" v-if="selectedRecord.late && selectedRecord.late !== '-'">
                                        <span class="cell-icon"><i class="fas fa-clock"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Late</span>
                                            <span class="cell-value">{{ selectedRecord.late }}</span>
                                        </div>
                                    </div>
                                    <div class="detail-cell danger" v-if="selectedRecord.undertime && selectedRecord.undertime !== '-'">
                                        <span class="cell-icon"><i class="fas fa-hourglass-start"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Undertime</span>
                                            <span class="cell-value">{{ selectedRecord.undertime }}</span>
                                        </div>
                                    </div>
                                    <div class="detail-cell success" v-if="selectedRecord.overtime && selectedRecord.overtime !== '-'">
                                        <span class="cell-icon"><i class="fas fa-bolt"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Overtime</span>
                                            <span class="cell-value">{{ selectedRecord.overtime }}</span>
                                        </div>
                                    </div>
                                    <div class="detail-cell" v-if="selectedRecord.nightPremium && selectedRecord.nightPremium !== '-'">
                                        <span class="cell-icon"><i class="fas fa-moon"></i></span>
                                        <div class="cell-content">
                                            <span class="cell-label">Night Premium</span>
                                            <span class="cell-value">{{ selectedRecord.nightPremium }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>
            </Teleport>
        </div>
    </div>
</template>

<script setup>
import { ref, inject, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useEmployeeTimesheet } from '@/src/module/employee/timesheet_details/composables/useEmployeeTimesheet';
import { useAppRefresh } from '@mobile/src/composables/useAppRefresh.js';
import { STATUS_CONFIG, TYPE_ICONS, DAILY_STATUS_CONFIG } from '@/src/utils/constants';

// Inject user data
const user = inject('user');
const timekeepingApp = inject('timekeepingApp', null);
const router = useRouter();

// App-wide refresh listener
const { onRefresh } = useAppRefresh();

// Register refresh listener at setup top level
const unsubscribeRefresh = onRefresh(async (source) => {
    await fetchTimesheetDetails();
});

// Use the timesheet composable for data fetching
const {
    isLoading,
    timesheet,
    period,
    selectedCutoffPeriod,
    currentPeriod,
    summary,
    timesheetRecords,
    applications,
    fetchTimesheetDetails,
    changePeriod
} = useEmployeeTimesheet();

// Local UI State
const activeTab = ref('timesheet');
const showFilterDrawer = ref(false);
const showPeriodPicker = ref(false);
const showRecordDetail = ref(false);
const selectedRecord = ref(null);

const hasAnyTag = (record) => {
    return (record.late && record.late !== '-') || 
           (record.undertime && record.undertime !== '-') || 
           (record.overtime && record.overtime !== '-');
};

const hasAnySummaryIssue = computed(() => {
    return summary.excess !== '-' ||
           summary.late !== '-' || 
           summary.undertime !== '-' || 
           summary.nightPremium !== '-' ||
           summary.nightPremiumOT !== '-' ||
           summary.overtime !== '-' ||
           (summary.absent !== '-' && summary.absent !== '0');
});

const getCardClass = (record) => {
    const classes = [];
    if (record.status === 'H') classes.push('status-holiday');
    if (record.status === 'N') classes.push('status-restday');
    if (record.status === 'A') classes.push('status-absent');
    if (record.status === 'W') classes.push('status-working');
    if ((record.late && record.late !== '-') || (record.undertime && record.undertime !== '-')) {
        classes.push('has-issue');
    }
    return classes;
};

const viewRecordDetails = (record) => {
    selectedRecord.value = record;
    showRecordDetail.value = true;
};

const getRecordYear = (record) => {
    if (record?.date) {
        return record.date.split('-')[0];
    }
    return new Date().getFullYear();
};

const handleExport = () => {
    console.log('Export timesheet');
};

const goToLogs = () => {
    router.push({ name: 'employee.logs' });
};

// Handle period change from period picker
const handlePeriodChange = async (params) => {
    await changePeriod(params);
};

// Cleanup on unmount
onUnmounted(() => {
    unsubscribeRefresh();
});
</script>
