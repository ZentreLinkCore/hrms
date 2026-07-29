<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Loading State Spinner -->
        <LoadingState :is-visible="isLoading" message="Loading transaction logs..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">
                <!-- Redesigned Header -->
                <TransactionLogHeader :stats="stats" @back="goBack" />

                <!-- Redesigned Toolbar -->
                <TransactionLogToolbar v-model:search-query="searchQuery" :module-filter="moduleFilter"
                    :action-type-filter="actionTypeFilter" :sort-order="sortOrder" :entries-per-page="entriesPerPage"
                    :date-from="dateFrom" :date-to="dateTo"
                    :is-list-view="isListView" :modules="modules" @filter="handleFilterUpdate"
                    @search="(q) => handleFilterUpdate('search', q)" @toggle-view="toggleView" @print="printTable"
                    @export="exportLogs" />

                <!-- Table View -->
                <TransactionLogTableView v-if="isListView" :data="translog.data" :format-date-time="formatDateTime"
                    :highlight="highlightMatch" @select="showDetails" />

                <!-- Card Grid View -->
                <TransactionLogGridView v-else :data="translog.data" :format-date-time="formatDateTime"
                    :highlight="highlightMatch" @select="showDetails" />

                <!-- Pagination & Showing Entries Summary -->
                <div v-if="translog.data?.length"
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
                    <p class="text-xs font-semibold text-slate-500">
                        Showing
                        <span class="text-slate-900 dark:text-white">{{ translog.from || 0 }}-{{ translog.to || 0
                            }}</span>
                        of
                        <span class="text-slate-900 dark:text-white">{{ translog.total || 0 }}</span>
                        entries
                    </p>
                    <center-pagination :data="{
                        from: translog.from ?? 0,
                        to: translog.to ?? 0,
                        total: translog.total ?? 0,
                    }" :current-page="translog.current_page ?? 0" :total-pages="translog.last_page ?? 0" :limit="3"
                        :is-loading="isLoading" @page-changed="changePage" />
                </div>
            </div>
        </main>

        <!-- Unified Action Details Modal -->
        <TransactionLogDetailModal :show="isDetailOpen" :log="activeLog" @close="closeDetails" />

        <!-- Print-only Hidden Layout -->
        <div id="printTable" class="print-only">
            <div
                style="font-family: Arial, sans-serif; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px;">
                <h2 style="text-align: center; margin: 0; font-size: 20px; font-weight: bold;">HR Access - Transaction
                    Logs Audit Report</h2>
                <p style="text-align: center; margin: 5px 0 0 0; font-size: 12px; color: #555;">Generated on {{
                    format(new Date(), 'MMMM d, yyyy h:mm a') }}</p>
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px;">
                <thead>
                    <tr style="background-color: #f2f2f2; border-bottom: 2px solid #ddd;">
                        <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Timestamp</th>
                        <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Module</th>
                        <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Description</th>
                        <th style="padding: 8px; text-align: center; border: 1px solid #ddd;">Action Type</th>
                        <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Performed By</th>
                        <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in translog.data" :key="row.id" style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 8px; border: 1px solid #ddd; font-family: monospace;">{{
                            formatDateTime(row.created_at) }}</td>
                        <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">{{ row.module || 'System'
                            }}</td>
                        <td style="padding: 8px; border: 1px solid #ddd;" v-html="row.action"></td>
                        <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">{{ row.action_type === 0 ?
                            'Insert' : row.action_type === 1 ? 'Update' : 'Delete' }}</td>
                        <td style="padding: 8px; border: 1px solid #ddd;">{{ row.createdby || 'System' }}</td>
                        <td style="padding: 8px; border: 1px solid #ddd; font-family: monospace;">{{ row.ip_address ||
                            '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { format } from "date-fns";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TransactionLogHeader from "../components/TransactionLogHeader.vue";
import TransactionLogToolbar from "../components/TransactionLogToolbar.vue";
import TransactionLogTableView from "../components/TransactionLogTableView.vue";
import TransactionLogGridView from "../components/TransactionLogGridView.vue";
import TransactionLogDetailModal from "@/src/components/TransactionLogDetailModal.vue";
import { useTransactionLogs } from "../composables/useTransactionLogs";

const {
    isLoading,
    translog,
    stats,
    modules,
    isListView,
    entriesPerPage,
    actionTypeFilter,
    moduleFilter,
    sortOrder,
    searchQuery,
    dateFrom,
    dateTo,
    activeLog,
    isDetailOpen,
    goBack,
    toggleView,
    exportLogs,
    changePage,
    handleFilterUpdate,
    showDetails,
    closeDetails,
    printDetails,
    printTable,
    highlightMatch,
    formatDateTime,
} = useTransactionLogs();
</script>

<style>
.print-only {
    display: none;
}

@media print {
    body * {
        visibility: hidden;
    }

    .print-only,
    .print-only * {
        visibility: visible;
    }

    .print-only {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        display: block !important;
    }
}
</style>