<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <LoadingState :is-visible="isLoading" message="Loading separations..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">

                <SeparationsHeader :stats="stats" />

                <SeparationsToolbar
                    :entries="filter.entries"
                    :type="filter.type"
                    :status="filter.status"
                    :department="filter.department"
                    :search="filter.search"
                    :options="options"
                    @filter="applyFilter"
                    @create="openCreateModal" />

                <SeparationsTable
                    :rows="separations.data"
                    :from="separations.from ?? 0"
                    :to="separations.to ?? 0"
                    :total="separations.total ?? 0"
                    @clearance="openClearance"
                    @approve="approveSeparation"
                    @edit="openEditModal"
                    @cancel="cancelSeparation" />

                <Pagination
                    :data="separations"
                    :current-page="separations.current_page ?? 1"
                    :total-pages="separations.last_page ?? 1"
                    :is-loading="isLoading"
                    @page-changed="changePage" />
            </div>
        </main>

        <SeparationFormModal :show="isCreateModalOpen" mode="create" :form="add" :input-class="inputClass"
            :employees="options.employees" @close="closeCreateModal" @submit="fileSeparation" />

        <SeparationFormModal :show="isEditModalOpen" mode="edit" :form="edit" :input-class="inputClass"
            :employees="options.employees" @close="closeEditModal" @submit="updateSeparation" />

        <ClearanceModal :show="isClearanceOpen" :separation="activeSeparation" :employees="options.employees"
            @close="closeClearance" @sign="signClearance" />
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import { useSeparation } from "../composables/useSeparation";

import SeparationsHeader from "../components/SeparationsHeader.vue";
import SeparationsToolbar from "../components/SeparationsToolbar.vue";
import SeparationsTable from "../components/SeparationsTable.vue";
import SeparationFormModal from "../components/SeparationFormModal.vue";
import ClearanceModal from "../components/ClearanceModal.vue";

const {
    isLoading,
    separations,
    options,
    filter,
    add,
    edit,
    inputClass,
    stats,
    isCreateModalOpen,
    isEditModalOpen,
    isClearanceOpen,
    activeSeparation,
    changePage,
    applyFilter,
    openCreateModal,
    closeCreateModal,
    openEditModal,
    closeEditModal,
    fileSeparation,
    updateSeparation,
    cancelSeparation,
    approveSeparation,
    openClearance,
    closeClearance,
    signClearance,
} = useSeparation();
</script>
