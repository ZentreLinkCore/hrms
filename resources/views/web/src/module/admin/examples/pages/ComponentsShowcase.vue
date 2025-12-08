<template>
  <div class="page-content">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
      <div>
        <h4 class="mb-3 mb-md-0">Component Examples</h4>
        <p class="text-muted">Testing and demonstration area for reusable components (Admin/Developer Access Only)</p>
      </div>
      <div class="d-flex align-items-center">
        <span class="badge bg-warning fs-10">Admin Only</span>
      </div>
    </div>

    <!-- Component Showcase -->
    <div class="row">
      <!-- Calendar Component API Documentation -->
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="mb-1"><i class="fas fa-calendar-alt me-2 text-primary"></i>Calendar Component API</h5>
                <p class="mb-0 text-muted">Complete reference for the global CalendarComponent.vue</p>
              </div>
              <div>
                <router-link 
                  to="/admin/examples/calendar" 
                  class="btn btn-falcon-primary btn-sm"
                >
                  <i class="fas fa-play me-1"></i>
                  Live Demo
                </router-link>
              </div>
            </div>
          </div>
          <div class="card-body">
            <!-- Props Documentation -->
            <div class="row mb-4">
              <div class="col-12">
                <h6 class="text-primary mb-3"><i class="fas fa-cog me-2"></i>Props</h6>
                <div class="table-responsive">
                  <table class="table table-sm table-hover">
                    <thead class="table-light">
                      <tr>
                        <th>Prop</th>
                        <th>Type</th>
                        <th>Default</th>
                        <th>Description</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Calendar Configuration -->
                      <tr class="table-warning">
                        <td colspan="4"><strong>Calendar Configuration</strong></td>
                      </tr>
                      <tr>
                        <td><code>initialView</code></td>
                        <td>String</td>
                        <td>'dayGridMonth'</td>
                        <td>Starting calendar view</td>
                      </tr>
                      <tr>
                        <td><code>height</code></td>
                        <td>Number</td>
                        <td>800</td>
                        <td>Calendar height in pixels</td>
                      </tr>
                      <tr>
                        <td><code>calendarId</code></td>
                        <td>String</td>
                        <td>'calendar'</td>
                        <td>Unique identifier</td>
                      </tr>
                      
                      <!-- Events and Data -->
                      <tr class="table-info">
                        <td colspan="4"><strong>Events and Data</strong></td>
                      </tr>
                      <tr>
                        <td><code>events</code></td>
                        <td>Array</td>
                        <td>[]</td>
                        <td>Array of calendar events</td>
                      </tr>
                      <tr>
                        <td><code>eventSources</code></td>
                        <td>Array</td>
                        <td>[]</td>
                        <td>Dynamic event sources</td>
                      </tr>
                      
                      <!-- Interaction -->
                      <tr class="table-success">
                        <td colspan="4"><strong>Interaction</strong></td>
                      </tr>
                      <tr>
                        <td><code>editable</code></td>
                        <td>Boolean</td>
                        <td>true</td>
                        <td>Allow event editing</td>
                      </tr>
                      <tr>
                        <td><code>selectable</code></td>
                        <td>Boolean</td>
                        <td>true</td>
                        <td>Allow date/time selection</td>
                      </tr>
                      <tr>
                        <td><code>droppable</code></td>
                        <td>Boolean</td>
                        <td>false</td>
                        <td>Allow external drag & drop</td>
                      </tr>
                      
                      <!-- Display Options -->
                      <tr class="table-secondary">
                        <td colspan="4"><strong>Display Options</strong></td>
                      </tr>
                      <tr>
                        <td><code>dayMaxEvents</code></td>
                        <td>Number</td>
                        <td>3</td>
                        <td>Max events shown per day</td>
                      </tr>
                      <tr>
                        <td><code>showViewSelector</code></td>
                        <td>Boolean</td>
                        <td>true</td>
                        <td>Show/hide view dropdown</td>
                      </tr>
                      <tr>
                        <td><code>availableViews</code></td>
                        <td>Array</td>
                        <td>See docs</td>
                        <td>Available calendar views</td>
                      </tr>
                      <tr>
                        <td><code>loading</code></td>
                        <td>Boolean</td>
                        <td>false</td>
                        <td>Show loading spinner</td>
                      </tr>
                      
                      <!-- Advanced -->
                      <tr class="table-danger">
                        <td colspan="4"><strong>Advanced Options</strong></td>
                      </tr>
                      <tr>
                        <td><code>customOptions</code></td>
                        <td>Object</td>
                        <td>{}</td>
                        <td>Additional FullCalendar options</td>
                      </tr>
                      <tr>
                        <td><code>dateValidator</code></td>
                        <td>Function</td>
                        <td>null</td>
                        <td>Custom date validation</td>
                      </tr>
                      <tr>
                        <td><code>eventContentRenderer</code></td>
                        <td>Function</td>
                        <td>null</td>
                        <td>Custom event content</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Events Documentation -->
            <div class="row mb-4">
              <div class="col-12">
                <h6 class="text-success mb-3"><i class="fas fa-bolt me-2"></i>Events Emitted</h6>
                <div class="row">
                  <div class="col-md-6">
                    <div class="list-group list-group-flush">
                      <div class="list-group-item">
                        <strong>@date-select</strong>
                        <small class="text-muted d-block">When user selects date(s)</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@event-click</strong>
                        <small class="text-muted d-block">When user clicks an event</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@event-drop</strong>
                        <small class="text-muted d-block">When event is dragged/dropped</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@event-resize</strong>
                        <small class="text-muted d-block">When event is resized</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="list-group list-group-flush">
                      <div class="list-group-item">
                        <strong>@dates-set</strong>
                        <small class="text-muted d-block">When calendar dates change</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@prev</strong>
                        <small class="text-muted d-block">Previous button clicked</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@next</strong>
                        <small class="text-muted d-block">Next button clicked</small>
                      </div>
                      <div class="list-group-item">
                        <strong>@view-change</strong>
                        <small class="text-muted d-block">Calendar view changes</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Exposed Methods Documentation -->
            <div class="row mb-4">
              <div class="col-12">
                <h6 class="text-warning mb-3"><i class="fas fa-tools me-2"></i>Exposed Methods (via template ref)</h6>
                <div class="row">
                  <div class="col-md-6">
                    <div class="list-group list-group-flush">
                      <div class="list-group-item">
                        <strong>getApi()</strong>
                        <small class="text-muted d-block">Get FullCalendar API instance</small>
                      </div>
                      <div class="list-group-item">
                        <strong>refetch()</strong>
                        <small class="text-muted d-block">Refresh calendar data</small>
                      </div>
                      <div class="list-group-item">
                        <strong>addEvent(event)</strong>
                        <small class="text-muted d-block">Add new event</small>
                      </div>
                      <div class="list-group-item">
                        <strong>removeEvent(eventId)</strong>
                        <small class="text-muted d-block">Remove event by ID</small>
                      </div>
                      <div class="list-group-item">
                        <strong>updateEvent(eventId, updates)</strong>
                        <small class="text-muted d-block">Update existing event</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="list-group list-group-flush">
                      <div class="list-group-item">
                        <strong>gotoDate(date)</strong>
                        <small class="text-muted d-block">Navigate to specific date</small>
                      </div>
                      <div class="list-group-item">
                        <strong>changeView(viewName)</strong>
                        <small class="text-muted d-block">Change calendar view</small>
                      </div>
                      <div class="list-group-item">
                        <strong>prev()</strong>
                        <small class="text-muted d-block">Go to previous period</small>
                      </div>
                      <div class="list-group-item">
                        <strong>next()</strong>
                        <small class="text-muted d-block">Go to next period</small>
                      </div>
                      <div class="list-group-item">
                        <strong>today()</strong>
                        <small class="text-muted d-block">Go to today</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Usage Example -->
            <div class="row">
              <div class="col-12">
                <h6 class="text-info mb-3"><i class="fas fa-code me-2"></i>Usage Example</h6>
                <pre class="bg-light p-3 rounded"><code>&lt;template&gt;
  &lt;CalendarComponent
    ref="calendarRef"
    :initial-view="'timeGridWeek'"
    :events="myEvents"
    :loading="isLoading"
    :editable="true"
    :selectable="true"
    :day-max-events="5"
    @event-click="handleEventClick"
    @date-select="handleDateSelect"
    @view-change="handleViewChange"
  /&gt;
&lt;/template&gt;

&lt;script setup&gt;
import { ref } from 'vue'
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue'

const calendarRef = ref(null)
const myEvents = ref([])
const isLoading = ref(false)

const handleEventClick = (info) => {
  console.log('Event clicked:', info.event)
}

const handleDateSelect = (selectInfo) => {
  console.log('Date selected:', selectInfo)
}

// Using exposed methods
const addNewEvent = () => {
  calendarRef.value.addEvent({
    title: 'New Event',
    start: new Date(),
    end: new Date(Date.now() + 3600000)
  })
}
&lt;/script&gt;</code></pre>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Calendar Component Example -->
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="mb-1">Global Calendar Component</h5>
                <p class="mb-0 text-muted">Reusable calendar component with FullCalendar integration</p>
              </div>
              <div>
                <router-link 
                  to="/admin/examples/calendar" 
                  class="btn btn-falcon-primary btn-sm"
                >
                  <i class="fas fa-external-link-alt me-1"></i>
                  Full Demo
                </router-link>
              </div>
            </div>
          </div>
          <div class="card-body">
            <!-- Mini Calendar Preview -->
            <div class="row">
              <div class="col-lg-6">
                <h6>Features:</h6>
                <ul class="list-unstyled">
                  <li><i class="fas fa-check text-success me-2"></i>Multiple view types (Month, Week, Day, List)</li>
                  <li><i class="fas fa-check text-success me-2"></i>Event management (Add, Edit, Delete)</li>
                  <li><i class="fas fa-check text-success me-2"></i>Date validation and restrictions</li>
                  <li><i class="fas fa-check text-success me-2"></i>Custom event rendering</li>
                  <li><i class="fas fa-check text-success me-2"></i>Loading states and error handling</li>
                  <li><i class="fas fa-check text-success me-2"></i>Responsive design</li>
                </ul>
              </div>
              <div class="col-lg-6">
                <h6>Usage Example:</h6>
                <pre class="bg-light p-3 rounded"><code>&lt;CalendarComponent
  :events="myEvents"
  :selectable="true"
  @date-select="onDateSelect"
  @event-click="onEventClick"
/&gt;</code></pre>
              </div>
            </div>
            
            <!-- Mini Calendar -->
            <div class="mt-3">
              <h6>Mini Preview:</h6>
              <div style="height: 300px; overflow: hidden;">
                <CalendarComponent
                  ref="miniCalendarRef"
                  calendar-id="miniCalendar"
                  :loading="false"
                  :events="sampleEvents"
                  :height="280"
                  :day-max-events="2"
                  :selectable="false"
                  :editable="false"
                  :show-view-selector="false"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Future Components Placeholder -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-1">Future Components</h5>
            <p class="mb-0 text-muted">Additional reusable components coming soon</p>
          </div>
          <div class="card-body">
            <div class="list-group list-group-flush">
              <div class="list-group-item d-flex justify-content-between align-items-center">
                Data Table Component
                <span class="badge bg-secondary">Planned</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                Form Builder
                <span class="badge bg-secondary">Planned</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                Chart Components
                <span class="badge bg-secondary">Planned</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                File Upload Component
                <span class="badge bg-secondary">Planned</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Documentation Links -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-1">Documentation</h5>
            <p class="mb-0 text-muted">Component documentation and guides</p>
          </div>
          <div class="card-body">
            <div class="list-group list-group-flush">
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-book me-2 text-primary"></i>
                Calendar Component API
                <small class="text-muted d-block">Props, events, and methods</small>
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-code me-2 text-success"></i>
                useCalendar Composable
                <small class="text-muted d-block">State management guide</small>
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-palette me-2 text-warning"></i>
                Styling Guide
                <small class="text-muted d-block">Customization and theming</small>
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-lightbulb me-2 text-info"></i>
                Best Practices
                <small class="text-muted d-block">Implementation guidelines</small>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Component Stats -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="row text-center">
              <div class="col-md-3">
                <div class="d-flex flex-column">
                  <span class="fs-2 fw-bold text-primary">1</span>
                  <span class="text-muted">Components</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex flex-column">
                  <span class="fs-2 fw-bold text-success">2</span>
                  <span class="text-muted">Active Implementations</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex flex-column">
                  <span class="fs-2 fw-bold text-warning">1</span>
                  <span class="text-muted">Composables</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex flex-column">
                  <span class="fs-2 fw-bold text-info">20+</span>
                  <span class="text-muted">Configuration Options</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue'

const miniCalendarRef = ref(null)

// Sample events for mini preview
const sampleEvents = ref([
  {
    id: '1',
    title: 'Team Meeting',
    start: new Date().toISOString().split('T')[0] + 'T10:00:00',
    backgroundColor: '#007bff'
  },
  {
    id: '2',
    title: 'Project Review',
    start: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString().split('T')[0] + 'T14:00:00',
    backgroundColor: '#28a745'
  }
])

onMounted(() => {
  // Any initialization if needed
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
.grid-margin {
  margin-bottom: 1.5rem;
}

.card {
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
  border: 1px solid rgba(0, 0, 0, 0.125);
}

pre {
  font-size: 0.875rem;
  margin: 0;
}

.list-group-item-action {
  text-decoration: none;
  color: inherit;
  
  &:hover {
    background-color: rgba(0, 123, 255, 0.1);
  }
}

.badge {
  font-size: 0.75rem;
}

.fs-2 {
  font-size: 2rem !important;
}
</style>