<template>
    <!-- List View -->
    <div v-if="!newRequestForm && !appDetails" class="mobile-app-list">
        <!-- Header with Title -->
        <div class="offcanvas-header settings-panel-header justify-content-between bg-shape p-3">
            <!-- <h2 class="page-title"></h2> -->
            <div class="z-1 py-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="text-white mb-0 me-2">
                        {{ tabTitle }}
                    </h5>
                </div>
                <p class="mb-0 fs-10 text-white opacity-75">{{ tabTitle }}</p>
            </div>
        </div>

        <!-- Search Header -->
        <div class="mobile-search-header border-bottom">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input
                    class="search-input"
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
        <div class="mobile-list-content" v-if="!isLoading && appView.data && appView.data.length > 0">
            <div 
                class="mobile-app-card" 
                v-for="(cs, index) in appView.data" 
                :key="index"
                @click="$emit('application-selected', cs)"
            >
                <div class="card-status-bar" :class="{
                    'status-approved': cs.status == 1,
                    'status-disapproved': cs.status == 2,
                    'status-pending': cs.status == 0
                }"></div>
                
                <div class="card-content">
                    <div class="card-header-row">
                        <div class="status-badge" :class="{
                            'badge-approved': cs.status == 1,
                            'badge-disapproved': cs.status == 2,
                            'badge-pending': cs.status == 0
                        }">
                            <span>{{ cs.status == 1 ? 'Approved' : cs.status == 2 ? 'Disapproved' : 'Pending' }}</span>
                        </div>
                        <span class="card-date">{{ format(cs.date, "MMM d, yyyy") }}</span>
                    </div>
                    
                    <div class="card-info">
                        <span class="info-label">{{ cs.status == 2 ? 'Disapproved By' : cs.status == 1 ? 'Approved By' : 'Approver' }}</span>
                        <span class="info-value">{{ cs.approver }}</span>
                    </div>
                </div>
                
                <i class="fas fa-chevron-right card-arrow"></i>
            </div>

            <!-- Pagination -->
            <div class="mobile-pagination">
                <span class="pagination-info">{{ appView.from }}-{{ appView.to }} of {{ appView.total }}</span>
                <div class="pagination-buttons">
                    <button 
                        class="btn-page" 
                        @click.prevent="changePage(appView.current_page - 1)" 
                        :disabled="appView.current_page === 1 || isLoading"
                    >
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button 
                        class="btn-page" 
                        @click.prevent="changePage(appView.current_page + 1)" 
                        :disabled="appView.last_page === appView.current_page || isLoading"
                    >
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && (!appView.data || appView.data.length === 0)" class="mobile-empty-state">
            <div class="empty-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <h3 class="empty-title">No Applications</h3>
            <p class="empty-text">You don't have any change shift applications yet.</p>
            <button class="btn-primary-mobile" @click.prevent="addNewRequest">
                <i class="fas fa-plus me-2"></i>
                Create Request
            </button>
        </div>
    </div>

    <!-- Details View -->
    <div v-else-if="appDetails" class="mobile-details-view">
        <!-- Header with Title -->
        <div class="mobile-page-header">
            <h2 class="page-title">Application Details</h2>
        </div>

        <div class="mobile-action-bar">
            <button class="btn-action-secondary" @click="$emit('back-to-list', 'cs')">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </button>
            <button class="btn-action-danger" @click="emit('cancel-application', 'cs')">
                <i class="fas fa-trash"></i>
                <span>Cancel</span>
            </button>
        </div>

        <LoadingState :is-visible="isLoading" :message="`Loading details...`" />

        <div v-if="!isLoading" class="mobile-details-content">
            <div class="detail-card">
                <div class="detail-item">
                    <span class="detail-label">Doc Number</span>
                    <span class="detail-value">{{ eventDetails.docnumber }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Date</span>
                    <span class="detail-value">{{ eventDetails.date }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Old Shift</span>
                    <span class="detail-value">{{ eventDetails.old_shift }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">New Shift</span>
                    <span class="detail-value">{{ eventDetails.new_shift }}</span>
                </div>
                <div class="detail-item full-width">
                    <span class="detail-label">Remarks</span>
                    <span class="detail-value">{{ eventDetails.remarks }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value" :class="{
                        'text-success': eventDetails.status == 1,
                        'text-danger': eventDetails.status == 2,
                        'text-warning': eventDetails.status == 0
                    }">
                        {{ eventDetails.status == 0 ? 'Pending' : eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">{{ eventDetails.status == 2 ? 'Disapproved By' : eventDetails.status == 1 ? 'Approved By' : 'Approver' }}</span>
                    <span class="detail-value">{{ eventDetails.approver }}</span>
                </div>
                <div class="detail-item" v-if="eventDetails.status != 0">
                    <span class="detail-label">Date {{ eventDetails.status == 1 ? 'Approved' : 'Disapproved' }}</span>
                    <span class="detail-value">{{ eventDetails.status == 1 ? eventDetails.date_approve : eventDetails.cancel_at }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- New Request Form -->
    <div v-else class="mobile-form-view">
        <!-- Header with Title -->
        <div class="mobile-page-header">
            <div class="header-content">
                <h2 class="page-title">New Request</h2>
                <div v-if="selectedDate.startDate && selectedDate.endDate" class="selected-date-info">
                    <span class="date-label">Selected Date</span>
                    <span class="date-value">{{ formatDateRange(selectedDate.startDate, selectedDate.endDate) }}</span>
                </div>
            </div>
        </div>

        <div class="mobile-action-bar">
            <button class="btn-action-secondary" @click="$emit('back-to-list', 'cs')">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </button>
            <button 
                class="btn-action-primary" 
                :class="{ 'disabled': isSubmitDisabled }"
                :disabled="isSubmitDisabled" 
                @click="submitApplication()"
            >
                <i class="fas fa-paper-plane"></i>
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
import { ref, computed, nextTick } from 'vue';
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
    }
});

const emit = defineEmits([
    'application-selected', 
    'page-changed', 
    'app-submitted', 
    'add-new-request', 
    'back-to-list', 
    'cancel-application'
]);

const apiRequest = useApiRequest();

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

const changePage = (page) => {
    if (page >= 1 && page <= (props.appView.last_page || 1)) {
        emit('page-changed', page);
    }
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

<style scoped lang="scss">
// Common mobile styles
.mobile-app-list,
.mobile-details-view,
.mobile-form-view {
    background: #f8f9fa;
    min-height: 100%;
}

// Page Header
.mobile-page-header {
    padding: 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.page-title {
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
}

.selected-date-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
    text-align: right;
    flex-shrink: 1;
    min-width: 0;
}

.date-label {
    font-size: 10px;
    color: rgba(255, 255, 255, 0.85);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.date-value {
    font-size: 12px;
    color: white;
    font-weight: 600;
    line-height: 1.3;
}

// Search Header
.mobile-search-header {
    display: flex;
    gap: 12px;
    padding: 16px;
    background-color: var(--falcon-emphasis-bg);
}

.search-wrapper {
    flex: 1;
    position: relative;
}

.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #adb5bd;
    font-size: 16px;
}

.search-input {
    width: 100%;
    padding: 12px 16px 12px 42px;
    border: 1px solid #dee2e6;
    border-radius: 12px;
    font-size: 15px;
    background: #f8f9fa;

    &:focus {
        outline: none;
        border-color: #667eea;
        background: white;
    }

    &::placeholder {
        color: #adb5bd;
    }
}

.btn-add-mobile {
    width: 48px;
    height: 48px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s ease;

    &:active {
        transform: scale(0.95);
    }
}

// Application Cards
.mobile-list-content {
    padding: 12px;
    background-color: var(--falcon-body-bg);
}

.mobile-app-card {
    background-color: var(--falcon-emphasis-bg);
    border-radius: 12px;
    margin-bottom: 12px;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    padding: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);

    &:active {
        transform: scale(0.98);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }
}

.card-status-bar {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;

    &.status-approved {
        background: #28a745;
    }

    &.status-disapproved {
        background: #dc3545;
    }

    &.status-pending {
        background: #ffc107;
    }
}

.card-content {
    flex: 1;
    padding-left: 12px;
}

.card-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;

    i {
        font-size: 20px;
        margin-right: -4px;
    }

    &.badge-approved {
        background: #d4edda;
        color: #155724;
    }

    &.badge-disapproved {
        background: #f8d7da;
        color: #721c24;
    }

    &.badge-pending {
        background: #fff3cd;
        color: #856404;
    }
}

.card-date {
    font-size: 13px;
    color: #6c757d;
    font-weight: 500;
}

.card-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.info-label {
    font-size: 12px;
    // color: #6c757d;
}

.info-value {
    font-size: 14px;
    font-weight: 500;
}

.card-arrow {
    color: #adb5bd;
    font-size: 14px;
    margin-left: 12px;
}

// Pagination
.mobile-pagination {
    background-color: var(--falcon-emphasis-bg);
    padding: 16px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
}

.pagination-info {
    font-size: 14px;
    color: #6c757d;
}

.pagination-buttons {
    display: flex;
    gap: 8px;
}

.btn-page {
    width: 40px;
    height: 40px;
    border: 1px solid #dee2e6;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #495057;
    transition: all 0.2s ease;

    &:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    &:not(:disabled):active {
        background: #f8f9fa;
        transform: scale(0.95);
    }
}

// Empty State
.mobile-empty-state {
    padding: 60px 32px;
    text-align: center;
}

.empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;

    i {
        font-size: 36px;
        color: #667eea;
    }
}

.empty-title {
    font-size: 20px;
    font-weight: 600;
    color: #212529;
    margin-bottom: 8px;
}

.empty-text {
    font-size: 15px;
    color: #6c757d;
    margin-bottom: 24px;
}

// Action Bar
.mobile-action-bar {
    display: flex;
    justify-content: space-between;
    padding: 12px 16px;
    background: white;
    border-bottom: 1px solid #e9ecef;
    gap: 12px;
}

.btn-action-secondary,
.btn-action-danger,
.btn-action-primary {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;

    i {
        font-size: 16px;
    }

    &:active {
        transform: scale(0.95);
    }
}

.btn-action-secondary {
    background: #f8f9fa;
    color: #495057;
    border: 1px solid #dee2e6;
}

.btn-action-danger {
    background: #dc3545;
    color: white;
}

.btn-action-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;

    &.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
}

.btn-primary-mobile,
.btn-secondary-mobile {
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s ease;

    &:active {
        transform: scale(0.95);
    }
}

.btn-primary-mobile {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-secondary-mobile {
    background: #f8f9fa;
    color: #495057;
    border: 1px solid #dee2e6;
}

// Details View
.mobile-details-content {
    padding: 16px;
}

.detail-card {
    background: white;
    border-radius: 12px;
    padding: 16px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;

    &.full-width {
        grid-column: 1 / -1;
    }
}

.detail-label {
    font-size: 13px;
    color: #6c757d;
    font-weight: 500;
}

.detail-value {
    font-size: 15px;
    color: #212529;
    font-weight: 500;

    &.text-success {
        color: #28a745;
    }

    &.text-danger {
        color: #dc3545;
    }

    &.text-warning {
        color: #ffc107;
    }
}

// Form View
.mobile-form-content {
    padding: 16px;
}

.form-section {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    color: #212529;
    margin-bottom: 16px;
}

.date-picker-item {
    margin-bottom: 16px;

    label {
        display: block;
        font-size: 14px;
        color: #495057;
        font-weight: 500;
        margin-bottom: 8px;
    }
}

.form-control-mobile {
    width: 100%;
    padding: 12px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    font-size: 14px;

    &:focus {
        outline: none;
        border-color: #667eea;
    }
}

.button-group {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

// Schedule List
.schedule-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

.schedule-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 14px;
    border: 1px solid #e9ecef;
}

.schedule-date {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    color: #667eea;
    font-weight: 600;
    font-size: 14px;

    i {
        font-size: 16px;
    }
}

.schedule-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.schedule-row {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.schedule-label {
    font-size: 12px;
    color: #6c757d;
    font-weight: 500;
}

.schedule-value {
    font-size: 14px;
    color: #212529;
    font-weight: 500;
}

// Form Group
.form-group {
    margin-top: 20px;
}

.form-label {
    display: block;
    font-size: 14px;
    color: #495057;
    font-weight: 500;
    margin-bottom: 8px;
}

.form-textarea-mobile {
    width: 100%;
    padding: 12px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    font-size: 14px;
    resize: vertical;
    font-family: inherit;

    &:focus {
        outline: none;
        border-color: #667eea;
    }

    &::placeholder {
        color: #adb5bd;
    }
}
</style>
