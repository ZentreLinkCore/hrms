import { ref, computed } from 'vue'

/**
 * Calendar Composable
 * Provides reusable calendar state and methods
 */
export function useCalendar() {
  // State
  const calendarEvents = ref([])
  const eventSources = ref([])
  const loading = ref(false)
  const selectedDate = ref({
    startDate: null,
    endDate: null
  })

  // Calendar configuration
  const defaultCalendarOptions = {
    editable: true,
    selectable: true,
    droppable: false,
    height: 800,
    dayMaxEvents: 3,
    initialView: 'dayGridMonth'
  }

  // Common view configurations
  const calendarViews = [
    { value: 'dayGridMonth', text: 'Month View' },
    { value: 'timeGridWeek', text: 'Week View' },
    { value: 'timeGridDay', text: 'Day View' },
    { value: 'listWeek', text: 'List View' },
    { value: 'listYear', text: 'Year View' }
  ]

  // Methods
  const setEvents = (events) => {
    calendarEvents.value = events
  }

  const addEvent = (event) => {
    calendarEvents.value.push(event)
  }

  const removeEvent = (eventId) => {
    const index = calendarEvents.value.findIndex(event => event.id === eventId)
    if (index > -1) {
      calendarEvents.value.splice(index, 1)
    }
  }

  const updateEvent = (eventId, updates) => {
    const index = calendarEvents.value.findIndex(event => event.id === eventId)
    if (index > -1) {
      calendarEvents.value[index] = { ...calendarEvents.value[index], ...updates }
    }
  }

  const setEventSources = (sources) => {
    eventSources.value = sources
  }

  const addEventSource = (source) => {
    eventSources.value.push(source)
  }

  const removeEventSource = (sourceIndex) => {
    if (sourceIndex >= 0 && sourceIndex < eventSources.value.length) {
      eventSources.value.splice(sourceIndex, 1)
    }
  }

  const clearEvents = () => {
    calendarEvents.value = []
    eventSources.value = []
  }

  const setSelectedDate = (start, end = null) => {
    selectedDate.value = {
      startDate: start,
      endDate: end || start
    }
  }

  const clearSelectedDate = () => {
    selectedDate.value = {
      startDate: null,
      endDate: null
    }
  }

  const setLoading = (state) => {
    loading.value = state
  }

  // Utility methods for date validation
  const createDateValidator = (cutoffPeriod = null, allowedDateRange = null) => {
    return (dateInfo) => {
      const selectedDate = new Date(dateInfo.startStr)
      
      // Check cutoff period if provided
      if (cutoffPeriod) {
        const cutoffStart = new Date(cutoffPeriod.period_start)
        if (selectedDate < cutoffStart && cutoffPeriod.status === 0) {
          return false
        }
      }
      
      // Check allowed date range if provided
      if (allowedDateRange) {
        const { start, end } = allowedDateRange
        if (start && selectedDate < new Date(start)) return false
        if (end && selectedDate > new Date(end)) return false
      }
      
      return true
    }
  }

  // Event content renderer for common use cases
  const createEventContentRenderer = (options = {}) => {
    return (arg) => {
      const { showIcons = true, customClass = '' } = options
      
      if (showIcons && arg.event.extendedProps && arg.event.extendedProps.icon) {
        const icon = arg.event.extendedProps.icon
        return { 
          html: `<div class="fc-event-title fc-sticky ${customClass}">${icon} ${arg.event.title}</div>` 
        }
      }
      
      return { 
        html: `<div class="fc-event-title fc-sticky ${customClass}">${arg.event.title}</div>` 
      }
    }
  }

  // Computed properties
  const hasEvents = computed(() => calendarEvents.value.length > 0 || eventSources.value.length > 0)
  
  const totalEvents = computed(() => {
    let count = calendarEvents.value.length
    eventSources.value.forEach(source => {
      if (source.events && Array.isArray(source.events)) {
        count += source.events.length
      }
    })
    return count
  })

  return {
    // State
    calendarEvents,
    eventSources,
    loading,
    selectedDate,
    
    // Configuration
    defaultCalendarOptions,
    calendarViews,
    
    // Methods
    setEvents,
    addEvent,
    removeEvent,
    updateEvent,
    setEventSources,
    addEventSource,
    removeEventSource,
    clearEvents,
    setSelectedDate,
    clearSelectedDate,
    setLoading,
    
    // Utilities
    createDateValidator,
    createEventContentRenderer,
    
    // Computed
    hasEvents,
    totalEvents
  }
}