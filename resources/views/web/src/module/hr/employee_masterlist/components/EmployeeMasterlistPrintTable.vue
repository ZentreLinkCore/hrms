<template>
    <div id="printTable" class="print-only">
        <div style="font-family: Arial, Helvetica, sans-serif; border-bottom: 2px solid #000; padding-bottom: 12px; margin-bottom: 16px;">
            <p style="text-align: center; font-size: 18px; font-weight: bold; margin: 0;">
                Start Up Builder Software Solutions Inc.
            </p>
            <p style="text-align: center; font-size: 13px; color: #555; margin: 4px 0 0 0;">
                Mandaue City, Cebu
            </p>
            <p style="text-align: center; font-weight: bold; font-size: 15px; margin: 12px 0 0 0; text-transform: uppercase;">
                Employee Masterlist Report
            </p>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px;">
            <thead>
                <tr style="background-color: #f1f5f9;">
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">EmpID</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">Last Name</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">First Name</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">Middle Name</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Job Level</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Gender</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">Position</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Pay Group</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Hire Date</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Regular Date</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Separation Date</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Years Service</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">Classification / Unit</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: left;">Superior</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">SSS No.</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">PhilHealth No.</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Pag-IBIG No.</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">TIN No.</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Payroll Account</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Employment Type</th>
                    <th style="border: 1px solid #cbd5e1; padding: 6px 4px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="emp in rows" :key="emp.empid">
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.empid }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.lname }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.fname }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.mname || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.joblvl || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.gender || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.position || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.paygroup || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.hire_date || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.regular_date || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.separation_date || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.years_of_service || 0 }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.unit || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">{{ emp.head_name || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.sss_no || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.philhealth_no || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.hdmf_no || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.tin_no || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.bank_acc_no || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.emp_stat || '-' }}</td>
                    <td style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">{{ emp.status === 1 ? 'Active' : (emp.status_name || 'Inactive') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
defineProps({
    rows: {
        type: Array,
        default: () => [],
    },
});
</script>

<style scoped>
.print-only {
    display: none;
}
@media print {
    .print-only {
        display: block !important;
    }
}
</style>
