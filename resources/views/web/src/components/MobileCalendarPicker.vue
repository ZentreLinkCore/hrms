<template>
    <div class="mobile-calendar-picker">
        <!-- Calendar Navigation -->
        <div class="calendar-nav">
            <button @click="prevMonth" class="nav-btn" type="button">
                <i class="fas fa-chevron-left"></i>
            </button>
            <span class="month-year">{{ currentMonthYear }}</span>
            <button @click="nextMonth" class="nav-btn" type="button">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Event Legend -->
        <div v-if="showLegend" class="event-legend">
            <div v-for="item in legendItems" :key="item.key" class="legend-item">
                <span class="legend-dot" :class="item.key"></span>
                <span>{{ item.label }}</span>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="calendar-grid">
            <div class="weekdays">
                <span v-for="day in weekDayLabels" :key="day">{{ day }}</span>
            </div>
            <div class="days">
                <div 
                    v-for="(day, index) in calendarDays" 
                    :key="index"
                    class="day"
                    :class="getDayClasses(day)"
                    @click="handleDayClick(day)"
                    @touchstart="handleTouchStart(day, $event)"
                    @touchend="handleTouchEnd"
                    @touchmove="handleTouchEnd"
                    @mousedown="handleMouseDown(day, $event)"
                    @mouseup="handleMouseUp"
                    @mouseleave="handleMouseUp"
                >
                    <span class="day-number">{{ day.date }}</span>
                    
                    <!-- Indicators (icons or dots based on indicatorStyle) -->
                    <div v-if="!day.isOtherMonth && showIndicators" class="day-indicators">
                        <!-- Icon style -->
                        <template v-if="indicatorStyle === 'icon'">
                            <span v-if="day.hasShift" class="indicator shift" :title="day.shiftTitle">
                                <i class="fas fa-briefcase"></i>
                            </span>
                            <span v-if="day.isRestDay" class="indicator rest" title="Rest Day">
                                <i class="fas fa-bed"></i>
                            </span>
                            <span v-if="day.isHoliday" class="indicator holiday" :title="day.holidayTitle">
                                <i class="fas fa-star"></i>
                            </span>
                            <!-- Applications: show icons for each application -->
                            <template v-if="day.hasApplication">
                                <span 
                                    v-for="(app, appIdx) in day.applications.slice(0, 3)" 
                                    :key="appIdx"
                                    class="indicator application"
                                    :class="[app.type, app.status]"
                                    :title="app.title"
                                >
                                    <i v-if="app.status === 'approved'" class="fas fa-check"></i>
                                    <i v-else-if="app.status === 'declined'" class="fas fa-times"></i>
                                    <i v-else class="fas fa-clock"></i>
                                </span>
                                <span v-if="day.applications.length > 3" class="indicator more">
                                    +{{ day.applications.length - 3 }}
                                </span>
                            </template>
                        </template>
                        <!-- Dot style -->
                        <template v-else>
                            <span v-if="day.hasShift" class="indicator-dot shift" :title="day.shiftTitle"></span>
                            <span v-if="day.isRestDay" class="indicator-dot rest" title="Rest Day"></span>
                            <!-- Holiday: star icon instead of dot -->
                            <span v-if="day.isHoliday" class="indicator-icon holiday" :title="day.holidayTitle">
                                <i class="fas fa-star"></i>
                            </span>
                            <!-- Applications: show dots/icons for each type -->
                            <template v-if="day.hasApplication">
                                <template v-for="(app, appIdx) in day.applications.slice(0, 3)" :key="appIdx">
                                    <!-- Approved: check icon -->
                                    <span 
                                        v-if="app.status === 'approved'" 
                                        class="indicator-icon approved"
                                        :class="app.type"
                                        :title="app.title"
                                    >
                                        <i class="fas fa-check"></i>
                                    </span>
                                    <!-- Declined: X icon -->
                                    <span 
                                        v-else-if="app.status === 'declined'" 
                                        class="indicator-icon declined"
                                        :class="app.type"
                                        :title="app.title"
                                    >
                                        <i class="fas fa-times"></i>
                                    </span>
                                    <!-- Pending: dot -->
                                    <span 
                                        v-else
                                        class="indicator-dot pending"
                                        :class="app.type"
                                        :title="app.title"
                                    ></span>
                                </template>
                                <span v-if="day.applications.length > 3" class="indicator-more">
                                    +{{ day.applications.length - 3 }}
                                </span>
                            </template>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Dates Display -->
        <div v-if="showSelectedDates" class="selected-dates">
            <div class="date-field">
                <label>{{ startDateLabel }}</label>
                <div class="date-value">
                    <i class="fas fa-calendar"></i>
                    {{ formatDisplayDate(internalStartDate) || startDatePlaceholder }}
                </div>
            </div>
            <div v-if="rangeMode" class="date-separator">
                <i class="fas fa-arrow-right"></i>
            </div>
            <div v-if="rangeMode" class="date-field">
                <label>{{ endDateLabel }}</label>
                <div class="date-value">
                    <i class="fas fa-calendar"></i>
                    {{ formatDisplayDate(internalEndDate) || endDatePlaceholder }}
                </div>
            </div>
        </div>

        <!-- Quick Select Options -->
        <div v-if="showQuickSelect && quickSelectOptions.length > 0" class="quick-select">
            <button 
                v-for="option in quickSelectOptions" 
                :key="option.label"
                class="quick-btn"
                type="button"
                @click="applyQuickSelect(option)"
            >
                {{ option.label }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

// Props
const props = defineProps({
    // Date Selection
    modelValue: { type: Object, default: null }, // { startDate, endDate }
    rangeMode: { type: Boolean, default: true },
    minDate: { type: Date, default: null },
    maxDate: { type: Date, default: null },
    disabledDates: { type: Function, default: null },
    
    // Data Sources
    holidays: { type: Array, default: () => [] },
    applications: { type: Array, default: () => [] },
    applicationType: { type: String, default: '' },
    schedule: { type: Array, default: () => [] },
    
    // Display Options
    showLegend: { type: Boolean, default: true },
    showIndicators: { type: Boolean, default: true },
    indicatorStyle: { type: String, default: 'icon' }, // 'icon' or 'dot'
    showSelectedDates: { type: Boolean, default: true },
    showQuickSelect: { type: Boolean, default: true },
    weekDayFormat: { type: String, default: 'short' }, // 'short' (Sun) or 'narrow' (S)
    
    // Labels
    startDateLabel: { type: String, default: 'Start Date' },
    endDateLabel: { type: String, default: 'End Date' },
    startDatePlaceholder: { type: String, default: 'Select date' },
    endDatePlaceholder: { type: String, default: 'Select date' },
    
    // Quick Select Configuration
    quickOptions: { 
        type: Array, 
        default: () => [
            { label: 'Today', days: 0 },
            { label: 'Tomorrow', days: 1 },
            { label: '3 Days', days: 3 },
            { label: '1 Week', days: 7 }
        ]
    },
    
    // Legend Configuration
    legendConfig: {
        type: Array,
        default: () => [
            { key: 'shift', label: 'Shift' },
            { key: 'rest', label: 'Rest Day' },
            { key: 'holiday', label: 'Holiday' },
            { key: 'application', label: 'Filed' }
        ]
    },
    
    // Initial month to display
    initialMonth: { type: Date, default: null }
});

// Emits
const emit = defineEmits([
    'update:modelValue',
    'date-select',
    'day-click',
    'day-long-press',
    'month-change',
    'quick-select'
]);

// State
const currentMonth = ref(props.initialMonth || new Date());
const internalStartDate = ref(null);
const internalEndDate = ref(null);
const selectingEnd = ref(false);
const longPressTimer = ref(null);
const isLongPress = ref(false);
const LONG_PRESS_DURATION = 500; // ms

// Constants
const weekDayLabels = computed(() => {
    if (props.weekDayFormat === 'narrow') {
        return ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
    }
    return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
});

const legendItems = computed(() => props.legendConfig);
const quickSelectOptions = computed(() => props.quickOptions);

// Computed
const currentMonthYear = computed(() => {
    return currentMonth.value.toLocaleDateString('en-US', { 
        month: 'long', 
        year: 'numeric' 
    });
});

const calendarDays = computed(() => {
    const year = currentMonth.value.getFullYear();
    const month = currentMonth.value.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startDay = firstDay.getDay();
    const daysInMonth = lastDay.getDate();
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    const days = [];
    
    // Previous month days
    const prevMonthLastDay = new Date(year, month, 0).getDate();
    for (let i = startDay - 1; i >= 0; i--) {
        const date = new Date(year, month - 1, prevMonthLastDay - i);
        days.push({
            date: prevMonthLastDay - i,
            fullDate: date,
            isOtherMonth: true,
            isToday: false,
            ...getDayInfo(date)
        });
    }
    
    // Current month days
    for (let i = 1; i <= daysInMonth; i++) {
        const currentDate = new Date(year, month, i);
        currentDate.setHours(0, 0, 0, 0);
        const isToday = currentDate.getTime() === today.getTime();
        
        days.push({
            date: i,
            fullDate: currentDate,
            isOtherMonth: false,
            isToday,
            ...getDayInfo(currentDate)
        });
    }
    
    // Next month days
    const remainingDays = 42 - days.length;
    for (let i = 1; i <= remainingDays; i++) {
        const date = new Date(year, month + 1, i);
        days.push({
            date: i,
            fullDate: date,
            isOtherMonth: true,
            isToday: false,
            ...getDayInfo(date)
        });
    }
    
    return days;
});

// Helper Methods
const formatDateStr = (date) => {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
};

const getDayInfo = (date) => {
    const dayOfWeek = date.getDay();
    const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
    
    // Check holiday
    const holiday = props.holidays.find(h => {
        const hDate = new Date(h.date || h.start);
        return hDate.toDateString() === date.toDateString();
    });
    
    // Check shift/schedule
    const shift = props.schedule.find(s => {
        const sDate = new Date(s.start || s.date);
        return sDate.toDateString() === date.toDateString();
    });
    
    // Determine if rest day
    const isRestDayFromSchedule = shift?.title?.toLowerCase().includes('rest') || 
                                   shift?.extendedProps?.isRestDay ||
                                   shift?.backgroundColor === '#6c757d';
    const isRestDay = isRestDayFromSchedule || (!shift && isWeekend);
    
    // Has shift
    const hasShift = (shift && !isRestDayFromSchedule) || (!shift && !isWeekend && !holiday);
    
    // Check applications - find ALL matching applications for this date
    // Use local date formatting to avoid timezone issues
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const dateStr = `${year}-${month}-${day}`;
    
    const applications = props.applications.filter(app => {
        const appStart = app.start || app.date;
        const appEnd = app.end || app.start || app.date;
        const dateMatch = dateStr >= appStart && dateStr <= appEnd;
        
        if (!props.applicationType) return dateMatch;
        
        const appType = app.extendedProps?.type || app.type || '';
        const appTypeCode = app.extendedProps?.typeCode || app.typeCode || '';
        
        const typeMap = {
            'leave': ['leave', 'lv', 'Leave'],
            'obt': ['obt', 'ob', 'Official Business', 'Official Business Trip'],
            'cs': ['cs', 'changeshift', 'Change Shift'],
            'ot': ['ot', 'overtime', 'Overtime'],
            'aa': ['aa', 'adjustment', 'Attendance Adjustment']
        };
        
        const matchTypes = typeMap[props.applicationType.toLowerCase()] || [props.applicationType];
        const typeMatch = matchTypes.some(t => 
            appType.toLowerCase().includes(t.toLowerCase()) ||
            appTypeCode.toLowerCase() === t.toLowerCase()
        );
        
        return dateMatch && typeMatch;
    });
    
    // Map applications to include status info
    const appList = applications.map(app => {
        const status = app.extendedProps?.status ?? app.status;
        let appStatus = 'pending';
        if (status === 1) appStatus = 'approved';
        else if (status === 2) appStatus = 'declined';
        
        return {
            type: app.extendedProps?.type || app.type || 'cs',
            status: appStatus,
            title: app.title || ''
        };
    });
    
    return {
        isHoliday: !!holiday,
        holidayTitle: holiday?.title || '',
        hasShift: hasShift && !holiday,
        shiftTitle: shift?.title || 'Work Day',
        isRestDay: isRestDay && !holiday,
        hasApplication: appList.length > 0,
        applications: appList,
        // Keep legacy single app fields for backward compatibility
        appStatus: appList[0]?.status || '',
        appTitle: appList[0]?.title || ''
    };
};

const isDisabled = (day) => {
    if (day.isOtherMonth) return true;
    
    const date = day.fullDate;
    
    if (props.minDate && date < props.minDate) return true;
    if (props.maxDate && date > props.maxDate) return true;
    if (props.disabledDates && props.disabledDates(date)) return true;
    
    return false;
};

const isSelected = (day) => {
    if (!day.fullDate || day.isOtherMonth) return false;
    
    const dateStr = day.fullDate.toDateString();
    return (internalStartDate.value && internalStartDate.value.toDateString() === dateStr) ||
           (internalEndDate.value && internalEndDate.value.toDateString() === dateStr);
};

const isInRange = (day) => {
    if (!props.rangeMode || !internalStartDate.value || !internalEndDate.value || day.isOtherMonth) return false;
    
    const date = day.fullDate;
    return date > internalStartDate.value && date < internalEndDate.value;
};

const isRangeStart = (day) => {
    if (!day.fullDate || day.isOtherMonth) return false;
    return internalStartDate.value && day.fullDate.toDateString() === internalStartDate.value.toDateString();
};

const isRangeEnd = (day) => {
    if (!day.fullDate || day.isOtherMonth) return false;
    return internalEndDate.value && day.fullDate.toDateString() === internalEndDate.value.toDateString();
};

const getDayClasses = (day) => ({
    'today': day.isToday,
    'other-month': day.isOtherMonth,
    'selected': isSelected(day),
    'in-range': isInRange(day),
    'range-start': isRangeStart(day),
    'range-end': isRangeEnd(day),
    'disabled': isDisabled(day),
    'holiday': day.isHoliday,
    'rest-day': day.isRestDay,
    'has-shift': day.hasShift,
    'has-application': day.hasApplication
});

// Date Selection
const handleDayClick = (day) => {
    // Skip click if it was a long press
    if (isLongPress.value) {
        isLongPress.value = false;
        return;
    }
    
    if (isDisabled(day)) return;
    
    const date = new Date(day.fullDate);
    date.setHours(0, 0, 0, 0);
    
    emit('day-click', { day, date });
    
    if (!props.rangeMode) {
        internalStartDate.value = date;
        internalEndDate.value = date;
        emitDateChange();
        return;
    }
    
    if (!internalStartDate.value || selectingEnd.value === false) {
        internalStartDate.value = date;
        internalEndDate.value = null;
        selectingEnd.value = true;
    } else {
        if (date < internalStartDate.value) {
            internalEndDate.value = internalStartDate.value;
            internalStartDate.value = date;
        } else {
            internalEndDate.value = date;
        }
        selectingEnd.value = false;
        emitDateChange();
    }
};

// Long Press Handlers
const startLongPress = (day) => {
    if (day.isOtherMonth) return;
    
    longPressTimer.value = setTimeout(() => {
        isLongPress.value = true;
        const date = new Date(day.fullDate);
        date.setHours(0, 0, 0, 0);
        
        // Emit long press event with day details
        emit('day-long-press', { 
            day, 
            date,
            dateString: formatDateString(date),
            details: {
                isHoliday: day.isHoliday,
                holidayTitle: day.holidayTitle,
                isRestDay: day.isRestDay,
                hasShift: day.hasShift,
                shiftTitle: day.shiftTitle,
                hasApplication: day.hasApplication,
                appStatus: day.appStatus,
                appTitle: day.appTitle
            }
        });
    }, LONG_PRESS_DURATION);
};

const cancelLongPress = () => {
    if (longPressTimer.value) {
        clearTimeout(longPressTimer.value);
        longPressTimer.value = null;
    }
};

const handleTouchStart = (day, event) => {
    startLongPress(day);
};

const handleTouchEnd = () => {
    cancelLongPress();
};

const handleMouseDown = (day, event) => {
    startLongPress(day);
};

const handleMouseUp = () => {
    cancelLongPress();
};

const formatDateString = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const applyQuickSelect = (option) => {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (option.days === 0) {
        internalStartDate.value = new Date(today);
        internalEndDate.value = new Date(today);
    } else if (option.days === 1) {
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        internalStartDate.value = tomorrow;
        internalEndDate.value = new Date(tomorrow);
    } else {
        internalStartDate.value = new Date(today);
        const end = new Date(today);
        end.setDate(end.getDate() + option.days - 1);
        internalEndDate.value = end;
    }
    
    selectingEnd.value = false;
    emit('quick-select', option);
    emitDateChange();
};

// Navigation
const prevMonth = () => {
    currentMonth.value = new Date(
        currentMonth.value.getFullYear(),
        currentMonth.value.getMonth() - 1,
        1
    );
    emit('month-change', currentMonth.value);
};

const nextMonth = () => {
    currentMonth.value = new Date(
        currentMonth.value.getFullYear(),
        currentMonth.value.getMonth() + 1,
        1
    );
    emit('month-change', currentMonth.value);
};

// Format helpers
const formatDisplayDate = (date) => {
    if (!date) return '';
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: 'numeric'
    });
};

const formatISODate = (date) => {
    if (!date) return '';
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

// Emit date change
const emitDateChange = () => {
    const value = {
        startDate: formatISODate(internalStartDate.value),
        endDate: formatISODate(internalEndDate.value || internalStartDate.value)
    };
    emit('update:modelValue', value);
    emit('date-select', value);
};

// Public methods
const reset = () => {
    internalStartDate.value = null;
    internalEndDate.value = null;
    selectingEnd.value = false;
    currentMonth.value = new Date();
};

const setDates = (startDate, endDate = null) => {
    internalStartDate.value = startDate ? new Date(startDate) : null;
    internalEndDate.value = endDate ? new Date(endDate) : null;
    selectingEnd.value = false;
};

const gotoMonth = (date) => {
    currentMonth.value = new Date(date);
};

const getSelectedDates = () => ({
    startDate: internalStartDate.value,
    endDate: internalEndDate.value,
    startDateISO: formatISODate(internalStartDate.value),
    endDateISO: formatISODate(internalEndDate.value)
});

// Watch for external value changes
watch(() => props.modelValue, (newVal) => {
    if (newVal) {
        if (newVal.startDate) {
            internalStartDate.value = new Date(newVal.startDate);
        }
        if (newVal.endDate) {
            internalEndDate.value = new Date(newVal.endDate);
        }
    }
}, { immediate: true, deep: true });

// Expose methods
defineExpose({
    reset,
    setDates,
    gotoMonth,
    getSelectedDates,
    prevMonth,
    nextMonth
});
</script>

<!-- Styles are in calendar-picker.scss -->
