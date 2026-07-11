<style scoped>
@media print {
    body * {
        visibility: hidden;
    }

    #deviceListTable,
    #deviceListTable * {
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
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <LoadingState :is-visible="isLoading" message="Loading devices..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <DeviceManagementHeader :stats="stats" />

                <DeviceManagementToolbar
                    v-model:search-query="searchQuery"
                    v-model:status-filter="statusFilter"
                    v-model:entries-per-page="entriesPerPage"
                    @update:entries-per-page="updateEntries"
                    @print="printTable"
                    @export-excel="exportTable"
                    @export-pdf="exportToPDF"
                />

                <DeviceManagementTable
                    :devices="paginatedDevices"
                    :from="paginationFrom"
                    :to="paginationTo"
                    :total="totalEntries"
                />

                <DeviceManagementPagination
                    :from="paginationFrom"
                    :to="paginationTo"
                    :total="totalEntries"
                    :current-page="currentPage"
                    :total-pages="totalPages"
                    :page-numbers="pageNumbers"
                    @page-change="goToPage"
                />
            </div>
        </main>
    </div>
</template>

<script setup>
import { watch } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import { useDeviceManagement } from "../composables/useDeviceManagement";

import DeviceManagementHeader from "../components/DeviceManagementHeader.vue";
import DeviceManagementToolbar from "../components/DeviceManagementToolbar.vue";
import DeviceManagementTable from "../components/DeviceManagementTable.vue";
import DeviceManagementPagination from "../components/DeviceManagementPagination.vue";

const {
    isLoading,
    searchQuery,
    statusFilter,
    entriesPerPage,
    currentPage,
    paginatedDevices,
    totalEntries,
    totalPages,
    paginationFrom,
    paginationTo,
    stats,
    pageNumbers,
    updateEntries,
    goToPage,
    printTable,
    exportTable,
    exportToPDF,
} = useDeviceManagement();

watch([searchQuery, statusFilter], () => {
    currentPage.value = 1;
});
</script>
