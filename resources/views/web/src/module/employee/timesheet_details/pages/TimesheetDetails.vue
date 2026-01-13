<style scoped>
.avatar-md {
    height: 5rem;
    width: 5rem;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #f1f3f7;
    border: 1px solid #eff0f2;
    border-radius: 0.75rem;
}

.avatar-title {
    align-items: center;
    background-color: #3b76e1;
    color: #fff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.active-dot {
  color: green;
}

.inactive-dot {
  color: grey;
}

.resign-dot {
  color: red;
}

@media print {
    body * {
        visibility: hidden;
    }
    #deviceListTable, #deviceListTable * {
        visibility: visible;
    }
    #deviceListTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>

<template>
    <!-- Mobile View -->
    <TimesheetDetailsMobile v-if="isMobile" />

    <!-- Desktop View -->
    <div v-else class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item"><a href="#">Timekeeping Records</a></li>
                <li class="breadcrumb-item active" aria-current="page">Calendar</li>
            </ol>
        </nav>
    </div>
</template>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script setup>
import { ref, inject, computed } from "vue";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";  // Import jsPDF
import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

import TimesheetDetailsMobile from "./mobile/TimesheetDetailsMobile.vue";

// Inject isMobile from DashboardLayout
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);

const entriesPerPage = ref('10');

const printTable = () => {
    window.print();
};

const exportTable = () => {
    const table = document.getElementById("deviceListTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Calendar" });
        
        XLSX.writeFile(workbook, "device_list.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

const exportToPDF = () => {
    const table = document.getElementById("deviceListTable");

    // Capture the table as an image using html2canvas
    html2canvas(table).then(canvas => {
        const imgData = canvas.toDataURL("image/png");

        const pdf = new jsPDF('p', 'pt', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Calculate dimensions to fit the image within PDF page
        const imgWidth = pageWidth;
        const imgHeight = (canvas.height * pageWidth) / canvas.width;

        pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
        pdf.save("device_list.pdf");
    });
};

</script>