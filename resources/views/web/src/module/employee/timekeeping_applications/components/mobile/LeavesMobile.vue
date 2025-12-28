<style lang="scss">
@use '../../scss/application-mobile.scss';
</style>

<template>
    <!-- View Transition Loading Overlay -->
    <div v-if="viewTransitionLoading || isLoading" class="view-transition-overlay">
        <div class="view-transition-loader">
            <div class="view-transition-spinner"></div>
            <span>{{ viewTransitionLoading ? viewTransitionMessage : `Loading ${tabTitle}...` }}</span>
        </div>
    </div>

    <!-- List View -->
    <div v-if="!newRequestForm && !appDetails && !showLeaveSelection && !showLeaveForm" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-menu')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-calendar-check"></i>
                    <span>{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                </div>
                <div class="hrms-header-badge">
                    <i class="fas fa-list-alt"></i>
                    <span>My Applications</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">{{ tabTitle }}</h2>
                </div>
            </div>
            
            <!-- Period Info Strip -->
            <div v-if="period" class="hrms-date-strip">
                <div class="hrms-date-item">
                    <i class="fas fa-calendar-week"></i>
                    <div class="hrms-date-info">
                        <span class="hrms-date-label">Current Period</span>
                        <span class="hrms-date-value">{{ period }}</span>
                    </div>
                </div>
                <div class="hrms-date-badge-icon">
                    <i class="fas fa-history"></i>
                </div>
            </div>
        </div>

        <!-- Application List -->
        <div class="scrollable-content modern-form-content" 
            v-if="!isLoading && appView.data && appView.data.length > 0" 
            @scroll="onListScroll"
        >
            <div class="p-3">
                <div class="modern-form-card modern-list-card"
                    :class="{ 'mb-3': index < appView.data.length - 1 }"
                    v-for="(leave, index) in appView.data" 
                    :key="index"
                    @click="$emit('application-selected', leave)"
                    role="button"
                >
                    <!-- Card Header with Date and Status -->
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="{
                            'success': leave.status == 1,
                            'danger': leave.status == 2,
                            'warning': leave.status == 0
                        }">
                            <i class="fas fa-calendar-minus"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(leave.date, "MMM d, yyyy") }}</span>
                            <small>{{ leave.status == 1 ? 'Approved' : leave.status == 2 ? 'Disapproved' : 'Pending Approval' }}</small>
                        </div>
                        <div class="modern-list-status" :class="{
                            'status-success': leave.status == 1,
                            'status-danger': leave.status == 2,
                            'status-warning': leave.status == 0
                        }">
                            <i class="fas" :class="{
                                'fa-check': leave.status == 1,
                                'fa-times': leave.status == 2,
                                'fa-clock': leave.status == 0
                            }"></i>
                        </div>
                    </div>
                    
                    <!-- Approver Info -->
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="{
                                'avatar-success': leave.status == 1,
                                'avatar-danger': leave.status == 2,
                                'avatar-warning': leave.status == 0
                            }">
                                <img 
                                    v-if="leave.approver_photo" 
                                    :src="leave.approver_photo" 
                                    :alt="leave.approver"
                                />
                                <span v-else>{{ getInitials(leave.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ leave.status == 2 ? 'Disapproved By' : leave.status == 1 ? 'Approved By' : 'Assigned Approver' }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ leave.approver }}</div>
                            </div>
                        </div>
                        <div class="modern-list-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Load More Indicator -->
                <div v-if="props.isLoadingMore" class="modern-loading-more">
                    <div class="modern-spinner"></div>
                    <span>Loading more...</span>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && (!appView.data || appView.data.length === 0)" class="empty-state-container">
            <div class="empty-state-content">
                <div class="empty-state-icon-wrapper danger">
                    <div class="empty-state-icon">
                        <i class="fas fa-calendar-minus"></i>
                    </div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any leave applications yet.</p>
                <button class="empty-state-btn danger" @click.prevent="addNewRequest">
                    <i class="fas fa-plus"></i>
                    <span>Create Request</span>
                </button>
            </div>
        </div>

        <!-- Search Header Footer -->
        <div v-if="!isLoading && appView.data && appView.data.length > 0" class="modern-submit-footer modern-search-footer">
            <div class="modern-search-wrapper">
                <i class="fas fa-search"></i>
                <input
                    type="search"
                    placeholder="Search applications..."
                    aria-label="Search"
                />
            </div>
            <button class="modern-add-btn btn-danger" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Leave Type Selection View -->
    <div v-else-if="showLeaveSelection || (availableLeaves && !showLeaveForm)" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-list')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-hand-pointer"></i>
                    <span>Select Leave Type</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Step 1 of 2</span>
                    <h2 class="hrms-header-title">Choose Leave Type</h2>
                </div>
            </div>
            
            <!-- Credits Summary Strip -->
            <div class="hrms-date-strip">
                <div class="hrms-date-item">
                    <i class="fas fa-wallet"></i>
                    <div class="hrms-date-info">
                        <span class="hrms-date-label">Available Credits</span>
                        <span class="hrms-date-value">{{ leavesCredit.total || 0 }} Leave Types</span>
                    </div>
                </div>
                <div class="hrms-date-badge-icon">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <!-- Leave Types List -->
        <div class="scrollable-content modern-form-content" v-if="!isLoading">
            <div class="p-3">
                <div 
                    v-for="(leave, index) in leavesCredit.data" 
                    :key="index"
                    class="modern-form-card leave-select-card mb-3"
                    @click="handleLeaveTypeSelected(leave)"
                >
                    <div class="leave-select-body">
                        <div 
                            class="leave-select-icon"
                            :style="{ background: leave.color || 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)' }"
                        >
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="leave-select-info">
                            <div class="leave-select-title">{{ leave.leavetype }}</div>
                            <div class="leave-select-meta">
                                <span>
                                    <i class="fas fa-hourglass-half"></i>
                                    Pending: {{ leave.pending }}
                                </span>
                                <span>
                                    <i class="fas fa-check-circle"></i>
                                    Used: {{ leave.used }}
                                </span>
                            </div>
                        </div>
                        <div class="leave-select-balance">
                            <span class="balance-value">{{ leave.balance }}</span>
                            <span class="balance-label">Balance</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div v-if="!isLoading" class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-list')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-file-invoice"></i>
                    <span>Application Details</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button 
                    v-if="eventDetails.status == 0" 
                    class="hrms-cancel-btn-main" 
                    @click="$emit('cancel-application', 'leave')"
                >
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
            
            <!-- Status Strip -->
            <div class="hrms-status-strip" :class="{
                'status-approved': eventDetails.status == 1,
                'status-disapproved': eventDetails.status == 2,
                'status-pending': eventDetails.status == 0
            }">
                <div class="hrms-status-item">
                    <div class="hrms-status-icon">
                        <i class="fas" :class="{
                            'fa-check-circle': eventDetails.status == 1,
                            'fa-times-circle': eventDetails.status == 2,
                            'fa-clock': eventDetails.status == 0
                        }"></i>
                    </div>
                    <div class="hrms-status-info">
                        <span class="hrms-status-label">Application Status</span>
                        <span class="hrms-status-value">
                            {{ eventDetails.status == 0 ? 'Pending Approval' : eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}
                        </span>
                    </div>
                </div>
                <div class="hrms-status-badge">
                    <i class="fas" :class="{
                        'fa-hourglass-half': eventDetails.status == 0,
                        'fa-thumbs-up': eventDetails.status == 1,
                        'fa-thumbs-down': eventDetails.status == 2
                    }"></i>
                </div>
            </div>
        </div>

        <!-- Scrollable Content -->
        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3">
                <!-- Date & Shift Card -->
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
                        <div class="modern-form-card-icon info">
                            <i class="fas fa-calendar-minus"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Leave Details</span>
                            <small>Leave application information</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <!-- Shift Info -->
                        <div class="modern-info-row mb-3">
                            <div class="modern-info-label">
                                <i class="fas fa-clock"></i>
                                <span>Shift</span>
                            </div>
                            <div class="modern-info-value">{{ eventDetails.shift || 'N/A' }}</div>
                        </div>
                        
                        <!-- Time Range -->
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
                        
                        <!-- Hours Display -->
                        <div class="modern-hours-display">
                            <div class="hours-icon-wrapper">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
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
                        <div class="modern-form-card-icon warning">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Remarks</span>
                            <small>Applicant's note</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-remarks-quoted">
                            "{{ eventDetails.remarks || 'No remarks provided.' }}"
                        </div>
                    </div>
                </div>

                <!-- Approval Timeline Card -->
                <div class="modern-form-card">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon" :class="{
                            'success': eventDetails.status == 1,
                            'danger': eventDetails.status == 2,
                            'warning': eventDetails.status == 0
                        }">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Approval Details</span>
                            <small>{{ eventDetails.status == 0 ? 'Awaiting response' : eventDetails.status == 1 ? 'Request approved' : 'Request declined' }}</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-timeline">
                            <!-- Approver -->
                            <div class="modern-timeline-item">
                                <div class="modern-list-avatar" :class="{
                                    'avatar-success': eventDetails.status == 1,
                                    'avatar-danger': eventDetails.status == 2,
                                    'avatar-warning': eventDetails.status == 0
                                }">
                                    <img 
                                        v-if="eventDetails.approver_photo" 
                                        :src="eventDetails.approver_photo" 
                                        :alt="eventDetails.approver"
                                    />
                                    <span v-else>{{ getInitials(eventDetails.approver) }}</span>
                                </div>
                                <div class="modern-timeline-content">
                                    <div class="modern-timeline-label">
                                        {{ eventDetails.status == 2 ? 'Disapproved By' : eventDetails.status == 1 ? 'Approved By' : 'Assigned Approver' }}
                                    </div>
                                    <div class="modern-timeline-value">{{ eventDetails.approver }}</div>
                                </div>
                            </div>

                            <!-- Action Date -->
                            <div v-if="eventDetails.status != 0" class="modern-timeline-item">
                                <div class="modern-timeline-dot" :class="{
                                    'success': eventDetails.status == 1,
                                    'danger': eventDetails.status == 2
                                }">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="modern-timeline-content">
                                    <div class="modern-timeline-label">
                                        {{ eventDetails.status == 1 ? 'Date Approved' : 'Date Disapproved' }}
                                    </div>
                                    <div class="modern-timeline-value">{{ eventDetails.cancel_at }}</div>
                                </div>
                            </div>

                            <!-- Pending Status -->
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
    <div v-else-if="showLeaveForm || newRequestForm" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('leave-select')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Request</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon" :style="{ background: currentLeaveInfo.color || '#6366f1' }">
                    <i class="fas fa-calendar-minus"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Leave Type</span>
                    <h2 class="hrms-header-title">{{ currentLeaveInfo.title || 'Leave Application' }}</h2>
                </div>
            </div>
            
            <!-- Progress Strip -->
            <div class="hrms-progress-strip" :class="{
                'step-dates': !showGeneratedData,
                'step-configure': showGeneratedData
            }">
                <div class="hrms-progress-item">
                    <div class="hrms-progress-icon">
                        <i class="fas" :class="showGeneratedData ? 'fa-check-circle' : 'fa-calendar-alt'"></i>
                    </div>
                    <div class="hrms-progress-info">
                        <span class="hrms-progress-label">{{ showGeneratedData ? 'Selected Period' : 'Step 2 of 2' }}</span>
                        <span class="hrms-progress-value">
                            {{ showGeneratedData && selectedDate.startDate && selectedDate.endDate 
                                ? formatDateRange(selectedDate.startDate, selectedDate.endDate) 
                                : 'Select Date Range' }}
                        </span>
                    </div>
                </div>
                <div class="hrms-progress-badge" :class="{ 'completed': showGeneratedData }">
                    <span v-if="!showGeneratedData">2</span>
                    <i v-else class="fas fa-cog"></i>
                </div>
            </div>
        </div>

        <!-- Scrollable Form Content -->
        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                <div class="flex-grow-1">
                    <!-- Leave Type Info Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-body">
                            <div class="leave-type-badge">
                                <div 
                                    class="leave-badge-icon"
                                    :style="{ background: currentLeaveInfo.color || 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)' }"
                                >
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="leave-badge-info">
                                    <span class="leave-badge-label">Selected Leave Type</span>
                                    <span class="leave-badge-value">{{ currentLeaveInfo.title }}</span>
                                </div>
                                <div class="leave-balance-chip">{{ currentLeaveInfo.balance || 0 }}</div>
                            </div>
                            
                            <div class="leave-credits-grid">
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
                        </div>
                    </div>

                    <!-- Date Selection Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="modern-form-card-title">
                                <span>Select Date Range</span>
                                <small>Choose leave dates</small>
                            </div>
                            <div class="modern-form-card-badge" :class="showGeneratedData ? 'badge-success' : 'badge-step'">
                                <i v-if="showGeneratedData" class="fas fa-check"></i>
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
                                        :disabled="isGenerating"
                                    />
                                </div>
                                
                                <div class="modern-date-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                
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
                                        :disabled="isGenerating"
                                    />
                                </div>
                            </div>
                            
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm" :disabled="isGenerating">
                                    <i class="fas fa-undo-alt"></i>
                                    <span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule(selectedDate)" :disabled="isGenerating">
                                    <i v-if="isGenerating" class="fas fa-spinner fa-spin"></i>
                                    <i v-else class="fas fa-magic"></i>
                                    <span>{{ isGenerating ? 'Generating...' : 'Generate' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Schedule Section -->
                    <div ref="generatedScheduleRef"></div>
                    <template v-if="showGeneratedData">
                        <!-- Loading State -->
                        <div v-if="isSmallSpinner" class="modern-form-card mb-3">
                            <div class="modern-loading-state">
                                <div class="modern-spinner"></div>
                                <span>Generating schedule...</span>
                            </div>
                        </div>
                        
                        <template v-else>
                            <!-- Schedule Cards with Swipe -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon info">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Leave Schedule</span>
                                        <small>{{ generated_events.length }} day{{ generated_events.length > 1 ? 's' : '' }} selected</small>
                                    </div>
                                    <div v-if="generated_events.length > 1" class="modern-swipe-indicator">
                                        <span>{{ currentScheduleIndex + 1 }}/{{ generated_events.length }}</span>
                                        <i class="fas fa-hand-point-left"></i>
                                    </div>
                                </div>
                                
                                <div class="modern-form-card-body p-0">
                                    <!-- Swipeable Schedule List -->
                                    <div 
                                        class="modern-schedule-swipe-container"
                                        ref="scheduleListRef"
                                        @scroll="onScheduleScroll"
                                    >
                                        <div 
                                            v-for="(leave, index) in generated_events" 
                                            :key="index"
                                            class="modern-schedule-swipe-item"
                                        >
                                            <div class="modern-schedule-card-content">
                                                <!-- Compact Info Banner -->
                                                <div class="obt-info-banner">
                                                    <div class="obt-banner-date">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <span>{{ leave.start }}</span>
                                                    </div>
                                                    <div class="obt-banner-divider"></div>
                                                    <div class="obt-banner-shift">
                                                        <i class="fas fa-clock"></i>
                                                        <span>{{ leave.title }}</span>
                                                    </div>
                                                </div>

                                                <!-- Period Toggle Buttons -->
                                                <div class="obt-period-toggle">
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': leave.period === 1 }"
                                                        @click="changePeriod(leave, 1)"
                                                    >
                                                        Whole Day
                                                    </button>
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': leave.period === 2 }"
                                                        @click="changePeriod(leave, 2)"
                                                    >
                                                        1st Half
                                                    </button>
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': leave.period === 3 }"
                                                        @click="changePeriod(leave, 3)"
                                                    >
                                                        2nd Half
                                                    </button>
                                                </div>

                                                <!-- Time & Days Grid -->
                                                <div class="obt-details-grid">
                                                    <div class="obt-detail-item">
                                                        <span class="obt-detail-label">Start</span>
                                                        <span class="obt-detail-value">{{ leave.stime || '--:--' }}</span>
                                                    </div>
                                                    <div class="obt-detail-item">
                                                        <span class="obt-detail-label">End</span>
                                                        <span class="obt-detail-value">{{ leave.etime || '--:--' }}</span>
                                                    </div>
                                                    <div class="obt-detail-item highlight">
                                                        <span class="obt-detail-label">Days</span>
                                                        <span class="obt-detail-value">{{ leave.days }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Dot Indicators -->
                                    <div v-if="generated_events.length > 1" class="modern-dot-indicators">
                                        <button 
                                            v-for="(_, index) in generated_events" 
                                            :key="index"
                                            class="modern-dot"
                                            :class="{ 'active': currentScheduleIndex === index }"
                                            @click="scrollToSchedule(index)"
                                        ></button>
                                    </div>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon success">
                                        <i class="fas fa-comment-dots"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Remarks</span>
                                    </div>
                                    <div class="modern-required-tag">
                                        <i class="fas fa-asterisk"></i>
                                        Required
                                    </div>
                                </div>
                                
                                <div class="modern-remarks-body">
                                    <textarea 
                                        class="modern-textarea" 
                                        v-model="generated_events.remarks" 
                                        rows="3"
                                        placeholder="Please provide reason for your leave..."
                                    ></textarea>
                                </div>
                            </div>

                            <!-- File Upload Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon warning">
                                        <i class="fas fa-paperclip"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Attachment</span>
                                    </div>
                                    <div class="modern-optional-tag">
                                        <i class="fas fa-info-circle"></i>
                                        Optional
                                    </div>
                                </div>
                                
                                <div class="modern-remarks-body">
                                    <label class="modern-file-upload">
                                        <input 
                                            type="file" 
                                            ref="fileInput"
                                            accept="image/*,application/pdf"
                                            @change="handleFileChange"
                                            hidden
                                        />
                                        <div v-if="!selectedFileName" class="modern-file-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Tap to upload file</span>
                                            <small>Supports images and PDF</small>
                                        </div>
                                        <div v-else class="modern-file-selected">
                                            <i class="fas fa-file-alt"></i>
                                            <span>{{ selectedFileName }}</span>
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

        <!-- Submit Button Fixed Footer -->
        <div class="modern-submit-footer">
            <button 
                class="modern-submit-btn"
                :disabled="isSubmitDisabled" 
                @click="submitApplication()"
            >
                <i class="fas fa-paper-plane"></i>
                <span>Submit Request</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, nextTick, watch, onMounted, onUnmounted } from 'vue';
import { format } from 'date-fns';
import { useApiRequest } from '../../script/useApiRequest';
import { useTimekeepingApplication } from '../../script/useTimekeepingApplication';
import { useToast } from "vue-toastification";

const props = defineProps({
    isLoading: {
        type: Boolean,
        default: false
    },
    isLoadingMore: {
        type: Boolean,
        default: false
    },
    tabTitle: {
        type: String,
        default: 'Leaves'
    },
    period: {
        type: String,
        default: ''
    },
    cutoffPeriod: {
        type: Object,
        default: () => ({})
    },
    appView: {
        type: Object,
        default: () => ({})
    },
    selectedDate: {
        type: Object,
        default: () => ({})
    },
    selectedFile: {
        type: Object,
        default: () => null
    },
    newRequestForm: {
        type: Boolean,
        default: false
    },
    appDetails: {
        type: Boolean,
        default: false
    },
    availableLeaves: {
        type: Boolean,
        default: false
    },
    eventDetails: {
        type: Object,
        default: () => ({})
    },
    leavesCredit: {
        type: Object,
        default: () => ({})
    },
    leaveInfo: {
        type: Object,
        default: () => ({})
    },
    disableDate: {
        type: Function,
        default: null
    },
});

const emit = defineEmits([
    'application-selected', 
    'page-changed', 
    'load-more',
    'app-submitted', 
    'reset-details', 
    'add-new-request', 
    'back-to-list', 
    'cancel-application', 
    'leave-selected', 
    'file-upload',
    'recalculate-height'
]);

const apiRequest = useApiRequest();
const toast = useToast();

// State
const scheduleListRef = ref(null);
const isEmitting = ref(false);
const currentScheduleIndex = ref(0);
const viewTransitionLoading = ref(false);
const viewTransitionMessage = ref('');
const isGenerating = ref(false);
const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const generated_events = ref([]);
const fileInput = ref(null);
const selectedFileName = ref('');
const generatedScheduleRef = ref(null);
const showLeaveSelection = ref(false);
const selectedLeaveInfo = ref({});
const showLeaveForm = ref(false);

// Schedule swipe/scroll handling
const onScheduleScroll = () => {
    if (!scheduleListRef.value) return;
    const container = scheduleListRef.value;
    const scrollLeft = container.scrollLeft;
    const itemWidth = container.offsetWidth;
    const newIndex = Math.round(scrollLeft / itemWidth);
    if (newIndex !== currentScheduleIndex.value) {
        currentScheduleIndex.value = newIndex;
    }
};

const scrollToSchedule = (index) => {
    if (!scheduleListRef.value) return;
    const container = scheduleListRef.value;
    const itemWidth = container.offsetWidth;
    container.scrollTo({
        left: index * itemWidth,
        behavior: 'smooth'
    });
    currentScheduleIndex.value = index;
};

// Infinite scroll for list
const onListScroll = (event) => {
    if (isEmitting.value || props.isLoadingMore) return;
    
    const container = event.target;
    const scrollTop = container.scrollTop;
    const scrollHeight = container.scrollHeight;
    const clientHeight = container.clientHeight;
    
    const threshold = 100;
    const distanceFromBottom = scrollHeight - scrollTop - clientHeight;
    
    if (distanceFromBottom < threshold) {
        const current = props.appView?.current_page || 1;
        const last = props.appView?.last_page || 1;
        
        if (current < last) {
            isEmitting.value = true;
            emit('load-more');
        }
    }
};

// Reset emitting flag when loading completes
watch(() => props.isLoadingMore, (newVal) => {
    if (!newVal) {
        setTimeout(() => {
            isEmitting.value = false;
        }, 500);
    }
});

// Computed
const hasMore = computed(() => {
    const current = props.appView?.current_page || 1;
    const last = props.appView?.last_page || 1;
    return current < last;
});

const isSubmitDisabled = computed(() => {
    return !generated_events.value.length || !generated_events.value.remarks; 
});

// Get current leave info - prioritize local selection over prop
const currentLeaveInfo = computed(() => {
    if (selectedLeaveInfo.value && selectedLeaveInfo.value.title) {
        return selectedLeaveInfo.value;
    }
    return props.leaveInfo;
});

// Methods
const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
};

const { formatDateRange } = useTimekeepingApplication();

const addNewRequest = () => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = 'Loading leave types...';
    history.pushState({ view: 'leave-selection' }, '');
    
    setTimeout(() => {
        // Show leave type selection first
        showLeaveSelection.value = true;
        showLeaveForm.value = false;
        showGeneratedData.value = false;
        selectedLeaveInfo.value = {};
        emit('add-new-request', 'leave');
        viewTransitionLoading.value = false;
    }, 400);
};

const handleLeaveTypeSelected = (leave) => {
    // Check if balance is 0 or less
    if (!leave.balance || leave.balance <= 0) {
        toast.warning('You have no available leave credit for this leave type.', { timeout: 3000 });
        return;
    }
    
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = 'Loading form...';
    history.pushState({ view: 'leave-form' }, '');
    
    setTimeout(() => {
        selectedLeaveInfo.value = {
            idleave: leave.idleave,
            title: leave.leavetype,
            balance: leave.balance,
            used: leave.used,
            pending: leave.pending,
            color: leave.color
        };
        showLeaveSelection.value = false;
        showLeaveForm.value = true;
        emit('leave-selected', leave);
        viewTransitionLoading.value = false;
    }, 400);
};

const resetForm = () => {
    showGeneratedData.value = false;
    generated_events.value = [];
    currentScheduleIndex.value = 0;
    
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    selectedFileName.value = '';
    emit('file-upload', { target: { files: [] } });
    
    nextTick(() => {
        emit('recalculate-height');
    });
};

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        selectedFileName.value = file.name;
        emit('file-upload', event);
    }
};

const removeFile = () => {
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    selectedFileName.value = '';
    emit('file-upload', { target: { files: [] } });
};

const generateSchedule = async (dateRange) => {
    if (!dateRange.startDate || !dateRange.endDate) return;
    
    showGeneratedData.value = true;
    isSmallSpinner.value = true;
    isGenerating.value = true;
    currentScheduleIndex.value = 0;
    
    // Recalculate height when spinner appears
    nextTick(() => {
        emit('recalculate-height');
    });

    const params = {
        'type': 'leave',
        'date': dateRange,
    };
    
    try {
        const res = await apiRequest.generateSchedule(params);
        generated_events.value = res.generated_events;
        
        generated_events.value.forEach((leave) => {
            leave.period = 1;
            leave.origreghrs = leave.reghrs;
            leave.origdays = leave.days;
            leave.origstime = leave.stime;
            leave.origetime = leave.etime;
        });
        
        // Recalculate height and scroll to generated section
        nextTick(() => {
            emit('recalculate-height');
            // Auto-scroll to generated schedule section
            if (generatedScheduleRef.value) {
                generatedScheduleRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    } catch (error) {
        console.error('Error generating schedule:', error);
    } finally {
        isSmallSpinner.value = false;
        isGenerating.value = false;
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

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    const leaveId = currentLeaveInfo.value.idleave;
    generated_events.value.forEach((leave) => {
        leave.idleave = leaveId;
    });
    
    const params = {
        'additional': {
            'type': 'leave',
            'remarks': generated_events.value.remarks,
        },
        'data': generated_events.value,
        'file': props.selectedFile,
    };
    
    emit('app-submitted', params);
};

// Back button handling
const backButtonHandler = (target) => {
    viewTransitionLoading.value = true;
    
    if (target === 'app-menu') {
        viewTransitionMessage.value = 'Loading...';
        setTimeout(() => {
            showLeaveSelection.value = false;
            showLeaveForm.value = false;
            showGeneratedData.value = false;
            generated_events.value = [];
            selectedLeaveInfo.value = {};
            emit('back-to-list', 'leave', 'app-menu');
            viewTransitionLoading.value = false;
        }, 400);
    } else if (target === 'app-list') {
        viewTransitionMessage.value = 'Loading applications...';
        setTimeout(() => {
            showLeaveSelection.value = false;
            showLeaveForm.value = false;
            showGeneratedData.value = false;
            generated_events.value = [];
            selectedLeaveInfo.value = {};
            emit('back-to-list', 'leave', 'app-list');
            viewTransitionLoading.value = false;
        }, 400);
    } else if (target === 'leave-select') {
        viewTransitionMessage.value = 'Loading leave types...';
        setTimeout(() => {
            showLeaveSelection.value = true;
            showLeaveForm.value = false;
            showGeneratedData.value = false;
            generated_events.value = [];
            currentScheduleIndex.value = 0;
            if (fileInput.value) {
                fileInput.value.value = '';
            }
            viewTransitionLoading.value = false;
        }, 400);
    }
};

// Browser back button handling
const handlePopState = () => {
    if (showLeaveForm.value) {
        backButtonHandler('leave-select');
    } else if (showLeaveSelection.value) {
        backButtonHandler('app-list');
    } else if (props.appDetails) {
        backButtonHandler('app-list');
    } else {
        backButtonHandler('app-menu');
    }
};

onMounted(() => {
    // Push initial state so back gesture works from list view
    history.pushState({ view: 'leave-list' }, '');
    window.addEventListener('popstate', handlePopState);
});

onUnmounted(() => {
    window.removeEventListener('popstate', handlePopState);
});
</script>
