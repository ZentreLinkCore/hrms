<template>
  <div class="card sticky-top">
    <div v-if="loading" class="d-flex justify-content-center align-items-center" style="height: 400px;">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
    
    <div v-else class="card-body scrollbar">
      <!-- Calendar Header -->
      <div class="row gx-0 align-items-center mb-3">
        <div class="col-auto d-flex justify-content-end order-md-1">
          <button 
            class="btn icon-item icon-item-sm shadow-none p-0 me-1" 
            type="button" 
            title="Previous" 
            @click="handlePrev"
          >
            <span class="fas fa-arrow-left"></span>
          </button>
          <button 
            class="btn icon-item icon-item-sm shadow-none p-0 me-1" 
            type="button" 
            title="Next"
            @click="handleNext"
          >
            <span class="fas fa-arrow-right"></span>
          </button>
        </div>
        
        <div class="col-auto col-md-auto order-md-2">
          <h4 class="mb-0 fs-9 fs-sm-8 fs-lg-7 calendar-title">{{ currentTitle }}</h4>
        </div>
        
        <div class="col col-md-auto d-flex justify-content-end order-md-3">
          <button 
            class="btn btn-falcon-primary btn-sm" 
            type="button" 
            @click="handleToday"
          >
            Today
          </button>
        </div>
        
        <div class="col-md-auto d-md-none">
          <hr />
        </div>
        
        <!-- View Selector Dropdown -->
        <div class="col d-flex justify-content-end order-md-2" v-if="showViewSelector">
          <div class="dropdown font-sans-serif me-md-2">
            <button 
              class="btn btn-falcon-default text-600 btn-sm dropdown-toggle dropdown-caret-none" 
              type="button" 
              id="calendar-view-selector" 
              data-bs-toggle="dropdown" 
              data-boundary="viewport"
              aria-haspopup="true" 
              aria-expanded="false"
            >
              <span>{{ currentViewText }}</span>
              <span class="fas fa-sort ms-2 fs-10"></span>
            </button>
            
            <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="calendar-view-selector">
              <a 
                v-for="view in availableViews" 
                :key="view.value"
                class="dropdown-item d-flex justify-content-between"
                :class="{ active: currentView === view.value }"
                href="#!" 
                @click.prevent="changeView(view.value)"
              >
                {{ view.text }}
                <span class="icon-check" v-if="currentView === view.value">
                  <span class="fas fa-check" data-fa-transform="down-4 shrink-4"></span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Calendar Component -->
      <FullCalendar 
        class="calendar-outline" 
        :id="calendarId"
        :options="computedCalendarOptions" 
        ref="calendarRef" 
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, nextTick } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import listPlugin from '@fullcalendar/list'
import interactionPlugin from '@fullcalendar/interaction'

// Props
const props = defineProps({
  // Calendar Configuration
  initialView: {
    type: String,
    default: 'dayGridMonth'
  },
  height: {
    type: Number,
    default: 800
  },
  calendarId: {
    type: String,
    default: 'calendar'
  },
  
  // Events and Data
  events: {
    type: Array,
    default: () => []
  },
  eventSources: {
    type: Array,
    default: () => []
  },
  
  // Interaction
  editable: {
    type: Boolean,
    default: true
  },
  selectable: {
    type: Boolean,
    default: true
  },
  droppable: {
    type: Boolean,
    default: false
  },
  
  // Display Options
  dayMaxEvents: {
    type: Number,
    default: 3
  },
  showViewSelector: {
    type: Boolean,
    default: true
  },
  availableViews: {
    type: Array,
    default: () => [
      { value: 'dayGridMonth', text: 'Month View' },
      { value: 'timeGridWeek', text: 'Week View' },
      { value: 'timeGridDay', text: 'Day View' },
      { value: 'listWeek', text: 'List View' },
      { value: 'listYear', text: 'Year View' }
    ]
  },
  
  // Loading State
  loading: {
    type: Boolean,
    default: false
  },
  
  // Custom Options
  customOptions: {
    type: Object,
    default: () => ({})
  },
  
  // Date Validation
  dateValidator: {
    type: Function,
    default: null
  },
  
  // Event Styling
  eventContentRenderer: {
    type: Function,
    default: null
  }
})

// Emits
const emit = defineEmits([
  'date-select',
  'event-click', 
  'event-drop',
  'event-resize',
  'dates-set',
  'prev',
  'next',
  'today',
  'view-change'
])

// Refs
const calendarRef = ref(null)
const currentTitle = ref('')
const currentView = ref(props.initialView)

// Computed
const currentViewText = computed(() => {
  const view = props.availableViews.find(v => v.value === currentView.value)
  return view ? view.text : 'Month View'
})

const computedCalendarOptions = computed(() => {
  const baseOptions = {
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: props.initialView,
    editable: props.editable,
    droppable: props.droppable,
    selectable: props.selectable,
    selectMirror: true,
    selectLongPressDelay: 0,
    eventLongPressDelay: 0,
    longPressDelay: 0,
    headerToolbar: false,
    height: props.height,
    dayMaxEvents: props.dayMaxEvents,
    events: props.events,
    eventSources: props.eventSources,
    stickyHeaderDates: false,
    
    // Event Handlers
    datesSet: (dateInfo) => {
      updateTitle()
      emit('dates-set', dateInfo)
    },
    
    eventOrder: (a, b) => {
      const isCalendarEventA = a.extendedProps && a.extendedProps.isApplication !== true
      const isCalendarEventB = b.extendedProps && b.extendedProps.isApplication !== true

      if (isCalendarEventA && !isCalendarEventB) {
        return -1
      }

      if (!isCalendarEventA && isCalendarEventB) {
        return 1
      }
      
      return a.start - b.start
    },
    
    eventResize: (info) => {
      const startDate = info.event.start
      const endDate = info.event.end
      
      if (endDate && startDate.toDateString() !== endDate.toDateString()) {
        info.revert()
      }
      
      emit('event-resize', info)
    },
    
    eventContent: (arg) => {
      if (props.eventContentRenderer) {
        return props.eventContentRenderer(arg)
      }
      
      if (arg.event.extendedProps && arg.event.extendedProps.icon) {
        const icon = arg.event.extendedProps.icon
        return { html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>` }
      }
      return { html: `<div class="fc-event-title fc-sticky">${arg.event.title}</div>` }
    },
    
    eventClick: (info) => {
      const popover = document.querySelector('.fc-theme-standard .fc-popover')
      if (popover) {
        popover.style.display = 'none'
      }
      
      emit('event-click', {
        event: info.event,
        jsEvent: info.jsEvent,
        view: info.view
      })
    },
    
    select: (info) => {
      // Date validation
      if (props.dateValidator && !props.dateValidator(info)) {
        return
      }
      
      emit('date-select', {
        start: info.start,
        end: info.end,
        startStr: info.startStr,
        endStr: info.endStr,
        view: info.view
      })
    },
    
    eventReceive: (eventInfo) => {
      // Handle external events being dropped
    },
    
    eventDrop: (info) => {
      emit('event-drop', info)
    }
  }
  
  // Merge with custom options
  return { ...baseOptions, ...props.customOptions }
})

// Methods
const updateTitle = () => {
  if (calendarRef.value) {
    const api = calendarRef.value.getApi()
    currentTitle.value = api.view.title
  }
}

const handlePrev = () => {
  if (calendarRef.value) {
    calendarRef.value.getApi().prev()
    emit('prev')
  }
}

const handleNext = () => {
  if (calendarRef.value) {
    calendarRef.value.getApi().next()
    emit('next')
  }
}

const handleToday = () => {
  if (calendarRef.value) {
    calendarRef.value.getApi().today()
    emit('today')
  }
}

const changeView = (viewType) => {
  if (calendarRef.value) {
    currentView.value = viewType
    calendarRef.value.getApi().changeView(viewType)
    emit('view-change', viewType)
  }
}

// Exposed methods for parent components
const getApi = () => {
  return calendarRef.value ? calendarRef.value.getApi() : null
}

const refetch = () => {
  const api = getApi()
  if (api) {
    api.refetchEvents()
  }
}

const addEvent = (eventData) => {
  const api = getApi()
  if (api) {
    return api.addEvent(eventData)
  }
}

const removeEvent = (eventId) => {
  const api = getApi()
  if (api) {
    const event = api.getEventById(eventId)
    if (event) {
      event.remove()
    }
  }
}

const updateEvent = (eventId, updates) => {
  const api = getApi()
  if (api) {
    const event = api.getEventById(eventId)
    if (event) {
      event.setProp('title', updates.title || event.title)
      event.setStart(updates.start || event.start)
      event.setEnd(updates.end || event.end)
      if (updates.extendedProps) {
        event.setExtendedProp(updates.extendedProps)
      }
    }
  }
}

const gotoDate = (date) => {
  const api = getApi()
  if (api) {
    api.gotoDate(date)
  }
}

// Watch for events changes
watch(() => props.events, () => {
  nextTick(() => {
    refetch()
  })
}, { deep: true })

watch(() => props.eventSources, () => {
  nextTick(() => {
    refetch()
  })
}, { deep: true })

// Lifecycle
onMounted(() => {
  nextTick(() => {
    updateTitle()
  })
})

// Expose methods to parent
defineExpose({
  getApi,
  refetch,
  addEvent,
  removeEvent,
  updateEvent,
  gotoDate,
  changeView,
  prev: handlePrev,
  next: handleNext,
  today: handleToday
})
</script>

<style lang="scss" scoped>
.calendar-outline {
  :deep(.fc-theme-standard .fc-popover) {
    z-index: 1060;
  }
  
  :deep(.fc-event-title) {
    font-size: 0.875rem;
    line-height: 1.2;
  }
  
  :deep(.fc-day-today) {
    background-color: rgba(78, 115, 223, 0.1) !important;
  }
  
  :deep(.fc-event) {
    border-radius: 0.25rem;
    margin: 1px;
  }
  
  :deep(.fc-button-primary) {
    background-color: #5a6c7d;
    border-color: #5a6c7d;
    
    &:hover {
      background-color: #4e5d6c;
      border-color: #4e5d6c;
    }
  }
  
  :deep(.fc-toolbar-chunk) {
    display: flex;
    align-items: center;
  }
}

.dropdown-item.active {
  background-color: #f8f9fa;
  color: #495057;
}

.icon-check {
  color: #28a745;
}

.btn-falcon-primary {
  background-color: #2c7be5;
  border-color: #2c7be5;
  color: #fff;
  
  &:hover {
    background-color: #1c6dd0;
    border-color: #1c6dd0;
  }
}

.btn-falcon-default {
  background-color: #f8f9fa;
  border-color: #dee2e6;
  color: #6c757d;
  
  &:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
  }
}
</style>
