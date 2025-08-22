<template>
    <simplebar style="max-height: calc(82vh); overflow: auto;">
        <table class="table table-sm mb-0 fs-10">
            <thead class="bg-body-tertiary" style="position: sticky; top: 0; z-index: 2;">
                <tr>
                    <th v-if="showColumns != 4" class="text-800 sort align-middle text-center px-1" style="width:7rem;">Entry Date</th>
                    <th v-if="showColumns != 4" class="text-center text-800 sort align-middle" style="width:9rem;">Shift</th>
                    <th v-if="showColumns == 1" class="text-center text-800 sort align-middle">Shift Hours <br> (hrs/min)</th>
                    <th v-if="showColumns == 1" class="text-center text-800 sort align-middle">Time In <br> (date/time)</th>
                    <th v-if="showColumns == 1" class="text-center text-800 sort align-middle">Time Out <br> (date/time)</th>
                    <th v-if="showColumns == 1" class="text-center text-800 sort align-middle">Actual Hours <br> (hrs/min)</th>
                    <th v-if="showColumns == 1" class="text-center text-800 sort align-middle">Excess <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">Late <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">Undertime <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">NP <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">NPOT <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">Overtime <br> (hrs/min)</th>
                    <th v-if="showColumns == 2" class="text-center text-800 sort align-middle">Absent <br> (Days)</th>
                    <th v-if="showColumns == 3" class="text-center text-800 sort align-middle">Leaves</th>
                    <th v-if="showColumns == 3" class="text-center text-800 sort align-middle">Change Shift</th>
                    <th v-if="showColumns == 3" class="text-center text-800 sort align-middle">Attendance <br> Adjustment</th>
                    <th v-if="showColumns == 3" class="text-center text-800 sort align-middle">Overtime</th>
                    <th v-if="showColumns == 3" class="text-center text-800 sort align-middle">Official <br> Business Trip</th>
                    <th v-if="showColumns != 4" class="text-center text-800 sort align-middle px-1" style="width:3rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(entry, index) in props.timeSheet.timesheets?.timesheet_records" :key="index">
                    <td v-if="showColumns != 4" class="text-700 d-flex justify-content-center align-middle px-1"> 
                        <div class="calendar">
                            <span class="calendar-month">{{ entry.monthstr }}</span>
                            <span class="calendar-day">{{ entry.daynum }}</span>
                        </div>
                    </td>
                    <td v-if="showColumns != 4" class="mb-0 text-700 text-center align-middle">
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.cs?.status && entry.application.cs?.status === 1">
                            <s class="text-danger small">{{ entry.shift }}</s>
                            <span>{{ entry.application.cs?.newshift_str }}</span>
                        </div>
                        <span v-else>{{ entry.shift }}</span>
                    </td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.whrs?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timein ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.timeout ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.acthrs?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.excess?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">
                        <span :class="{'text-danger': entry.late?.hrs}">{{ entry.late?.hrs ?? '-' }}</span>
                    </td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">
                        <span :class="{'text-danger': entry.ut?.hrs}">{{ entry.ut?.hrs ?? '-' }}</span>
                    </td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.np?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.npot?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.ot?.hrs ?? '-' }}</td>
                    <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">{{ entry.absent ?? '-' }}</td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">                        
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.leave">
                            <div
                                :class="{
                                    'badge badge-subtle-success rounded-pill fs-11 mb-1': entry.application.leave?.status === 1,
                                    'badge badge-subtle-danger rounded-pill fs-11 mb-1': entry.application.leave?.status === 2,
                                    'badge badge-subtle-warning rounded-pill fs-11 mb-1': entry.application.leave?.status === 0
                                }"
                                style="min-width: 80px;"
                            >
                                {{ entry.application.leave.statusStr }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <div class="text-start">
                                    <span class="text-800">{{ entry.application.leave.type }}</span>
                                </div>
                                <div class="text-start">
                                    <span class="fw-bold">Paid: </span>
                                    <span class="text-800">{{ entry.application.leave.hrs === '8' ? '1 Day' : 'Half Day' }}</span>
                                </div>
                            </div>
                        </div>
                        <div v-else>-</div>
                    </td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">                        
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.cs">
                            <div
                                :class="{
                                    'badge badge-subtle-success rounded-pill fs-11 mb-1': entry.application.cs?.status === 1,
                                    'badge badge-subtle-danger rounded-pill fs-11 mb-1': entry.application.cs?.status === 2,
                                    'badge badge-subtle-warning rounded-pill fs-11 mb-1': entry.application.cs?.status === 0
                                }"
                                style="min-width: 80px;"
                            >
                                {{ entry.application.cs.statusStr }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <span class="text-800">{{ entry.application.cs.newshift_str }}</span>
                            </div>
                        </div>
                        <div v-else>-</div>
                    </td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.aa">
                            <div
                                :class="{
                                    'badge badge-subtle-success rounded-pill fs-11 mb-1': entry.application.aa?.status === 1,
                                    'badge badge-subtle-danger rounded-pill fs-11 mb-1': entry.application.aa?.status === 2,
                                    'badge badge-subtle-warning rounded-pill fs-11 mb-1': entry.application.aa?.status === 0
                                }"
                                style="min-width: 80px;"
                            >
                                {{ entry.application.aa.statusStr }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <div class="text-start">
                                    <span class="fw-bold">Time in: </span>
                                    <span class="text-800">{{ format(parse(entry.application.aa.stime, 'HH:mm:ss', new Date()), 'hh:mm a') }}</span>
                                </div>
                                <div class="text-start">
                                    <span class="fw-bold">Time out: </span>
                                    <span class="text-800">{{ format(parse(entry.application.aa.etime, 'HH:mm:ss', new Date()), 'hh:mm a') }}</span>
                                </div>
                            </div>
                        </div>
                        <div v-else>-</div>
                    </td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.ot">
                            <div
                                :class="{
                                    'badge badge-subtle-success rounded-pill fs-11 mb-1': entry.application.ot?.status === 1,
                                    'badge badge-subtle-danger rounded-pill fs-11 mb-1': entry.application.ot?.status === 2,
                                    'badge badge-subtle-warning rounded-pill fs-11 mb-1': entry.application.ot?.status === 0
                                }"
                                style="min-width: 80px;"
                            >
                                {{ entry.application.ot.statusStr }}
                            </div>
                            
                            <div class="small text-secondary mt-1">
                                <div class="text-start">
                                    <span class="fw-bold">Planhours: </span>
                                    <span class="text-800">{{ entry.application.ot.planhrs }} hrs</span>
                                </div>
                            </div>
                        </div>
                        <div v-else>-</div>
                    </td>
                    <td v-if="showColumns == 3" class="mb-0 text-700 text-center align-middle">
                        <div class="d-flex flex-column align-items-center" v-if="entry.application.obt">
                            <div
                                :class="{
                                    'badge badge-subtle-success rounded-pill fs-11 mb-1': entry.application.obt?.status === 1,
                                    'badge badge-subtle-danger rounded-pill fs-11 mb-1': entry.application.obt?.status === 2,
                                    'badge badge-subtle-warning rounded-pill fs-11 mb-1': entry.application.obt?.status === 0
                                }"
                                style="min-width: 80px;"
                            >
                                {{ entry.application.obt.statusStr }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <div class="text-start">
                                    <span class="fw-bold">Type: </span>
                                    <span class="text-800">{{ entry.application.obt.obt_type }}</span>
                                </div>
                            </div>
                        </div>
                        <div v-else>-</div>
                    </td>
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
            <!-- <tfoot class="bg-body-tertiary" style="position: sticky; bottom: 0; z-index: 2;">
                <tr>
                    <td v-if="showColumns != 4" class="text-700 align-middle px-1"></td>
                    <td v-if="showColumns != 4" class="text-800 text-center align-middle">Total</td>
                    <template v-if="showColumns == 1">
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.reghrs }}</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.acthrs }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.excess }}</td>
                    </template>
                    <template v-if="showColumns == 2">
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.late }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.ut }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.np }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.npot }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.ot }}</td>
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.absent }}</td>
                    </template>
                    <template v-if="showColumns == 3">
                        <td class="text-700 text-center align-middle">{{ props.timeSheet.timesheets?.grandtotal?.leaves }}</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">-</td>
                        <td class="text-700 text-center align-middle">-</td>
                    </template>
                    <td v-if="showColumns != 4" class="text-700 text-center align-middle px-1">-</td>
                </tr>
            </tfoot> -->
        </table>
    </simplebar>
</template> 

<script setup>
import simplebar from 'simplebar-vue';
import { format, parse, parseISO } from 'date-fns';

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