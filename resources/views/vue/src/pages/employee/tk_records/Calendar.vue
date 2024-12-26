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

// Store the calendar events
const calendarEvents = ref([]);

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
});
</script>

<template>
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item"><a href="#">Timekeeping Records</a></li>
                <li class="breadcrumb-item active" aria-current="page">Calendar</li>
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