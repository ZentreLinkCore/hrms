<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50 dark:bg-slate-950">
        <main class="flex-1">
            <div class="max-w-[1600px] mx-auto w-full space-y-6">
                <IncidentReportHeader :stats="stats" />

                <IncidentReportToolbar
                    v-model:search-query="searchQuery"
                    v-model:status-filter="statusFilter"
                    v-model:severity-filter="severityFilter"
                    v-model:entries-per-page="entriesPerPage"
                    :status-options="statusOptions"
                    :severity-options="severityOptions"
                    @reset="resetFilters"
                    @create="openCreateModal"
                />

                <IncidentReportList
                    :incidents="paginatedIncidents"
                    :from="paginationFrom"
                    :to="paginationTo"
                    :total="totalEntries"
                    :format-date="formatDate"
                    :format-status="formatStatus"
                    @select="openDetails"
                />

                <IncidentReportPagination
                    :total="totalEntries"
                    :current-page="currentPage"
                    :total-pages="totalPages"
                    :page-numbers="pageNumbers"
                    @page-change="goToPage"
                />
            </div>
        </main>

        <IncidentDetailPanel
            :incident="selectedIncident"
            :format-date="formatDate"
            :format-status="formatStatus"
            @close="closeDetails"
        />

        <IncidentCreateModal
            :show="isCreateModalOpen"
            :form="newReport"
            :input-class="inputClass"
            :category-options="categoryOptions"
            @close="closeCreateModal"
            @submit="handleCreateSubmit"
        />
    </div>
</template>

<script setup>
import IncidentReportHeader from "../components/IncidentReportHeader.vue";
import IncidentReportToolbar from "../components/IncidentReportToolbar.vue";
import IncidentReportList from "../components/IncidentReportList.vue";
import IncidentReportPagination from "../components/IncidentReportPagination.vue";
import IncidentDetailPanel from "../components/IncidentDetailPanel.vue";
import IncidentCreateModal from "../components/IncidentCreateModal.vue";
import { useIncidentReport } from "../script/useIncidentReport";

const {
    searchQuery,
    statusFilter,
    severityFilter,
    entriesPerPage,
    currentPage,
    selectedIncident,
    isCreateModalOpen,
    newReport,
    inputClass,
    categoryOptions,
    paginatedIncidents,
    stats,
    totalEntries,
    totalPages,
    paginationFrom,
    paginationTo,
    pageNumbers,
    formatDate,
    formatStatus,
    openDetails,
    closeDetails,
    openCreateModal,
    closeCreateModal,
    goToPage,
    resetFilters,
    statusOptions,
    severityOptions,
} = useIncidentReport();

function handleCreateSubmit() {
    closeCreateModal();
}
</script>
