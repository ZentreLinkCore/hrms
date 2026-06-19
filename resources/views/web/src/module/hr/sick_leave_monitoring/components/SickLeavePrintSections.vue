<template>
    <div id="printTable" class="print-only">
        <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black; padding-bottom: 10px;">
            <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                Start Up Builder Software Solutions Inc.
            </p>
            <p style="text-align: center; font-size: 16px; margin-top: -15px;">Mandaue City Cebu</p>
            <br />
            <p style="font-weight: 600; font-size: 16px; margin: 0;">Sick Leave Monitoring Report</p>
        </div>
        <br />
        <table style="width: 100%; border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
            <thead>
                <tr style="background-color: #f1f5f9; border-bottom: 2px solid #000;">
                    <th style="padding: 6px; text-align: left; border: 1px solid black; width: 100px;">EmpID</th>
                    <th style="padding: 6px; text-align: left; border: 1px solid black; width: 180px;">Employee Name</th>
                    <th style="padding: 6px; text-align: left; border: 1px solid black; width: 120px;">Doc Number</th>
                    <th style="padding: 6px; text-align: left; border: 1px solid black; width: 140px;">Leave Type</th>
                    <th style="padding: 6px; text-align: center; border: 1px solid black; width: 80px;">Days</th>
                    <th style="padding: 6px; text-align: left; border: 1px solid black; width: 220px;">Reason</th>
                    <th style="padding: 6px; text-align: center; border: 1px solid black; width: 90px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <template v-for="emp in employees" :key="'print-emp-' + emp.id">
                    <tr v-for="(sl, idx) in emp.sickleaves" :key="'print-sl-' + sl.id">
                        <td
                            v-if="idx === 0"
                            :rowspan="emp.sickleaves.length"
                            style="padding: 6px; border: 1px solid black; font-weight: bold; vertical-align: middle;"
                        >
                            {{ emp.empid }}
                        </td>
                        <td
                            v-if="idx === 0"
                            :rowspan="emp.sickleaves.length"
                            style="padding: 6px; border: 1px solid black; font-weight: bold; vertical-align: middle;"
                        >
                            {{ emp.fullname }}
                        </td>
                        <td style="padding: 6px; border: 1px solid black;">{{ sl.docnumber }}</td>
                        <td style="padding: 6px; border: 1px solid black;">
                            {{ sl.leavetype }}<br /><small style="color: #666;">{{ sl.date_formatted }}</small>
                        </td>
                        <td style="padding: 6px; border: 1px solid black; text-align: center;">
                            {{ sl.days }} day(s)<br /><small style="color: #666;">{{ sl.dy_type }}</small>
                        </td>
                        <td style="padding: 6px; border: 1px solid black;">{{ sl.remarks || "-" }}</td>
                        <td style="padding: 6px; border: 1px solid black; text-align: center; font-weight: bold;">{{ sl.status_name }}</td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div id="printDetails" class="print-only">
        <table style="width: 100%; border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
            <thead>
                <tr>
                    <th colspan="2" style="text-align: center; font-size: 18px; font-weight: bold; border-bottom: 2px solid black; padding-bottom: 10px;">
                        SICK LEAVE DETAIL RECEIPT
                    </th>
                </tr>
                <tr><td colspan="2" style="height: 20px;"></td></tr>
            </thead>
            <tbody v-if="leave">
                <tr>
                    <td style="padding: 6px; font-weight: bold; width: 150px;">Document Number:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.docnumber }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Leave Category:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.leavetype }} ({{ leave.leavealias }})</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Leave Date:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.date_formatted }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Duration Type:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.dy_type }} ({{ leave.days }} day)</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Shift Timings:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.lvstart }} - {{ leave.lvend }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold; vertical-align: top;">Remarks / Reason:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd; min-height: 40px;">{{ leave.remarks }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Overall Status:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd; font-weight: bold;">{{ leave.status_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px; font-weight: bold;">Date Approved:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #ddd;">{{ leave.date_approve_formatted || "-" }}</td>
                </tr>
                <tr><td colspan="2" style="height: 20px;"></td></tr>
                <tr>
                    <td colspan="2" style="font-weight: bold; font-size: 13px; padding-bottom: 8px; border-bottom: 1px solid #000;">Approval Status matrix:</td>
                </tr>
                <tr v-for="app in leave.approvers" :key="app.id">
                    <td style="padding: 6px; font-weight: bold;">Stage {{ app.order }}:</td>
                    <td style="padding: 6px; border-bottom: 1px solid #eee;">
                        {{ app.approver_name }} - <span style="font-weight: bold;">{{ app.status }}</span>
                        <span v-if="app.date_approve">on {{ format(new Date(app.date_approve), "MMM d, yyyy") }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { format } from "date-fns";

defineProps({
    employees: { type: Array, default: () => [] },
    leave: { type: Object, default: null },
});
</script>

<style>
@media print {
    .print-only {
        display: block !important;
    }
    body * {
        visibility: hidden;
    }
    #printTable,
    #printTable * {
        visibility: visible;
    }
    #printTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    #printDetails,
    #printDetails * {
        visibility: visible;
    }
    #printDetails {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
