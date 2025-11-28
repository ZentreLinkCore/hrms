<!-- Example: How to use the Global Calendar Component in another Vue file -->

<template>
  <div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
      <div class="col-12">
        <h1>My Calendar Page</h1>
        <p>This demonstrates how to use the global CalendarComponent in other files.</p>
      </div>
    </div>
    
    <!-- Calendar Section -->
    <div class="row">
      <div class="col-12">
        <CalendarComponent
          ref="myCalendarRef"
          calendar-id="myCalendar"
          :loading="isCalendarLoading"
          :events="myEvents"
          :event-sources="myEventSources"
          :height="600"
          :day-max-events="5"
          :editable="false"
          :selectable="true"
          :droppable="false"
          :show-view-selector="true"
          :available-views="customViews"
          :date-validator="myDateValidator"
          :event-content-renderer="myEventRenderer"
          @date-select="onDateSelect"
          @event-click="onEventClick"
          @prev="onPrev"
          @next="onNext"
          @today="onToday"
          @view-change="onViewChange"
        />
      </div>
    </div>
    
    <!-- Calendar Controls -->
    <div class="row mt-3">
      <div class="col-12">
        <div class="btn-group" role="group">
          <button 
            class="btn btn-primary" 
            @click="loadEvents"
            :disabled="isCalendarLoading"
          >
            Load Events
          </button>
          <button 
            class="btn btn-success" 
            @click="addSampleEvent"
          >
            Add Sample Event
          </button>
          <button 
            class="btn btn-warning" 
            @click="goToToday"
          >
            Go to Today
          </button>
          <button 
            class="btn btn-info" 
            @click="changeToWeekView"
          >
            Week View
          </button>
        </div>
      </div>
    </div>
    
    <!-- Event Details Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Event Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div v-if="selectedEvent">
              <h6>{{ selectedEvent.title }}</h6>
              <p><strong>Start:</strong> {{ formatDate(selectedEvent.start) }}</p>
              <p><strong>End:</strong> {{ formatDate(selectedEvent.end) }}</p>
              <p v-if="selectedEvent.extendedProps?.description">
                <strong>Description:</strong> {{ selectedEvent.extendedProps.description }}
              </p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Modal } from 'bootstrap'
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue'
import { useCalendar } from '@/src/composables/useCalendar.js'
import { format } from 'date-fns'

// Initialize calendar composable
const {
  calendarEvents,
  eventSources,
  setEvents,
  setEventSources,
  addEvent,
  createDateValidator,
  createEventContentRenderer
} = useCalendar()

// Component refs
const myCalendarRef = ref(null)
const eventModal = ref(null)

// Reactive data
const isCalendarLoading = ref(false)
const selectedEvent = ref(null)
const myEvents = ref([])
const myEventSources = ref([])

// Custom calendar views (optional - will use defaults if not provided)
const customViews = ref([
  { value: 'dayGridMonth', text: 'Monthly View' },
  { value: 'timeGridWeek', text: 'Weekly View' },
  { value: 'listWeek', text: 'List View' }
])

// Date validator - only allow future dates
const myDateValidator = (info) => {
  const selectedDate = new Date(info.startStr)
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  return selectedDate >= today
}

// Custom event renderer
const myEventRenderer = (arg) => {
  const eventType = arg.event.extendedProps?.type || 'default'
  const icons = {
    meeting: '<i class="fas fa-users"></i>',
    deadline: '<i class="fas fa-exclamation-triangle"></i>',
    personal: '<i class="fas fa-user"></i>',
    default: '<i class="fas fa-calendar"></i>'
  }
  
  const icon = icons[eventType] || icons.default
  return { 
    html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>` 
  }
}

// Event handlers
const onDateSelect = (info) => {
  console.log('Date selected:', info)
  
  // Example: Add a new event on date selection
  const newEvent = {
    id: Date.now().toString(),
    title: 'New Event',
    start: info.startStr,
    end: info.endStr,
    backgroundColor: '#007bff',
    extendedProps: {
      type: 'personal',
      description: 'Created by clicking on the calendar'
    }
  }
  
  addEvent(newEvent)
  myEvents.value.push(newEvent)
}

const onEventClick = ({ event }) => {
  console.log('Event clicked:', event)
  selectedEvent.value = event
  eventModal.value.show()
}

const onPrev = () => {
  console.log('Previous month/week/day')
}

const onNext = () => {
  console.log('Next month/week/day')
}

const onToday = () => {
  console.log('Today clicked')
}

const onViewChange = (view) => {
  console.log('View changed to:', view)
}

// Calendar control methods
const loadEvents = async () => {
  isCalendarLoading.value = true
  
  try {
    // Simulate API call
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    const sampleEvents = [
      {
        id: '1',
        title: 'Team Meeting',
        start: new Date().toISOString().split('T')[0] + 'T10:00:00',
        end: new Date().toISOString().split('T')[0] + 'T11:00:00',
        backgroundColor: '#28a745',
        extendedProps: {
          type: 'meeting',
          description: 'Weekly team standup meeting'
        }
      },
      {
        id: '2',
        title: 'Project Deadline',
        start: new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
        backgroundColor: '#dc3545',
        extendedProps: {
          type: 'deadline',
          description: 'Project delivery deadline'
        }
      },
      {
        id: '3',
        title: 'Personal Appointment',
        start: new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).toISOString().split('T')[0] + 'T14:00:00',
        end: new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).toISOString().split('T')[0] + 'T15:30:00',
        backgroundColor: '#6f42c1',
        extendedProps: {
          type: 'personal',
          description: 'Doctor appointment'
        }
      }
    ]
    
    setEvents(sampleEvents)
    myEvents.value = sampleEvents
  } catch (error) {
    console.error('Error loading events:', error)
  } finally {
    isCalendarLoading.value = false
  }
}

const addSampleEvent = () => {
  const newEvent = {
    id: Date.now().toString(),
    title: `Random Event ${Math.floor(Math.random() * 100)}`,
    start: new Date(Date.now() + Math.random() * 14 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
    backgroundColor: `#${Math.floor(Math.random()*16777215).toString(16)}`,
    extendedProps: {
      type: 'personal',
      description: 'Randomly generated event'
    }
  }
  
  addEvent(newEvent)
  myEvents.value.push(newEvent)
}

const goToToday = () => {
  if (myCalendarRef.value) {
    myCalendarRef.value.today()
  }
}

const changeToWeekView = () => {
  if (myCalendarRef.value) {
    myCalendarRef.value.changeView('timeGridWeek')
  }
}

// Utility function
const formatDate = (date) => {
  if (!date) return 'N/A'
  return format(new Date(date), 'PPp')
}

// Lifecycle
onMounted(() => {
  eventModal.value = new Modal(document.getElementById('eventModal'))
  loadEvents() // Load initial events
})
</script>

<script>
export default {
  components: {
    CalendarComponent
  }
}
</script>

<style lang="scss" scoped>
.container-fluid {
  padding: 1rem;
}

.btn-group .btn {
  margin-right: 0.5rem;
}

.modal-body {
  h6 {
    color: #495057;
    margin-bottom: 1rem;
  }
  
  p {
    margin-bottom: 0.5rem;
    
    strong {
      color: #212529;
    }
  }
}
</style>