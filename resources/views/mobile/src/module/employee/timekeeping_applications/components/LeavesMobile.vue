<template>
    <!-- View Transition Loading Overlay -->
    <div v-if="transition.loading || isLoading" class="view-transition-overlay">
        <div class="view-transition-loader">
            <div class="view-transition-spinner"></div>
            <span>{{ transition.loading ? transition.message : `Loading ${tabTitle}...` }}</span>
        </div>
    </div>

    <!-- List View -->
    <div v-if="isListView" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-menu')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-list-alt"></i>
                    <span>My Applications</span>
                </div>
            </div>
            
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-calendar-minus"></i></div>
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
                <div 
                    v-for="(leave, index) in appView.data" 
                    :key="index"
                    class="modern-form-card modern-list-card"
                    :class="{ 'mb-3': index < appView.data.length - 1 }"
                    role="button"
                    @click="$emit('application-selected', leave)"
                >
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="getStatusClass(leave.status)">
                            <i class="fas fa-calendar-minus"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(leave.date, "MMM d, yyyy") }}</span>
                            <small>{{ getStatusText(leave.status) }}</small>
                        </div>
                        <div class="modern-list-status" :class="getStatusBadgeClass(leave.status)">
                            <i class="fas" :class="getStatusIcon(leave.status)"></i>
                        </div>
                    </div>
                    
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="getAvatarClass(leave.status)">
                                <img v-if="leave.approver_photo" :src="leave.approver_photo" :alt="leave.approver"/>
                                <span v-else>{{ getInitials(leave.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ getApproverLabel(leave.status) }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ leave.approver }}</div>
                            </div>
                        </div>
                        <div class="modern-list-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>
                </div>
                
                <div v-if="isLoadingMore" class="modern-loading-more">
                    <div class="modern-spinner"></div>
                    <span>Loading more...</span>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="!isLoading" class="empty-state-container">
            <div class="empty-state-content">
                <div class="empty-state-icon-wrapper danger">
                    <div class="empty-state-icon"><i class="fas fa-calendar-minus"></i></div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any leave applications yet.</p>
                <button class="empty-state-btn danger" @click.prevent="handleAddNewRequest">
                    <i class="fas fa-plus"></i>
                    <span>Create Request</span>
                </button>
            </div>
        </div>

        <!-- Search Footer -->
        <div v-if="hasApplications" class="modern-submit-footer modern-search-footer">
            <div class="modern-search-wrapper">
                <i class="fas fa-search"></i>
                <input type="search" placeholder="Search applications..." aria-label="Search"/>
            </div>
            <button class="modern-add-btn btn-danger" @click.prevent="handleAddNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Leave Type Selection View -->
    <div v-else-if="viewState.showLeaveSelection || (availableLeaves && !viewState.showLeaveForm)" class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-hand-pointer"></i>
                    <span>Select Leave Type</span>
                </div>
            </div>
            
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Step 1 of 2</span>
                    <h2 class="hrms-header-title">Choose Leave Type</h2>
                </div>
            </div>
            
            <div class="hrms-date-strip">
                <div class="hrms-date-item">
                    <i class="fas fa-wallet"></i>
                    <div class="hrms-date-info">
                        <span class="hrms-date-label">Available Credits</span>
                        <span class="hrms-date-value">{{ leavesCredit.total || 0 }} Leave Types</span>
                    </div>
                </div>
                <div class="hrms-date-badge-icon"><i class="fas fa-chevron-down"></i></div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3">
                <div 
                    v-for="(leave, index) in leavesCredit.data" 
                    :key="index"
                    class="modern-form-card leave-select-card mb-3"
                    @click="handleLeaveTypeSelected(leave)"
                >
                    <div class="leave-select-body">
                        <div class="leave-select-icon" :style="{ background: leave.color || 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)' }">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="leave-select-info">
                            <div class="leave-select-title">{{ leave.leavetype }}</div>
                            <div class="leave-select-meta">
                                <span><i class="fas fa-hourglass-half"></i> Pending: {{ leave.pending }}</span>
                                <span><i class="fas fa-check-circle"></i> Used: {{ leave.used }}</span>
                            </div>
                        </div>
                        <div class="leave-select-balance">
                            <span class="balance-value">{{ leave.balance }}</span>
                            <span class="balance-label">Balance</span>
                        </div>
                    </div>
                </div>

                <!-- Without Pay Option -->
                <div class="modern-form-card">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon warning"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="modern-form-card-title">
                            <span>Leave Without Pay</span>
                            <small>No leave credits required</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <button class="modern-btn modern-btn-outline-warning w-100" @click="handleLeaveWithoutPay">
                            <i class="fas fa-hand-paper"></i>
                            <span>Apply for Leave Without Pay</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">
        <div v-if="!isLoading" class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('app-list')">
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

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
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
                            <div class="modern-info-value">{{ eventDetails.shift || 'N/A' }}</div>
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

    <!-- New Request Form -->
    <div v-else-if="viewState.showLeaveForm || newRequestForm" class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBack('leave-select')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Request</span>
                </div>
            </div>
            
            <div class="hrms-header-main">
                <div class="hrms-header-icon" :style="{ background: currentLeaveInfo.color || '#6366f1' }">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Leave Type</span>
                    <h2 class="hrms-header-title">{{ currentLeaveInfo.title || 'Leave Application' }}</h2>
                </div>
            </div>
            
            <div class="hrms-progress-strip" :class="formState.showGenerated ? 'step-configure' : 'step-dates'">
                <div class="hrms-progress-item">
                    <div class="hrms-progress-icon">
                        <i class="fas" :class="formState.showGenerated ? 'fa-check-circle' : 'fa-calendar-alt'"></i>
                    </div>
                    <div class="hrms-progress-info">
                        <span class="hrms-progress-label">{{ formState.showGenerated ? 'Selected Period' : 'Step 2 of 2' }}</span>
                        <span class="hrms-progress-value">{{ progressValue }}</span>
                    </div>
                </div>
                <div class="hrms-progress-badge" :class="{ 'completed': formState.showGenerated }">
                    <span v-if="!formState.showGenerated">2</span>
                    <i v-else class="fas fa-cog"></i>
                </div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                <div class="flex-grow-1">
                    <!-- Leave Type Info Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-body">
                            <div class="leave-type-badge">
                                <div class="leave-badge-icon" :style="{ background: currentLeaveInfo.color || 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)' }">
                                    <i class="fas" :class="isLeaveWithoutPay ? 'fa-hand-paper' : 'fa-calendar-check'"></i>
                                </div>
                                <div class="leave-badge-info">
                                    <span class="leave-badge-label">Selected Leave Type</span>
                                    <span class="leave-badge-value">{{ currentLeaveInfo.title }}</span>
                                </div>
                                <div v-if="!isLeaveWithoutPay" class="leave-balance-chip">{{ currentLeaveInfo.balance || 0 }}</div>
                                <div v-else class="leave-balance-chip warning">LWOP</div>
                            </div>
                            
                            <!-- Regular Leave Credits Grid -->
                            <div v-if="!isLeaveWithoutPay" class="leave-credits-grid">
                                <div class="credit-item balance">
                                    <span class="credit-value">{{ currentLeaveInfo.balance || 0 }}</span>
                                    <span class="credit-label">Balance</span>
                                </div>
                                <div class="credit-item used">
                                    <span class="credit-value">{{ currentLeaveInfo.used || 0 }}</span>
                                    <span class="credit-label">Used</span>
                                </div>
                                <div class="credit-item pending">
                                    <span class="credit-value">{{ currentLeaveInfo.pending || 0 }}</span>
                                    <span class="credit-label">Pending</span>
                                </div>
                            </div>
                            
                            <!-- Leave Without Pay Info -->
                            <div v-else class="lwop-info-banner">
                                <div class="lwop-info-icon"><i class="fas fa-info-circle"></i></div>
                                <div class="lwop-info-text">
                                    <span class="lwop-info-title">No Credits Required</span>
                                    <span class="lwop-info-desc">This leave will be deducted from your salary</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Date Selection Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="modern-form-card-title">
                                <span>Select Date Range</span>
                                <small>Choose leave dates</small>
                            </div>
                            <div class="modern-form-card-badge" :class="formState.showGenerated ? 'badge-success' : 'badge-step'">
                                <i v-if="formState.showGenerated" class="fas fa-check"></i>
                                <span v-else>1</span>
                            </div>
                        </div>
                        
                        <div class="modern-form-card-body">
                            <div class="modern-date-grid">
                                <div class="modern-date-field">
                                    <div class="modern-date-label">
                                        <div class="date-dot start"></div>
                                        <span>Start Date</span>
                                    </div>
                                    <v-date-picker
                                        v-model:value="selectedDate.startDate"
                                        format="YYYY-MM-DD"
                                        valueType="format"
                                        placeholder="Select date"
                                        inputClass="modern-date-input-dark"
                                        :disabled-date="disableDate"
                                        :disabled="formState.isGenerating"
                                    />
                                </div>
                                
                                <div class="modern-date-arrow"><i class="fas fa-arrow-right"></i></div>
                                
                                <div class="modern-date-field">
                                    <div class="modern-date-label">
                                        <div class="date-dot end"></div>
                                        <span>End Date</span>
                                    </div>
                                    <v-date-picker
                                        v-model:value="selectedDate.endDate"
                                        format="YYYY-MM-DD"
                                        valueType="format"
                                        placeholder="Select date"
                                        inputClass="modern-date-input-dark"
                                        :disabled-date="disableDate"
                                        :disabled="formState.isGenerating"
                                    />
                                </div>
                            </div>
                            
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm" :disabled="formState.isGenerating">
                                    <i class="fas fa-undo-alt"></i>
                                    <span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule" :disabled="formState.isGenerating">
                                    <i v-if="formState.isGenerating" class="fas fa-spinner fa-spin"></i>
                                    <i v-else class="fas fa-magic"></i>
                                    <span>{{ formState.isGenerating ? 'Generating...' : 'Generate' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Schedule Section -->
                    <div ref="generatedScheduleRef"></div>
                    <template v-if="formState.showGenerated">
                        <div v-if="formState.isSmallSpinner" class="modern-form-card mb-3">
                            <div class="modern-loading-state">
                                <div class="modern-spinner"></div>
                                <span>Generating schedule...</span>
                            </div>
                        </div>
                        
                        <template v-else>
                            <!-- Schedule Cards with Swipe -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon info"><i class="fas fa-calendar-check"></i></div>
                                    <div class="modern-form-card-title">
                                        <span>Leave Schedule</span>
                                        <small>{{ formState.events.length }} day{{ formState.events.length > 1 ? 's' : '' }} selected</small>
                                    </div>
                                    <div v-if="formState.events.length > 1" class="modern-swipe-indicator">
                                        <span>{{ scheduleIndex + 1 }}/{{ formState.events.length }}</span>
                                        <i class="fas fa-hand-point-left"></i>
                                    </div>
                                </div>
                                
                                <div class="modern-form-card-body p-0">
                                    <div class="modern-schedule-swipe-container" ref="scheduleListRef" @scroll="onScheduleScroll">
                                        <div 
                                            v-for="(leave, index) in formState.events" 
                                            :key="index"
                                            class="modern-schedule-swipe-item"
                                        >
                                            <div class="leave-schedule-content">
                                                <!-- Leave Date Header -->
                                                <div class="leave-date-header">
                                                    <div class="leave-header-row">
                                                        <div class="leave-date-icon">
                                                            <i class="fas fa-calendar-day"></i>
                                                        </div>
                                                        <div class="leave-date-info">
                                                            <span class="leave-date-label">Leave Date</span>
                                                            <span class="leave-date-value">{{ leave.start }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="leave-header-row">
                                                        <div class="leave-shift-icon">
                                                            <i class="fas fa-clock"></i>
                                                        </div>
                                                        <div class="leave-shift-details">
                                                            <span class="leave-shift-label">Assigned Shift</span>
                                                            <span class="leave-shift-value">{{ leave.title }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Period Selection -->
                                                <div class="leave-period-section">
                                                    <div class="leave-period-label">
                                                        <i class="fas fa-hourglass-half"></i>
                                                        <span>Select Period</span>
                                                    </div>
                                                    <div class="leave-period-options">
                                                        <button type="button" class="leave-period-btn" :class="{ 'active': leave.period === 1 }" @click="changePeriod(leave, 1)">
                                                            <i class="fas fa-sun"></i>
                                                            <span>Whole Day</span>
                                                        </button>
                                                        <button type="button" class="leave-period-btn" :class="{ 'active': leave.period === 2 }" @click="changePeriod(leave, 2)">
                                                            <i class="fas fa-cloud-sun"></i>
                                                            <span>1st Half</span>
                                                        </button>
                                                        <button type="button" class="leave-period-btn" :class="{ 'active': leave.period === 3 }" @click="changePeriod(leave, 3)">
                                                            <i class="fas fa-moon"></i>
                                                            <span>2nd Half</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Time & Days Summary -->
                                                <div class="leave-summary-strip">
                                                    <div class="leave-time-block">
                                                        <div class="leave-time-item">
                                                            <span class="leave-time-label">From</span>
                                                            <span class="leave-time-value">{{ formatTimeAMPM(leave.stime) }}</span>
                                                        </div>
                                                        <div class="leave-time-divider">
                                                            <i class="fas fa-arrow-right"></i>
                                                        </div>
                                                        <div class="leave-time-item">
                                                            <span class="leave-time-label">To</span>
                                                            <span class="leave-time-value">{{ formatTimeAMPM(leave.etime) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="leave-period-badge" :class="{ 'whole': leave.period === 1, 'first-half': leave.period === 2, 'second-half': leave.period === 3 }">
                                                        <div class="leave-period-badge-icon">
                                                            <i class="fas" :class="leave.period === 1 ? 'fa-sun' : (leave.period === 2 ? 'fa-cloud-sun' : 'fa-moon')"></i>
                                                        </div>
                                                        <span class="leave-period-badge-text">{{ leave.period === 1 ? 'Whole Day' : (leave.period === 2 ? '1st Half' : '2nd Half') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div v-if="formState.events.length > 1" class="modern-dot-indicators">
                                        <button 
                                            v-for="(_, index) in formState.events" 
                                            :key="index"
                                            class="modern-dot"
                                            :class="{ 'active': scheduleIndex === index }"
                                            @click="scrollToSchedule(index)"
                                        ></button>
                                    </div>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon success"><i class="fas fa-comment-dots"></i></div>
                                    <div class="modern-form-card-title"><span>Remarks</span></div>
                                    <div class="modern-required-tag">
                                        <i class="fas fa-asterisk"></i>
                                        Required
                                    </div>
                                </div>
                                
                                <div class="modern-remarks-body">
                                    <textarea 
                                        v-model="formState.remarks" 
                                        class="modern-textarea" 
                                        rows="3"
                                        placeholder="Please provide reason for your leave..."
                                    ></textarea>
                                </div>
                            </div>

                            <!-- File Upload Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon warning"><i class="fas fa-paperclip"></i></div>
                                    <div class="modern-form-card-title"><span>Attachment</span></div>
                                    <div class="modern-optional-tag">
                                        <i class="fas fa-info-circle"></i>
                                        Optional
                                    </div>
                                </div>
                                
                                <div class="modern-remarks-body">
                                    <label class="modern-file-upload">
                                        <input 
                                            type="file" 
                                            ref="fileInputRef"
                                            accept="image/*,application/pdf"
                                            @change="handleFileChange"
                                            hidden
                                        />
                                        <div v-if="!formState.selectedFileName" class="modern-file-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Tap to upload file</span>
                                            <small>Supports images and PDF</small>
                                        </div>
                                        <div v-else class="modern-file-selected">
                                            <i class="fas fa-file-alt"></i>
                                            <span>{{ formState.selectedFileName }}</span>
                                            <button type="button" class="modern-file-remove" @click.prevent.stop="removeFile">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <div class="modern-submit-footer">
            <button class="modern-submit-btn" :disabled="isSubmitDisabled" @click="submitApplication">
                <i class="fas fa-paper-plane"></i>
                <span>Submit Request</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, nextTick, watch, onMounted, onUnmounted } from 'vue';
import { format } from 'date-fns';
import { useApiRequest } from '@/src/module/employee/timekeeping_applications/script/useApiRequest';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/script/useTimekeepingApplication';
import { useToast } from "vue-toastification";

// Constants
const COMPONENT_ID = 'leaves';
const TRANSITION_DELAY = 400;
const EMIT_RESET_DELAY = 500;

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    isLoadingMore: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Leaves' },
    period: { type: String, default: '' },
    cutoffPeriod: { type: Object, default: () => ({}) },
    appView: { type: Object, default: () => ({}) },
    selectedDate: { type: Object, default: () => ({}) },
    selectedFile: { type: Object, default: () => null },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    availableLeaves: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) },
    leavesCredit: { type: Object, default: () => ({}) },
    leaveInfo: { type: Object, default: () => ({}) },
    disableDate: { type: Function, default: null }
});

// Emits
const emit = defineEmits([
    'application-selected', 'page-changed', 'load-more', 'app-submitted', 
    'reset-details', 'add-new-request', 'back-to-list', 'back-button-handler',
    'cancel-application', 'leave-selected', 'file-upload', 'recalculate-height'
]);

// Composables
const apiRequest = useApiRequest();
const toast = useToast();
const { formatDateRange } = useTimekeepingApplication();

// Refs
const scheduleListRef = ref(null);
const fileInputRef = ref(null);
const generatedScheduleRef = ref(null);
const scheduleIndex = ref(0);
const isEmitting = ref(false);

// View transition state
const transition = reactive({
    loading: false,
    message: ''
});

// View state (local navigation)
const viewState = reactive({
    showLeaveSelection: false,
    showLeaveForm: false,
    selectedLeaveInfo: {}
});

// Form state
const formState = reactive({
    showGenerated: false,
    isGenerating: false,
    isSmallSpinner: false,
    events: [],
    remarks: '',
    selectedFileName: ''
});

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

const isListView = computed(() => 
    !props.newRequestForm && !props.appDetails && !viewState.showLeaveSelection && !viewState.showLeaveForm
);

const detailsStatusStripClass = computed(() => ({
    'status-approved': props.eventDetails?.status == STATUS.APPROVED,
    'status-disapproved': props.eventDetails?.status == STATUS.DISAPPROVED,
    'status-pending': props.eventDetails?.status == STATUS.PENDING
}));

const approvalSubtitle = computed(() => {
    const subtitles = { [STATUS.PENDING]: 'Awaiting response', [STATUS.APPROVED]: 'Request approved', [STATUS.DISAPPROVED]: 'Request declined' };
    return subtitles[props.eventDetails?.status] || '';
});

const currentLeaveInfo = computed(() => 
    viewState.selectedLeaveInfo?.title ? viewState.selectedLeaveInfo : props.leaveInfo
);

const isLeaveWithoutPay = computed(() => 
    currentLeaveInfo.value?.title === 'Leave Without Pay' || currentLeaveInfo.value?.idleave === 0
);

const progressValue = computed(() => {
    if (formState.showGenerated && props.selectedDate?.startDate && props.selectedDate?.endDate) {
        return formatDateRange(props.selectedDate.startDate, props.selectedDate.endDate);
    }
    return 'Select Date Range';
});

const isSubmitDisabled = computed(() => 
    !formState.events.length || !formState.remarks
);

// View transition helper
const withTransition = (message, callback) => {
    transition.loading = true;
    transition.message = message;
    setTimeout(() => {
        callback();
        transition.loading = false;
    }, TRANSITION_DELAY);
};

// Navigation
const navigateBack = (target) => {
    const messages = {
        'app-menu': 'Loading...',
        'app-list': 'Loading applications...',
        'leave-select': 'Loading leave types...'
    };
    
    withTransition(messages[target] || 'Loading...', () => {
        if (target === 'app-menu') {
            resetViewState();
            emit('back-to-list', 'leave', 'app-menu');
        } else if (target === 'app-list') {
            resetViewState();
            emit('back-to-list', 'leave', 'app-list');
        } else if (target === 'leave-select') {
            viewState.showLeaveSelection = true;
            viewState.showLeaveForm = false;
            resetFormState();
        }
    });
};

const handleAddNewRequest = () => {
    withTransition('Loading leave types...', () => {
        history.pushState({ view: 'leave-selection', component: COMPONENT_ID }, '');
        viewState.showLeaveSelection = true;
        viewState.showLeaveForm = false;
        formState.showGenerated = false;
        viewState.selectedLeaveInfo = {};
        emit('add-new-request', 'leave');
    });
};

const handleLeaveTypeSelected = (leave) => {
    if (!leave.balance || leave.balance <= 0) {
        toast.warning('You have no available leave credit for this leave type.', { timeout: 3000 });
        return;
    }
    
    withTransition('Loading form...', () => {
        history.pushState({ view: 'leave-form', component: COMPONENT_ID }, '');
        viewState.selectedLeaveInfo = {
            idleave: leave.idleave,
            title: leave.leavetype,
            balance: leave.balance,
            used: leave.used,
            pending: leave.pending,
            color: leave.color
        };
        viewState.showLeaveSelection = false;
        viewState.showLeaveForm = true;
        emit('leave-selected', leave);
    });
};

const handleLeaveWithoutPay = () => {
    withTransition('Loading form...', () => {
        history.pushState({ view: 'leave-form', component: COMPONENT_ID }, '');
        viewState.selectedLeaveInfo = {
            idleave: 3,
            title: 'Leave Without Pay',
            balance: 'N/A',
            used: 0,
            pending: 0,
            color: 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)'
        };
        viewState.showLeaveSelection = false;
        viewState.showLeaveForm = true;
        emit('leave-selected', { idleave: 0, leavetype: 'Leave Without Pay', withoutPay: true });
    });
};

// Form handlers
const resetViewState = () => {
    viewState.showLeaveSelection = false;
    viewState.showLeaveForm = false;
    viewState.selectedLeaveInfo = {};
    resetFormState();
};

const resetFormState = () => {
    formState.showGenerated = false;
    formState.events = [];
    formState.remarks = '';
    formState.selectedFileName = '';
    scheduleIndex.value = 0;
    if (fileInputRef.value) fileInputRef.value.value = '';
    emit('file-upload', { target: { files: [] } });
    nextTick(() => emit('recalculate-height'));
};

const resetForm = () => resetFormState();

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        formState.selectedFileName = file.name;
        emit('file-upload', event);
    }
};

const removeFile = () => {
    if (fileInputRef.value) fileInputRef.value.value = '';
    formState.selectedFileName = '';
    emit('file-upload', { target: { files: [] } });
};

const generateSchedule = async () => {
    if (!props.selectedDate.startDate || !props.selectedDate.endDate) return;
    
    formState.showGenerated = true;
    formState.isSmallSpinner = true;
    formState.isGenerating = true;
    scheduleIndex.value = 0;
    
    nextTick(() => emit('recalculate-height'));

    try {
        const res = await apiRequest.generateSchedule({ type: 'leave', date: props.selectedDate });
        formState.events = res.generated_events.map(leave => ({
            ...leave,
            period: 1,
            origreghrs: leave.reghrs,
            origdays: leave.days,
            origstime: leave.stime,
            origetime: leave.etime
        }));
        
        nextTick(() => {
            emit('recalculate-height');
            generatedScheduleRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    } catch (error) {
        console.error('Error generating schedule:', error);
    } finally {
        formState.isSmallSpinner = false;
        formState.isGenerating = false;
    }
};

const changePeriod = (data, period) => {
    data.period = period;
    
    if (period === 2) {
        data.reghrs = data.origreghrs / 2;
        data.days = data.origdays / 2;
        data.etime = data.breakin;
        data.stime = data.origstime;
    } else if (period === 3) {
        data.reghrs = data.origreghrs / 2;
        data.days = data.origdays / 2;
        data.stime = data.breakout;
        data.etime = data.origetime;
    } else {
        data.days = data.origdays;
        data.stime = data.origstime;
        data.etime = data.origetime;
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    
    const leaveId = currentLeaveInfo.value.idleave;
    formState.events.forEach(leave => { leave.idleave = leaveId; });
    
    emit('app-submitted', {
        additional: { type: 'leave', remarks: formState.remarks },
        data: formState.events,
        file: props.selectedFile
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
        emit('load-more');
    }
};

// Browser history management
const getCurrentView = () => {
    if (viewState.showLeaveForm) return 'leave-form';
    if (viewState.showLeaveSelection) return 'leave-selection';
    if (props.appDetails) return 'details';
    return 'list';
};

const pushHistoryState = (view) => history.pushState({ view, component: COMPONENT_ID }, '');

const handlePopState = (event) => {
    if (event.state?.component !== COMPONENT_ID) {
        navigateBack(viewState.showLeaveForm || viewState.showLeaveSelection || props.appDetails ? 'app-list' : 'app-menu');
        return;
    }
    
    if (viewState.showLeaveForm) {
        navigateBack('leave-select');
    } else if (viewState.showLeaveSelection) {
        navigateBack('app-list');
    } else if (props.appDetails) {
        navigateBack('app-list');
    } else {
        navigateBack('app-menu');
    }
};

// Watchers
watch(() => props.isLoadingMore, (val) => {
    if (!val) setTimeout(() => { isEmitting.value = false; }, EMIT_RESET_DELAY);
});

// Reset local viewState when parent closes the form (after submission)
watch(() => props.newRequestForm, (newVal, oldVal) => {
    if (oldVal === true && newVal === false) {
        // Form was closed by parent (after submit), reset local state
        resetViewState();
    }
});

watch([() => viewState.showLeaveSelection, () => viewState.showLeaveForm, () => props.appDetails], 
    ([selection, form, details], [oldSelection, oldForm, oldDetails]) => {
        if ((selection && !oldSelection) || (form && !oldForm) || (details && !oldDetails)) {
            pushHistoryState(getCurrentView());
        }
    }
);

// Lifecycle
onMounted(() => {
    pushHistoryState(getCurrentView());
    window.addEventListener('popstate', handlePopState);
});

onUnmounted(() => window.removeEventListener('popstate', handlePopState));
</script>