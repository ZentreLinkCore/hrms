<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <Toast />
        <LoadingState :is-visible="isLoading" message="Loading events..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <CompanyEventsHeader :stats="stats" />

                <CompanyEventsToolbar
                    :filter="filter"
                    v-model:entries-per-page="entriesPerPage"
                    @update:entries-per-page="updateEntries($event)"
                    @apply-filter="applyFilter"
                    @reset-filter="resetFilter"
                    @create="openCreateModal"
                />

                <div class="space-y-5">
                    <CompanyEventsGrid
                        :events="events"
                        :format-month="formatMonth"
                        :format-day="formatDay"
                        :format-date="formatEventDate"
                        :truncate-filename="truncateFilename"
                        :get-file-path="getFilePath"
                        @select="openDetails"
                        @create="openCreateModal"
                    />

                    <CompanyEventsPagination
                        :from="data.from ?? 0"
                        :to="data.to ?? 0"
                        :total="data.total ?? 0"
                        :current-page="data.current_page || 1"
                        :total-pages="data.last_page || 1"
                        :page-numbers="pageNumbers"
                        :is-loading="isLoading"
                        @page-change="changePage"
                    />
                </div>
            </div>
        </main>

        <CompanyEventCreateModal
            :show="isCreateModalOpen"
            :form="add"
            :input-class="inputClass"
            @close="closeCreateModal"
            @submit="addActorEvents"
            @file-change="handleFileChange"
        />

        <EventDetailsPanel
            :show="!!selectedEvent"
            :view="view"
            :edit-view="editView"
            :is-edit-mode="isEditMode"
            :input-class="inputClass"
            :format-date="formatEventDate"
            :get-file-path="getFilePath"
            @close="closeDetails"
            @edit="handleUpdateClick"
            @cancel-edit="handleCancelEdit"
            @save="handleSaveEdit"
            @delete="deleteRowType"
            @edit-file-change="handleEditFileChange"
        />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import { useCompanyEvents } from "../composables/useCompanyEvents";

import CompanyEventsHeader from "../components/CompanyEventsHeader.vue";
import CompanyEventsToolbar from "../components/CompanyEventsToolbar.vue";
import CompanyEventsGrid from "../components/CompanyEventsGrid.vue";
import CompanyEventsPagination from "../components/CompanyEventsPagination.vue";
import CompanyEventCreateModal from "../components/CompanyEventCreateModal.vue";
import EventDetailsPanel from "../components/EventDetailsPanel.vue";

const {
    format,
    isLoading,
    data,
    events,
    entriesPerPage,
    isCreateModalOpen,
    selectedEvent,
    isEditMode,
    view,
    editView,
    add,
    filter,
    inputClass,
    stats,
    pageNumbers,
    updateEntries,
    changePage,
    applyFilter,
    resetFilter,
    openDetails,
    closeDetails,
    openCreateModal,
    closeCreateModal,
    handleFileChange,
    handleEditFileChange,
    handleUpdateClick,
    handleCancelEdit,
    addActorEvents,
    handleSaveEdit,
    deleteRowType,
    getFilePath,
    formatMonth,
    formatDay,
    truncateFilename,
} = useCompanyEvents();

const formatEventDate = (dateStr) => {
    if (!dateStr) return "N/A";
    return format(new Date(dateStr), "MMMM d, yyyy");
};
</script>
