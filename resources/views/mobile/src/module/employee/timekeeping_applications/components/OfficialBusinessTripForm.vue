<template>
    <!-- New Request Form -->
    <div class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-info" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="$emit('back')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hrms-header-badge">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Request</span>
                </div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-briefcase"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Official Business</h2>
                </div>
            </div>
            <div class="hrms-progress-strip" :class="formState.showGenerated ? 'step-configure' : 'step-dates'">
                <div class="hrms-progress-item">
                    <div class="hrms-progress-icon">
                        <i class="fas" :class="formState.showGenerated ? 'fa-check-circle' : 'fa-calendar-alt'"></i>
                    </div>
                    <div class="hrms-progress-info">
                        <span class="hrms-progress-label">{{ formState.showGenerated ? 'Selected Period' : 'Step 1 of 2' }}</span>
                        <span class="hrms-progress-value">{{ progressValue }}</span>
                    </div>
                </div>
                <div class="hrms-progress-badge" :class="{ 'completed': formState.showGenerated }">
                    <span v-if="!formState.showGenerated">1</span>
                    <i v-else class="fas fa-cog"></i>
                </div>
            </div>
        </div>

        <div v-if="!isLoading" class="scrollable-content modern-form-content">
            <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                <div class="flex-grow-1">
                    <!-- Date Selection Card -->
                    <div class="modern-form-card mb-3">
                        <div class="modern-form-card-header">
                            <div class="modern-form-card-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="modern-form-card-title">
                                <span>Select Date Range</span>
                                <small>Choose business trip dates</small>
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
                                    <v-date-picker v-model:value="selectedDate.startDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark"/>
                                </div>
                                <div class="modern-date-arrow"><i class="fas fa-arrow-right"></i></div>
                                <div class="modern-date-field">
                                    <div class="modern-date-label">
                                        <div class="date-dot end"></div>
                                        <span>End Date</span>
                                    </div>
                                    <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark"/>
                                </div>
                            </div>
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm">
                                    <i class="fas fa-undo-alt"></i><span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule">
                                    <i class="fas fa-magic"></i><span>Generate</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Schedule Section -->
                    <template v-if="formState.showGenerated">
                        <div v-if="formState.isGenerating" class="modern-form-card mb-3">
                            <div class="modern-loading-state">
                                <div class="modern-spinner"></div>
                                <span>Generating schedule...</span>
                            </div>
                        </div>
                        <template v-else>
                            <!-- Schedule Cards with Swipe -->
                            <div class="modern-form-card mb-3" id="schedule-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon info"><i class="fas fa-calendar-check"></i></div>
                                    <div class="modern-form-card-title">
                                        <span>Trip Schedule</span>
                                        <small>{{ formState.events.length }} day{{ formState.events.length > 1 ? 's' : '' }} selected</small>
                                    </div>
                                    <div v-if="formState.events.length > 1" class="modern-swipe-indicator">
                                        <span>{{ scheduleIndex + 1 }}/{{ formState.events.length }}</span>
                                        <i class="fas fa-hand-point-left"></i>
                                    </div>
                                </div>
                                <div class="modern-form-card-body p-0">
                                    <div ref="scheduleListRef" class="modern-schedule-swipe-container" @scroll="onScheduleScroll">
                                        <div v-for="(obt, index) in formState.events" :key="index" class="modern-schedule-swipe-item">
                                            <div class="obt-schedule-content">
                                                <!-- OBT Date Header -->
                                                <div class="obt-date-header">
                                                    <div class="obt-header-row">
                                                        <div class="obt-date-icon"><i class="fas fa-calendar-day"></i></div>
                                                        <div class="obt-date-info">
                                                            <span class="obt-date-label">Trip Date</span>
                                                            <span class="obt-date-value">{{ obt.start }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="obt-header-row">
                                                        <div class="obt-shift-icon"><i class="fas fa-clock"></i></div>
                                                        <div class="obt-shift-details">
                                                            <span class="obt-shift-label">Assigned Shift</span>
                                                            <span class="obt-shift-value">{{ obt.title }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Period Selection -->
                                                <div class="obt-period-section">
                                                    <div class="obt-period-label">
                                                        <i class="fas fa-hourglass-half"></i>
                                                        <span>Select Period</span>
                                                    </div>
                                                    <div class="obt-period-options">
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 1 }" @click="changePeriod(obt, 1)">
                                                            <i class="fas fa-sun"></i><span>Whole Day</span>
                                                        </button>
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 2 }" @click="changePeriod(obt, 2)">
                                                            <i class="fas fa-cloud-sun"></i><span>1st Half</span>
                                                        </button>
                                                        <button type="button" class="obt-period-btn" :class="{ 'active': obt.period === 3 }" @click="changePeriod(obt, 3)">
                                                            <i class="fas fa-moon"></i><span>2nd Half</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Time & Period Summary -->
                                                <div class="obt-summary-strip">
                                                    <div class="obt-time-block">
                                                        <div class="obt-time-item">
                                                            <span class="obt-time-label">From</span>
                                                            <span class="obt-time-value">{{ formatTimeAMPM(obt.stime) }}</span>
                                                        </div>
                                                        <div class="obt-time-divider"><i class="fas fa-arrow-right"></i></div>
                                                        <div class="obt-time-item">
                                                            <span class="obt-time-label">To</span>
                                                            <span class="obt-time-value">{{ formatTimeAMPM(obt.ftime) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="obt-period-badge" :class="{ 'whole': obt.period === 1, 'first-half': obt.period === 2, 'second-half': obt.period === 3 }">
                                                        <div class="obt-period-badge-icon">
                                                            <i class="fas" :class="obt.period === 1 ? 'fa-sun' : (obt.period === 2 ? 'fa-cloud-sun' : 'fa-moon')"></i>
                                                        </div>
                                                        <span class="obt-period-badge-text">{{ obt.period === 1 ? 'Whole Day' : (obt.period === 2 ? '1st Half' : '2nd Half') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="formState.events.length > 1" class="modern-dot-indicators">
                                        <button v-for="(_, index) in formState.events" :key="index" class="modern-dot" :class="{ 'active': scheduleIndex === index }" @click="scrollToSchedule(index)"></button>
                                    </div>
                                </div>
                            </div>

                            <!-- OBT Type Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon warning"><i class="fas fa-tag"></i></div>
                                    <div class="modern-form-card-title"><span>Business Type</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-form-card-body modern-select-wrapper">
                                    <c-select class="w-100" v-model="formState.obtType" :options="OBT_TYPE_OPTIONS" placeholder="Select Type" text-field="text" value-field="id" icon-field="icon" searchable/>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon success"><i class="fas fa-comment-dots"></i></div>
                                    <div class="modern-form-card-title"><span>Remarks</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-remarks-body">
                                    <textarea v-model="formState.remarks" class="modern-textarea" rows="3" placeholder="Describe your business trip purpose..."></textarea>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="modern-submit-footer">
            <button class="modern-submit-btn" :disabled="isSubmitDisabled" @click="submitApplication">
                <i class="fas fa-paper-plane"></i>
                <span>Submit Request</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, nextTick } from 'vue';
import { format } from 'date-fns';
import { useTimekeepingApplicationsApi } from '@/src/module/employee/timekeeping_applications/api/timekeeping_applications.api';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/composables/useTimekeepingApplication';

const SCROLL_DELAY = 150;

const OBT_TYPE_OPTIONS = [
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

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) }
});

// Emits
const emit = defineEmits(['back', 'submit']);

// Composables
const apiRequest = useTimekeepingApplicationsApi();
const { formatDateRange } = useTimekeepingApplication();

// Refs
const scheduleListRef = ref(null);
const scheduleIndex = ref(0);

// Form state
const formState = reactive({ 
    showGenerated: false, 
    isGenerating: false, 
    events: [], 
    obtType: '', 
    remarks: '' 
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
const progressValue = computed(() => {
    if (formState.showGenerated && props.selectedDate?.startDate && props.selectedDate?.endDate) {
        return formatDateRange(props.selectedDate.startDate, props.selectedDate.endDate);
    }
    return 'Select Date Range';
});

const isSubmitDisabled = computed(() => 
    !formState.events.length || !formState.remarks || !formState.obtType || formState.events.some(obt => !obt.period)
);

// Form handlers
const resetForm = () => {
    formState.showGenerated = false;
    formState.events = [];
    formState.obtType = '';
    formState.remarks = '';
};

const generateSchedule = async () => {
    formState.showGenerated = true;
    formState.isGenerating = true;
    scheduleIndex.value = 0;

    try {
        const res = await apiRequest.generateSchedule({ type: 'obt', date: props.selectedDate });
        formState.events = res.generated_events;
        formState.events.forEach(obt => {
            obt.period = 1;
            obt.origstime = obt.stime;
            obt.origftime = obt.ftime;
            obt.origreghrs = obt.reghrs;
        });
    } finally {
        formState.isGenerating = false;
        nextTick(() => {
            setTimeout(() => {
                document.getElementById('schedule-details-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
        });
    }
};

const changePeriod = (data, period) => {
    data.period = period;
    if (period === 2) {
        data.reghrs = data.origreghrs / 2;
        data.ftime = data.breakin;
        data.stime = data.origstime;
    } else if (period === 3) {
        data.reghrs = data.origreghrs / 2;
        data.stime = data.breakout;
        data.ftime = data.origftime;
    } else {
        data.reghrs = data.origreghrs;
        data.stime = data.origstime;
        data.ftime = data.origftime;
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    emit('submit', {
        additional: { type: 'obt', remarks: formState.remarks, obt_type: formState.obtType },
        data: formState.events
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
