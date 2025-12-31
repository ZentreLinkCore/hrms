<style lang="scss">
@use '../../scss/application-mobile.scss';
</style>

<template>
    <!-- View Transition Loading Overlay -->
    <div v-if="transition.loading || isLoading" class="view-transition-overlay">
        <div class="view-transition-loader">
            <div class="view-transition-spinner"></div>
            <span>{{ transition.loading ? transition.message : `Loading ${tabTitle}...` }}</span>
        </div>
    </div>

    <!-- List View -->
    <div v-if="!newRequestForm && !appDetails" class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-info" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-menu')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge">
                    <i class="fas fa-calendar-check"></i>
                    <span>{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                </div>
                <div class="hrms-header-badge"><i class="fas fa-list-alt"></i><span>My Applications</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-briefcase"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">{{ tabTitle }}</h2>
                </div>
            </div>
            <div v-if="period" class="hrms-date-strip">
                <div class="hrms-date-item">
                    <i class="fas fa-calendar-week"></i>
                    <div class="hrms-date-info">
                        <span class="hrms-date-label">Current Period</span>
                        <span class="hrms-date-value">{{ period }}</span>
                    </div>
                </div>
                <div class="hrms-date-badge-icon"><i class="fas fa-history"></i></div>
            </div>
        </div>

        <!-- Application List -->
        <div v-if="hasApplications" class="scrollable-content modern-form-content" @scroll="onListScroll">
            <div class="p-3">
                <div v-for="(app, index) in appView.data" :key="index"
                    class="modern-form-card modern-list-card"
                    :class="{ 'mb-3': index < appView.data.length - 1 }"
                    role="button" @click="$emit('application-selected', app)">
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="getStatusClass(app.status)">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(app.date, "MMM d, yyyy") }}</span>
                            <small>{{ getStatusText(app.status) }}</small>
                        </div>
                        <div class="modern-list-status" :class="getStatusBadgeClass(app.status)">
                            <i class="fas" :class="getStatusIcon(app.status)"></i>
                        </div>
                    </div>
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="getAvatarClass(app.status)">
                                <img v-if="app.approver_photo" :src="app.approver_photo" :alt="app.approver"/>
                                <span v-else>{{ getInitials(app.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ getApproverLabel(app.status) }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ app.approver }}</div>
                            </div>
                        </div>
                        <div class="modern-list-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>
                </div>
                <div v-if="isLoadingMore" class="modern-loading-more">
                    <div class="modern-spinner"></div><span>Loading more...</span>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="!isLoading" class="empty-state-container">
            <div class="empty-state-content">
                <div class="empty-state-icon-wrapper info">
                    <div class="empty-state-icon"><i class="fas fa-briefcase"></i></div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any official business trip applications yet.</p>
                <button class="empty-state-btn info" @click.prevent="handleAddNewRequest">
                    <i class="fas fa-plus"></i><span>Create Request</span>
                </button>
            </div>
        </div>

        <!-- Search Footer -->
        <div v-if="hasApplications" class="modern-submit-footer modern-search-footer">
            <div class="modern-search-wrapper">
                <i class="fas fa-search"></i>
                <input type="search" placeholder="Search applications..." aria-label="Search"/>
            </div>
            <button class="modern-add-btn btn-info" @click.prevent="handleAddNewRequest"><i class="fas fa-plus"></i></button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">
        <div v-if="!isLoading" class="hrms-header hrms-header-info" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge"><i class="fas fa-file-invoice"></i><span>Application Details</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-briefcase"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button v-if="isPending" class="hrms-cancel-btn-main" @click="$emit('cancel-application', 'obt')">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
            <div class="hrms-status-strip" :class="detailsStatusStripClass">
                <div class="hrms-status-item">
                    <div class="hrms-status-icon"><i class="fas" :class="getStatusIcon(eventDetails.status)"></i></div>
                    <div class="hrms-status-info">
                        <span class="hrms-status-label">Application Status</span>
                        <span class="hrms-status-value">{{ getStatusText(eventDetails.status) }}</span>
                    </div>
                </div>
                <div class="hrms-status-badge"><i class="fas" :class="getStatusBadgeIcon(eventDetails.status)"></i></div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3">
                <!-- Date Card -->
                <div class="modern-form-card mb-3">
                    <div class="bg-holder bg-card details-card-holder"></div>
                    <div class="modern-form-card-body z-1 m-0 p-3">
                        <div class="row flex-between-center gx-0">
                            <div class="col-lg-auto d-flex align-items-center">
                                <div class="modern-form-card-icon me-3 primary"><i class="fas fa-calendar-day"></i></div>
                                <div class="flex-grow-1">
                                    <div class="modern-form-card-title">
                                        <span>Scheduled Date</span>
                                        <div class="fw-bold text-body date-card-value">{{ eventDetails.date }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Trip Details Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon info"><i class="fas fa-briefcase"></i></div>
                        <div class="modern-form-card-title"><span>Trip Details</span><small>Business trip information</small></div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-obt-type-display">
                            <div class="obt-type-icon">
                                <i class="fas" :class="getObtTypeIcon(eventDetails.obt_type)"></i>
                            </div>
                            <div class="obt-type-info">
                                <span class="obt-type-label">Business Type</span>
                                <span class="obt-type-value">{{ eventDetails.obt_type || 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="modern-hours-display">
                            <div class="hours-icon-wrapper"><i class="fas fa-hourglass-half"></i></div>
                            <div class="hours-content">
                                <span class="hours-label">Total Hours</span>
                                <span class="hours-value">{{ eventDetails.hrs || '0' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon warning"><i class="fas fa-comment-dots"></i></div>
                        <div class="modern-form-card-title"><span>Remarks</span><small>Applicant's note</small></div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-remarks-quoted">"{{ eventDetails.remarks || 'No remarks provided.' }}"</div>
                    </div>
                </div>

                <!-- Approval Details Card -->
                <div class="modern-form-card">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon" :class="getStatusClass(eventDetails.status)"><i class="fas fa-user-shield"></i></div>
                        <div class="modern-form-card-title"><span>Approval Details</span><small>{{ approvalSubtitle }}</small></div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-timeline">
                            <div class="modern-timeline-item">
                                <div class="modern-list-avatar" :class="getAvatarClass(eventDetails.status)">
                                    <img v-if="eventDetails.approver_photo" :src="eventDetails.approver_photo" :alt="eventDetails.approver"/>
                                    <span v-else>{{ getInitials(eventDetails.approver) }}</span>
                                </div>
                                <div class="modern-timeline-content">
                                    <div class="modern-timeline-label">{{ getApproverLabel(eventDetails.status) }}</div>
                                    <div class="modern-timeline-value">{{ eventDetails.approver }}</div>
                                </div>
                            </div>
                            <div v-if="!isPending" class="modern-timeline-item">
                                <div class="modern-timeline-dot" :class="eventDetails.status == 1 ? 'success' : 'danger'">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="modern-timeline-content">
                                    <div class="modern-timeline-label">{{ eventDetails.status == 1 ? 'Date Approved' : 'Date Disapproved' }}</div>
                                    <div class="modern-timeline-value">{{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at }}</div>
                                </div>
                            </div>
                            <div v-else class="modern-pending-status">
                                <div class="modern-pending-spinner"></div>
                                <div class="modern-pending-text">
                                    <span class="pending-title">Waiting for approval</span>
                                    <span class="pending-subtitle">Request is being reviewed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Request Form -->
    <div v-else class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-info" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge"><i class="fas fa-plus-circle"></i><span>New Request</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-briefcase"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Official Business</h2>
                </div>
            </div>
            <div class="hrms-progress-strip" :class="formState.showGenerated ? 'step-configure' : 'step-dates'">
                <div class="hrms-progress-item">
                    <div class="hrms-progress-icon">
                        <i class="fas" :class="formState.showGenerated ? 'fa-check-circle' : 'fa-calendar-alt'"></i>
                    </div>
                    <div class="hrms-progress-info">
                        <span class="hrms-progress-label">{{ formState.showGenerated ? 'Selected Period' : 'Step 1 of 2' }}</span>
                        <span class="hrms-progress-value">{{ progressValue }}</span>
                    </div>
                </div>
                <div class="hrms-progress-badge" :class="{ 'completed': formState.showGenerated }">
                    <span v-if="!formState.showGenerated">1</span>
                    <i v-else class="fas fa-cog"></i>
                </div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                <div class="flex-grow-1">
                    <!-- Date Selection Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="modern-form-card-title"><span>Select Date Range</span><small>Choose business trip dates</small></div>
                            <div class="modern-form-card-badge" :class="formState.showGenerated ? 'badge-success' : 'badge-step'">
                                <i v-if="formState.showGenerated" class="fas fa-check"></i>
                                <span v-else>1</span>
                            </div>
                        </div>
                        <div class="modern-form-card-body">
                            <div class="modern-date-grid">
                                <div class="modern-date-field">
                                    <div class="modern-date-label"><div class="date-dot start"></div><span>Start Date</span></div>
                                    <v-date-picker v-model:value="selectedDate.startDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark"/>
                                </div>
                                <div class="modern-date-arrow"><i class="fas fa-arrow-right"></i></div>
                                <div class="modern-date-field">
                                    <div class="modern-date-label"><div class="date-dot end"></div><span>End Date</span></div>
                                    <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark"/>
                                </div>
                            </div>
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm">
                                    <i class="fas fa-undo-alt"></i><span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule">
                                    <i class="fas fa-magic"></i><span>Generate</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Schedule Section -->
                    <template v-if="formState.showGenerated">
                        <div v-if="formState.isGenerating" class="modern-form-card mb-3">
                            <div class="modern-loading-state"><div class="modern-spinner"></div><span>Generating schedule...</span></div>
                        </div>
                        <template v-else>
                            <!-- Schedule Cards with Swipe -->
                            <div class="modern-form-card mb-3" id="schedule-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon info"><i class="fas fa-calendar-check"></i></div>
                                    <div class="modern-form-card-title">
                                        <span>Trip Schedule</span>
                                        <small>{{ formState.events.length }} day{{ formState.events.length > 1 ? 's' : '' }} selected</small>
                                    </div>
                                    <div v-if="formState.events.length > 1" class="modern-swipe-indicator">
                                        <span>{{ scheduleIndex + 1 }}/{{ formState.events.length }}</span>
                                        <i class="fas fa-hand-point-left"></i>
                                    </div>
                                </div>
                                <div class="modern-form-card-body p-0">
                                    <div ref="scheduleListRef" class="modern-schedule-swipe-container" @scroll="onScheduleScroll">
                                        <div v-for="(obt, index) in formState.events" :key="index" class="modern-schedule-swipe-item">
                                            <div class="obt-schedule-content">
                                                <!-- OBT Date Header -->
                                                <div class="obt-date-header">
                                                    <div class="obt-header-row">
                                                        <div class="obt-date-icon">
                                                            <i class="fas fa-calendar-day"></i>
                                                        </div>
                                                        <div class="obt-date-info">
                                                            <span class="obt-date-label">Trip Date</span>
                                                            <span class="obt-date-value">{{ obt.start }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="obt-header-row">
                                                        <div class="obt-shift-icon">
                                                            <i class="fas fa-clock"></i>
                                                        </div>
                                                        <div class="obt-shift-details">
                                                            <span class="obt-shift-label">Assigned Shift</span>
                                                            <span class="obt-shift-value">{{ obt.title }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Period Selection -->
                                                <div class="obt-period-section">
                                                    <div class="obt-period-label">
                                                        <i class="fas fa-hourglass-half"></i>
                                                        <span>Select Period</span>
                                                    </div>
                                                    <div class="obt-period-options">
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 1 }" @click="changePeriod(obt, 1)">
                                                            <i class="fas fa-sun"></i>
                                                            <span>Whole Day</span>
                                                        </button>
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 2 }" @click="changePeriod(obt, 2)">
                                                            <i class="fas fa-cloud-sun"></i>
                                                            <span>1st Half</span>
                                                        </button>
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 3 }" @click="changePeriod(obt, 3)">
                                                            <i class="fas fa-moon"></i>
                                                            <span>2nd Half</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Time & Period Summary -->
                                                <div class="obt-summary-strip">
                                                    <div class="obt-time-block">
                                                        <div class="obt-time-item">
                                                            <span class="obt-time-label">From</span>
                                                            <span class="obt-time-value">{{ formatTimeAMPM(obt.stime) }}</span>
                                                        </div>
                                                        <div class="obt-time-divider">
                                                            <i class="fas fa-arrow-right"></i>
                                                        </div>
                                                        <div class="obt-time-item">
                                                            <span class="obt-time-label">To</span>
                                                            <span class="obt-time-value">{{ formatTimeAMPM(obt.ftime) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="obt-period-badge" :class="{ 'whole': obt.period === 1, 'first-half': obt.period === 2, 'second-half': obt.period === 3 }">
                                                        <div class="obt-period-badge-icon">
                                                            <i class="fas" :class="obt.period === 1 ? 'fa-sun' : (obt.period === 2 ? 'fa-cloud-sun' : 'fa-moon')"></i>
                                                        </div>
                                                        <span class="obt-period-badge-text">{{ obt.period === 1 ? 'Whole Day' : (obt.period === 2 ? '1st Half' : '2nd Half') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="formState.events.length > 1" class="modern-dot-indicators">
                                        <button v-for="(_, index) in formState.events" :key="index" class="modern-dot" :class="{ 'active': scheduleIndex === index }" @click="scrollToSchedule(index)"></button>
                                    </div>
                                </div>
                            </div>

                            <!-- OBT Type Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon warning"><i class="fas fa-tag"></i></div>
                                    <div class="modern-form-card-title"><span>Business Type</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-form-card-body modern-select-wrapper">
                                    <c-select class="w-100" v-model="formState.obtType" :options="OBT_TYPE_OPTIONS" placeholder="Select Type" text-field="text" value-field="id" icon-field="icon" searchable/>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon success"><i class="fas fa-comment-dots"></i></div>
                                    <div class="modern-form-card-title"><span>Remarks</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-remarks-body">
                                    <textarea v-model="formState.remarks" class="modern-textarea" rows="3" placeholder="Describe your business trip purpose..."></textarea>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <div class="modern-submit-footer">
            <button class="modern-submit-btn" :disabled="isSubmitDisabled" @click="submitApplication">
                <i class="fas fa-paper-plane"></i><span>Submit Request</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { format } from 'date-fns';
import { useApiRequest } from '../../script/useApiRequest';
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';

// Constants
const COMPONENT_ID = 'official-business-trip';
const TRANSITION_DELAY = 400;
const SCROLL_DELAY = 150;

const OBT_TYPE_OPTIONS = [
    { id: 'Convention', text: 'Convention', icon: 'fas fa-landmark' },
    { id: 'Exhibitions', text: 'Exhibitions', icon: 'fas fa-store' },
    { id: 'Meeting', text: 'Meeting', icon: 'fas fa-users' },
    { id: 'Out of Town', text: 'Out of Town', icon: 'fas fa-car' },
    { id: 'Out of Country', text: 'Out of Country', icon: 'fas fa-plane' },
    { id: 'Product Expo', text: 'Product Expo', icon: 'fas fa-box-open' },
    { id: 'Seminar', text: 'Seminar', icon: 'fas fa-chalkboard-teacher' },
    { id: 'Training', text: 'Training', icon: 'fas fa-graduation-cap' },
    { id: 'Others', text: 'Others', icon: 'fas fa-ellipsis-h' }
];

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    isLoadingMore: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Official Business Trip' },
    appView: { type: Object, default: () => ({}) },
    selectedDate: { type: Object, default: () => ({}) },
    option: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) },
    period: { type: String, default: '' }
});

// Emits
const emit = defineEmits([
    'application-selected', 'load-more', 'page-changed', 'app-submitted',
    'add-new-request', 'back-to-list', 'back-button-handler', 'cancel-application', 'recalculate-height'
]);

// Composables
const apiRequest = useApiRequest();
const { formatDateRange } = useTimekeepingApplication();

// Refs
const scheduleListRef = ref(null);
const scheduleIndex = ref(0);
const isEmitting = ref(false);

// View transition state
const transition = reactive({ loading: false, message: '' });

// Form state
const formState = reactive({ showGenerated: false, isGenerating: false, events: [], obtType: '', remarks: '' });

// Status helpers
const STATUS = { PENDING: 0, APPROVED: 1, DISAPPROVED: 2 };

const getStatusClass = (status) => ({
    'success': status == STATUS.APPROVED,
    'danger': status == STATUS.DISAPPROVED,
    'warning': status == STATUS.PENDING
});

const getStatusBadgeClass = (status) => ({
    'status-success': status == STATUS.APPROVED,
    'status-danger': status == STATUS.DISAPPROVED,
    'status-warning': status == STATUS.PENDING
});

const getAvatarClass = (status) => ({
    'avatar-success': status == STATUS.APPROVED,
    'avatar-danger': status == STATUS.DISAPPROVED,
    'avatar-warning': status == STATUS.PENDING
});

const getStatusIcon = (status) => ({
    'fa-check': status == STATUS.APPROVED,
    'fa-check-circle': status == STATUS.APPROVED,
    'fa-times': status == STATUS.DISAPPROVED,
    'fa-times-circle': status == STATUS.DISAPPROVED,
    'fa-clock': status == STATUS.PENDING
});

const getStatusBadgeIcon = (status) => ({
    'fa-thumbs-up': status == STATUS.APPROVED,
    'fa-thumbs-down': status == STATUS.DISAPPROVED,
    'fa-hourglass-half': status == STATUS.PENDING
});

const getStatusText = (status) => {
    const texts = { [STATUS.PENDING]: 'Pending Approval', [STATUS.APPROVED]: 'Approved', [STATUS.DISAPPROVED]: 'Disapproved' };
    return texts[status] || 'Unknown';
};

const getApproverLabel = (status) => {
    const labels = { [STATUS.PENDING]: 'Assigned Approver', [STATUS.APPROVED]: 'Approved By', [STATUS.DISAPPROVED]: 'Disapproved By' };
    return labels[status] || 'Approver';
};

const getInitials = (name) => {
    if (!name) return '??';
    const parts = name.trim().split(/\s+/);
    return parts.length === 1 ? parts[0].substring(0, 2).toUpperCase() : (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
};

const getObtTypeIcon = (type) => {
    const icons = {
        'Meeting': 'fa-users', 'Training': 'fa-chalkboard-teacher', 'Seminar': 'fa-chalkboard-teacher',
        'Out of Country': 'fa-plane', 'Out of Town': 'fa-car', 'Exhibitions': 'fa-store',
        'Product Expo': 'fa-store', 'Convention': 'fa-landmark'
    };
    return icons[type] || 'fa-ellipsis-h';
};

// Time formatting helper
const formatTimeAMPM = (time) => {
    if (!time || time === '--:--') return '--:--';
    const [hours, minutes] = time.split(':');
    const date = new Date();
    date.setHours(parseInt(hours), parseInt(minutes), 0);
    return format(date, 'h:mm a');
};

// Computed
const hasApplications = computed(() => !props.isLoading && props.appView?.data?.length > 0);
const isPending = computed(() => props.eventDetails?.status == STATUS.PENDING);
const hasMore = computed(() => (props.appView?.current_page || 1) < (props.appView?.last_page || 1));

const detailsStatusStripClass = computed(() => ({
    'status-approved': props.eventDetails?.status == STATUS.APPROVED,
    'status-disapproved': props.eventDetails?.status == STATUS.DISAPPROVED,
    'status-pending': props.eventDetails?.status == STATUS.PENDING
}));

const approvalSubtitle = computed(() => {
    const subtitles = { [STATUS.PENDING]: 'Awaiting response', [STATUS.APPROVED]: 'Request approved', [STATUS.DISAPPROVED]: 'Request declined' };
    return subtitles[props.eventDetails?.status] || '';
});

const progressValue = computed(() => {
    if (formState.showGenerated && props.selectedDate?.startDate && props.selectedDate?.endDate) {
        return formatDateRange(props.selectedDate.startDate, props.selectedDate.endDate);
    }
    return 'Select Date Range';
});

const isSubmitDisabled = computed(() => 
    !formState.events.length || !formState.remarks || !formState.obtType || formState.events.some(obt => !obt.period)
);

// View transition helper
const withTransition = (message, callback) => {
    transition.loading = true;
    transition.message = message;
    setTimeout(() => { callback(); transition.loading = false; }, TRANSITION_DELAY);
};

// Navigation
const navigateBack = (target) => {
    const message = target === 'app-list' ? 'Loading applications...' : 'Loading...';
    withTransition(message, () => emit('back-button-handler', 'obt', target));
};

const handleAddNewRequest = () => {
    withTransition('Loading form...', () => { emit('add-new-request', 'obt'); formState.showGenerated = false; });
};

// Form handlers
const resetForm = () => {
    formState.showGenerated = false;
    formState.events = [];
    formState.obtType = '';
    formState.remarks = '';
    nextTick(() => emit('recalculate-height'));
};

const generateSchedule = async () => {
    formState.showGenerated = true;
    formState.isGenerating = true;
    scheduleIndex.value = 0;
    nextTick(() => emit('recalculate-height'));

    try {
        const res = await apiRequest.generateSchedule({ type: 'obt', date: props.selectedDate });
        formState.events = res.generated_events;
        formState.events.forEach(obt => {
            obt.period = 1;
            obt.origstime = obt.stime;
            obt.origftime = obt.ftime;
            obt.origreghrs = obt.reghrs;
        });
    } finally {
        formState.isGenerating = false;
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                document.getElementById('schedule-details-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
        });
    }
};

const changePeriod = (data, period) => {
    data.period = period;
    if (period === 2) {
        data.reghrs = data.origreghrs / 2;
        data.ftime = data.breakin;
        data.stime = data.origstime;
    } else if (period === 3) {
        data.reghrs = data.origreghrs / 2;
        data.stime = data.breakout;
        data.ftime = data.origftime;
    } else {
        data.reghrs = data.origreghrs;
        data.stime = data.origstime;
        data.ftime = data.origftime;
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    emit('app-submitted', {
        additional: { type: 'obt', remarks: formState.remarks, obt_type: formState.obtType },
        data: formState.events
    });
};

// Schedule carousel handlers
const onScheduleScroll = () => {
    if (!scheduleListRef.value) return;
    const { scrollLeft, offsetWidth } = scheduleListRef.value;
    const newIndex = Math.round(scrollLeft / offsetWidth);
    if (newIndex !== scheduleIndex.value) scheduleIndex.value = newIndex;
};

const scrollToSchedule = (index) => {
    if (!scheduleListRef.value) return;
    scheduleListRef.value.scrollTo({ left: index * scheduleListRef.value.offsetWidth, behavior: 'smooth' });
    scheduleIndex.value = index;
};

// Infinite scroll
const onListScroll = (e) => {
    const { scrollHeight, scrollTop, clientHeight } = e.target;
    const scrollBottom = scrollHeight - scrollTop - clientHeight;
    if (scrollBottom < 100 && hasMore.value && !props.isLoadingMore && !props.isLoading && !isEmitting.value) {
        isEmitting.value = true;
        emit('load-more', (props.appView?.current_page || 1) + 1);
    }
};

// Browser history management
const getCurrentView = () => props.newRequestForm ? 'form' : props.appDetails ? 'details' : 'list';
const pushHistoryState = (view) => history.pushState({ view, component: COMPONENT_ID }, '');

const handlePopState = (event) => {
    if (event.state?.component !== COMPONENT_ID) {
        navigateBack(props.newRequestForm || props.appDetails ? 'app-list' : 'app-menu');
        return;
    }
    navigateBack(getCurrentView() === 'list' ? 'app-menu' : 'app-list');
};

// Watchers
watch(() => props.newRequestForm, (val) => val && nextTick(() => emit('recalculate-height')), { immediate: true });
watch(() => props.isLoadingMore, (val) => !val && (isEmitting.value = false));
watch([() => props.newRequestForm, () => props.appDetails], ([newForm, newDetails], [oldForm, oldDetails]) => {
    if ((newForm && !oldForm) || (newDetails && !oldDetails)) pushHistoryState(newForm ? 'form' : 'details');
});

// Lifecycle
onMounted(() => {
    pushHistoryState(getCurrentView());
    window.addEventListener('popstate', handlePopState);
    nextTick(() => emit('recalculate-height'));
});

onUnmounted(() => window.removeEventListener('popstate', handlePopState));
</script>
