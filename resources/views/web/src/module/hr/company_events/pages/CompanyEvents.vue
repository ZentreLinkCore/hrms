<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <LoadingState :is-visible="isLoading" message="Loading activities & events..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <!-- Header Banner & Metric Stats -->
                <CompanyEventsHeader :stats="stats" />

                <!-- Filters & Action Toolbar -->
                <CompanyEventsToolbar
                    :filter="filter"
                    :entries-per-page="entriesPerPage"
                    :active-filter-count="activeFilterCount"
                    @update:entries-per-page="updateEntries($event)"
                    @update:search="updateSearch($event)"
                    @open-filter="openFilterModal"
                    @create="openCreateModal"
                />

                <!-- Events Grid & Global Pagination -->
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

                    <!-- Globally-registered Pagination component -->
                    <Pagination
                        v-if="data && data.total > 0"
                        :data="data"
                        :current-page="data.current_page || 1"
                        :total-pages="data.last_page || 1"
                        :is-loading="isLoading"
                        @page-changed="changePage"
                    />
                </div>
            </div>
        </main>

        <!-- Filter Modal (Contains full date range and presets) -->
        <CompanyEventsFilterModal
            :show="isFilterModalOpen"
            :filter="filter"
            :organizer-options="organizerOptions"
            @close="closeFilterModal"
            @apply="applyFilterModal"
            @reset="resetFilter"
        />

        <!-- Create Event Modal -->
        <CompanyEventCreateModal
            :show="isCreateModalOpen"
            :form="add"
            :input-class="inputClass"
            :errors="formErrors"
            :is-submitting="isSubmitting"
            @close="closeCreateModal"
            @submit="addActorEvents"
            @file-change="handleFileChange"
        />

        <!-- Event Details & Inline Edit Panel (using Modal.vue) -->
        <EventDetailsPanel
            :show="!!selectedEvent"
            :view="view"
            :edit-view="editView"
            :is-edit-mode="isEditMode"
            :input-class="inputClass"
            :format-date="formatEventDate"
            :get-file-path="getFilePath"
            :errors="formErrors"
            :is-submitting="isSubmitting"
            @close="closeDetails"
            @edit="handleUpdateClick"
            @cancel-edit="handleCancelEdit"
            @save="handleSaveEdit"
            @delete="deleteRowType"
            @edit-file-change="handleEditFileChange"
        />
    </div>
</template>

<script setup lang="ts">
import LoadingState from '@/src/components/LoadingState.vue';
import { useCompanyEvents } from '../composables/useCompanyEvents';
import CompanyEventsHeader from '../components/CompanyEventsHeader.vue';
import CompanyEventsToolbar from '../components/CompanyEventsToolbar.vue';
import CompanyEventsGrid from '../components/CompanyEventsGrid.vue';
import CompanyEventsFilterModal from '../components/CompanyEventsFilterModal.vue';
import CompanyEventCreateModal from '../components/CompanyEventCreateModal.vue';
import EventDetailsPanel from '../components/EventDetailsPanel.vue';

const {
    isLoading,
    isSubmitting,
    isFilterModalOpen,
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
    formErrors,
    inputClass,
    stats,
    organizerOptions,
    activeFilterCount,
    updateEntries,
    changePage,
    updateSearch,
    applyFilterModal,
    resetFilter,
    openFilterModal,
    closeFilterModal,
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
    formatEventDate,
    truncateFilename,
} = useCompanyEvents();
</script>
