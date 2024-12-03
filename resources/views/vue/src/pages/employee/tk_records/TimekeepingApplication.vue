<style>
    @import '/public/assets/css/employee/tkapp.css';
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
            <div class="col-xl-3 mb-3 order-2 order-md-1">
                <div class="card mb-3 d-none d-md-block">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <a v-for="(event, index) in externalEvents" :key="index" :class="[event.class,{ active: selectedApplication === event.params }]" data-bs-toggle="pill" role="tab" @click="selectApplication(event.params)">
                                <span :class="event.icon"></span>
                                {{ event.text }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <p class="fw-medium mb-2" style="font-size: 13px;">Cutoff Period 12-01-2024 - 12-31-2024</p>
                        </div>
                        <div class="calendar_plan">
                            <div class="cl_plan">
                                <div class="cl_title">Today</div>
                                <div class="cl_copy">{{ currentDate }}</div>
                                <p class="fw-medium mt-3">On duty</p>
                            </div>
                        </div>
                        <div class="calendar_events">
                            <p class="ce_title">Applications Status</p>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Change Shift <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Attendance Adjustment <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Overtime <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                            <div class="event_item">
                                <div class="ei_Dot dot_active"></div>
                                <div class="ei_Title">Official Business Trip <span class="badge bg-secondary fw-bolder ms-auto">4</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9 mb-3 order-1 order-md-2">
                <div class="card">
                    <Loading :isVisible="isLoading" />
                    <div class="card-body d-flex flex-column">
                        <div class="d-md-none d-flex justify-content-end">
                            <div class="dropdown">
                                <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg mdi mdi-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton2" style="min-width: 290px;z-index: 900;">
                                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <a v-for="(event, index) in externalEvents" 
                                        :key="index" 
                                        :class="[event.class, { active: selectedApplication === event.params }]" 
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

                        <!-- Full Calendar -->
                        <FullCalendar :options="calendarOptions" />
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
    { id:'1', text: "Show All Application", class: 'app_event cursor-pointer nav-link all-tab', icon: 'icon-sm mdi mdi-application-cog'},
    { id:'2', text: "Change Shift (CS)", class: 'app_event cursor-pointer nav-link cs-tab', params: 'cs', icon: 'icon-lg mdi mdi-account-sync'},
    { id:'3', text: "Attendance Adjustment (AA)", class: 'app_event cursor-pointer nav-link aa-tab', params: 'aa', icon: 'icon-lg mdi mdi-account-check'},
    { id:'4', text: "Overtime (OT)", class: 'app_event cursor-pointer nav-link ot-tab', params: 'ot', icon: 'icon-sm mdi mdi-clock-plus'},
    { id:'5', text: "Office Business Trip (OBT)", class: 'app_event cursor-pointer nav-link obt-tab', params: 'obt', icon: 'icon-sm mdi mdi-airplane-clock'},
]);

const currentDate = ref(formatCurrentDate());

function formatCurrentDate() {
    const date = new Date();

    const day = date.getDate();
    const month = date.toLocaleString('default', { month: 'long' });
    const year = date.getFullYear();

    const ordinalSuffix = (day) => {
        if (day > 3 && day < 21) return 'th';
        switch (day % 10) {
            case 1: return 'st';
            case 2: return 'nd';
            case 3: return 'rd';
            default: return 'th';
        }
    };

    return `${day}${ordinalSuffix(day)} ${month} ${year}`;
}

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
    console.log();
    if(!selectedApplication.value){
        alert('Invalid application type');
        return;
    }
    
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