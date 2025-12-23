<style lang="scss">
@use '../../scss/change-shift-mobile.scss';
</style>

<template>
    <!-- List View -->
    <div v-if="!newRequestForm && !appDetails" class="mobile-app-list bg-body">
        <!-- Header with Title -->
        <div class="offcanvas-header settings-panel-header bg-shape p-3 d-flex align-items-center justify-content-between">
            <button class="btn btn-link text-white p-0 position-relative z-1" @click="$emit('back-to-list', 'cs')">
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

        <!-- Search Header -->
        <div class="mobile-search-header border-bottom bg-body">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input
                    class="search-input bg-body-tertiary border"
                    type="search"
                    placeholder="Search applications..."
                    aria-label="Search"
                />
            </div>
            <button class="btn-add-mobile" @click.prevent="addNewRequest">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <LoadingState :is-visible="isLoading" :message="`Loading ${tabTitle}...`" />

        <!-- Application List -->
        <div 
            ref="listContainerRef"
            class="p-3 bg-body scrollbar" 
            v-if="!isLoading && appView.data && appView.data.length > 0" 
            style="max-height: 60vh;"
            @scroll="onListScroll"
        >

            <div class="card border shadow-sm bg-body-tertiary" 
                :class="{ 'mb-3': index < appView.data.length - 1 }"
                v-for="(cs, index) in appView.data" 
                :key="index"
                @click="$emit('application-selected', cs)"
                role="button"
            >
                <div class="position-absolute top-0 start-0 bottom-0 rounded-start" style="width: 4px;" :class="{
                    'bg-success': cs.status == 1,
                    'bg-danger': cs.status == 2,
                    'bg-warning': cs.status == 0
                }"></div>
                
                <div class="card-body ps-4 text-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge" :class="{
                            'bg-success-subtle text-success': cs.status == 1,
                            'bg-danger-subtle text-danger': cs.status == 2,
                            'bg-warning-subtle text-warning': cs.status == 0
                        }">
                            {{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Disapproved' : 'Pending' }}
                        </span>
                        <span class="text-body-secondary small">{{ format(cs.date, "MMM d, yyyy") }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-body-secondary small">{{ cs.status == 2 ? 'Disapproved By' : cs.status == 1 ? 'Approved By' : 'Approver' }}</div>
                            <div class="fw-medium text-body">{{ cs.approver }}</div>
                        </div>
                        <i class="fas fa-chevron-right text-body-secondary"></i>
                    </div>
                </div>
            </div>
            
            <!-- Load More Indicator -->
            <div v-if="props.isLoadingMore" class="d-flex flex-column align-items-center justify-content-center py-4">
                <div class="spinner-border text-primary mb-2" style="width: 2.5rem; height: 2.5rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="text-body-secondary">Loading {{ tabTitle }}...</span>
            </div>
            
            <!-- End of List -->
            <div v-else-if="!hasMore" class="text-center py-3">
                <small class="text-muted">No more applications</small>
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
        <div v-if="!isLoading" class="details-scrollable-content bg-body-secondary">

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
                
                <!-- Date Card -->
                <div class="details-card card">
                    <div class="bg-card bg-holder position-relative" style="background-image:url('/assets/images/illustrations/corner-1.png');">
                        <div class="card-body d-flex align-items-center p-3">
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

                <!-- Shift Change Card -->
                <div class="details-card card">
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
                <div class="details-card card">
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

        <div v-if="!isLoading" ref="detailsFooterRef" class="details-footer bg-body border-top">
            <button class="btn btn-light border w-100" @click="$emit('back-to-list', 'cs')" v-if="eventDetails.status != 0">
                <i class="fas fa-arrow-left me-2 text-body-secondary"></i>
                <span class="text-body">Back to List</span>
            </button>
            <div v-else class="d-flex gap-2 w-100">
                <button class="btn btn-outline-secondary flex-fill" @click="$emit('back-to-list', 'cs')">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </button>
                <button v-if="eventDetails.status == 0" class="btn btn-danger flex-fill" @click="$emit('cancel-application', 'cs')">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- New Request Form -->
    <div v-else class="bg-body">
        <!-- Header with Title -->
        <div class="offcanvas-header settings-panel-header bg-shape p-3">
            <button class="btn btn-link text-white p-0 position-relative z-1" @click="$emit('back-to-list', 'cs')">
                <i class="fas fa-arrow-left fs-5"></i>
            </button>
            <div class="flex-grow-1 text-center position-relative z-1">
                <h5 class="text-white mb-0">New Request</h5>
                <div v-if="selectedDate.startDate && selectedDate.endDate" class="mt-1">
                    <span class="badge bg-white text-primary">{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                </div>
            </div>
            <div style="width: 40px;"></div>
        </div>

        <div class="p-3 d-flex gap-2 border-bottom bg-body">
            <button class="btn btn-outline-secondary flex-grow-1" @click="$emit('back-to-list', 'cs')">
                <i class="fas fa-arrow-left me-2"></i>
                <span>Back</span>
            </button>
            <button 
                class="btn btn-primary flex-grow-1" 
                :disabled="isSubmitDisabled" 
                @click="submitApplication()"
            >
                <i class="fas fa-paper-plane me-2"></i>
                <span>Submit</span>
            </button>
        </div>

        <LoadingState :is-visible="isLoading" :message="`Loading form...`" />

        <div v-if="!isLoading" class="mobile-form-content">
            <!-- Date Range -->
            <div class="form-section">
                <h3 class="section-title">Select Date Range</h3>
                <div class="date-picker-item">
                    <label>From</label>
                    <v-date-picker
                        v-model:value="selectedDate.startDate"
                        format="YYYY-MM-DD"
                        valueType="format"
                        placeholder="Select start date"
                        inputClass="form-control-mobile"
                    />
                </div>
                <div class="date-picker-item">
                    <label>To</label>
                    <v-date-picker
                        v-model:value="selectedDate.endDate"
                        format="YYYY-MM-DD"
                        valueType="format"
                        placeholder="Select end date"
                        inputClass="form-control-mobile"
                    />
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary-mobile" @click="resetForm">
                        <i class="fas fa-redo"></i>
                        Reset
                    </button>
                    <button type="button" class="btn-primary-mobile" @click="generateSchedule(selectedDate)">
                        <i class="fas fa-calendar-check"></i>
                        Generate
                    </button>
                </div>
            </div>

            <!-- Generated Schedule -->
            <div class="form-section" v-if="showGeneratedData">
                <h3 class="section-title">Schedule Changes</h3>
                
                <SmallSpinner v-if="isSmallSpinner" :isVisible="isSmallSpinner" />
                
                <div v-else class="schedule-list">
                    <div class="schedule-card" v-for="(cs, index) in generated_events" :key="index">
                        <div class="schedule-date">
                            <i class="fas fa-calendar"></i>
                            <span>{{ cs.start }}</span>
                        </div>
                        <div class="schedule-info">
                            <div class="schedule-row">
                                <span class="schedule-label">Current Shift</span>
                                <span class="schedule-value">{{ cs.title }}</span>
                            </div>
                            <div class="schedule-row">
                                <span class="schedule-label">New Shift</span>
                                <c-select
                                    v-model="cs.newshift"
                                    :options="option.shift"
                                    :placeholder="'Select new shift'"
                                    searchable
                                ></c-select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                <div class="form-group">
                    <label class="form-label">Remarks</label>
                    <textarea 
                        class="form-textarea-mobile" 
                        v-model="generated_events.remarks" 
                        rows="4"
                        placeholder="Enter your remarks here..."
                    ></textarea>
                </div>
            </div>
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
    'cancel-application'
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

const addNewRequest = () => {
    emit('add-new-request', 'cs');
    showGeneratedData.value = false;
};

const resetForm = () => {
    showGeneratedData.value = false;
    generated_events.value = [];
};

const generateSchedule = async (dateRange) => {
    showGeneratedData.value = true;
    isSmallSpinner.value = true;

    const params = {
        'type': 'cs',
        'date': dateRange,
    }
    
    apiRequest.generateSchedule(params).then((res) => {
        generated_events.value = res.generated_events;
        isSmallSpinner.value = false;
        
        // Scroll to schedule section after generation
        nextTick(() => {
            setTimeout(() => {
                const scheduleSection = document.querySelector('.schedule-list');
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