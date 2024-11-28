<style>
</style>

<template>
    <ContentHeader 
        :header="{ 
            title: 'Calendar', 
            description: 'Test description',
            bgColor: '#0000',
        }" 
    />
    <div class="page-content mt-n6">
        <!-- <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item"><a href="#">Timekeeping Records</a></li>
                <li class="breadcrumb-item active" aria-current="page">Calendar</li>
            </ol>
        </nav> -->
        <div class="card">
            <div class="card-body">
                <FullCalendar 
                    :options="calendarOptions" 
                />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import ContentHeader from '@/src/components/ContentHeader.vue';
import dayGridPlugin from '@fullcalendar/daygrid'
import interactionPlugin from '@fullcalendar/interaction'

const calendarOptions = ref({
    plugins: [ dayGridPlugin, interactionPlugin ],
    initialView: 'dayGridMonth',
    selectable: true,
    headerToolbar: {
        left: 'prev,today,next',
        center: 'title',
        right: ''
    },
});
</script>