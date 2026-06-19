<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50 dark:bg-slate-950">
        <Toast />

        <LoadingState :is-visible="isLoading" message="Loading sick leave records..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <SickLeaveHeader :stats="stats" @back="goBack" />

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

                <SickLeaveTableView
                    v-if="isListView"
                    :employees="employees.data"
                    :from="employees.from ?? 0"
                    :to="employees.to ?? 0"
                    :total="employees.total ?? 0"
                    @select="showDetails"
                />

                <SickLeaveGridView
                    v-else
                    :employees="employees.data"
                    :highlight="highlightMatch"
                    @select="showDetails"
                />

                <div
                    v-if="employees.data?.length"
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                >
                    <p class="text-sm text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-800 dark:text-white">{{ employees.from ?? 0 }}-{{ employees.to ?? 0 }}</span>
                        of
                        <span class="font-semibold text-slate-800 dark:text-white">{{ employees.total ?? 0 }}</span>
                        entries
                    </p>
                    <center-pagination
                        :data="{
                            from: employees.from ?? 0,
                            to: employees.to ?? 0,
                            total: employees.total ?? 0,
                        }"
                        :current-page="employees.current_page ?? 0"
                        :total-pages="employees.last_page ?? 0"
                        :limit="3"
                        :is-loading="isLoading"
                        @page-changed="changePage"
                    />
                </div>
            </div>
        </main>

        <SickLeaveDetailPanel
            :show="isDetailOpen"
            :leave="activeLeave"
            :format-date-time="formatDateTime"
            @close="closeDetails"
            @print="printDetails"
        />

        <SickLeavePrintSections :employees="employees.data" :leave="activeLeave" />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import SickLeaveHeader from "../components/SickLeaveHeader.vue";
import SickLeaveToolbar from "../components/SickLeaveToolbar.vue";
import SickLeaveTableView from "../components/SickLeaveTableView.vue";
import SickLeaveGridView from "../components/SickLeaveGridView.vue";
import SickLeaveDetailPanel from "../components/SickLeaveDetailPanel.vue";
import SickLeavePrintSections from "../components/SickLeavePrintSections.vue";
import { useSickLeaveMonitoring } from "../script/useSickLeaveMonitoring";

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
