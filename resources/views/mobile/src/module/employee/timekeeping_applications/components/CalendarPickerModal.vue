<template>
    <MobileModal
        :show="show"
        :title="title"
        size="default"
        header-class="calendar-modal-header"
        @update:show="$emit('update:show', $event)"
        @close="$emit('close')"
    >
        <!-- Calendar Picker Component -->
        <MobileCalendarPicker
            ref="calendarPickerRef"
            v-model="selectedDates"
            :range-mode="rangeMode"
            :holidays="holidays"
            :applications="applications"
            :application-type="applicationType"
            :schedule="schedule"
            :show-legend="showLegend"
            :disabled-dates="disabledDates"
            :min-date="minDate"
            :max-date="maxDate"
            :quick-options="quickOptions"
            @date-select="handleDateSelect"
        />

        <!-- Actions in Footer slot (fixed at bottom) -->
        <template #footer>
            <div class="mobile-modal-actions-inline">
                <button class="mobile-modal-btn-cancel" @click="closeModal">Cancel</button>
                <button 
                    class="mobile-modal-btn-confirm" 
                    :disabled="!hasSelection"
                    @click="confirmSelection"
                >
                    Continue
                </button>
            </div>
        </template>
    </MobileModal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import MobileModal from '@mobile/src/components/MobileModal.vue';
import MobileCalendarPicker from '@mobile/src/components/MobileCalendarPicker.vue';

const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Select Date' },
    rangeMode: { type: Boolean, default: true },
    holidays: { type: Array, default: () => [] },
    applications: { type: Array, default: () => [] },
    applicationType: { type: String, default: '' },
    schedule: { type: Array, default: () => [] },
    showLegend: { type: Boolean, default: true },
    disabledDates: { type: Function, default: null },
    minDate: { type: Date, default: null },
    maxDate: { type: Date, default: null },
    initialDates: { type: Object, default: null },
    quickOptions: { 
        type: Array, 
        default: () => [
            { label: 'Today', days: 0 },
            { label: 'Tomorrow', days: 1 },
            { label: '3 Days', days: 3 },
            { label: '1 Week', days: 7 }
        ]
    }
});

const emit = defineEmits(['update:show', 'confirm', 'close']);

// Refs
const calendarPickerRef = ref(null);
const selectedDates = ref(null);

// Computed
const hasSelection = computed(() => {
    return selectedDates.value?.startDate;
});

// Methods
const handleDateSelect = (dates) => {
    selectedDates.value = dates;
};

const closeModal = () => {
    emit('update:show', false);
    emit('close');
};

const confirmSelection = () => {
    console.log('CalendarPickerModal confirmSelection called', { selectedDates: selectedDates.value, hasSelection: hasSelection.value });
    if (!hasSelection.value) return;
    
    emit('confirm', selectedDates.value);
    emit('update:show', false);
};

// Reset when modal opens, or pre-fill with initial dates
watch(() => props.show, (newVal) => {
    if (newVal) {
        if (props.initialDates?.startDate) {
            // Pre-fill with initial dates
            selectedDates.value = {
                startDate: props.initialDates.startDate,
                endDate: props.initialDates.endDate || props.initialDates.startDate
            };
            // Set dates in calendar picker and navigate to the month
            setTimeout(() => {
                calendarPickerRef.value?.setDates(
                    props.initialDates.startDate, 
                    props.initialDates.endDate || props.initialDates.startDate
                );
                calendarPickerRef.value?.gotoMonth(new Date(props.initialDates.startDate));
            }, 100);
        } else {
            selectedDates.value = null;
            // Reset the calendar picker
            calendarPickerRef.value?.reset();
        }
    }
});

// Expose calendar picker methods
defineExpose({
    reset: () => calendarPickerRef.value?.reset(),
    setDates: (start, end) => calendarPickerRef.value?.setDates(start, end),
    gotoMonth: (date) => calendarPickerRef.value?.gotoMonth(date),
    getSelectedDates: () => calendarPickerRef.value?.getSelectedDates()
});
</script>
