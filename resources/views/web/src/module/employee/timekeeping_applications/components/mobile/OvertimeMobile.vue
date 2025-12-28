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
        <div class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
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
                    <i class="fas fa-user-clock"></i>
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
                    v-for="(ot, index) in appView.data" 
                    :key="index"
                    @click="$emit('application-selected', ot)"
                    role="button"
                >
                    <!-- Card Header with Date and Status -->
                    <div class="modern-list-header">
                        <div class="modern-form-card-icon" :class="{
                            'success': ot.status == 1,
                            'danger': ot.status == 2,
                            'warning': ot.status == 0
                        }">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>{{ format(ot.date, "MMM d, yyyy") }}</span>
                            <small>{{ ot.status == 1 ? 'Approved' : ot.status == 2 ? 'Disapproved' : 'Pending Approval' }}</small>
                        </div>
                        <div class="modern-list-status" :class="{
                            'status-success': ot.status == 1,
                            'status-danger': ot.status == 2,
                            'status-warning': ot.status == 0
                        }">
                            <i class="fas" :class="{
                                'fa-check': ot.status == 1,
                                'fa-times': ot.status == 2,
                                'fa-clock': ot.status == 0
                            }"></i>
                        </div>
                    </div>
                    
                    <!-- Approver Info -->
                    <div class="modern-list-body">
                        <div class="modern-list-approver">
                            <div class="modern-list-avatar" :class="{
                                'avatar-success': ot.status == 1,
                                'avatar-danger': ot.status == 2,
                                'avatar-warning': ot.status == 0
                            }">
                                <img 
                                    v-if="ot.approver_photo" 
                                    :src="ot.approver_photo" 
                                    :alt="ot.approver"
                                />
                                <span v-else>{{ getInitials(ot.approver) }}</span>
                            </div>
                            <div class="modern-list-approver-info">
                                <div class="modern-list-approver-label">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ ot.status == 2 ? 'Disapproved By' : ot.status == 1 ? 'Approved By' : 'Assigned Approver' }}</span>
                                </div>
                                <div class="modern-list-approver-name">{{ ot.approver }}</div>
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
                <div class="empty-state-icon-wrapper warning">
                    <div class="empty-state-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="empty-state-pulse"></div>
                </div>
                <h3 class="empty-state-title">No Applications</h3>
                <p class="empty-state-text">You don't have any overtime applications yet.</p>
                <button class="empty-state-btn warning" @click.prevent="addNewRequest">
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
            <button class="modern-add-btn btn-success" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-app-list bg-body">

        <!-- HRMS Professional Header -->
        <div v-if="!isLoading" class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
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
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Document Number</span>
                    <h2 class="hrms-header-title">{{ eventDetails.docnumber || 'N/A' }}</h2>
                </div>
                <button 
                    v-if="eventDetails.status == 0" 
                    class="hrms-cancel-btn-main" 
                    @click="$emit('cancel-application', 'ot')"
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

                <!-- Overtime Details Card -->
                <div class="modern-form-card mb-3">
                    <div class="modern-form-card-header">
                        <div class="modern-form-card-icon warning">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div class="modern-form-card-title">
                            <span>Overtime Details</span>
                            <small>Work schedule extension</small>
                        </div>
                    </div>
                    <div class="modern-form-card-body">
                        <div class="modern-shift-compare">
                            <div class="modern-shift-box previous">
                                <div class="modern-shift-tag">
                                    <i class="fas fa-play-circle"></i>
                                    <span>START TIME</span>
                                </div>
                                <div class="modern-shift-value">{{ eventDetails.stime || 'N/A' }}</div>
                            </div>
                            
                            <div class="modern-shift-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            
                            <div class="modern-shift-box new">
                                <div class="modern-shift-tag">
                                    <i class="fas fa-stop-circle"></i>
                                    <span>END TIME</span>
                                </div>
                                <div class="modern-shift-value">{{ eventDetails.etime || 'N/A' }}</div>
                            </div>
                        </div>
                        
                        <!-- Plan Hours Info -->
                        <div class="modern-info-row mt-3">
                            <div class="modern-info-label">
                                <i class="fas fa-hourglass-half"></i>
                                <span>Plan Hours</span>
                            </div>
                            <div class="modern-info-value highlight">{{ eventDetails.planhrs || '0' }}</div>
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
        <div class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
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
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Overtime</h2>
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
                                <small>Choose overtime dates</small>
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
                                        :disabled-date="disableDate"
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
                            <!-- Overtime Details Card -->
                            <div class="modern-form-card mb-3" id="overtime-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon warning">
                                        <i class="fas fa-user-clock"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Overtime Schedule</span>
                                        <small>Your overtime details</small>
                                    </div>
                                </div>
                                
                                <div class="modern-form-card-body">
                                    <!-- Shift Info -->
                                    <div class="modern-info-row mb-3">
                                        <div class="modern-info-label">
                                            <i class="fas fa-briefcase"></i>
                                            <span>Shift</span>
                                        </div>
                                        <div class="modern-info-value">{{ generated_events.title }}</div>
                                    </div>
                                    
                                    <!-- Time Display -->
                                    <div class="modern-shift-compare">
                                        <div class="modern-shift-box previous">
                                            <div class="modern-shift-tag">
                                                <i class="fas fa-play-circle"></i>
                                                <span>START</span>
                                            </div>
                                            <div class="modern-shift-value">{{ generated_events.stime || 'N/A' }}</div>
                                        </div>
                                        
                                        <div class="modern-shift-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                        
                                        <div class="modern-shift-box new">
                                            <div class="modern-shift-tag">
                                                <i class="fas fa-stop-circle"></i>
                                                <span>END</span>
                                            </div>
                                            <div class="modern-shift-value">{{ generated_events.etime || 'N/A' }}</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Plan Hours -->
                                    <div class="modern-info-row mt-3">
                                        <div class="modern-info-label">
                                            <i class="fas fa-hourglass-half"></i>
                                            <span>Plan Hours</span>
                                        </div>
                                        <div class="modern-info-value highlight">{{ planhrs }}</div>
                                    </div>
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
                                        placeholder="Why do you need to work overtime?"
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
import { useToast } from "vue-toastification";

const toast = useToast();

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
        default: 'Overtime'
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
const { formatDateRange, checkExistingApplication } = useTimekeepingApplication();

// Refs
const isEmitting = ref(false);
const viewTransitionLoading = ref(false);
const viewTransitionMessage = ref('');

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
    history.pushState({ view, component: 'overtime' }, '');
};

const handlePopState = (event) => {
    // Only handle if this component pushed the state
    if (event.state?.component !== 'overtime') {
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
const generated_events = ref({});

// Helper function to get initials from name
const getInitials = (name) => {
    if (!name) return '??';
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) {
        return parts[0].substring(0, 2).toUpperCase();
    }
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
};

// Disable dates that are more than 1 day after start date
const disableDate = (date) => {
    if (!props.selectedDate.startDate) return true;

    const startDate = new Date(props.selectedDate.startDate);
    startDate.setHours(0, 0, 0, 0);

    const currentDate = new Date(date);
    currentDate.setHours(0, 0, 0, 0);
    
    const diffInTime = currentDate.getTime() - startDate.getTime();
    const diffInDays = diffInTime / (1000 * 3600 * 24);

    return diffInDays < 0 || diffInDays > 1;
};

// Calculate plan hours from start and end time
const planhrs = computed(() => {
    if (!generated_events.value.stime || !generated_events.value.etime) {
        return 0;
    }
    
    const [startHours, startMinutes] = generated_events.value.stime.split(":").map(Number);
    const [endHours, endMinutes] = generated_events.value.etime.split(":").map(Number);

    const startDate = new Date(0, 0, 0, startHours, startMinutes, 0);
    const endDate = new Date(0, 0, 0, endHours, endMinutes, 0);
    
    const diff = endDate - startDate;

    if (diff < 0) {
        return 0;
    }
    
    const diffHours = Math.floor(diff / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

    return `${diffHours}h ${diffMinutes ? diffMinutes + 'm' : ''}`;
});

const isSubmitDisabled = computed(() => {
    return !generated_events.value || !generated_events.value.remarks;
});

const backButtonHandler = (tab) => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = tab === 'app-list' ? 'Loading applications...' : 'Loading...';
    
    setTimeout(() => {
        emit('back-button-handler', 'ot', tab);
        viewTransitionLoading.value = false;
    }, 400);
};

const addNewRequest = () => {
    viewTransitionLoading.value = true;
    viewTransitionMessage.value = 'Loading form...';
    
    setTimeout(() => {
        checkExistingApplication('ot', props.selectedDate).then((result) => {
            console.log(result);
            if (result && !result.success) {
                // Check failed, go back to list
                backButtonHandler('app-list');
            } else {
                // Existing application check complete
                emit('add-new-request', 'ot');
                showGeneratedData.value = false;
            }
            viewTransitionLoading.value = false;
        });
    }, 400);
};

const resetForm = () => {
    showGeneratedData.value = false;
    generated_events.value = {};
    nextTick(() => {
        emit('recalculate-height');
    });
};

const generateSchedule = async (dateRange) => {
    // Validate that both dates are selected
    if (!dateRange.startDate || !dateRange.endDate) {
        toast.warning('Please select both start and end dates', { timeout: 3000 });
        return;
    }
    
    // Validate that end date is not less than start date
    const startDate = new Date(dateRange.startDate);
    const endDate = new Date(dateRange.endDate);
    
    if (endDate < startDate) {
        toast.warning('End date cannot be less than start date', { timeout: 3000 });
        return;
    }
    
    showGeneratedData.value = true;
    isSmallSpinner.value = true;
    
    // Recalculate height when spinner appears
    nextTick(() => {
        emit('recalculate-height');
    });

    const params = {
        'type': 'ot',
        'date': dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        isSmallSpinner.value = false;
        
        // Recalculate height and scroll to generated schedule section
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                const scheduleSection = document.getElementById('overtime-details-card');
                if (scheduleSection) {
                    scheduleSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 150);
        });
    }).catch((error) => {
        emit('back-button-handler', 'ot', 'app-list');
        toast.error(error.message || 'An error occurred while generating schedule', { timeout: 3000 });
    });
}

const submitApplication = async () => {
    if (isSubmitDisabled.value) return;
    
    if (planhrs.value < 1) {
        toast.warning('Plan hours must be at least 1 hour', { timeout: 3000 });
        return;
    }
    
    generated_events.value.planhrs = planhrs.value;
    
    const params = {
        'additional': {
            'type': 'ot',
            'remarks': generated_events.value.remarks,
        },
        'data': generated_events.value,
    };
    
    emit('app-submitted', params);
}
</script>
