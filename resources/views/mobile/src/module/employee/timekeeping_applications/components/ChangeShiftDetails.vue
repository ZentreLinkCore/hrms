<template>
    <div class="mobile-app-list bg-body">
        <!-- Loading State -->
        <template v-if="isLoading">
            <div class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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
                    <div class="hrms-header-icon"><i class="fas fa-exchange-alt"></i></div>
                    <div class="hrms-header-text">
                        <span class="hrms-header-label">Document Number</span>
                        <h2 class="hrms-header-title">Loading...</h2>
                    </div>
                </div>
            </div>
            <div class="scrollable-content modern-form-content">
                <div class="p-3">
                    <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Loaded Content -->
        <template v-else>
            <div class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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
                    <div class="hrms-header-icon"><i class="fas fa-exchange-alt"></i></div>
                    <div class="hrms-header-text">
                        <span class="hrms-header-label">Document Number</span>
                        <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                    </div>
                    <button v-if="isPending" class="hrms-cancel-btn-main" @click="$emit('cancel-application', 'cs')">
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

            <div class="scrollable-content modern-form-content p-0">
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
                                            <span>{{ formatDate(eventDetails.date, "MMMM d, yyyy") }}</span>
                                            <small>{{ formatDate(eventDetails.date, "EEEE") }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shift Change Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon warning"><i class="fas fa-exchange-alt"></i></div>
                            <div class="modern-form-card-title">
                                <span>Shift Change</span>
                                <small>Schedule modification</small>
                            </div>
                        </div>
                        <div class="modern-form-card-body">
                            <div class="modern-shift-compare">
                                <div class="modern-shift-box previous">
                                    <div class="modern-shift-tag"><i class="fas fa-clock"></i><span>CURRENT</span></div>
                                    <div class="modern-shift-value">{{ eventDetails.oldshift_str }}</div>
                                </div>
                                <div class="modern-shift-arrow"><i class="fas fa-arrow-right"></i></div>
                                <div class="modern-shift-box new">
                                    <div class="modern-shift-tag"><i class="fas fa-exchange-alt"></i><span>NEW</span></div>
                                    <div class="modern-shift-value">{{ eventDetails.newshift_str }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon info"><i class="fas fa-comment-dots"></i></div>
                            <div class="modern-form-card-title">
                                <span>Remarks</span>
                                <small>Applicant's note</small>
                            </div>
                        </div>
                        <div class="modern-form-card-body">
                            <div class="modern-remarks-quoted">"{{ eventDetails.remarks || 'No remarks provided.' }}"</div>
                        </div>
                    </div>

                    <!-- Approval Details Card -->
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
        </template>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { format, parseISO, isValid } from 'date-fns';

defineOptions({
    inheritAttrs: false
});

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

defineEmits(['back', 'cancel-application']);

// Safe date formatter
const formatDate = (dateValue, formatStr) => {
    if (!dateValue) return 'N/A';
    try {
        const date = typeof dateValue === 'string' ? parseISO(dateValue) : dateValue;
        if (!isValid(date)) return 'N/A';
        return format(date, formatStr);
    } catch {
        return 'N/A';
    }
};

// Status helpers
const STATUS = { PENDING: 0, APPROVED: 1, DISAPPROVED: 2 };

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
