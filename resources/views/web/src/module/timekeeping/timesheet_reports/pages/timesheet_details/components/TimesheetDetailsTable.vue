<template>
    <table class="table table-sm mb-0 fs-10">
        <thead class="bg-body-tertiary" style="position: sticky; top: 0; z-index: 2;">
            <tr>
                <th class="text-800 sort align-middle text-center px-1" style="width:5rem;">Date</th>
                <th class="text-center text-800 sort align-middle" style="width:3rem;">Status</th>
                <th class="text-center text-800 sort align-middle" style="width:15%;">Shift Type</th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Shift<br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:7rem;">Time In <br> <span class="small text-secondary">(date/time)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:7rem;">Time Out <br> <span class="small text-secondary">(date/time)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Actual <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Excess <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Late <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Undertime <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">NP <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">NPOT <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Overtime <br> <span class="small text-secondary">(hrs/min)</span></th>
                <th v-if="showColumns == 1" class="text-center text-800 sort align-middle" style="width:5rem;">Absent <br> <span class="small text-secondary">(Days)</span></th>
                <th v-if="showColumns == 2" class="text-center text-800 sort align-middle" style="width:10rem;">Leaves</th>
                <th v-if="showColumns == 2" class="text-center text-800 sort align-middle" style="width:10rem;">Change Shift</th>
                <th v-if="showColumns == 2" class="text-center text-800 sort align-middle" style="width:10rem;">Attendance <br> Adjustment</th>
                <th v-if="showColumns == 2" class="text-center text-800 sort align-middle" style="width:10rem;">Overtime</th>
                <th v-if="showColumns == 2" class="text-center text-800 sort align-middle" style="width:10rem;">Official <br> Business Trip</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(entry, index) in props.timesheet.timesheets?.timesheet_records" :key="index">
                <td class="mb-0 text-700 text-center align-middle px-3"> 
                    <div class="calendar">
                        <span class="calendar-month">{{ entry.monthstr }}</span>
                        <span class="calendar-day">{{ entry.daynum }}</span>
                    </div>
                </td>
                <td
                    class="mb-0 text-center align-middle px-1"
                    :class="{
                        'text-success': entry.status === 'W',
                        'text-info': entry.status === 'N',
                        'text-secondary': entry.status === 'A',
                        'text-danger': entry.status === 'H'
                    }"
                >
                    {{ entry.status }}
                </td>
                <td class="mb-0 text-700 text-center align-middle">
                    <div class="d-flex flex-column align-items-center" v-if="entry.application.cs?.status && entry.application.cs?.status === 1">
                        <s class="text-danger small">{{ entry.shift }}</s>
                        <span>{{ entry.application.cs?.newshift_str }}</span>
                    </div>
                    <span v-else>{{ entry.shift }}</span>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.whrs?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">
                    <span :class="{'text-danger': entry.checkinTime}">{{ entry.timein ?? '-' }}</span>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">
                    <span :class="{'text-danger': entry.ut?.hrs}">{{ entry.timeout ?? '-' }}</span>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.acthrs?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.excess?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">
                    <span :class="{'text-danger': entry.late?.hrs}">{{ entry.late?.hrs ?? '-' }}</span>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">
                    <span :class="{'text-danger': entry.ut?.hrs}">{{ entry.ut?.hrs ?? '-' }}</span>
                </td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.np?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.npot?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.ot?.hrs ?? '-' }}</td>
                <td v-if="showColumns == 1" class="mb-0 text-700 text-center align-middle">{{ entry.absent ?? '-' }}</td>
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">                        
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
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">                        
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
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">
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
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">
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
                <td v-if="showColumns == 2" class="mb-0 text-700 text-center align-middle">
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
            </tr>
        </tbody>
        <tfoot class="bg-body-tertiary" style="position: sticky; bottom: 0; z-index: 2;">
            <tr>
                <td v-if="showColumns == 1" colspan="3" class="text-center fw-bold">Total:</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.reghrs }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">-</td>
                <td v-if="showColumns == 1" class="text-center text-800">-</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.acthrs }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.excess }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.late }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.ut }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.np }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.npot }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.ot }}</td>
                <td v-if="showColumns == 1" class="text-center text-800">{{ timesheet.timesheets?.grandtotal.absent }}</td>
            </tr>
        </tfoot>
    </table>
</template> 

<script setup>
import simplebar from 'simplebar-vue';
import { format, parse, parseISO } from 'date-fns';

const props = defineProps({
    timesheet: {
        type: Object,
        required: true
    },
    showColumns: {
        type: Number,
        default: 1
    }
});

</script>