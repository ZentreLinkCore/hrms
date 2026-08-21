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
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <LoadingState :is-visible="isLoading" message="Loading biometric devices..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <!-- Header with Breadcrumb & Summary Stats -->
                <DeviceManagementHeader :stats="stats" />

                <!-- Toolbar with Search, Status Filters, Export Actions, and Add Device Button -->
                <DeviceManagementToolbar
                    v-model:search-query="searchQuery"
                    v-model:status-filter="statusFilter"
                    v-model:entries-per-page="entriesPerPage"
                    @update:entries-per-page="updateEntries"
                    @print="printTable"
                    @export-excel="exportTable"
                    @export-pdf="exportToPDF"
                    @create="openCreateModal"
                />

                <!-- Table with Drag-to-Scroll, Status Badge, Edit/Delete Row Actions, and Empty State -->
                <DeviceManagementTable
                    :devices="paginatedDevices"
                    :from="paginationFrom"
                    :to="paginationTo"
                    :total="totalEntries"
                    @edit="openEditModal"
                    @delete="confirmDelete"
                    @create="openCreateModal"
                />

                <!-- Pagination -->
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

        <!-- Device Form Modal (Create / Edit) -->
        <DeviceFormModal
            :show="isFormModalOpen"
            :mode="formMode"
            :form="form"
            :errors="formErrors"
            :is-submitting="isSubmitting"
            @close="closeFormModal"
            @submit="submitForm"
        />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import { useDeviceManagement } from "../composables/useDeviceManagement";

import DeviceManagementHeader from "../components/DeviceManagementHeader.vue";
import DeviceManagementToolbar from "../components/DeviceManagementToolbar.vue";
import DeviceManagementTable from "../components/DeviceManagementTable.vue";
import DeviceManagementPagination from "../components/DeviceManagementPagination.vue";
import DeviceFormModal from "../components/DeviceFormModal.vue";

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
    isFormModalOpen,
    isSubmitting,
    formMode,
    form,
    formErrors,
    updateEntries,
    goToPage,
    openCreateModal,
    openEditModal,
    closeFormModal,
    submitForm,
    confirmDelete,
    printTable,
    exportTable,
    exportToPDF,
} = useDeviceManagement();
</script>
