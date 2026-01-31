<template>
    <div class="calendar-tab-content">
        <!-- Modern Gradient Header -->
        <div class="cal-hero-header">
            <div class="hero-bg-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
            <div class="hero-content">
                <!-- Top Bar -->
                <div class="hero-topbar">
                    <div class="hero-brand">
                        <div class="brand-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <span class="brand-text">Calendar</span>
                    </div>
                    <div class="hero-actions">
                        <button class="action-btn" @click="goToToday">
                            <i class="fas fa-crosshairs"></i>
                        </button>
                        <button class="action-btn" @click="toggleViewMode">
                            <i :class="viewMode === 'month' ? 'fas fa-list' : 'fas fa-calendar'"></i>
                        </button>
                    </div>
                </div>

                <!-- Period Info -->
                <div class="period-card">
                    <div class="period-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="period-info">
                        <span class="period-label">Current Period</span>
                        <span class="period-value">{{ formattedPeriod || 'Loading...' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Bar -->
        <div class="cal-stats-bar">
            <div class="stat-item" @click="filterByType('all')">
                <div class="stat-dot all"></div>
                <span class="stat-label">All</span>
                <span class="stat-count">{{ totalEvents }}</span>
            </div>
            <div class="stat-item" @click="filterByType('holiday')">
                <div class="stat-dot holiday"></div>
                <span class="stat-label">Holidays</span>
                <span class="stat-count">{{ holidayCount }}</span>
            </div>
            <div class="stat-item" @click="filterByType('application')">
                <div class="stat-dot application"></div>
                <span class="stat-label">Apps</span>
                <span class="stat-count">{{ applicationCount }}</span>
            </div>
            <div class="stat-item" @click="filterByType('rest')">
                <div class="stat-dot rest"></div>
                <span class="stat-label">Rest</span>
                <span class="stat-count">{{ restDayCount }}</span>
            </div>
        </div>

        <!-- Calendar View using MobileCalendarPicker -->
        <div v-if="viewMode === 'month'" class="cal-calendar-container">
            <MobileCalendarPicker
                ref="calendarRef"
                :holidays="scheduleData.holidays"
                :applications="scheduleData.applications"
                :schedule="scheduleData.schedule"
                :show-legend="false"
                :show-indicators="true"
                indicator-style="dot"
                :show-selected-dates="false"
                :show-quick-select="false"
                :range-mode="false"
                week-day-format="short"
                @day-click="handleDayClick"
                @day-long-press="handleDayLongPress"
                @month-change="handleMonthChange"
            />
        </div>

        <!-- Agenda/List View -->
        <div v-else class="cal-agenda-container">
            <div v-if="agendaItems.length === 0" class="agenda-empty">
                <div class="empty-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h4>No Events This Month</h4>
                <p>Your calendar is clear for {{ currentMonthName }}</p>
            </div>
            <div v-else class="agenda-list">
                <div 
                    v-for="(item, index) in agendaItems" 
                    :key="index" 
                    class="agenda-item"
                    :style="{ animationDelay: `${index * 0.05}s` }"
                    @click="viewEventDetails(item)"
                >
                    <div class="agenda-date">
                        <span class="date-day">{{ item.dayNum }}</span>
                        <span class="date-weekday">{{ item.dayName }}</span>
                    </div>
                    <div class="agenda-content">
                        <div class="agenda-title">{{ item.title }}</div>
                        <div class="agenda-meta">
                            <span class="meta-type" :class="item.type">
                                <i :class="getEventIcon(item.type)"></i>
                                {{ item.typeLabel }}
                            </span>
                            <span v-if="item.status" class="meta-status" :class="item.status">
                                {{ item.status }}
                            </span>
                        </div>
                    </div>
                    <div class="agenda-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Details Modal -->
        <DateDetailsModal
            v-model:show="showDayModal"
            :date="dayModalData.date"
            :date-string="dayModalData.dateString"
            :details="dayModalData.details"
            :applications="dayModalData.applications"
            :show-apply-button="false"
            @view-application="viewApplicationFromModal"
        />

        <!-- Upcoming Events Section -->
        <div class="cal-upcoming-section">
            <div class="section-header">
                <h3>
                    <i class="fas fa-clock"></i>
                    Upcoming Events
                </h3>
                <span class="event-count">{{ upcomingEvents.length }} events</span>
            </div>
            <div v-if="upcomingEvents.length > 0" class="upcoming-list">
                <div 
                    v-for="(event, index) in upcomingEvents.slice(0, 5)" 
                    :key="index" 
                    class="upcoming-card"
                    @click="viewEventDetails(event)"
                >
                    <!-- Event Icon -->
                    <div class="event-icon-box" :class="event.type">
                        <i :class="getEventIcon(event.type)"></i>
                    </div>
                    
                    <!-- Event Details -->
                    <div class="event-details">
                        <span class="event-title">{{ event.title }}</span>
                        <div class="event-meta">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ formatEventDate(event.dateObj) }}</span>
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="event-status-badge" :class="getCountdownClass(event.daysUntil)">
                        <span class="status-text">{{ getCountdownLabel(event.daysUntil) }}</span>
                    </div>
                </div>
            </div>
            <div v-else class="upcoming-empty">
                <div class="empty-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <span class="empty-text">No upcoming events</span>
                <span class="empty-subtext">Your schedule is clear</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, inject, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import MobileCalendarPicker from '@/src/components/MobileCalendarPicker.vue';
import DateDetailsModal from '../../mobile/DateDetailsModal.vue';

// Inject shared state
const { scheduleData, formattedPeriod, viewApplication } = inject('timekeepingApp');

// Toast
const toast = useToast();

// Refs
const calendarRef = ref(null);

// State
const viewMode = ref('month'); // 'month' or 'agenda'
const currentDate = ref(new Date());
const activeFilter = ref('all');
const showDayModal = ref(false);
const dayModalData = ref({
    date: null,
    dateString: '',
    details: {},
    applications: []
});

// Computed
const currentMonthName = computed(() => {
    return currentDate.value.toLocaleString('default', { month: 'long' });
});

const currentYear = computed(() => {
    return currentDate.value.getFullYear();
});

// Statistics
const holidayCount = computed(() => {
    if (!scheduleData.holidays) return 0;
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    return scheduleData.holidays.filter(h => {
        const hDate = new Date(h.date);
        return hDate.getFullYear() === year && hDate.getMonth() === month;
    }).length;
});

const applicationCount = computed(() => {
    if (!scheduleData.applications) return 0;
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    return scheduleData.applications.filter(a => {
        const aDate = new Date(a.date || a.start);
        return aDate.getFullYear() === year && aDate.getMonth() === month;
    }).length;
});

const restDayCount = computed(() => {
    if (!scheduleData.schedule) return 0;
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    return scheduleData.schedule.filter(s => {
        const sDate = new Date(s.date || s.start);
        const isRestDay = s.title?.toLowerCase().includes('rest') || 
                          s.extendedProps?.isRestDay ||
                          s.backgroundColor === '#6c757d';
        return sDate.getFullYear() === year && sDate.getMonth() === month && isRestDay;
    }).length;
});

const totalEvents = computed(() => {
    return holidayCount.value + applicationCount.value + restDayCount.value;
});

// Agenda items
const agendaItems = computed(() => {
    const items = [];
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    for (let d = 1; d <= daysInMonth; d++) {
        const dateObj = new Date(year, month, d);
        const dateStr = formatDate(dateObj);
        
        // Check holidays
        const holiday = scheduleData.holidays?.find(h => h.date === dateStr);
        if (holiday) {
            items.push({
                dayNum: d,
                dayName: dateObj.toLocaleString('default', { weekday: 'short' }),
                title: holiday.title,
                type: 'holiday',
                typeLabel: 'Holiday',
                dateObj
            });
        }
        
        // Check applications
        const apps = scheduleData.applications?.filter(a => {
            const appStart = a.start || a.date;
            const appEnd = a.end || a.start || a.date;
            return dateStr >= appStart && dateStr <= appEnd;
        }) || [];
        
        apps.forEach(app => {
            const status = app.extendedProps?.status ?? app.status;
            let appStatus = 'pending';
            if (status === 1) appStatus = 'approved';
            else if (status === 2) appStatus = 'declined';
            
            items.push({
                dayNum: d,
                dayName: dateObj.toLocaleString('default', { weekday: 'short' }),
                title: app.title || getAppTypeName(app.extendedProps?.type || app.type),
                type: 'application',
                typeLabel: getAppTypeName(app.extendedProps?.type || app.type),
                status: appStatus,
                dateObj
            });
        });
        
        // Check rest days
        const sched = scheduleData.schedule?.find(s => (s.date || s.start) === dateStr);
        const isRestDay = sched?.title?.toLowerCase().includes('rest') || 
                          sched?.extendedProps?.isRestDay ||
                          sched?.backgroundColor === '#6c757d';
        if (isRestDay) {
            items.push({
                dayNum: d,
                dayName: dateObj.toLocaleString('default', { weekday: 'short' }),
                title: 'Rest Day',
                type: 'rest',
                typeLabel: 'Rest Day',
                dateObj
            });
        }
    }
    
    return items.sort((a, b) => a.dayNum - b.dayNum);
});

// Upcoming events
const upcomingEvents = computed(() => {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const events = [];
    
    // Add holidays
    if (scheduleData.holidays) {
        scheduleData.holidays.forEach(h => {
            const hDate = new Date(h.date);
            hDate.setHours(0, 0, 0, 0);
            if (hDate >= today) {
                const daysUntil = Math.ceil((hDate - today) / (1000 * 60 * 60 * 24));
                events.push({
                    title: h.title,
                    type: 'holiday',
                    typeLabel: 'Holiday',
                    monthName: hDate.toLocaleString('default', { month: 'short' }),
                    dayNum: hDate.getDate(),
                    dateObj: hDate,
                    daysUntil
                });
            }
        });
    }
    
    // Add applications
    if (scheduleData.applications) {
        scheduleData.applications.forEach(a => {
            const aDate = new Date(a.date || a.start);
            aDate.setHours(0, 0, 0, 0);
            if (aDate >= today) {
                const daysUntil = Math.ceil((aDate - today) / (1000 * 60 * 60 * 24));
                const status = a.extendedProps?.status ?? a.status;
                let appStatus = 'pending';
                if (status === 1) appStatus = 'approved';
                else if (status === 2) appStatus = 'declined';
                
                events.push({
                    title: a.title || getAppTypeName(a.extendedProps?.type || a.type),
                    type: 'application',
                    typeLabel: getAppTypeName(a.extendedProps?.type || a.type),
                    monthName: aDate.toLocaleString('default', { month: 'short' }),
                    dayNum: aDate.getDate(),
                    dateObj: aDate,
                    daysUntil,
                    status: appStatus
                });
            }
        });
    }
    
    return events.sort((a, b) => a.dateObj - b.dateObj);
});

// Helper methods
const formatDate = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const getEventIcon = (type) => {
    const icons = {
        'holiday': 'fas fa-flag',
        'application': 'fas fa-file-alt',
        'rest': 'fas fa-bed',
        'leave': 'fas fa-calendar-minus',
        'ot': 'fas fa-user-clock',
        'obt': 'fas fa-briefcase',
        'cs': 'fas fa-exchange-alt',
        'aa': 'fas fa-clock'
    };
    return icons[type] || 'fas fa-calendar';
};

const getAppTypeName = (type) => {
    const names = {
        'leave': 'Leave',
        'ot': 'Overtime',
        'obt': 'Official Business Trip',
        'cs': 'Change Shift',
        'aa': 'Attendance Adjustment'
    };
    return names[type] || type || 'Application';
};

const formatEventDate = (date) => {
    if (!date) return '';
    const options = { month: 'short', day: 'numeric', year: 'numeric' };
    return date.toLocaleDateString('en-US', options);
};

const getEventDuration = (event) => {
    if (event.type === 'holiday') return 'All Day';
    if (event.type === 'rest') return 'Rest Day';
    if (event.type === 'leave' || event.typeLabel === 'Leave') return '1 Day - Paid';
    if (event.type === 'ot' || event.typeLabel === 'Overtime') return '1 Hour';
    if (event.type === 'obt' || event.typeLabel === 'Official Business Trip') return 'Business';
    return event.typeLabel || 'Scheduled';
};

const getCountdownLabel = (daysUntil) => {
    if (daysUntil === 0) return 'TODAY';
    if (daysUntil === 1) return 'TOMORROW';
    if (daysUntil <= 7) return `${daysUntil} DAYS`;
    return `${daysUntil} DAYS`;
};

const getCountdownClass = (daysUntil) => {
    if (daysUntil === 0) return 'today';
    if (daysUntil === 1) return 'tomorrow';
    if (daysUntil <= 3) return 'soon';
    return 'upcoming';
};

// Event Handlers
const handleDayClick = ({ day, date }) => {
    if (day.isOtherMonth) return;
    openDayModal(day, date);
};

const handleDayLongPress = ({ day, date, details }) => {
    openDayModal({ ...day, ...details }, date);
};

const openDayModal = (day, date) => {
    const dateString = formatDate(date);
    
    // Find applications for this date
    const dateApps = scheduleData.applications?.filter(app => {
        const appStart = app.start || app.date;
        const appEnd = app.end || app.start || app.date;
        return dateString >= appStart && dateString <= appEnd;
    }).map(app => ({
        ...app,
        ...app.extendedProps,
        type: app.extendedProps?.type || app.type || 'cs',
        statusText: app.extendedProps?.status === 0 ? 'pending' : 
                    app.extendedProps?.status === 1 ? 'approved' : 'declined'
    })) || [];
    
    const details = {
        isHoliday: day.isHoliday || false,
        holidayTitle: day.holidayTitle || day.holidayName || '',
        isRestDay: day.isRestDay || false,
        hasShift: day.hasShift || false,
        shiftTitle: day.shiftTitle || '',
        hasApplications: dateApps.length > 0
    };
    
    dayModalData.value = {
        date: date,
        dateString: dateString,
        details: details,
        applications: dateApps
    };
    
    showDayModal.value = true;
};

const handleMonthChange = (newMonth) => {
    currentDate.value = newMonth;
};

const goToToday = () => {
    currentDate.value = new Date();
    if (calendarRef.value) {
        calendarRef.value.gotoMonth(new Date());
    }
    toast.info('Jumped to today', { timeout: 2000 });
};

const toggleViewMode = () => {
    viewMode.value = viewMode.value === 'month' ? 'agenda' : 'month';
};

const filterByType = (type) => {
    activeFilter.value = type;
    toast.info(`Showing ${type === 'all' ? 'all events' : type + 's'}`, { timeout: 2000 });
};

const viewEventDetails = (event) => {
    toast.info(`Viewing: ${event.title}`, { timeout: 2000 });
    // TODO: Implement event detail view
};

// DateDetailsModal event handlers
const viewApplicationFromDetails = (app) => {
    showDateDetailsModal.value = false;
    setTimeout(() => {
        if (viewApplication) {
            viewApplication(app);
        }
    }, 200);
};

// CalendarDayModal event handlers
const viewApplicationFromModal = (app) => {
    showDayModal.value = false;
    setTimeout(() => {
        if (viewApplication) {
            viewApplication(app);
        }
    }, 200);
};

// Lifecycle
onMounted(() => {
    currentDate.value = new Date();
});

// Expose calendar ref
defineExpose({
    calendarRef
});
</script>
