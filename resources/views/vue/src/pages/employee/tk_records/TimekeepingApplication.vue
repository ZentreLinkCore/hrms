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
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div>
                            <div v-for="(event, index) in externalEvents"
                                :key="event.title"
                                :class="['fc-event cursor-pointer', { active: selectedEvent === index }]"
                                @click="selectEvent(index)">
                                {{ event.title }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Select Application</h6>
                        <div>
                            <div v-for="(event, index) in externalEvents"
                                :key="event.title"
                                :class="['fc-event cursor-pointer', { active: selectedEvent === index }]"
                                @click="selectEvent(index)">
                                {{ event.title }}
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
import { ref, onMounted } from "vue";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin, { Draggable } from "@fullcalendar/interaction";

const isLoading = ref(false);

const externalEvents = ref([
    { title: "Change Shift (CS)", duration: "01:00" },
    { title: "Attendance Adjustment (AA)", duration: "02:00" },
    { title: "Overtime (OT)", duration: "03:00" },
    { title: "Office Business Trip (OBT)", duration: "05:00" },
]);

const calendarEvents = ref([]);

const getShiftSchedule = async () => {
    isLoading.value = true;
    await axios.get("api/employee/shift_schedule").then((res) => {
        calendarEvents.value = res.data;
        calendarOptions.value.events = calendarEvents.value;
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
    events: calendarEvents.value,
    // eventContent(arg) {
    //     const icon = `<span class="mdi mdi-white-balance-sunny"></span>`;
    //     return {
    //         html: `${icon} ${arg.event.title}`,
    //     };
    // },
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
        const originalStart = info.oldEvent.start;
        calendarEvents.value.push({
            title: info.event.setStart(originalStart),
            start: info.event.setDates(originalStart),
        });
    },
});

const showModal = () => {
    $('#applicationModal').modal('show');
}

onMounted(() => {
    getShiftSchedule();
});
</script>