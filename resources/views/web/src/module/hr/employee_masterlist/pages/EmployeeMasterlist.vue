<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading employee masterlist..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <!-- Masterlist Header -->
                <EmployeeMasterlistHeader :stats="stats" />

                <!-- Toolbar -->
                <EmployeeMasterlistToolbar
                    :entries="entriesPerPage"
                    :sort="sortDirection"
                    :search="searchQuery"
                    @filter="filterEmpMasterlist"
                    @print="handlePrint"
                    @export="handleExport"
                />

                <!-- Table View with Drag-to-Scroll -->
                <EmployeeMasterlistTable
                    :rows="masterlist.data"
                />

                <!-- Pagination -->
                <Pagination
                    v-if="masterlist.data && masterlist.data.length > 0"
                    :data="masterlist"
                    :current-page="masterlist.current_page ?? 1"
                    :total-pages="masterlist.last_page ?? 1"
                    :is-loading="isLoading"
                    @page-changed="changePage"
                />
            </div>
        </main>

        <!-- Hidden printable & export table container -->
        <EmployeeMasterlistPrintTable
            :rows="masterlist.data"
        />
    </div>
</template>

<script setup>
import Toast from "primevue/toast";
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";

import { useEmployeeMasterlist } from "../composables/useEmployeeMasterlist";
import EmployeeMasterlistHeader from "../components/EmployeeMasterlistHeader.vue";
import EmployeeMasterlistToolbar from "../components/EmployeeMasterlistToolbar.vue";
import EmployeeMasterlistTable from "../components/EmployeeMasterlistTable.vue";
import EmployeeMasterlistPrintTable from "../components/EmployeeMasterlistPrintTable.vue";

const {
    isLoading,
    masterlist,
    entriesPerPage,
    searchQuery,
    sortDirection,
    stats,
    changePage,
    filterEmpMasterlist,
    handlePrint,
    handleExport,
} = useEmployeeMasterlist();
</script>