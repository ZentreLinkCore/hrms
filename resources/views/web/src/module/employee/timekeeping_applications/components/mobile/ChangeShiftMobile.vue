<style lang="scss">
@use '../../scss/change-shift-mobile.scss';
</style>

<template>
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
                    <i class="fas fa-exchange-alt"></i>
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

        <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle}...`" />

        <!-- Application List -->
        <div ref="listContainerRef" class="px-3 pt-3 pb-2 bg-body scrollable-content" 
            v-if="!isLoading && appView.data && appView.data.length > 0" 
            style="max-height: 60vh;"
            @scroll="onListScroll"
        >
            <div class="app-list-card card"
                :class="{ 'mb-2': index < appView.data.length - 1 }"
                v-for="(cs, index) in appView.data" 
                :key="index"
                @click="$emit('application-selected', cs)"
                role="button"
            >
                <!-- Status Accent Bar -->
                <div class="app-list-accent" :class="{
                    'accent-success': cs.status == 1,
                    'accent-danger': cs.status == 2,
                    'accent-warning': cs.status == 0
                }"></div>
                
                <div class="card-body app-list-content">
                    <!-- Top Row: Date & Status Badge -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="app-list-date">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            <span class="fw-semibold">{{ format(cs.date, "MMM d, yyyy") }}</span>
                        </div>
                        <span class="app-list-badge" :class="{
                            'badge-success': cs.status == 1,
                            'badge-danger': cs.status == 2,
                            'badge-warning': cs.status == 0
                        }">
                            <i class="fas me-1" :class="{
                                'fa-check-circle': cs.status == 1,
                                'fa-times-circle': cs.status == 2,
                                'fa-clock': cs.status == 0
                            }"></i>
                            {{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Disapproved' : 'Pending' }}
                        </span>
                    </div>
                    
                    <!-- Approver Section with Profile -->
                    <div class="d-flex align-items-center">
                        <!-- Approver Avatar -->
                        <div class="app-list-avatar me-3" :class="{
                            'avatar-success': cs.status == 1,
                            'avatar-danger': cs.status == 2,
                            'avatar-warning': cs.status == 0
                        }">
                            <img 
                                v-if="cs.approver_photo" 
                                :src="cs.approver_photo" 
                                :alt="cs.approver"
                                class="app-list-avatar-img"
                            />
                            <span v-else class="app-list-avatar-initials">
                                {{ getInitials(cs.approver) }}
                            </span>
                            <!-- Status Indicator Dot -->
                            <span class="app-list-status-dot" :class="{
                                'dot-success': cs.status == 1,
                                'dot-danger': cs.status == 2,
                                'dot-warning': cs.status == 0
                            }"></span>
                        </div>
                        
                        <!-- Approver Info -->
                        <div class="flex-grow-1 min-width-0">
                            <div class="app-list-label text-body-secondary">
                                <i class="fas fa-user-shield me-1"></i>
                                {{ cs.status == 2 ? 'Disapproved By' : cs.status == 1 ? 'Approved By' : 'Awaiting Approval' }}
                            </div>
                            <div class="app-list-approver-name text-truncate">
                                {{ cs.approver }}
                            </div>
                        </div>
                        
                        <!-- Arrow Icon -->
                        <div class="app-list-arrow" :class="{
                            'arrow-success': cs.status == 1,
                            'arrow-danger': cs.status == 2,
                            'arrow-warning': cs.status == 0
                        }">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Load More Indicator -->
            <div v-if="props.isLoadingMore" class="d-flex flex-column align-items-center justify-content-center py-4">
                <div class="spinner-border text-primary mb-2" style="width: 2rem; height: 2rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="text-body-secondary small">Loading more...</span>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && (!appView.data || appView.data.length === 0)" class="d-flex flex-column align-items-center justify-content-center p-5 text-center bg-body">
            <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-exchange-alt fa-2x text-primary"></i>
            </div>
            <h3 class="h5 mb-2">No Applications</h3>
            <p class="text-muted mb-4">You don't have any change shift applications yet.</p>
            <button class="btn btn-primary" @click.prevent="addNewRequest">
                <i class="fas fa-plus me-2"></i>
                Create Request
            </button>
        </div>

        <!-- Search Header Footer -->
        <div v-if="!isLoading" ref="detailsFooterRef" class="details-footer gap-2 bg-body border-top">
            <div class="search-wrapper w-100">
                <i class="fas fa-search search-icon"></i>
                <input
                    class="search-input bg-body-tertiary"
                    type="search"
                    placeholder="Search applications..."
                    aria-label="Search"
                />
            </div>
            
            <button class="btn-soft-add" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">
        <LoadingState :is-visible="isLoading" :message="`Loading details...`" />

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
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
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
        <div v-if="!isLoading" class="scrollable-content bg-body-secondary">

            <!-- Main Content Cards -->
            <div class="p-2 bg-body">
                <div class="details-card card mb-2">
                    <div class="bg-holder bg-card details-card-holder"></div>
                    <div class="card-body z-1 m-0 p-3">
                        <div class="row flex-between-center gx-0">
                            <div class="col-lg-auto d-flex align-items-center">
                               <div class="date-card-icon-wrapper me-3 bg-primary bg-opacity-10">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="text-body-secondary small text-uppercase date-card-label">Scheduled Date</div>
                                    <div class="fw-bold text-body date-card-value">{{ eventDetails.date }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shift Change Card -->
                <div class="details-card card mb-2">
                    <div class="details-card-header bg-body-tertiary">
                        <i class="fas fa-exchange-alt text-primary details-card-header-icon"></i>
                        <span class="details-card-header-title text-body">Shift Change</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-2">
                            <!-- Old Shift -->
                            <div class="shift-box shift-old">
                                <div class="shift-box-accent accent-danger"></div>
                                <div class="text-danger mb-1 shift-box-label">
                                    <i class="fas fa-clock me-1 shift-box-label-icon"></i>CURRENT
                                </div>
                                <div class="fw-bold text-body small lh-sm">{{ eventDetails.old_shift }}</div>
                            </div>
                            
                            <!-- Arrow Indicator -->
                            <div class="shift-arrow-center">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            
                            <!-- New Shift -->
                            <div class="shift-box shift-new">
                                <div class="shift-box-accent accent-success"></div>
                                <div class="text-success mb-1 shift-box-label">
                                    <i class="fas fa-exchange-alt me-1 shift-box-label-icon"></i>NEW
                                </div>
                                <div class="fw-bold text-body small lh-sm">{{ eventDetails.new_shift }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks Card -->
                <div class="details-card card mb-2">
                    <div class="details-card-header bg-body-tertiary">
                        <i class="fas fa-quote-left text-info details-card-header-icon"></i>
                        <span class="details-card-header-title text-body">Remarks</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex">
                            <div class="border-start border-3 border-info ps-3">
                                <p class="mb-0 text-body-secondary small fst-italic remarks-text">
                                    "{{ eventDetails.remarks || 'No remarks provided.' }}"
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approval Timeline Card -->
                <div class="details-card card">
                    <div class="details-card-header bg-body-tertiary">
                        <i class="fas fa-user-shield text-warning details-card-header-icon"></i>
                        <span class="details-card-header-title text-body">Approval Details</span>
                    </div>
                    <div class="card-body p-3">
                        <!-- Timeline -->
                        <div class="position-relative">
                            <!-- Vertical Line -->
                            <div class="position-absolute timeline-line" 
                                :style="{ bottom: eventDetails.status != 0 ? '24px' : '0' }"></div>
                            
                            <!-- Approver -->
                            <div class="d-flex align-items-start mb-3 position-relative">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm timeline-icon-wrapper" 
                                    :class="{
                                        'bg-success text-white': eventDetails.status == 1,
                                        'bg-danger text-white': eventDetails.status == 2,
                                        'bg-warning text-dark': eventDetails.status == 0
                                    }">
                                    <i class="fas fa-user timeline-icon"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <div class="text-body-secondary text-uppercase timeline-label">
                                        {{ eventDetails.status == 2 ? 'Disapproved By' : eventDetails.status == 1 ? 'Approved By' : 'Assigned Approver' }}
                                    </div>
                                    <div class="fw-semibold text-body">{{ eventDetails.approver }}</div>
                                </div>
                            </div>

                            <!-- Action Date (if not pending) -->
                            <div v-if="eventDetails.status != 0" class="d-flex align-items-start position-relative">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm timeline-icon-wrapper"
                                    :class="{
                                        'bg-success text-white': eventDetails.status == 1,
                                        'bg-danger text-white': eventDetails.status == 2
                                    }">
                                    <i class="fas fa-calendar-check timeline-icon"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <div class="text-body-secondary text-uppercase timeline-label">
                                        {{ eventDetails.status == 1 ? 'Date Approved' : 'Date Disapproved' }}
                                    </div>
                                    <div class="fw-semibold text-body">
                                        {{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at }}
                                    </div>
                                </div>
                            </div>

                            <!-- Pending Status -->
                            <div v-else class="d-flex align-items-center rounded-3 p-2 mt-2 pending-status-box">
                                <div class="spinner-grow spinner-grow-sm text-warning me-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <span class="text-warning small fw-medium">Waiting for approval...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Footer -->
        <div v-if="!isLoading" ref="detailsFooterRef" class="details-footer bg-body border-top">
            <button class="btn btn-light border w-100" @click="backButtonHandler('app-list')" v-if="eventDetails.status != 0">
                <i class="fas fa-arrow-left me-2 text-body-secondary"></i>
                <span class="text-body">Back to List</span>
            </button>
            <div v-else class="d-flex gap-2 w-100">
                <button class="btn btn-outline-secondary flex-fill" @click="backButtonHandler('app-list')">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </button>
                <button v-if="eventDetails.status == 0" class="btn btn-danger flex-fill" @click="$emit('cancel-application', 'cs')">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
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
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Change Shift</h2>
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

        <LoadingState :is-visible="isLoading" :message="`Loading form...`" />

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
                            <small>Choose your shift dates</small>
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
                        <!-- Schedule Changes Card -->
                        <div class="modern-form-card mb-3" ref="scheduleCardRef" id="schedule-changes-card">
                            <div class="modern-form-card-header">
                                <div class="modern-form-card-icon warning">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div class="modern-form-card-title">
                                    <span>Schedule Changes</span>
                                    <small>Configure your new shifts</small>
                                </div>
                                <div class="modern-form-card-count">
                                    {{ generated_events.length }}
                                </div>
                            </div>
                            
                            <!-- Swipeable Container (when 2+ items) -->
                            <div 
                                class="modern-schedule-list" 
                                :class="{ 'swipeable': generated_events.length >= 2 }"
                                ref="scheduleListRef"
                                @scroll="onScheduleScroll"
                            >
                                <div 
                                    class="modern-schedule-item"
                                    v-for="(cs, index) in generated_events" 
                                    :key="index"
                                    :class="{ 'active': currentScheduleIndex === index }"
                                >
                                    <!-- Date Chip -->
                                    <div class="modern-schedule-date">
                                        <div class="modern-schedule-date-icon">
                                            <i class="fas fa-calendar-day"></i>
                                        </div>
                                        <span>{{ cs.start }}</span>
                                        <div class="modern-schedule-check" :class="{ 'active': cs.newshift }">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Shift Comparison -->
                                    <div class="modern-shift-compare">
                                        <div class="modern-shift-box previous">
                                            <div class="modern-shift-tag">
                                                <i class="fas fa-clock"></i>
                                                <span>CURRENT</span>
                                            </div>
                                            <div class="modern-shift-value">{{ cs.title }}</div>
                                        </div>
                                        
                                        <div class="modern-shift-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                        
                                        <div class="modern-shift-box new">
                                            <div class="modern-shift-tag">
                                                <i class="fas fa-exchange-alt"></i>
                                                <span>NEW</span>
                                            </div>
                                            <c-select
                                                v-model="cs.newshift"
                                                :options="option.shift"
                                                :placeholder="'Select shift'"
                                                searchable
                                                class="modern-shift-select"
                                            ></c-select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pagination Dots (when 2+ items) -->
                            <div v-if="generated_events.length >= 2" class="modern-schedule-pagination">
                                <button 
                                    v-for="(cs, index) in generated_events" 
                                    :key="'dot-' + index"
                                    class="modern-schedule-dot"
                                    :class="{ 'active': currentScheduleIndex === index }"
                                    @click="scrollToSchedule(index)"
                                >
                                    <span class="visually-hidden">Go to schedule {{ index + 1 }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Remarks Card -->
                        <div class="modern-form-card mb-3">
                            <div class="modern-form-card-header compact">
                                <div class="modern-form-card-icon info">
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
                                    placeholder="Why do you need this shift change?"
                                ></textarea>
                            </div>
                        </div>
                    </template>
                </template>
                </div>
            </div>
        </div>

        <!-- Submit Button Fixed Footer -->
        <div class="submit-footer border-top">
            <button 
                class="btn submit-btn w-100 py-3 d-flex align-items-center justify-content-between" 
                style="border-radius: 14px;"
                :disabled="isSubmitDisabled" 
                @click="submitApplication()"
            >
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.15);">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-semibold">Submit Request</div>
                        <small class="opacity-75">Send for approval</small>
                    </div>
                </div>
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, nextTick, watch, onMounted, onUnmounted } from 'vue';
import { format } from 'date-fns';
import { useApiRequest } from '../../script/useApiRequest';

// Components
import SmallSpinner from "@/src/components/Preloader/SmallSpinner.vue";
import LoadingState from "@/src/components/LoadingState.vue";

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
        default: 'Change Shift'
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
    },
    showHeaderTopbar: {
        type: Boolean,
        default: true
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
const listContainerRef = ref(null);
const detailsFooterRef = ref(null);
const scheduleListRef = ref(null);
const scheduleCardRef = ref(null);
const isEmitting = ref(false);
const footerHeight = ref(60); // Default footer height
const currentScheduleIndex = ref(0);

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

// Calculate footer height dynamically
const updateFooterHeight = () => {
    if (detailsFooterRef.value) {
        footerHeight.value = detailsFooterRef.value.offsetHeight + 16; // Add extra padding
    }
};

// Watch for appDetails changes to recalculate footer height
watch(() => props.appDetails, (newVal) => {
    if (newVal) {
        nextTick(() => {
            updateFooterHeight();
        });
    }
}, { immediate: true });

// Watch for newRequestForm changes to recalculate height
watch(() => props.newRequestForm, (newVal) => {
    if (newVal) {
        nextTick(() => {
            emit('recalculate-height');
        });
    }
}, { immediate: true });

// Handle resize events
onMounted(() => {
    window.addEventListener('resize', updateFooterHeight);
    nextTick(() => {
        updateFooterHeight();
        emit('recalculate-height');
    });
});

onUnmounted(() => {
    window.removeEventListener('resize', updateFooterHeight);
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
    generated_events.value.some(cs => !cs.newshift);
});

const backButtonHandler = (tab) => {
    emit('back-button-handler', 'cs', tab);
};

const addNewRequest = () => {
    emit('add-new-request', 'cs');
    showGeneratedData.value = false;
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
        'type': 'cs',
        'date': dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        isSmallSpinner.value = false;
        
        // Recalculate height and scroll to generated schedule section
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                const scheduleSection = document.getElementById('schedule-changes-card');
                if (scheduleSection) {
                    scheduleSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 150);
        });
    });
}

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    const params = {
        'additional': {
            'type': 'cs',
            'remarks': generated_events.value.remarks,
        },
        'data': generated_events.value,
    };
    
    emit('app-submitted', params);
}
</script>