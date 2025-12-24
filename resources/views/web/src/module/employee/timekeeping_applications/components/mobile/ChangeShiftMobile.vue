<style lang="scss">
@use '../../scss/change-shift-mobile.scss';
</style>

<template>
    <!-- List View -->
    <div v-if="!newRequestForm && !appDetails" class="mobile-app-list bg-body">
        <!-- Header with Title -->
        <div class="offcanvas-header settings-panel-header bg-shape p-3 d-flex align-items-center justify-content-between">
            <button class="btn btn-link text-white p-0 position-relative z-1" @click="backButtonHandler('app-menu')">
                <i class="fas fa-arrow-left fs-5"></i>
            </button>
            <div class="z-1 py-1 flex-grow-1 text-center">
                <div class="d-flex justify-content-center align-items-center mb-1">
                    <h5 class="text-white mb-0">
                        {{ tabTitle }}
                    </h5>
                </div>
                <p class="mb-0 fs-10 text-white opacity-75">{{ period }}</p>
            </div>
            <div style="width: 40px;"></div>
        </div>

        <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle}...`" />

        <!-- Application List -->
        <div ref="listContainerRef" class="p-3 bg-body scrollable-content" 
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
                        <button class="btn icon-item icon-item-sm shadow-none p-0 me-1" type="button">
                            <span class="fas fa-chevron-right"></span>
                        </button>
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

        <!-- Fixed Title Header -->
        <div v-if="!isLoading" class="details-title-header border-top">
            <span class="details-title-text">Application Details</span>
            <span class="details-period-text text-body-secondary">{{ period }}</span>
        </div>

        <!-- Scrollable Content -->
        <div v-if="!isLoading" class="scrollable-content bg-body-secondary">

            <!-- Status Hero Section -->
            <div class="status-hero" :class="{
                'status-approved': eventDetails.status == 1,
                'status-disapproved': eventDetails.status == 2,
                'status-pending': eventDetails.status == 0
            }">
                <!-- Decorative circles -->
                <div class="position-absolute status-hero-circle-lg"></div>
                <div class="position-absolute status-hero-circle-sm"></div>
                
                <div class="p-3 text-center text-white position-relative">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2 status-icon-wrapper">
                        <i class="fas fa-lg" :class="{
                            'fa-check': eventDetails.status == 1,
                            'fa-times': eventDetails.status == 2,
                            'fa-hourglass-half': eventDetails.status == 0
                        }"></i>
                    </div>
                    <h5 class="mb-1 fw-bold status-title">
                        {{ eventDetails.status == 0 ? 'Pending Approval' : eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}
                    </h5>
                    <div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill status-docnumber">
                        <i class="fas fa-hashtag status-docnumber-icon"></i>
                        <span>{{ eventDetails.docnumber }}</span>
                    </div>
                </div>
            </div>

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
                        <div class="d-flex align-items-stretch gap-2">
                            <!-- Old Shift -->
                            <div class="shift-box shift-old">
                                <div class="shift-box-accent accent-danger"></div>
                                <div class="text-danger mb-1 shift-box-label">
                                    <i class="fas fa-arrow-left me-1 shift-box-label-icon"></i>PREVIOUS
                                </div>
                                <div class="fw-bold text-body small lh-sm">{{ eventDetails.old_shift }}</div>
                            </div>
                            
                            <!-- Arrow Indicator -->
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0 mx-1">
                                <i class="fas fa-long-arrow-alt-right text-primary"></i>
                            </div>
                            
                            <!-- New Shift -->
                            <div class="shift-box shift-new">
                                <div class="shift-box-accent accent-success"></div>
                                <div class="text-success mb-1 shift-box-label">
                                    NEW<i class="fas fa-arrow-right ms-1 shift-box-label-icon"></i>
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
    <div v-else class="mobile-app-list bg-body" style="display: flex; flex-direction: column; height: 100%;">
        <!-- HRMS Professional Header -->
        <div class="hrms-header" style="flex-shrink: 0;">
            <!-- Top Bar -->
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="backButtonHandler('app-list')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-file-alt"></i>
                    <span>Application Form</span>
                </div>
            </div>
            
            <!-- Main Header Content -->
            <div class="hrms-header-main">
                <div class="hrms-header-icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Request Type</span>
                    <h2 class="hrms-header-title">Change Shift</h2>
                </div>
            </div>
            
            <!-- Date Info Strip -->
            <div v-if="selectedDate.startDate && selectedDate.endDate" class="hrms-date-strip">
                <div class="hrms-date-item">
                    <i class="fas fa-calendar"></i>
                    <div class="hrms-date-info">
                        <span class="hrms-date-label">Period</span>
                        <span class="hrms-date-value">{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                    </div>
                </div>
                <div class="hrms-date-check">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>

        <LoadingState :is-visible="isLoading" :message="`Loading form...`" />

        <!-- Scrollable Form Content -->
        <div v-if="!isLoading" class="scrollable-content p-3 bg-body" style="flex: 1; overflow-y: auto; max-height: 55vh;">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step" :class="{ 'active': true, 'completed': showGeneratedData }">
                    <div class="step-circle">
                        <i v-if="showGeneratedData" class="fas fa-check"></i>
                        <span v-else>1</span>
                    </div>
                    <span class="step-label">Select Dates</span>
                </div>
                <div class="step-line" :class="{ 'active': showGeneratedData }"></div>
                <div class="step" :class="{ 'active': showGeneratedData }">
                    <div class="step-circle">
                        <span>2</span>
                    </div>
                    <span class="step-label">Configure</span>
                </div>
            </div>

            <!-- Date Selection Card -->
            <div class="modern-card card date-selection-card" :class="{ 'mb-3': showGeneratedData }" >
                <div class="card-header-modern bg-body-tertiary">
                    <div class="card-icon bg-primary-subtle">
                        <i class="fas fa-calendar-alt text-primary"></i>
                    </div>
                    <div class="card-header-text">
                        <h6 class="card-title-modern">Select Date Range</h6>
                        <p class="card-subtitle-modern">Choose the dates for your shift change</p>
                    </div>
                </div>
                
                <div class="card-body-modern">
                    <div class="date-inputs-grid">
                        <div class="date-input-wrapper">
                            <div class="date-input-label">
                                <i class="fas fa-play text-success"></i>
                                <span>Start Date</span>
                            </div>
                            <div class="date-input-field">
                                <v-date-picker
                                    v-model:value="selectedDate.startDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Select start date"
                                    inputClass="modern-date-input bg-body border-0"
                                />
                            </div>
                        </div>
                        
                        <div class="date-separator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        
                        <div class="date-input-wrapper">
                            <div class="date-input-label">
                                <i class="fas fa-stop text-danger"></i>
                                <span>End Date</span>
                            </div>
                            <div class="date-input-field">
                                <v-date-picker
                                    v-model:value="selectedDate.endDate"
                                    format="YYYY-MM-DD"
                                    valueType="format"
                                    placeholder="Select end date"
                                    inputClass="modern-date-input bg-body border-0"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons-modern">
                        <button type="button" class="btn-modern btn-modern-secondary" @click="resetForm">
                            <i class="fas fa-undo-alt"></i>
                            <span>Reset</span>
                        </button>
                        <button type="button" class="btn-modern btn-modern-primary" @click="generateSchedule(selectedDate)">
                            <i class="fas fa-magic"></i>
                            <span>Generate</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Generated Schedule Section -->
            <div v-if="showGeneratedData" class="schedule-section">
                <div v-if="isSmallSpinner" class="d-flex justify-content-center align-items-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                
                <template v-else>
                    <!-- Schedule Cards -->
                    <div class="modern-card card schedule-changes-card mb-3">
                        <div class="card-header-modern bg-body-tertiary">
                            <div class="card-icon bg-warning-subtle">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="card-header-text">
                                <h6 class="card-title-modern">Schedule Changes</h6>
                                <p class="card-subtitle-modern">{{ generated_events.length }} shift(s) to modify</p>
                            </div>
                        </div>
                        
                        <div class="card-body-modern p-0">
                            <div class="schedule-items-list">
                                <div 
                                    class="schedule-item" 
                                    v-for="(cs, index) in generated_events" 
                                    :key="index"
                                    :class="{ 'has-selection': cs.newshift }"
                                >
                                    <div class="schedule-item-header">
                                        <div class="schedule-date-badge">
                                            <i class="fas fa-calendar-day"></i>
                                            <span>{{ cs.start }}</span>
                                        </div>
                                        <div class="schedule-status" :class="{ 'completed': cs.newshift }">
                                            <i class="fas" :class="cs.newshift ? 'fa-check-circle' : 'fa-circle'"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="schedule-shift-comparison">
                                        <div class="shift-block current-shift">
                                            <span class="shift-type-label">Current</span>
                                            <div class="shift-value">
                                                <i class="fas fa-clock"></i>
                                                <span>{{ cs.title }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="shift-arrow">
                                            <i class="fas fa-long-arrow-alt-right"></i>
                                        </div>
                                        
                                        <div class="shift-block new-shift">
                                            <span class="shift-type-label">New Shift</span>
                                            <div class="shift-select-wrapper">
                                                <c-select
                                                    v-model="cs.newshift"
                                                    :options="option.shift"
                                                    :placeholder="'Select shift'"
                                                    searchable
                                                    class="modern-select"
                                                ></c-select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks Card -->
                    <div class="modern-card card remarks-card">
                        <div class="card-header-compact bg-body-tertiary">
                            <div class="card-icon-sm bg-info-subtle">
                                <i class="fas fa-comment-alt text-info"></i>
                            </div>
                            <span class="card-title-compact">Remarks</span>
                            <span class="text-muted small ms-auto">Required</span>
                        </div>
                        
                        <div class="card-body-compact">
                            <textarea 
                                class="modern-textarea-sm bg-body border-0" 
                                v-model="generated_events.remarks" 
                                rows="2"
                                placeholder="Enter reason for shift change..."
                            ></textarea>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Footer -->
        <div v-if="!isLoading" ref="detailsFooterRef" class="details-footer bg-body border-top" style="flex-shrink: 0;">
            <button 
                class="btn btn-primary w-100" 
                :disabled="isSubmitDisabled" 
                @click="submitApplication()"
            >
                <i class="fas fa-paper-plane me-2"></i>
                <span>Submit Request</span>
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
const isEmitting = ref(false);
const footerHeight = ref(60); // Default footer height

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

// Handle resize events
onMounted(() => {
    window.addEventListener('resize', updateFooterHeight);
    nextTick(() => {
        updateFooterHeight();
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
        
        // Recalculate height and scroll to schedule section after generation
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                const scheduleSection = document.querySelector('.schedule-section');
                if (scheduleSection) {
                    scheduleSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 100);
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