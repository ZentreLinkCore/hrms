<template>
    <!-- Details View -->
    <div class="mobile-app-list bg-body">
        <div v-if="!isLoading" class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="$emit('back')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-file-invoice"></i>
                    <span>Application Details</span>
                </div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-calendar-minus"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button v-if="isPending" class="hrms-cancel-btn-main" @click="$emit('cancel-application', 'leave')">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
            <div class="hrms-status-strip" :class="detailsStatusStripClass">
                <div class="hrms-status-item">
                    <div class="hrms-status-icon">
                        <i class="fas" :class="getStatusIcon(eventDetails.status)"></i>
                    </div>
                    <div class="hrms-status-info">
                        <span class="hrms-status-label">Application Status</span>
                        <span class="hrms-status-value">{{ getStatusText(eventDetails.status) }}</span>
                    </div>
                </div>
                <div class="hrms-status-badge">
                    <i class="fas" :class="getStatusBadgeIcon(eventDetails.status)"></i>
                </div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content p-0">
            <div class="p-3">
                <!-- Date Card -->
                <div class="modern-form-card mb-3">
                    <div class="bg-holder bg-card details-card-holder"></div>
                    <div class="modern-form-card-body z-1 m-0 p-3">
                        <div class="row flex-between-center gx-0">
                            <div class="col-lg-auto d-flex align-items-center">
                                <div class="modern-form-card-icon me-3 primary">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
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

                <!-- Leave Details Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon info"><i class="fas fa-calendar-minus"></i></div>
                        <div class="modern-form-card-title">
                            <span>Leave Details</span>
                            <small>Leave application information</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-info-row mb-3">
                            <div class="modern-info-label">
                                <i class="fas fa-clock"></i>
                                <span>Shift</span>
                            </div>
                            <div class="modern-info-value">{{ eventDetails.shift_str || 'N/A' }}</div>
                        </div>
                        
                        <div class="modern-time-input-grid mb-3">
                            <div class="modern-time-field">
                                <div class="modern-time-label">
                                    <i class="fas fa-play-circle text-success"></i>
                                    <span>From</span>
                                </div>
                                <div class="modern-date-input-dark text-center">{{ eventDetails.stime || '--:--' }}</div>
                            </div>
                            <div class="modern-time-field">
                                <div class="modern-time-label">
                                    <i class="fas fa-stop-circle text-danger"></i>
                                    <span>To</span>
                                </div>
                                <div class="modern-date-input-dark text-center">{{ eventDetails.etime || '--:--' }}</div>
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
                        <div class="modern-form-card-title">
                            <span>Remarks</span>
                            <small>Applicant's note</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-remarks-quoted">"{{ eventDetails.remarks || 'No remarks provided.' }}"</div>
                    </div>
                </div>

                <!-- Approval Timeline Card -->
                <div class="modern-form-card">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon" :class="getStatusClass(eventDetails.status)">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Approval Details</span>
                            <small>{{ approvalSubtitle }}</small>
                        </div>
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
</template>

<script setup>
import { computed } from 'vue';

// Constants
const STATUS = { PENDING: 0, APPROVED: 1, DISAPPROVED: 2 };

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

// Emits
defineEmits(['back', 'cancel-application']);

// Status helpers
const getStatusClass = (status) => ({
    'success': status == STATUS.APPROVED,
    'danger': status == STATUS.DISAPPROVED,
    'warning': status == STATUS.PENDING
});

const getAvatarClass = (status) => ({
    'avatar-success': status == STATUS.APPROVED,
    'avatar-danger': status == STATUS.DISAPPROVED,
    'avatar-warning': status == STATUS.PENDING
});

const getStatusIcon = (status) => {
    if (status == STATUS.APPROVED) return 'fa-check-circle';
    if (status == STATUS.DISAPPROVED) return 'fa-times-circle';
    return 'fa-clock';
};

const getStatusBadgeIcon = (status) => {
    if (status == STATUS.APPROVED) return 'fa-thumbs-up';
    if (status == STATUS.DISAPPROVED) return 'fa-thumbs-down';
    return 'fa-hourglass-half';
};

const getStatusText = (status) => {
    const texts = { [STATUS.PENDING]: 'Pending Approval', [STATUS.APPROVED]: 'Approved', [STATUS.DISAPPROVED]: 'Disapproved' };
    return texts[status] || 'Unknown';
};

const getApproverLabel = (status) => {
    const labels = { [STATUS.PENDING]: 'Assigned Approver', [STATUS.APPROVED]: 'Approved By', [STATUS.DISAPPROVED]: 'Disapproved By' };
    return labels[status] || 'Approver';
};

const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
};

// Computed
const isPending = computed(() => props.eventDetails?.status == STATUS.PENDING);

const detailsStatusStripClass = computed(() => ({
    'status-approved': props.eventDetails?.status == STATUS.APPROVED,
    'status-disapproved': props.eventDetails?.status == STATUS.DISAPPROVED,
    'status-pending': props.eventDetails?.status == STATUS.PENDING
}));

const approvalSubtitle = computed(() => {
    const subtitles = { [STATUS.PENDING]: 'Awaiting response', [STATUS.APPROVED]: 'Request approved', [STATUS.DISAPPROVED]: 'Request declined' };
    return subtitles[props.eventDetails?.status] || '';
});
</script>
