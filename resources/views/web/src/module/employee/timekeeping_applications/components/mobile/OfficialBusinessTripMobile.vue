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
    <div v-if="!newRequestForm && !appDetails" class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-menu')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-list-alt"></i>
                    <span>My Applications</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-briefcase"></i>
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
                    v-for="(obt, index) in appView.data" 
                    :key="index"
                    @click="$emit('application-selected', obt)"
                    role="button"
                >
                    <!-- Card Header with Date and Status -->
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="{
                            'success': obt.status == 1,
                            'danger': obt.status == 2,
                            'warning': obt.status == 0
                        }">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(obt.date, "MMM d, yyyy") }}</span>
                            <small>{{ obt.status == 1 ? 'Approved' : obt.status == 2 ? 'Disapproved' : 'Pending Approval' }}</small>
                        </div>
                        <div class="modern-list-status" :class="{
                            'status-success': obt.status == 1,
                            'status-danger': obt.status == 2,
                            'status-warning': obt.status == 0
                        }">
                            <i class="fas" :class="{
                                'fa-check': obt.status == 1,
                                'fa-times': obt.status == 2,
                                'fa-clock': obt.status == 0
                            }"></i>
                        </div>
                    </div>
                    
                    <!-- Approver Info -->
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="{
                                'avatar-success': obt.status == 1,
                                'avatar-danger': obt.status == 2,
                                'avatar-warning': obt.status == 0
                            }">
                                <img 
                                    v-if="obt.approver_photo" 
                                    :src="obt.approver_photo" 
                                    :alt="obt.approver"
                                />
                                <span v-else>{{ getInitials(obt.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ obt.status == 2 ? 'Disapproved By' : obt.status == 1 ? 'Approved By' : 'Assigned Approver' }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ obt.approver }}</div>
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
        <div v-if="!isLoading && (!appView.data || appView.data.length === 0)" class="d-flex flex-column align-items-center justify-content-center p-5 text-center bg-body" style="flex: 1;">
            <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-briefcase fa-2x text-primary"></i>
            </div>
            <h3 class="h5 mb-2">No Applications</h3>
            <p class="text-muted mb-4">You don't have any official business trip applications yet.</p>
            <button class="btn btn-primary" @click.prevent="addNewRequest">
                <i class="fas fa-plus me-2"></i>
                Create Request
            </button>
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
            <button class="modern-add-btn" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">

        <!-- HRMS Professional Header -->
        <div v-if="!isLoading" class="hrms-header" style="flex-shrink: 0;">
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
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button 
                    v-if="eventDetails.status == 0" 
                    class="hrms-cancel-btn-main" 
                    @click="$emit('cancel-application', 'obt')"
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

            <!-- Main Content Cards -->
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

                <!-- Business Trip Details Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon info">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Trip Details</span>
                            <small>Business trip information</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <!-- OBT Type Badge -->
                        <div class="modern-obt-type-display">
                            <div class="obt-type-icon">
                                <i class="fas" :class="{
                                    'fa-users': eventDetails.obt_type === 'Meeting',
                                    'fa-chalkboard-teacher': eventDetails.obt_type === 'Training' || eventDetails.obt_type === 'Seminar',
                                    'fa-plane': eventDetails.obt_type === 'Out of Country',
                                    'fa-car': eventDetails.obt_type === 'Out of Town',
                                    'fa-store': eventDetails.obt_type === 'Exhibitions' || eventDetails.obt_type === 'Product Expo',
                                    'fa-landmark': eventDetails.obt_type === 'Convention',
                                    'fa-ellipsis-h': eventDetails.obt_type === 'Others' || !eventDetails.obt_type
                                }"></i>
                            </div>
                            <div class="obt-type-info">
                                <span class="obt-type-label">Business Type</span>
                                <span class="obt-type-value">{{ eventDetails.obt_type || 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <!-- Hours Display Card -->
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
                        <!-- Timeline -->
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

                            <!-- Action Date (if not pending) -->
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
                                    <div class="modern-timeline-value">
                                        {{ eventDetails.cancel_at }}
                                    </div>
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
    <div v-else class="mobile-app-list bg-body">
        <!-- HRMS Professional Header -->
        <div class="hrms-header" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-list')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Request</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Official Business</h2>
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
                        <span class="hrms-progress-label">{{ showGeneratedData ? 'Selected Period' : 'Step 1 of 2' }}</span>
                        <span class="hrms-progress-value">
                            {{ showGeneratedData && selectedDate.startDate && selectedDate.endDate 
                                ? formatDateRange(selectedDate.startDate, selectedDate.endDate) 
                                : 'Select Date Range' }}
                        </span>
                    </div>
                </div>
                <div class="hrms-progress-badge" :class="{ 'completed': showGeneratedData }">
                    <span v-if="!showGeneratedData">1</span>
                    <i v-else class="fas fa-cog"></i>
                </div>
            </div>
        </div>

        <!-- Scrollable Form Content -->
        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <!-- Form Content -->
            <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                <!-- Form Cards Container -->
                <div class="flex-grow-1">
                    <!-- Date Selection Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="modern-form-card-title">
                                <span>Select Date Range</span>
                                <small>Choose business trip dates</small>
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
                                    />
                                </div>
                            </div>
                            
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm">
                                    <i class="fas fa-undo-alt"></i>
                                    <span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule(selectedDate)">
                                    <i class="fas fa-magic"></i>
                                    <span>Generate</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Schedule Section -->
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
                            <div class="modern-form-card mb-3" id="schedule-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon info">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Trip Schedule</span>
                                        <small>{{ generated_events.length }} day{{ generated_events.length > 1 ? 's' : '' }} selected</small>
                                    </div>
                                    <!-- Swipe Indicator -->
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
                                            v-for="(obt, index) in generated_events" 
                                            :key="index"
                                            class="modern-schedule-swipe-item"
                                        >
                                            <!-- Schedule Card Content -->
                                            <div class="modern-schedule-card-content">
                                                <!-- Compact Info Banner -->
                                                <div class="obt-info-banner">
                                                    <div class="obt-banner-date">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <span>{{ obt.start }}</span>
                                                    </div>
                                                    <div class="obt-banner-divider"></div>
                                                    <div class="obt-banner-shift">
                                                        <i class="fas fa-clock"></i>
                                                        <span>{{ obt.title }}</span>
                                                    </div>
                                                </div>

                                                <!-- Period Toggle Buttons -->
                                                <div class="obt-period-toggle">
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': obt.period === 1 }"
                                                        @click="changePeriod(obt, 1)"
                                                    >
                                                        Whole Day
                                                    </button>
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': obt.period === 2 }"
                                                        @click="changePeriod(obt, 2)"
                                                    >
                                                        1st Half
                                                    </button>
                                                    <button 
                                                        type="button"
                                                        class="obt-toggle-btn"
                                                        :class="{ 'active': obt.period === 3 }"
                                                        @click="changePeriod(obt, 3)"
                                                    >
                                                        2nd Half
                                                    </button>
                                                </div>

                                                <!-- Time & Hours Grid -->
                                                <div class="obt-details-grid">
                                                    <div class="obt-detail-item">
                                                        <span class="obt-detail-label">Start</span>
                                                        <span class="obt-detail-value">{{ obt.stime || '--:--' }}</span>
                                                    </div>
                                                    <div class="obt-detail-item">
                                                        <span class="obt-detail-label">End</span>
                                                        <span class="obt-detail-value">{{ obt.ftime || '--:--' }}</span>
                                                    </div>
                                                    <div class="obt-detail-item highlight">
                                                        <span class="obt-detail-label">Hours</span>
                                                        <span class="obt-detail-value">{{ obt.reghrs }}</span>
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

                            <!-- OBT Type Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon warning">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Business Type</span>
                                    </div>
                                    <div class="modern-required-tag">
                                        <i class="fas fa-asterisk"></i>
                                        Required
                                    </div>
                                </div>
                                
                                <div class="modern-form-card-body obt-select-wrapper">
                                    <c-select 
                                        class="w-100"
                                        v-model="generated_events.type"
                                        :options="obtTypeOptions"
                                        :placeholder="'Select Type'"
                                        text-field="text"
                                        value-field="id"
                                        icon-field="icon"
                                        searchable
                                    ></c-select>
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
                                        placeholder="Describe your business trip purpose..."
                                    ></textarea>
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
        default: 'Official Business Trip'
    },
    appView: {
        type: Object,
        default: () => ({})
    },
    selectedDate: {
        type: Object,
        default: () => ({})
    },
    option: {
        type: Object,
        default: () => ({})
    },
    newRequestForm: {
        type: Boolean,
        default: false
    },
    appDetails: {
        type: Boolean,
        default: false
    },
    eventDetails: {
        type: Object,
        default: () => ({})
    },
    period: {
        type: String,
        default: ''
    }
});

const emit = defineEmits([
    'application-selected', 
    'load-more',
    'page-changed',
    'app-submitted', 
    'add-new-request', 
    'back-to-list', 
    'back-button-handler',
    'cancel-application',
    'recalculate-height'
]);

const apiRequest = useApiRequest();

// Refs
const scheduleListRef = ref(null);
const isEmitting = ref(false);
const currentScheduleIndex = ref(0);
const viewTransitionLoading = ref(false);
const viewTransitionMessage = ref('');

// OBT Type options with icons
const obtTypeOptions = [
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

// Watch for newRequestForm changes to recalculate height
watch(() => props.newRequestForm, (newVal) => {
    if (newVal) {
        nextTick(() => {
            emit('recalculate-height');
        });
    }
}, { immediate: true });

// Browser back button handling
const getCurrentView = () => {
    if (props.newRequestForm) return 'form';
    if (props.appDetails) return 'details';
    return 'list';
};

const pushHistoryState = (view) => {
    history.pushState({ view, component: 'official-business-trip' }, '');
};

const handlePopState = (event) => {
    // Only handle if this component pushed the state
    if (event.state?.component !== 'official-business-trip') {
        // If we're not on list view, go back to list
        if (props.newRequestForm || props.appDetails) {
            backButtonHandler('app-list');
        } else {
            backButtonHandler('app-menu');
        }
        return;
    }
    
    const currentView = getCurrentView();
    
    if (currentView === 'form' || currentView === 'details') {
        backButtonHandler('app-list');
    } else {
        backButtonHandler('app-menu');
    }
};

// Watch for view changes to push history state
watch([() => props.newRequestForm, () => props.appDetails], ([newForm, newDetails], [oldForm, oldDetails]) => {
    // Push state when entering details or form view
    if ((newForm && !oldForm) || (newDetails && !oldDetails)) {
        pushHistoryState(newForm ? 'form' : 'details');
    }
}, { immediate: false });

// Lifecycle hooks
onMounted(() => {
    // Push initial state
    pushHistoryState(getCurrentView());
    
    // Add popstate listener for browser back button
    window.addEventListener('popstate', handlePopState);
    
    nextTick(() => {
        emit('recalculate-height');
    });
});

onUnmounted(() => {
    window.removeEventListener('popstate', handlePopState);
});

// Computed
const hasMore = computed(() => {
    const current = props.appView?.current_page || 1;
    const last = props.appView?.last_page || 1;
    return current < last;
});

// Reset emitting flag when loading completes
watch(() => props.isLoadingMore, (newVal) => {
    if (!newVal) {
        isEmitting.value = false;
    }
});

// Infinite Scroll Handler
const onListScroll = (e) => {
    const container = e.target;
    const scrollBottom = container.scrollHeight - container.scrollTop - container.clientHeight;
    
    // When near bottom (within 100px), load more
    if (scrollBottom < 100 && hasMore.value && !props.isLoadingMore && !props.isLoading && !isEmitting.value) {
        isEmitting.value = true;
        const nextPage = (props.appView?.current_page || 1) + 1;
        emit('load-more', nextPage);
    }
};

const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const generated_events = ref([]);

// Helper function to get initials from name
const getInitials = (name) => {
    if (!name) return '??';
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) {
        return parts[0].substring(0, 2).toUpperCase();
    }
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
};

const formatDateRange = (startDate, endDate) => {
    if (!startDate || !endDate) return '';
    const start = format(new Date(startDate), 'MMM d, yyyy');
    const end = format(new Date(endDate), 'MMM d, yyyy');
    
    // If same year, show year only once
    const startYear = new Date(startDate).getFullYear();
    const endYear = new Date(endDate).getFullYear();
    
    if (startYear === endYear) {
        const startFormatted = format(new Date(startDate), 'MMM d');
        const endFormatted = format(new Date(endDate), 'MMM d, yyyy');
        return `${startFormatted} - ${endFormatted}`;
    }
    
    return `${start} - ${end}`;
};

const isSubmitDisabled = computed(() => {
    return !generated_events.value.length || !generated_events.value.remarks || 
        !generated_events.value.type || generated_events.value.some(obt => !obt.period);
});

const backButtonHandler = (tab) => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = tab === 'app-list' ? 'Loading applications...' : 'Loading...';
    
    setTimeout(() => {
        emit('back-button-handler', 'obt', tab);
        viewTransitionLoading.value = false;
    }, 400);
};

const addNewRequest = () => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = 'Loading form...';
    
    setTimeout(() => {
        emit('add-new-request', 'obt');
        showGeneratedData.value = false;
        viewTransitionLoading.value = false;
    }, 400);
};

const resetForm = () => {
    showGeneratedData.value = false;
    generated_events.value = [];
    nextTick(() => {
        emit('recalculate-height');
    });
};

const generateSchedule = async (dateRange) => {
    showGeneratedData.value = true;
    isSmallSpinner.value = true;
    currentScheduleIndex.value = 0; // Reset to first item
    
    // Recalculate height when spinner appears
    nextTick(() => {
        emit('recalculate-height');
    });

    const params = {
        'type': 'obt',
        'date': dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        // Initialize period and store original values for each schedule
        generated_events.value.forEach((obt) => {
            obt.period = 1;
            obt.origstime = obt.stime;
            obt.origftime = obt.ftime;
            obt.origreghrs = obt.reghrs;
        });
        isSmallSpinner.value = false;
        
        // Recalculate height and scroll to generated schedule section
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                const scheduleSection = document.getElementById('schedule-details-card');
                if (scheduleSection) {
                    scheduleSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 150);
        });
    });
}

// Handle period change (Whole / 1st Half / 2nd Half)
const changePeriod = (data, period) => {
    data.period = period;
    
    if (period === 2) {
        // 1st Half
        data.reghrs = data.origreghrs / 2;
        data.ftime = data.breakin;
        data.stime = data.origstime;
    } else if (period === 3) {
        // 2nd Half
        data.reghrs = data.origreghrs / 2;
        data.stime = data.breakout;
        data.ftime = data.origftime;
    } else {
        // Whole day
        data.reghrs = data.origreghrs;
        data.stime = data.origstime;
        data.ftime = data.origftime;
    }
}

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    const params = {
        'additional': {
            'type': 'obt',
            'remarks': generated_events.value.remarks,
            'obt_type': generated_events.value.type,
        },
        'data': generated_events.value,
    };
    
    emit('app-submitted', params);
}
</script>
