<style>
    .app_event {
        margin-bottom: 5px;
        background: rgba(101, 113, 255, .2);
        color: var(--bs-body-color);
        font-weight: 500;
    }

    .nav-link.cs-tab.active {
        background-color: #40e0d0;
    }

    .nav-link.aa-tab.active {
        background-color: #8a2be2;
    }

    .nav-link.ot-tab.active {
        background-color: #8d6e63;
    }

    .nav-link.obt-tab.active {        
        background-color: #00bbf0;
    }
    
    .nav-link.all-tab:hover {
        background-color: var(--bs-nav-pills-link-active-bg);;
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    
    .nav-link.cs-tab:hover {
        background-color: #40e0d0;
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.aa-tab:hover {
        background-color: #8a2be2;
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.ot-tab:hover {
        background-color: #8d6e63;
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.obt-tab:hover {
        background-color: #00bbf0;
        color: var(--bs-nav-pills-link-active-color) !important;
    }

    .my-card {
        position: absolute;
        top: -20px;
        left: 50%; /* Horizontally center the card relative to the parent */
        transform: translateX(-50%); /* Adjust to center it perfectly */
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex; /* Flexbox for inner content */
        align-items: center; /* Center content vertically */
        justify-content: center; /* Center content horizontally */
        background-color: white; /* Optional: Add background for better visibility */
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2); /* Optional: Add shadow for better visualization */
    }
    .row>* {
        padding-left: 0 !important;
    }
</style>

<template>
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Application</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-xl-3 mb-3">
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <a v-for="(event, index) in externalEvents" 
                                :key="index" 
                                :class="[event.class,{ active: selectedApplication === event.params }]"
                                data-bs-toggle="pill" 
                                role="tab" 
                                @click="selectApplication(event.params)">
                                <span :class="event.icon"></span> 
                                {{ event.text }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9 mb-3">
                <div class="card">
                    <Loading :isVisible="isLoading"/>
                    <div class="card-body">
                        <FullCalendar :options="calendarOptions" />
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mt-4">
                            <div class="col-md-3 mb-4">
                                <div class="card border-info mx-sm-1 p-3">
                                    <div class="card border-info shadow text-info p-3 my-card" >
                                        <span class="mdi mdi-account-sync" aria-hidden="true"></span>
                                    </div>
                                    <div class="ms-1">
                                        <div class="text-info text-center my-3"><p>Changes Shift</p></div>
                                        <p class="text-muted fw-medium mb-2">Pending: </p>
                                        <p class="text-muted fw-medium mb-2">Approve: </p>
                                        <p class="text-muted fw-medium mb-2">Disapprove: </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card border-info mx-sm-1 p-3">
                                    <div class="card border-info shadow text-info p-3 my-card" >
                                        <span class="mdi mdi-account-sync" aria-hidden="true"></span>
                                    </div>
                                    <div class="ms-1">
                                        <div class="text-info text-center my-3"><p>Attendance Adjustment</p></div>
                                        <p class="text-muted fw-medium mb-2">Pending: </p>
                                        <p class="text-muted fw-medium mb-2">Approve: </p>
                                        <p class="text-muted fw-medium mb-2">Disapprove: </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card border-info mx-sm-1 p-3">
                                    <div class="card border-info shadow text-info p-3 my-card" >
                                        <span class="mdi mdi-account-sync" aria-hidden="true"></span>
                                    </div>
                                    <div class="ms-1">
                                        <div class="text-info text-center my-3"><p>Overtime</p></div>
                                        <p class="text-muted fw-medium mb-2">Pending: </p>
                                        <p class="text-muted fw-medium mb-2">Approve: </p>
                                        <p class="text-muted fw-medium mb-2">Disapprove: </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info mx-sm-1 p-3">
                                    <div class="card border-info shadow text-info p-3 my-card" >
                                        <span class="mdi mdi-account-sync" aria-hidden="true"></span>
                                    </div>
                                    <div class="ms-1">
                                        <div class="text-info text-center my-3"><p>Official Business Trip</p></div>
                                        <p class="text-muted fw-medium mb-2">Pending: </p>
                                        <p class="text-muted fw-medium mb-2">Approve: </p>
                                        <p class="text-muted fw-medium mb-2">Disapprove: </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="applicationModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Application</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-icon-text">
                            Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin, { Draggable } from "@fullcalendar/interaction";
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

const isLoading = ref(false);

const externalEvents = ref([
    { text: "Show All Application", class: 'app_event cursor-pointer nav-link all-tab', icon: 'icon-sm mdi mdi-application-cog'},
    { text: "Change Shift (CS)", class: 'app_event cursor-pointer nav-link cs-tab', params: 'cs', icon: 'icon-lg mdi mdi-account-sync'},
    { text: "Attendance Adjustment (AA)", class: 'app_event cursor-pointer nav-link aa-tab', params: 'aa', icon: 'icon-lg mdi mdi-account-check'},
    { text: "Overtime (OT)", class: 'app_event cursor-pointer nav-link ot-tab', params: 'ot', icon: 'icon-sm mdi mdi-clock-plus'},
    { text: "Office Business Trip (OBT)", class: 'app_event cursor-pointer nav-link obt-tab', params: 'obt', icon: 'icon-sm mdi mdi-airplane-clock'},
]);

const selectedApplication = computed(() => route.query.application)
const calendarEvents = ref([]);
const applicationEvents = ref([]);
const getShiftSchedule = async () => {
    isLoading.value = true;
    const params = {
        application: selectedApplication.value,
    }; 
    await axios.get("api/employee/shift_schedule", { params }).then((res) => {
        calendarEvents.value = res.data.schedule;
        applicationEvents.value = res.data.application;
        
        calendarOptions.value.eventSources = [
            { events: calendarEvents.value },
            { events: applicationEvents.value }
        ];
        isLoading.value = false;
    });
}

const calendarOptions = ref({
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: "dayGridMonth",
    editable: true,
    droppable: true,
    selectable: true,
    headerToolbar: {
        left: "title",
        right: "prev,today,next",
    },
    dayMaxEvents: 2,
    events: [],
    eventSources: [],
    eventOrder: (a, b) => {
        const isCalendarEventA = a.extendedProps && a.extendedProps.isApplication !== true;
        const isCalendarEventB = b.extendedProps && b.extendedProps.isApplication !== true;

        if (isCalendarEventA && !isCalendarEventB) {
            return -1;
        }

        if (!isCalendarEventA && isCalendarEventB) {
            return 1;
        }
        
        return a.start - b.start;
    },
    eventResize(info) {
        const startDate = info.event.start;
        const endDate = info.event.end;
        
        if (endDate && startDate.toDateString() !== endDate.toDateString()) {
            info.revert();
        }
    },
    eventContent(arg) {
        if (arg.event.extendedProps && arg.event.extendedProps.icon) {
            const icon = arg.event.extendedProps.icon;
            return { html: `<div class="fc-event-title fc-sticky">${icon} ${arg.event.title}</div>`};
        }
        return { html: `<div class="fc-event-title fc-sticky">${arg.event.title}</div>` };
    },
    dateClick(info) {
        showModal();
    },
    eventMouseEnter(info) {
        const tooltip = document.createElement("div");
        tooltip.id = "event-tooltip";
        tooltip.style.position = "absolute";
        tooltip.style.background = "rgba(0, 0, 0, 0.8)";
        tooltip.style.color = "#fff";
        tooltip.style.padding = "10px";
        tooltip.style.borderRadius = "8px";
        tooltip.style.fontSize = "14px";
        tooltip.style.boxShadow = "0 4px 8px rgba(0, 0, 0, 0.2)";
        tooltip.style.pointerEvents = "none";
        tooltip.style.zIndex = 1000;
        tooltip.innerHTML = `
            <div style="text-align: left;">
                <strong>${info.event.title}</strong>
                <div style="margin-top: 5px;">
                    ${info.event.extendedProps.h_flag == 1 ? `<span style="opacity: 0.8;"></span> ${info.event.extendedProps.description}<br>` : ''}
                </div>
            </div>
        `;
        document.body.appendChild(tooltip);

        const eventEl = info.el.getBoundingClientRect();
        tooltip.style.top = `${eventEl.top + window.scrollY + 20}px`;
        tooltip.style.left = `${eventEl.left + window.scrollX + 10}px`;

        info.el.addEventListener("mouseleave", () => {
            const tooltip = document.getElementById("event-tooltip");
            if (tooltip) tooltip.remove();
        });
    },
    eventReceive(eventInfo) {
        calendarEvents.value.push({
            title: eventInfo.event.title,
            start: eventInfo.event.start,
        });
    },
    eventDrop(info) {
        info.revert();
    },
});

const showModal = () => {
    $('#applicationModal').modal('show');
}

const selectApplication = async (type) => {
    await router.push({
        path: '/employee/pages/tk-record/tk-applications',
        query: { application: type }
    });
    getShiftSchedule();
}

onMounted(() => {
    getShiftSchedule();
});
</script>