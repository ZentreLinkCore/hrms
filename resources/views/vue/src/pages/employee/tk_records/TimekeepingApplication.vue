<style>
    .nav-link.cs-tab.active {
        background-color: rgb(253, 126, 20);
    }

    .nav-link.aa-tab.active {
        background-color: rgb(40,167,69);
    }

    .nav-link.ot-tab.active {
        background-color: rgb(183,127,221);
    }

    .nav-link.obt-tab.active {        
        background-color: rgb(0, 204, 204);
    }
    
    .nav-link.all-tab:hover {
        background-color: var(--bs-nav-pills-link-active-bg);;
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    
    .nav-link.cs-tab:hover {
        background-color: rgb(253, 126, 20);
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.aa-tab:hover {
        background-color: rgb(40,167,69);
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.ot-tab:hover {
        background-color: rgb(183,127,221);
        color: var(--bs-nav-pills-link-active-color) !important;
    }
    .nav-link.obt-tab:hover {
        background-color: rgb(0, 204, 204);
        color: var(--bs-nav-pills-link-active-color) !important;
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
            <!-- Draggable Events -->
            <div class="col-xl-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div class="row">
                            <div class="col-12">
                                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <a v-for="(event, index) in externalEvents" 
                                        :key="index" 
                                        :class="[event.class,{ active: selectedApplication === event.params }]"
                                        data-bs-toggle="pill" 
                                        role="tab" 
                                        @click="selectApplication(event.params)">
                                        {{ event.text }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9">
                <div class="card">
                    <Loading :isVisible="isLoading"/>
                    <div class="card-body">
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
    { text: "Show All Application", class: 'cursor-pointer nav-link all-tab' },
    { text: "Change Shift (CS)", class: 'cursor-pointer nav-link cs-tab', params: 'cs' },
    { text: "Attendance Adjustment (AA)", class: 'cursor-pointer nav-link aa-tab', params: 'aa' },
    { text: "Overtime (OT)", class: 'cursor-pointer nav-link ot-tab', params: 'ot' },
    { text: "Office Business Trip (OBT)", class: 'cursor-pointer nav-link obt-tab', params: 'obt' },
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