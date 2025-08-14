<template>
    <simplebar style="max-height: calc(82vh); overflow: auto;">
        <table class="table table-sm mb-0 fs-10">
            <thead class="bg-body-tertiary" style="position: sticky; top: 0; z-index: 2;">
                <tr>
                    <th v-if="showColumns != 4" class="align-middle text-800 sort align-middle text-center px-1" style="width:7rem;">Entry Date</th>
                    <th v-if="showColumns != 4" class="align-middle text-center text-800 sort align-middle" style="width:9rem;">Shift</th>
                    <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle">Shift Hours <br> (hrs/min)</th>
                    <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle">Time In <br> (date/time)</th>
                    <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle">Time Out <br> (date/time)</th>
                    <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle">Actual Hours <br> (hrs/min)</th>
                    <th v-if="showColumns == 1" class="align-middle text-center text-800 sort align-middle">Excess <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">Late <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">Undertime <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">NP <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">NPOT <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">Overtime <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="align-middle text-center text-800 sort align-middle">Absent <br> (Days)</th>
                    <th v-if="showColumns == 3" class="align-middle text-center text-800 sort align-middle">Leaves</th>
                    <th v-if="showColumns == 3" class="align-middle text-center text-800 sort align-middle">Change Shift</th>
                    <th v-if="showColumns == 3" class="align-middle text-center text-800 sort align-middle">Attendance <br> Adjustment</th>
                    <th v-if="showColumns == 3" class="align-middle text-center text-800 sort align-middle">Overtime</th>
                    <th v-if="showColumns == 3" class="align-middle text-center text-800 sort align-middle">Official <br> Business Trip</th>
                    <th v-if="showColumns != 4" class="align-middle text-center text-800 sort align-middle px-1" style="width:3rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(entry, index) in props.timeSheet.timesheets" :key="index">
                    <td v-if="showColumns != 4" class="text-700 d-flex justify-content-center align-middle px-1"> 
                        <div class="calendar">
                            <span class="calendar-month">{{ entry.monthstr }}</span>
                            <span class="calendar-day">{{ entry.daynum }}</span>
                        </div>
                    </td>
                    <td v-if="showColumns != 4" class="mb-0 text-700 text-center align-middle">{{ entry.shift }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.whrs?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timein ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timeout ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.acthrs?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.excess?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.late?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.ut?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.np?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.npot?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.ot?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.absent === 1 ? entry.absent : '-' }}</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">-</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">-</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">-</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">-</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">-</td>
                    <td v-if="showColumns != 4"
                        class="mb-0 text-center align-middle px-1"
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
            <tfoot class="bg-body-tertiary" style="position: sticky; bottom: 0; z-index: 2;">
                <tr>
                    <td v-if="showColumns != 4" class="text-700 align-middle px-1"></td>
                    <td v-if="showColumns != 4" class="text-700 text-center align-middle">Total</td>
                    <template v-if="showColumns == 1">
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.reghrs }}</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.acthrs }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.excess }}</td>
                    </template>
                    <template v-if="showColumns == 2">
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.late }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.ut }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.np }}</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.overallTotal?.absent }}</td>
                    </template>
                    <template v-if="showColumns == 3">
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                        <td class="text-700 text-center align-middle">0.00</td>
                    </template>
                    <td v-if="showColumns != 4" class="text-700 text-center align-middle px-1">-</td>
                </tr>
            </tfoot>
        </table>
    </simplebar>
</template> 

<script setup>
import { defineProps } from 'vue';
import simplebar from 'simplebar-vue';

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