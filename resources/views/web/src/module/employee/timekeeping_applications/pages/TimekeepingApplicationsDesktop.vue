<style lang="scss">
@use '/public/assets/scss/employee/tkapp.scss';
</style>

<template>
    <div class="page-content">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-xl-3 mb-3 order-2 order-md-1 pe-xl-0">
                <div class="card fs-10">
                    <div class="row">
                        <!-- Cutoff Period -->
                        <div class="col-md-12">
                            <div class="card-body pb-0">
                                <div class="form-group">
                                    <div class="calendar_plan">
                                        <div class="cl_plan">
                                            <div class="cl_title">Cutoff Period</div>
                                            <div class="cl_copy">{{ formattedPeriod }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <!-- Upcoming Holidays -->
                        <div class="col-md-12">
                            <simplebar class="card-body pt-0" style="max-height: calc(30vh); overflow: auto;">
                                <div class="form-group">
                                    <h6>Upcoming Holiday</h6>
                                    <div class="row">
                                        <div class="col-md-12 h-100" v-for="(holiday, index) in scheduleData.holidays" :key="index">
                                            <div class="d-flex btn-reveal-trigger">
                                                <div class="calendar">
                                                    <span class="calendar-month">{{ holiday.monthname }}</span>
                                                    <span class="calendar-day">{{ holiday.day }}</span>
                                                </div>
                                                <div class="flex-1 position-relative ps-3">
                                                    <h6 class="fs-9 mb-0">
                                                        <a href="#">{{ holiday.title }}</a>
                                                    </h6>
                                                    <p class="text-1000 mb-0">Day: {{ holiday.dayname }}</p>
                                                    <p class="text-1000 mb-0">Type: {{ holiday.type }}</p>
                                                    <div v-if="index !== scheduleData.holidays.length - 1" class="border-bottom border-dashed my-3"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </simplebar>
                        </div>

                        <!-- Application Status & Leave Credits -->
                        <div class="col-md-12">
                            <div class="card-body pt-0">
                                <hr>
                                <!-- Application Status Accordion -->
                                <div class="form-group mb-2">
                                    <h6>Applications Status</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionApplication">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" 
                                            v-for="(status, index) in scheduleData.appStatus" :key="index">
                                            <div class="accordion-item border-0">
                                                <div class="card-header p-0" :id="`AppHeading${index}`">
                                                    <button class="accordion-button btn btn-link text-decoration-none d-block w-100 py-2 px-3 collapsed border-0 text-start rounded-0 shadow-none border-bottom" 
                                                        data-bs-toggle="collapse" 
                                                        :data-bs-target="`#collapseLeaveAccordion${index}`" 
                                                        aria-expanded="false" 
                                                        :aria-controls="`collapseLeaveAccordion${index}`">
                                                        <span class="fas fa-caret-right accordion-icon me-3" data-fa-transform="shrink-2"></span>
                                                        <span class="fw-medium font-sans-serif text-900">{{ status.text }}</span>
                                                    </button>
                                                </div>
                                                <div class="accordion-collapse collapse" 
                                                    :id="`collapseLeaveAccordion${index}`" 
                                                    :aria-labelledby="`AppHeading${index}`" 
                                                    data-parent="#accordionApplication">
                                                    <div class="accordion-body p-0">
                                                        <div class="card-body pt-2">
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Pending</span>
                                                                <span class="badge bg-warning fw-bolder">{{ status.pending }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Approved</span>
                                                                <span class="badge bg-success fw-bolder">{{ status.approved }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                                <span>Declined</span>
                                                                <span class="badge bg-danger fw-bolder">{{ status.declined }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Total</span>
                                                                <span class="badge bg-secondary fw-bolder">{{ status.total }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <!-- Leave Credits Accordion -->
                                <div class="form-group mb-2">
                                    <h6>Available Leaves</h6>
                                    <div class="accordion border rounded overflow-hidden" id="accordionLeave">
                                        <div class="card shadow-none rounded-bottom-0 border-bottom" 
                                            v-for="(credit, index) in scheduleData.leaveCredits.data" :key="index">
                                            <div class="accordion-item border-0">
                                                <div class="card-header p-0" :id="`LeaveHeading${index}`">
                                                    <button class="accordion-button btn btn-link text-decoration-none d-block w-100 py-2 px-3 collapsed border-0 text-start rounded-0 shadow-none border-bottom" 
                                                        data-bs-toggle="collapse" 
                                                        :data-bs-target="`#collapseAppAccordion${index}`" 
                                                        aria-expanded="false" 
                                                        :aria-controls="`collapseAppAccordion${index}`">
                                                        <span class="fas fa-caret-right accordion-icon me-3" data-fa-transform="shrink-2"></span>
                                                        <span class="fw-medium font-sans-serif text-900">{{ credit.leavetype }}</span>
                                                    </button>
                                                </div>
                                                <div class="accordion-collapse collapse" 
                                                    :id="`collapseAppAccordion${index}`" 
                                                    :aria-labelledby="`LeaveHeading${index}`" 
                                                    data-parent="#accordionLeave">
                                                    <div class="accordion-body p-0">
                                                        <div class="card-body pt-2">
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Pending for Approval</span>
                                                                <span class="badge bg-warning fw-bolder">{{ credit.pending }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Used Leaves</span>
                                                                <span class="badge bg-success fw-bolder">{{ credit.used }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #e9ecef;">
                                                                <span>Leave Balanced</span>
                                                                <span class="badge bg-primary fw-bolder">{{ credit.balance }}</span>
                                                            </div>
                                                            <div class="leave_item d-flex justify-content-between align-items-center py-2">
                                                                <span>Total</span>
                                                                <span class="badge bg-secondary fw-bolder">{{ credit.entitle }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="sticky-sidebar">
                    <CalendarComponent
                        ref="calendarRef"
                        calendar-id="appCalendar"
                        :loading="isLoading"
                        :event-sources="eventSources || []"
                        :height="800"
                        :day-max-events="3"
                        :editable="true"
                        :selectable="true"
                        :droppable="true"
                        :date-validator="dateValidator"
                        :event-content-renderer="eventContentRenderer"
                        @date-select="handleDateSelect"
                        @event-click="handleEventClick"
                        @event-drop="handleEventDrop"
                    />
                </div>
            </div>
        </div>

        <!-- Desktop: Regular Modal -->
        <ApplicationModal 
            v-model:show="store.showApplicationModal.value" 
            :is-loading="store.isLoading.value"
            :app-view="store.appview.value" 
            :period="formattedPeriod" 
            :cutoff-period="scheduleData.cutoffPeriod"
            :selected-date="store.selectedDate.value"
            :selected-file="selectedFile"
            :option="scheduleData.options"
            :new-request-form="store.showNewRequestForm.value"
            :app-details="store.appDetails.value"
            :event-details="store.eventDetails.value"
            :tab="currentTab"
            :current-text="store.currentText.value"
            :available-leaves="store.availableLeaves.value"
            :leaves-credit="store.appleaves.value"
            :leave-info="leaveInfo"
            :disable-date="handleDisableDate"
            @refresh-schedule="loadSchedule"
            @add-new-request="handleAddNewRequest"
            @back-to-list="handleBackToList"
            @application-selected="handleAppSelected"
            @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab"
            @page-changed="handlePageChanged"
            @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload"
        />
    </div>
</template>

<script setup>
import { inject } from "vue";
import simplebar from 'simplebar-vue';

// Components
import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import ApplicationModal from '../components/modals/ApplicationModal.vue';

// Inject shared state and methods from parent
const {
    store,
    scheduleData,
    eventSources,
    calendarRef,
    currentTab,
    isLoading,
    selectedFile,
    leaveInfo,
    formattedPeriod,
    dateValidator,
    loadSchedule,
    handleDateSelect,
    handleEventClick,
    handleEventDrop,
    handleAddNewRequest,
    handleBackToList,
    handleAppSelected,
    handleCancelApplication,
    handleChangeTab,
    handlePageChanged,
    handleLeaveSelected,
    handleDisableDate,
    handleFileUpload,
    eventContentRenderer
} = inject('timekeepingApp');
</script>
