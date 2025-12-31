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
        <div class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-menu')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge">
                    <i class="fas fa-calendar-check"></i>
                    <span>{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                </div>
                <div class="hrms-header-badge"><i class="fas fa-list-alt"></i><span>My Applications</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-user-clock"></i></div>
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
                <div class="empty-state-icon-wrapper warning">
                    <div class="empty-state-icon"><i class="fas fa-user-clock"></i></div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any overtime applications yet.</p>
                <button class="empty-state-btn warning" @click.prevent="handleAddNewRequest">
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
            <button class="modern-add-btn btn-success" @click.prevent="handleAddNewRequest"><i class="fas fa-plus"></i></button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">
        <div v-if="!isLoading" class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge"><i class="fas fa-file-invoice"></i><span>Application Details</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-user-clock"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button v-if="isPending" class="hrms-cancel-btn-main" @click="$emit('cancel-application', 'ot')">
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

                <!-- Overtime Details Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon warning"><i class="fas fa-user-clock"></i></div>
                        <div class="modern-form-card-title"><span>Overtime Details</span><small>Work schedule extension</small></div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-shift-compare">
                            <div class="modern-shift-box previous">
                                <div class="modern-shift-tag"><i class="fas fa-play-circle"></i><span>START TIME</span></div>
                                <div class="modern-shift-value">{{ eventDetails.stime || 'N/A' }}</div>
                            </div>
                            <div class="modern-shift-arrow"><i class="fas fa-arrow-right"></i></div>
                            <div class="modern-shift-box new">
                                <div class="modern-shift-tag"><i class="fas fa-stop-circle"></i><span>END TIME</span></div>
                                <div class="modern-shift-value">{{ eventDetails.etime || 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="modern-info-row mt-3">
                            <div class="modern-info-label"><i class="fas fa-hourglass-half"></i><span>Plan Hours</span></div>
                            <div class="modern-info-value highlight">{{ eventDetails.planhrs || '0' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Remarks Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon info"><i class="fas fa-comment-dots"></i></div>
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
        <div class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge"><i class="fas fa-plus-circle"></i><span>New Request</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-user-clock"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Overtime</h2>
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
                            <div class="modern-form-card-title"><span>Select Date Range</span><small>Choose overtime dates</small></div>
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
                                    <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark" :disabled-date="disableDate"/>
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
                            <!-- Overtime Details Card -->
                            <div class="modern-form-card mb-3" id="overtime-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon warning"><i class="fas fa-user-clock"></i></div>
                                    <div class="modern-form-card-title"><span>Overtime Schedule</span><small>Your overtime details</small></div>
                                </div>
                                <div class="modern-form-card-body">
                                    <div class="modern-info-row mb-3">
                                        <div class="modern-info-label"><i class="fas fa-briefcase"></i><span>Shift</span></div>
                                        <div class="modern-info-value">{{ formState.schedule.title }}</div>
                                    </div>
                                    <div class="modern-shift-compare">
                                        <div class="modern-shift-box previous">
                                            <div class="modern-shift-tag"><i class="fas fa-play-circle"></i><span>START</span></div>
                                            <div class="modern-shift-value">{{ formState.schedule.stime || 'N/A' }}</div>
                                        </div>
                                        <div class="modern-shift-arrow"><i class="fas fa-arrow-right"></i></div>
                                        <div class="modern-shift-box new">
                                            <div class="modern-shift-tag"><i class="fas fa-stop-circle"></i><span>END</span></div>
                                            <div class="modern-shift-value">{{ formState.schedule.etime || 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="modern-info-row mt-3">
                                        <div class="modern-info-label"><i class="fas fa-hourglass-half"></i><span>Plan Hours</span></div>
                                        <div class="modern-info-value highlight">{{ planhrs }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon info"><i class="fas fa-comment-dots"></i></div>
                                    <div class="modern-form-card-title"><span>Remarks</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-remarks-body">
                                    <textarea v-model="formState.remarks" class="modern-textarea" rows="3" placeholder="Why do you need to work overtime?"></textarea>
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
import { useToast } from "vue-toastification";

// Constants
const COMPONENT_ID = 'overtime';
const TRANSITION_DELAY = 400;
const SCROLL_DELAY = 150;

const toast = useToast();

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    isLoadingMore: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Overtime' },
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
const { formatDateRange, checkExistingApplication } = useTimekeepingApplication();

// Refs
const isEmitting = ref(false);

// View transition state
const transition = reactive({ loading: false, message: '' });

// Form state
const formState = reactive({ showGenerated: false, isGenerating: false, schedule: {}, remarks: '' });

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

// Disable dates more than 1 day after start date
const disableDate = (date) => {
    if (!props.selectedDate.startDate) return true;
    const startDate = new Date(props.selectedDate.startDate);
    startDate.setHours(0, 0, 0, 0);
    const currentDate = new Date(date);
    currentDate.setHours(0, 0, 0, 0);
    const diffInDays = (currentDate.getTime() - startDate.getTime()) / (1000 * 3600 * 24);
    return diffInDays < 0 || diffInDays > 1;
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

const planhrs = computed(() => {
    if (!formState.schedule.stime || !formState.schedule.etime) return 0;
    const [startHours, startMinutes] = formState.schedule.stime.split(":").map(Number);
    const [endHours, endMinutes] = formState.schedule.etime.split(":").map(Number);
    const startDate = new Date(0, 0, 0, startHours, startMinutes, 0);
    const endDate = new Date(0, 0, 0, endHours, endMinutes, 0);
    const diff = endDate - startDate;
    if (diff < 0) return 0;
    const diffHours = Math.floor(diff / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    return `${diffHours}h ${diffMinutes ? diffMinutes + 'm' : ''}`;
});

const isSubmitDisabled = computed(() => !formState.schedule || !formState.remarks);

// View transition helper
const withTransition = (message, callback) => {
    transition.loading = true;
    transition.message = message;
    setTimeout(() => { callback(); transition.loading = false; }, TRANSITION_DELAY);
};

// Navigation
const navigateBack = (target) => {
    const message = target === 'app-list' ? 'Loading applications...' : 'Loading...';
    withTransition(message, () => emit('back-button-handler', 'ot', target));
};

const handleAddNewRequest = () => {
    transition.loading = true;
    transition.message = 'Loading form...';
    setTimeout(() => {
        checkExistingApplication('ot', props.selectedDate).then((result) => {
            if (result && !result.success) {
                navigateBack('app-list');
            } else {
                emit('add-new-request', 'ot');
                formState.showGenerated = false;
            }
            transition.loading = false;
        });
    }, TRANSITION_DELAY);
};

// Form handlers
const resetForm = () => {
    formState.showGenerated = false;
    formState.schedule = {};
    formState.remarks = '';
    nextTick(() => emit('recalculate-height'));
};

const generateSchedule = async () => {
    if (!props.selectedDate.startDate || !props.selectedDate.endDate) {
        toast.warning('Please select both start and end dates', { timeout: 3000 });
        return;
    }
    const startDate = new Date(props.selectedDate.startDate);
    const endDate = new Date(props.selectedDate.endDate);
    if (endDate < startDate) {
        toast.warning('End date cannot be less than start date', { timeout: 3000 });
        return;
    }

    formState.showGenerated = true;
    formState.isGenerating = true;
    nextTick(() => emit('recalculate-height'));

    try {
        const res = await apiRequest.generateSchedule({ type: 'ot', date: props.selectedDate });
        formState.schedule = res.generated_events;
    } catch (error) {
        emit('back-button-handler', 'ot', 'app-list');
        toast.error(error.message || 'An error occurred while generating schedule', { timeout: 3000 });
    } finally {
        formState.isGenerating = false;
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                document.getElementById('overtime-details-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
        });
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    if (planhrs.value < 1) {
        toast.warning('Plan hours must be at least 1 hour', { timeout: 3000 });
        return;
    }
    formState.schedule.planhrs = planhrs.value;
    emit('app-submitted', { additional: { type: 'ot', remarks: formState.remarks }, data: formState.schedule });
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
