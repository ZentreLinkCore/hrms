<template>    
    <table class="table table-sm mb-0 fs-10">
        <thead class="bg-body-tertiary">
            <tr>
                <th colspan="10" class="text-center text-800">Total</th>
            </tr>
            <tr>
                <th class="text-center text-800 sort align-middle">Shift Hrs</th>
                <th class="text-center text-800 sort align-middle">Actual Hrs</th>
                <th class="text-center text-800 sort align-middle">Excess</th>
                <th class="text-center text-800 sort align-middle">Late</th>
                <th class="text-center text-800 sort align-middle">Undertime</th>
                <th class="text-center text-800 sort align-middle">Overtime</th>
                <th class="text-center text-800 sort align-middle">Night Premium</th>
                <th class="text-center text-800 sort align-middle">Night Premium <br> (Overtime)</th>
                <th class="text-center text-800 sort align-middle">Absent</th>
                <th class="text-center text-800 sort align-middle">Leaves</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-700 text-center align-middle">{{ grandtotal?.reghrs }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.acthrs }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.excess }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.late }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.ut }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.np }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.npot }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.ot }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.absent }}</td>
                <td class="text-700 text-center align-middle">{{ grandtotal?.leaves }}</td>
            </tr>
        </tbody>
    </table>
</template> 

<script setup>
const props = defineProps({
    grandtotal: {
        type: Object,
        required: true
    },
});
</script>