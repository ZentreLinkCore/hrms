<template>
    <table class="table table-sm mb-0 fs-10">
        <thead class="bg-body-tertiary">
            <tr>
                <th class="align-middle text-800 sort align-middle text-center ps-2">Entry Date</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Shift</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Shift Hours <br> (hrs/min)</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Time In</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Time Out</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Actual Hours <br> (hrs/min)</th>
                <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle ps-2">Excess <br> (hrs/min)</th>
                <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle ps-2">Late <br> (hrs/min)</th>
                <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle ps-2">Undertime <br> (hrs/min)</th>
                <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle ps-2">NP <br> (hrs/min)</th>
                <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle ps-2">NPOT <br> (hrs/min)</th>
                <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle ps-2">Absent <br> (Days)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(entry, index) in props.timeSheet.timesheets" :key="index">
                <!-- <td class="mb-0 text-700">{{ entry.day }}</td> -->
                <td class="mb-0 text-700 text-center align-middle"> 
                    <div class="calendar">
                        <span class="calendar-month">Aug</span>
                        <span class="calendar-day">25</span>
                    </div>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.shift }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.whrs?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timein ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timeout ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.acthrs?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.excess?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.late?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.ut?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.np?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.npot?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.absent === 1 ? entry.absent : '-' }}</td>
                <td
                    class="mb-0 text-center align-middle"
                    :class="{
                        'text-success': entry.status === 'W',
                        'text-info': entry.status === 'N',
                        'text-danger': entry.status === 'A'
                    }"
                >
                    {{ entry.status }}
                </td>
            </tr>
        </tbody>
    </table>
</template> 

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
    timeSheet: {
        type: Object,
        required: true
    },
    showColumns: {
        type: Number,
        default: 1
    }
});
</script>