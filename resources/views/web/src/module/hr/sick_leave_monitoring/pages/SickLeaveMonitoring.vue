<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <Toast />

        <LoadingState :is-visible="isLoading" message="Loading sick leave records..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <!-- Page Header & Metrics Banner -->
                <SickLeaveHeader :stats="stats" @back="goBack" />

                <!-- Toolbar & Filter Controls -->
                <SickLeaveToolbar
                    v-model:search-query="searchQuery"
                    :status-filter="statusFilter"
                    :sort-order="sortOrder"
                    :entries-per-page="entriesPerPage"
                    :is-list-view="isListView"
                    :pay-periods="payPeriods"
                    :pay-period-filter="payPeriodFilter"
                    @filter="handleFilterUpdate"
                    @search="(q) => handleFilterUpdate('search', q)"
                    @toggle-view="toggleView"
                    @print="printTable"
                    @export="exportSickLeaves"
                />

                <!-- Table View -->
                <SickLeaveTableView
                    v-if="isListView"
                    :employees="employees.data"
                    :from="employees.from ?? 0"
                    :to="employees.to ?? 0"
                    :total="employees.total ?? 0"
                    @select="showDetails"
                />

                <!-- Card Grid View -->
                <SickLeaveGridView
                    v-else
                    :employees="employees.data"
                    :highlight="highlightMatch"
                    @select="showDetails"
                />

                <!-- Standard Global Pagination -->
                <div v-if="employees.data?.length" class="pt-2">
                    <Pagination
                        :data="{
                            from: employees.from ?? 0,
                            to: employees.to ?? 0,
                            total: employees.total ?? 0,
                        }"
                        :current-page="employees.current_page ?? 1"
                        :total-pages="employees.last_page ?? 1"
                        :limit="3"
                        :is-loading="isLoading"
                        @page-changed="changePage"
                    />
                </div>
            </div>
        </main>

        <!-- Slide-over Leave Detail Panel -->
        <SickLeaveDetailPanel
            :show="isDetailOpen"
            :leave="activeLeave"
            :format-date-time="formatDateTime"
            @close="closeDetails"
            @print="printDetails"
        />

        <!-- Hidden Printable Sections for Browser Printing -->
        <SickLeavePrintSections :employees="employees.data" :leave="activeLeave" />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";
import SickLeaveHeader from "../components/SickLeaveHeader.vue";
import SickLeaveToolbar from "../components/SickLeaveToolbar.vue";
import SickLeaveTableView from "../components/SickLeaveTableView.vue";
import SickLeaveGridView from "../components/SickLeaveGridView.vue";
import SickLeaveDetailPanel from "../components/SickLeaveDetailPanel.vue";
import SickLeavePrintSections from "../components/SickLeavePrintSections.vue";
import { useSickLeaveMonitoring } from "../composables/useSickLeaveMonitoring";

const {
    isLoading,
    employees,
    stats,
    isListView,
    entriesPerPage,
    statusFilter,
    sortOrder,
    searchQuery,
    payPeriods,
    payPeriodFilter,
    activeLeave,
    isDetailOpen,
    goBack,
    toggleView,
    exportSickLeaves,
    changePage,
    handleFilterUpdate,
    showDetails,
    closeDetails,
    printDetails,
    printTable,
    highlightMatch,
    formatDateTime,
} = useSickLeaveMonitoring();
</script>

<style>
.print-only {
    display: none;
}
</style>
