<template>
    <div class="leaves-form-wrapper">
        <!-- Leave Type Selection View -->
        <div v-if="!viewState.showLeaveForm" class="mobile-app-list bg-body">
            <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
                <div class="hrms-header-topbar">
                    <button class="hrms-back-btn" @click="$emit('back')">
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
                            <span class="hrms-date-value">{{ normalizedLeavesCredit.total || 0 }} Leave Types</span>
                        </div>
                    </div>
                    <div class="hrms-date-badge-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
            </div>

            <div v-if="!isLoading" class="scrollable-content modern-form-content">
                <div class="p-3">
                    <div 
                        v-for="(leave, index) in normalizedLeavesCredit.data" 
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

        <!-- New Request Form -->
        <div v-else class="mobile-app-list bg-body">
            <div class="hrms-header hrms-header-danger" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="navigateBackToSelection">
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
    </div>
</template>

<script setup>
import { ref, reactive, computed, nextTick } from 'vue';
import { format } from 'date-fns';
import { useTimekeepingApplicationsApi } from '@/src/module/employee/timekeeping_applications/api/timekeeping_applications.api';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/composables/useTimekeepingApplication';
import { useToast } from "vue-toastification";

const SCROLL_DELAY = 150;

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    selectedFile: { type: Object, default: () => null },
    leavesCredit: { type: [Array, Object], default: () => [] },
    leaveInfo: { type: Object, default: () => ({}) },
    disableDate: { type: Function, default: null }
});

// Emits
const emit = defineEmits(['back', 'submit', 'leave-selected', 'file-upload']);

// Composables
const apiRequest = useTimekeepingApplicationsApi();
const toast = useToast();
const { formatDateRange } = useTimekeepingApplication();

// Refs
const scheduleListRef = ref(null);
const fileInputRef = ref(null);
const generatedScheduleRef = ref(null);
const scheduleIndex = ref(0);

// View state
const viewState = reactive({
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

// Time formatting helper
const formatTimeAMPM = (time) => {
    if (!time || time === '--:--') return '--:--';
    const [hours, minutes] = time.split(':');
    const date = new Date();
    date.setHours(parseInt(hours), parseInt(minutes), 0);
    return format(date, 'h:mm a');
};

// Computed
// Normalize leavesCredit to handle both array and object with .data property
const normalizedLeavesCredit = computed(() => {
    const credit = props.leavesCredit;
    
    // If it's an array, wrap it
    if (Array.isArray(credit)) {
        return { data: credit, total: credit.length };
    }
    
    // If it's an object with .data property
    if (credit && credit.data) {
        return { data: credit.data, total: credit.total || credit.data.length };
    }
    
    // Default empty state
    return { data: [], total: 0 };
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

// Navigation handlers
const handleLeaveTypeSelected = (leave) => {
    if (!leave.balance || leave.balance <= 0) {
        toast.warning('You have no available leave credit for this leave type.', { timeout: 3000 });
        return;
    }
    
    viewState.selectedLeaveInfo = {
        idleave: leave.idleave,
        title: leave.leavetype,
        balance: leave.balance,
        used: leave.used,
        pending: leave.pending,
        color: leave.color
    };
    viewState.showLeaveForm = true;
    emit('leave-selected', leave);
};

const handleLeaveWithoutPay = () => {
    viewState.selectedLeaveInfo = {
        idleave: 3,
        title: 'Leave Without Pay',
        balance: 'N/A',
        used: 0,
        pending: 0,
        color: 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)'
    };
    viewState.showLeaveForm = true;
    emit('leave-selected', { idleave: 0, leavetype: 'Leave Without Pay', withoutPay: true });
};

const navigateBackToSelection = () => {
    viewState.showLeaveForm = false;
    viewState.selectedLeaveInfo = {};
    resetFormState();
};

// Form handlers
const resetFormState = () => {
    formState.showGenerated = false;
    formState.events = [];
    formState.remarks = '';
    formState.selectedFileName = '';
    scheduleIndex.value = 0;
    if (fileInputRef.value) fileInputRef.value.value = '';
    emit('file-upload', { target: { files: [] } });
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
            setTimeout(() => {
                generatedScheduleRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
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
    
    emit('submit', {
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
</script>

<style scoped>
.leaves-form-wrapper {
    height: 100%;
    width: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.leaves-form-wrapper > .mobile-app-list {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
}

.leaves-form-wrapper .scrollable-content {
    flex: 1;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}
</style>
