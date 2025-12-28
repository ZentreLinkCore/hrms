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
        <div class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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

        <!-- Application List -->
        <div class="scrollable-content modern-form-content" 
            v-if="!isLoading && appView.data && appView.data.length > 0" 
            @scroll="onListScroll"
        >
            <div class="p-3">
                <div class="modern-form-card modern-list-card"
                    :class="{ 'mb-3': index < appView.data.length - 1 }"
                    v-for="(cs, index) in appView.data" 
                    :key="index"
                    @click="$emit('application-selected', cs)"
                    role="button"
                >
                    <!-- Card Header with Date and Status -->
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="{
                            'success': cs.status == 1,
                            'danger': cs.status == 2,
                            'warning': cs.status == 0
                        }">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(cs.date, "MMM d, yyyy") }}</span>
                            <small>{{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Disapproved' : 'Pending Approval' }}</small>
                        </div>
                        <div class="modern-list-status" :class="{
                            'status-success': cs.status == 1,
                            'status-danger': cs.status == 2,
                            'status-warning': cs.status == 0
                        }">
                            <i class="fas" :class="{
                                'fa-check': cs.status == 1,
                                'fa-times': cs.status == 2,
                                'fa-clock': cs.status == 0
                            }"></i>
                        </div>
                    </div>
                    
                    <!-- Approver Info -->
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="{
                                'avatar-success': cs.status == 1,
                                'avatar-danger': cs.status == 2,
                                'avatar-warning': cs.status == 0
                            }">
                                <img 
                                    v-if="cs.approver_photo" 
                                    :src="cs.approver_photo" 
                                    :alt="cs.approver"
                                />
                                <span v-else>{{ getInitials(cs.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ cs.status == 2 ? 'Disapproved By' : cs.status == 1 ? 'Approved By' : 'Assigned Approver' }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ cs.approver }}</div>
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
                <div class="empty-state-icon-wrapper primary">
                    <div class="empty-state-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any change shift applications yet.</p>
                <button class="empty-state-btn primary" @click.prevent="addNewRequest">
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
            <button class="modern-add-btn btn-primary" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">

        <!-- HRMS Professional Header -->
        <div v-if="!isLoading" class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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
                <button 
                    v-if="eventDetails.status == 0" 
                    class="hrms-cancel-btn-main" 
                    @click="$emit('cancel-application', 'cs')"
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
                <!-- Date Card - Original Style -->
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

                <!-- Shift Change Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon warning">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Shift Change</span>
                            <small>Schedule modification</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-shift-compare">
                            <div class="modern-shift-box previous">
                                <div class="modern-shift-tag">
                                    <i class="fas fa-clock"></i>
                                    <span>CURRENT</span>
                                </div>
                                <div class="modern-shift-value">{{ eventDetails.old_shift }}</div>
                            </div>
                            
                            <div class="modern-shift-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            
                            <div class="modern-shift-box new">
                                <div class="modern-shift-tag">
                                    <i class="fas fa-exchange-alt"></i>
                                    <span>NEW</span>
                                </div>
                                <div class="modern-shift-value">{{ eventDetails.new_shift }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon info">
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
                                        {{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at }}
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
        <div class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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
                        <div class="modern-form-card mb-3" id="schedule-changes-card">
                            <div class="modern-form-card-header">
                                <div class="modern-form-card-icon" :class="configuredShiftsCount === generated_events.length ? 'success' : 'warning'">
                                    <i class="fas" :class="configuredShiftsCount === generated_events.length ? 'fa-check-circle' : 'fa-exchange-alt'"></i>
                                </div>
                                <div class="modern-form-card-title">
                                    <span>Schedule Changes</span>
                                    <small v-if="generated_events.length > 1">{{ configuredShiftsCount }}/{{ generated_events.length }} configured</small>
                                    <small v-else>Configure your new shift</small>
                                </div>
                                <div class="modern-form-card-count" :class="{ 'count-complete': configuredShiftsCount === generated_events.length }">
                                    <template v-if="generated_events.length > 1">{{ configuredShiftsCount }}/{{ generated_events.length }}</template>
                                    <template v-else>{{ generated_events.length }}</template>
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
                                        
                                        <div class="modern-shift-box new modern-select-wrapper">
                                            <div class="modern-shift-tag">
                                                <i class="fas fa-exchange-alt"></i>
                                                <span>NEW</span>
                                                <button 
                                                    v-if="cs.newshift" 
                                                    type="button" 
                                                    class="modern-shift-clear" 
                                                    @click.stop="cs.newshift = null"
                                                >
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <c-select v-if="!cs.newshift"
                                                class="w-100"
                                                v-model="cs.newshift"
                                                :options="option.shift"
                                                :placeholder="'Select shift'"
                                                text-field="text"
                                                value-field="id"
                                                searchable
                                            ></c-select>
                                            <div class="modern-shift-value" v-else>{{ option.shift[cs.newshift]['text'] }}</div>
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
    history.pushState({ view, component: 'change-shift' }, '');
};

const handlePopState = (event) => {
    // Only handle if this component pushed the state
    if (event.state?.component !== 'change-shift') {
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

const { formatDateRange } = useTimekeepingApplication();

const configuredShiftsCount = computed(() => {
    return generated_events.value.filter(cs => cs.newshift).length;
});

const isSubmitDisabled = computed(() => {
    return !generated_events.value.length || !generated_events.value.remarks ||
    generated_events.value.some(cs => !cs.newshift);
});

const backButtonHandler = (tab) => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = tab === 'app-list' ? 'Loading applications...' : 'Loading...';
    
    setTimeout(() => {
        emit('back-button-handler', 'cs', tab);
        viewTransitionLoading.value = false;
    }, 400);
};

const addNewRequest = () => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = 'Loading form...';
    
    setTimeout(() => {
        emit('add-new-request', 'cs');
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