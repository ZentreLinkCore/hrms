<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <LoadingState :is-visible="isLoading" message="Loading transaction logs..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">
                <TransactionLogHeader :stats="stats" portal="admin" title="Transaction Logs"
                    description="A cross-portal audit trail capturing HR, Payroll, Timekeeping, and Admin actions across the entire system."
                    icon-class="mdi-database-eye-outline" :breadcrumbs="[
                        { label: 'Admin', link: '/admin/dashboard' },
                        { label: 'Audit' },
                        { label: 'Transaction Logs' }
                    ]" @back="goBack" />

                <TransactionLogToolbar v-model:search-query="searchQuery" :module-filter="moduleFilter"
                    :action-type-filter="actionTypeFilter" :sort-order="sortOrder" :entries-per-page="entriesPerPage"
                    :date-from="dateFrom" :date-to="dateTo"
                    :is-list-view="isListView" :modules="modules" @filter="handleFilterUpdate"
                    @search="(q) => handleFilterUpdate('search', q)" @toggle-view="toggleView" @print="printTable"
                    @export="exportLogs" />

                <TransactionLogTableView v-if="isListView" :data="translog.data" :format-date-time="formatDateTime"
                    :highlight="highlightMatch" @select="showDetails" />

                <TransactionLogGridView v-else :data="translog.data" :format-date-time="formatDateTime"
                    :highlight="highlightMatch" @select="showDetails" />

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

        <TransactionLogDetailModal :show="isDetailOpen" :log="activeLog" @close="closeDetails" />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TransactionLogDetailModal from "@/src/components/TransactionLogDetailModal.vue";
import TransactionLogHeader from "@/src/module/hr/transaction_logs/components/TransactionLogHeader.vue";
import TransactionLogToolbar from "@/src/module/hr/transaction_logs/components/TransactionLogToolbar.vue";
import TransactionLogTableView from "@/src/module/hr/transaction_logs/components/TransactionLogTableView.vue";
import TransactionLogGridView from "@/src/module/hr/transaction_logs/components/TransactionLogGridView.vue";
import { useTransactionLogs } from "@/src/module/hr/transaction_logs/composables/useTransactionLogs";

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
    printTable,
    highlightMatch,
    formatDateTime,
} = useTransactionLogs();
</script>
