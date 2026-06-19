<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <Toast />
        <LoadingState :is-visible="isLoading" message="Loading business units..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <BusinessUnitsHeader :stats="stats" />

                <BusinessUnitsToolbar
                    v-model:entries-per-page="entriesPerPage"
                    v-model:search="filter.search"
                    :sort="filter.sort"
                    @update:entries-per-page="filterUnits($event, 'entries')"
                    @sort-change="filterUnits($event, 'sort')"
                    @search="filterUnits(filter.search, 'search')"
                    @create="openCreateModal"
                />

                <BusinessUnitsTable
                    :rows="units.data"
                    :from="units.from ?? 0"
                    :to="units.to ?? 0"
                    :total="units.total ?? 0"
                    @edit="openEditModal"
                    @delete="deleteRowType"
                />

                <BusinessUnitsPagination
                    :from="units.from ?? 0"
                    :to="units.to ?? 0"
                    :total="units.total ?? 0"
                    :current-page="units.current_page ?? 1"
                    :total-pages="units.last_page ?? 1"
                    :page-numbers="pageNumbers"
                    :is-loading="isLoading"
                    @page-change="changePage"
                />
            </div>
        </main>

        <BusinessUnitFormModal
            :show="isCreateModalOpen"
            mode="create"
            :form="add"
            :options="options"
            :input-class="inputClass"
            :status-options="statusOptions"
            @close="closeCreateModal"
            @submit="addUnit"
        />

        <BusinessUnitFormModal
            :show="isEditModalOpen"
            mode="edit"
            :form="edit"
            :options="options"
            :input-class="inputClass"
            :status-options="statusOptions"
            @close="closeEditModal"
            @submit="updateUnit"
        />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import { useBusinessUnits } from "../script/useBusinessUnits";

import BusinessUnitsHeader from "../components/BusinessUnitsHeader.vue";
import BusinessUnitsToolbar from "../components/BusinessUnitsToolbar.vue";
import BusinessUnitsTable from "../components/BusinessUnitsTable.vue";
import BusinessUnitsPagination from "../components/BusinessUnitsPagination.vue";
import BusinessUnitFormModal from "../components/BusinessUnitFormModal.vue";

const {
    isLoading,
    units,
    options,
    filter,
    entriesPerPage,
    add,
    edit,
    inputClass,
    statusOptions,
    stats,
    pageNumbers,
    isCreateModalOpen,
    isEditModalOpen,
    changePage,
    filterUnits,
    openCreateModal,
    closeCreateModal,
    openEditModal,
    closeEditModal,
    addUnit,
    updateUnit,
    deleteRowType,
} = useBusinessUnits();
</script>
