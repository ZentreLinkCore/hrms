<template>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Entry Date</th>
                <th>In Time</th>
                <th>Out Time</th>
                <th>Hours Worked</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(entry, index) in props.timesheetPeriod.entries" :key="index">
                <td>{{ entry.entry_date }}</td>
                <td>{{ entry.in_time }}</td>
                <td>{{ entry.out_time }}</td>
                <td>{{ entry.hours_worked }}</td>
                <td>{{ entry.status }}</td>
            </tr>
        </tbody>
    </table>
</template>

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
    timesheetPeriod: {
        type: Object,
        required: true
    }
});
</script>