<template>
    <div class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-primary" style="flex-shrink: 0;">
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
                <div class="hrms-header-icon"><i class="fas fa-exchange-alt"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Change Shift</h2>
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
                                <small>Choose your shift dates</small>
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
                                    />
                                </div>
                            </div>
                            
                            <div class="modern-action-buttons">
                                <button type="button" class="modern-btn modern-btn-ghost" @click="resetForm">
                                    <i class="fas fa-undo-alt"></i>
                                    <span>Reset</span>
                                </button>
                                <button type="button" class="modern-btn modern-btn-gradient" @click="generateSchedule">
                                    <i class="fas fa-magic"></i>
                                    <span>Generate</span>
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
                            <!-- Schedule Changes Card -->
                            <div class="modern-form-card mb-3" id="schedule-changes-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon" :class="isAllConfigured ? 'success' : 'warning'">
                                        <i class="fas" :class="isAllConfigured ? 'fa-check-circle' : 'fa-exchange-alt'"></i>
                                    </div>
                                    <div class="modern-form-card-title">
                                        <span>Schedule Changes</span>
                                        <small>{{ scheduleSubtitle }}</small>
                                    </div>
                                    <div class="modern-form-card-count" :class="{ 'count-complete': isAllConfigured }">
                                        {{ scheduleCount }}
                                    </div>
                                </div>
                                
                                <div 
                                    ref="scheduleListRef"
                                    class="modern-schedule-list" 
                                    :class="{ 'swipeable': formState.events.length >= 2 }"
                                    @scroll="onScheduleScroll"
                                >
                                    <div 
                                        v-for="(cs, index) in formState.events" 
                                        :key="index"
                                        class="modern-schedule-item"
                                        :class="{ 'active': scheduleIndex === index }"
                                    >
                                        <div class="modern-schedule-date">
                                            <div class="modern-schedule-date-icon"><i class="fas fa-calendar-day"></i></div>
                                            <span>{{ cs.start }}</span>
                                            <div class="modern-schedule-check" :class="{ 'active': cs.newshift }">
                                                <i class="fas fa-check"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="modern-shift-compare">
                                            <div class="modern-shift-box previous">
                                                <div class="modern-shift-tag"><i class="fas fa-clock"></i><span>CURRENT</span></div>
                                                <div class="modern-shift-value">{{ cs.title }}</div>
                                            </div>
                                            
                                            <div class="modern-shift-arrow"><i class="fas fa-arrow-right"></i></div>
                                            
                                            <div class="modern-shift-box new modern-select-wrapper">
                                                <div class="modern-shift-tag">
                                                    <i class="fas fa-exchange-alt"></i>
                                                    <span>NEW</span>
                                                    <button v-if="cs.newshift" type="button" class="modern-shift-clear" @click.stop="cs.newshift = null">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>

                                                <select class="c-select-control form-select" v-if="!cs.newshift" v-model="cs.newshift">
                                                    <option :value="null">Select shift</option>
                                                    <option 
                                                        v-for="shift in option.shift" 
                                                        :key="shift.id" 
                                                        :value="shift.id"
                                                    >
                                                        {{ shift.text }}
                                                    </option>
                                                </select>
                                                <div v-else class="modern-shift-value">{{ getShiftText(cs.newshift) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="formState.events.length >= 2" class="modern-schedule-pagination">
                                    <button 
                                        v-for="(_, index) in formState.events" 
                                        :key="'dot-' + index"
                                        class="modern-schedule-dot"
                                        :class="{ 'active': scheduleIndex === index }"
                                        @click="scrollToSchedule(index)"
                                    >
                                        <span class="visually-hidden">Go to schedule {{ index + 1 }}</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon info"><i class="fas fa-comment-dots"></i></div>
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
                                        placeholder="Why do you need this shift change?"
                                    ></textarea>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
        
        <!-- Submit Footer -->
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
import { useTimekeepingApplicationsApi } from '@/src/module/employee/timekeeping_applications/api/timekeeping_applications.api';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/composables/useTimekeepingApplication';

const SCROLL_DELAY = 150;

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    option: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['back', 'submit', 'recalculate-height']);

const apiRequest = useTimekeepingApplicationsApi();
const { formatDateRange } = useTimekeepingApplication();

const scheduleListRef = ref(null);
const scheduleIndex = ref(0);

const formState = reactive({
    showGenerated: false,
    isGenerating: false,
    events: [],
    remarks: ''
});

const progressValue = computed(() => {
    if (formState.showGenerated && props.selectedDate?.startDate && props.selectedDate?.endDate) {
        return formatDateRange(props.selectedDate.startDate, props.selectedDate.endDate);
    }
    return 'Select Date Range';
});

const configuredCount = computed(() => formState.events.filter(cs => cs.newshift).length);
const isAllConfigured = computed(() => configuredCount.value === formState.events.length);
const scheduleSubtitle = computed(() => formState.events.length > 1 ? `${configuredCount.value}/${formState.events.length} configured` : 'Configure your new shift');
const scheduleCount = computed(() => formState.events.length > 1 ? `${configuredCount.value}/${formState.events.length}` : String(formState.events.length));

const isSubmitDisabled = computed(() => 
    !formState.events.length || !formState.remarks || formState.events.some(cs => !cs.newshift)
);

// Get shift text from option.shift array
const getShiftText = (shiftId) => {
    if (!props.option?.shift || !shiftId) return '';
    const shift = props.option.shift.find(s => s.id === shiftId);
    return shift?.text || '';
};

const resetForm = () => {
    formState.showGenerated = false;
    formState.events = [];
    formState.remarks = '';
    nextTick(() => emit('recalculate-height'));
};

const generateSchedule = async () => {
    formState.showGenerated = true;
    formState.isGenerating = true;
    scheduleIndex.value = 0;
    
    nextTick(() => emit('recalculate-height'));

    try {
        const res = await apiRequest.generateSchedule({ type: 'cs', date: props.selectedDate });
        formState.events = res.generated_events;
    } finally {
        formState.isGenerating = false;
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                document.getElementById('schedule-changes-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
        });
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    emit('submit', {
        additional: { type: 'cs', remarks: formState.remarks },
        data: formState.events
    });
};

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
