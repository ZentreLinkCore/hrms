<template>
    <div class="mobile-app-list bg-body">
        <div class="hrms-header hrms-header-warning" style="flex-shrink: 0;">
            <div class="hrms-header-topbar">
                <button class="hrms-back-btn" @click="$emit('back')"><i class="fas fa-chevron-left"></i></button>
                <div class="hrms-header-badge"><i class="fas fa-plus-circle"></i><span>New Request</span></div>
            </div>
            <div class="hrms-header-main">
                <div class="hrms-header-icon"><i class="fas fa-user-clock"></i></div>
                <div class="hrms-header-text">
                    <span class="hrms-header-label">Application Type</span>
                    <h2 class="hrms-header-title">Overtime</h2>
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
                            <div class="modern-form-card-title"><span>Select Date Range</span><small>Choose overtime dates</small></div>
                            <div class="modern-form-card-badge" :class="formState.showGenerated ? 'badge-success' : 'badge-step'">
                                <i v-if="formState.showGenerated" class="fas fa-check"></i>
                                <span v-else>1</span>
                            </div>
                        </div>
                        <div class="modern-form-card-body">
                            <div class="modern-date-grid">
                                <div class="modern-date-field">
                                    <div class="modern-date-label"><div class="date-dot start"></div><span>Start Date</span></div>
                                    <v-date-picker v-model:value="selectedDate.startDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark"/>
                                </div>
                                <div class="modern-date-arrow"><i class="fas fa-arrow-right"></i></div>
                                <div class="modern-date-field">
                                    <div class="modern-date-label"><div class="date-dot end"></div><span>End Date</span></div>
                                    <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="modern-date-input-dark" :disabled-date="disableDate"/>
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
                            <div class="modern-loading-state"><div class="modern-spinner"></div><span>Generating schedule...</span></div>
                        </div>
                        <template v-else>
                            <!-- Overtime Details Card -->
                            <div class="modern-form-card mb-3" id="overtime-details-card">
                                <div class="modern-form-card-header">
                                    <div class="modern-form-card-icon warning"><i class="fas fa-user-clock"></i></div>
                                    <div class="modern-form-card-title"><span>Overtime Schedule</span><small>Your overtime details</small></div>
                                </div>
                                <div class="modern-form-card-body">
                                    <div class="modern-info-row mb-3">
                                        <div class="modern-info-label"><i class="fas fa-briefcase"></i><span>Shift</span></div>
                                        <div class="modern-info-value">{{ formState.schedule.title }}</div>
                                    </div>
                                    <div class="modern-shift-compare">
                                        <div class="modern-shift-box previous">
                                            <div class="modern-shift-tag"><i class="fas fa-play-circle"></i><span>START</span></div>
                                            <div class="modern-shift-value">{{ formState.schedule.stime || 'N/A' }}</div>
                                        </div>
                                        <div class="modern-shift-arrow"><i class="fas fa-arrow-right"></i></div>
                                        <div class="modern-shift-box new">
                                            <div class="modern-shift-tag"><i class="fas fa-stop-circle"></i><span>END</span></div>
                                            <div class="modern-shift-value">{{ formState.schedule.etime || 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="modern-info-row mt-3">
                                        <div class="modern-info-label"><i class="fas fa-hourglass-half"></i><span>Plan Hours</span></div>
                                        <div class="modern-info-value highlight">{{ planhrs }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Remarks Card -->
                            <div class="modern-form-card mb-3">
                                <div class="modern-form-card-header compact">
                                    <div class="modern-form-card-icon info"><i class="fas fa-comment-dots"></i></div>
                                    <div class="modern-form-card-title"><span>Remarks</span></div>
                                    <div class="modern-required-tag"><i class="fas fa-asterisk"></i>Required</div>
                                </div>
                                <div class="modern-remarks-body">
                                    <textarea v-model="formState.remarks" class="modern-textarea" rows="3" placeholder="Why do you need to work overtime?"></textarea>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <div class="modern-submit-footer">
            <button class="modern-submit-btn" :disabled="isSubmitDisabled" @click="submitApplication">
                <i class="fas fa-paper-plane"></i><span>Submit Request</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed, nextTick } from 'vue';
import { useTimekeepingApplicationsApi } from '@/src/module/employee/timekeeping_applications/api/timekeeping_applications.api';
import { useTimekeepingApplication } from '@/src/module/employee/timekeeping_applications/composables/useTimekeepingApplication';
import { useToast } from "vue-toastification";

const SCROLL_DELAY = 150;
const toast = useToast();

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['back', 'app-submitted', 'recalculate-height']);

const apiRequest = useTimekeepingApplicationsApi();
const { formatDateRange } = useTimekeepingApplication();

const formState = reactive({ showGenerated: false, isGenerating: false, schedule: {}, remarks: '' });

const disableDate = (date) => {
    if (!props.selectedDate.startDate) return true;
    const startDate = new Date(props.selectedDate.startDate);
    startDate.setHours(0, 0, 0, 0);
    const currentDate = new Date(date);
    currentDate.setHours(0, 0, 0, 0);
    const diffInDays = (currentDate.getTime() - startDate.getTime()) / (1000 * 3600 * 24);
    return diffInDays < 0 || diffInDays > 1;
};

const progressValue = computed(() => {
    if (formState.showGenerated && props.selectedDate?.startDate && props.selectedDate?.endDate) {
        return formatDateRange(props.selectedDate.startDate, props.selectedDate.endDate);
    }
    return 'Select Date Range';
});

const planhrs = computed(() => {
    if (!formState.schedule.stime || !formState.schedule.etime) return 0;
    const [startHours, startMinutes] = formState.schedule.stime.split(":").map(Number);
    const [endHours, endMinutes] = formState.schedule.etime.split(":").map(Number);
    const startDate = new Date(0, 0, 0, startHours, startMinutes, 0);
    const endDate = new Date(0, 0, 0, endHours, endMinutes, 0);
    const diff = endDate - startDate;
    if (diff < 0) return 0;
    const diffHours = Math.floor(diff / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    return `${diffHours}h ${diffMinutes ? diffMinutes + 'm' : ''}`;
});

const isSubmitDisabled = computed(() => !formState.schedule || !formState.remarks);

const resetForm = () => {
    formState.showGenerated = false;
    formState.schedule = {};
    formState.remarks = '';
    nextTick(() => emit('recalculate-height'));
};

const generateSchedule = async () => {
    if (!props.selectedDate.startDate || !props.selectedDate.endDate) {
        toast.warning('Please select both start and end dates', { timeout: 3000 });
        return;
    }
    const startDate = new Date(props.selectedDate.startDate);
    const endDate = new Date(props.selectedDate.endDate);
    if (endDate < startDate) {
        toast.warning('End date cannot be less than start date', { timeout: 3000 });
        return;
    }

    formState.showGenerated = true;
    formState.isGenerating = true;
    nextTick(() => emit('recalculate-height'));

    try {
        const res = await apiRequest.generateSchedule({ type: 'ot', date: props.selectedDate });
        formState.schedule = res.generated_events;
    } catch (error) {
        emit('back-button-handler');
        toast.error(error.message || 'An error occurred while generating schedule', { timeout: 3000 });
    } finally {
        formState.isGenerating = false;
        nextTick(() => {
            emit('recalculate-height');
            setTimeout(() => {
                document.getElementById('overtime-details-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, SCROLL_DELAY);
        });
    }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    if (planhrs.value < 1) {
        toast.warning('Plan hours must be at least 1 hour', { timeout: 3000 });
        return;
    }
    formState.schedule.planhrs = planhrs.value;
    emit('app-submitted', { additional: { type: 'ot', remarks: formState.remarks }, data: formState.schedule });
};
</script>
