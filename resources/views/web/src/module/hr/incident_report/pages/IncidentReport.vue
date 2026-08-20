<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <main class="flex-1">
            <div class="max-w-[1600px] mx-auto w-full space-y-6">
                <!-- Header banner with stats strip and actions CTA -->
                <IncidentReportHeader :stats="stats" @create="openCreateModal" />

                <!-- Toolbar: search, filters, entries, create -->
                <IncidentReportToolbar
                    v-model:search-query="searchQuery"
                    v-model:status-filter="statusFilter"
                    v-model:severity-filter="severityFilter"
                    v-model:category-filter="categoryFilter"
                    v-model:department-filter="departmentFilter"
                    v-model:entries-per-page="entriesPerPage"
                    :categories="filterOptions.categories"
                    :severities="filterOptions.severities"
                    :statuses="filterOptions.statuses"
                    :departments="filterOptions.departments"
                    @reset="resetFilters"
                    @create="openCreateModal"
                />

                <!-- Table / Card list -->
                <IncidentReportList
                    :incidents="incidents"
                    :from="paginationFrom"
                    :to="paginationTo"
                    :total="totalEntries"
                    :is-loading="isLoading"
                    :error="error"
                    :format-date="formatDate"
                    :format-status="formatStatus"
                    @select="openDetails"
                    @retry="fetchIncidents"
                />

                <!-- Pagination -->
                <IncidentReportPagination
                    :total="totalEntries"
                    :from="paginationFrom"
                    :to="paginationTo"
                    :current-page="currentPage"
                    :total-pages="totalPages"
                    :is-loading="isLoading"
                    @page-change="goToPage"
                />
            </div>
        </main>

        <!-- Incident detail modal -->
        <IncidentDetailPanel
            :incident="selectedIncident"
            :is-submitting="isSubmitting"
            :employees="filterOptions.employees"
            :format-date="formatDate"
            :format-status="formatStatus"
            @close="closeDetails"
            @assign="assignIncident"
            @transition="changeStatus"
            @log-action="logAction"
        />

        <!-- Create / report modal -->
        <IncidentCreateModal
            :is-open="isCreateModalOpen"
            :is-submitting="isSubmitting"
            :form="newReport"
            :form-errors="formErrors"
            :categories="filterOptions.categories"
            :severities="filterOptions.severities"
            :employees="filterOptions.employees"
            :input-class="inputClass"
            @close="closeCreateModal"
            @submit="submitReport"
            @update:form="newReport = $event"
        />
    </div>
</template>

<script setup lang="ts">
import IncidentReportHeader from "../components/IncidentReportHeader.vue";
import IncidentReportToolbar from "../components/IncidentReportToolbar.vue";
import IncidentReportList from "../components/IncidentReportList.vue";
import IncidentReportPagination from "../components/IncidentReportPagination.vue";
import IncidentDetailPanel from "../components/IncidentDetailPanel.vue";
import IncidentCreateModal from "../components/IncidentCreateModal.vue";
import { useIncidentReport } from "../composables/useIncidentReport";

const {
    searchQuery,
    statusFilter,
    severityFilter,
    categoryFilter,
    departmentFilter,
    entriesPerPage,
    currentPage,
    selectedIncident,
    isCreateModalOpen,
    isSubmitting,
    isLoading,
    error,
    formErrors,
    newReport,
    inputClass,
    filterOptions,
    incidents,
    stats,
    totalEntries,
    totalPages,
    paginationFrom,
    paginationTo,
    formatDate,
    formatStatus,
    openDetails,
    closeDetails,
    openCreateModal,
    closeCreateModal,
    goToPage,
    resetFilters,
    submitReport,
    assignIncident,
    changeStatus,
    logAction,
    fetchIncidents,
} = useIncidentReport();
</script>
