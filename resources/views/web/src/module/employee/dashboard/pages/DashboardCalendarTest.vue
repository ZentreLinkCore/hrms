<template>
  <div class="page-content">
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
      <div>
        <h4 class="mb-3 mb-md-0">Dashboard - Calendar Test</h4>
      </div>
    </div>
    
    <!-- Calendar Test -->
    <div class="row">
      <div class="col-12">
        <CalendarComponent
          ref="calendarRef"
          calendar-id="testCalendar"
          :loading="false"
          :events="[]"
          :height="600"
          :selectable="true"
          @date-select="onDateSelect"
          @event-click="onEventClick"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue'
import { ref } from 'vue'

const calendarRef = ref(null)

const onDateSelect = (info) => {
  console.log('Date selected:', info)
  alert('Date selected: ' + info.startStr)
}

const onEventClick = ({ event }) => {
  console.log('Event clicked:', event)
  alert('Event clicked: ' + event.title)
}
</script>

<script>
export default {
  components: {
    CalendarComponent
  }
}
</script>