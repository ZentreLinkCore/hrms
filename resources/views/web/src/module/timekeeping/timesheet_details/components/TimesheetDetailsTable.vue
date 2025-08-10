<template>
    <table class="table table-sm mb-0 fs-10">
        <thead class="bg-body-tertiary">
            <tr>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Entry Date</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Shift</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Time In</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Time Out</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Shift Hours <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Actual Hours <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Excess <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Late <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Undertime <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">NP <br> (hrs/min)</th>
                <th class="align-middle text-center text-800 sort align-middle ps-2">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(entry, index) in props.timeSheet.timesheets" :key="index">
                <td class="mb-0 text-700">{{ entry.day }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.shift }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.timein ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.timeout ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.whrs?.hrs ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.acthrs?.hrs ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.excess?.hrs ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.late?.hrs ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.ut?.hrs ?? '-' }}</td>
                <td class="mb-0 text-700 text-center">{{ entry.np?.hrs ?? '-' }}</td>
                <td
                    class="mb-0 text-center"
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
    }
});
</script>