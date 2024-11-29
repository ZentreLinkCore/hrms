<script setup>
import { ref, onMounted } from "vue";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import listPlugin from "@fullcalendar/list";
import interactionPlugin, { Draggable } from "@fullcalendar/interaction";

const externalEvents = ref([
    { title: "Birth Day", duration: "01:00" },
    { title: "New Project", duration: "02:00" },
    { title: "Anniversary", duration: "03:00" },
    { title: "Client Meeting", duration: "01:30" },
    { title: "Office Trip", duration: "05:00" },
]);

const calendarEvents = ref([
    {
        title: "Birthday Party",
        start: "2024-11-15",
        end: "2024-11-20",
        description: "Celebrating someone's birthday",
        backgroundColor: 'rgba(1,104,250, .15)',
        borderColor: '#0168fa'
    },
    {
        title: "Project Deadline",
        start: "2024-12-30T09:00:00",
        end: "2024-12-30T17:00:00",
        description: "Final date for project submission",
        backgroundColor: "#4CAF50", // Optional: Customize event colors
    },
    {
        title: "Client Meeting",
        start: "2024-12-22T14:00:00",
        end: "2024-12-22T16:00:00",
        description: "Discuss project progress",
        backgroundColor: "#007bff", // Optional: Customize event colors
    },
]);

const calendarOptions = ref({
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: "dayGridMonth",
    editable: true,  // Make events editable
    droppable: true,  // Allow dropping external events onto the calendar
    selectable: true,
    headerToolbar: {
        left: "prev,today,next",
        center: "title",
        right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth",
    },
    dayMaxEvents: 2,
    events: calendarEvents.value,
    eventContent(arg) {
        const icon = `<span class="mdi mdi-white-balance-sunny"></span>`;
        return {
            html: `${icon} ${arg.event.title}`,
        };
    },
    eventReceive(eventInfo) {
        calendarEvents.value.push({
            title: eventInfo.event.title,
            start: eventInfo.event.start,
        });
        console.log("Event received and added:", calendarEvents.value);
    },
});

const getShiftSchedule = async () => {
    axios.get("api/employee/shift_schedule").then((res) => {
        console.log(res);
    });
}

onMounted(() => {
    const draggableEl = document.getElementById("external-events");
    new Draggable(draggableEl, {
        itemSelector: ".fc-event",
        eventData(eventEl) {
            return {
                title: eventEl.innerText.trim(),
                duration: "01:00",
            };
        },
    });
    
    getShiftSchedule();
});
</script>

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
            <div class="col-md-3 d-none d-md-block">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title mb-4">Draggable Events</h6>
                        <div id="external-events" class="external-events">
                            <h6 class="mb-2 text-secondary">Drag Events to Calendar</h6>
                            <div
                                class="fc-event"
                                v-for="event in externalEvents"
                                :key="event.title"
                                :data-event="JSON.stringify(event)"
                            >
                                {{ event.title }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-12 col-md-9">
                <div class="card">
                    <div class="card-body">
                        <FullCalendar :options="calendarOptions" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>