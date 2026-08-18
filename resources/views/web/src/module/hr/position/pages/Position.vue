<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <Toast />
        <LoadingState :is-visible="isLoading" message="Loading job positions..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <PositionsHeader :stats="stats" />

                <PositionsToolbar
                    v-model:entries-per-page="entriesPerPage"
                    v-model:search="filterPos.search"
                    @update:entries-per-page="updateEntries($event)"
                    @update:search="filterPosition($event, 'search')"
                    @search="filterPosition(filterPos.search, 'search')"
                    @create="openCreateModal"
                    @upload="openUploadModal"
                    @print="printContent('printTable')"
                    @export="exportPosition"
                />

                <PositionsTable
                    :rows="positions.data"
                    :from="positions.from ?? 0"
                    :to="positions.to ?? 0"
                    :total="positions.total ?? 0"
                    @edit="openEditModal"
                    @delete="promptDelete"
                />

                <Pagination
                    :data="positions"
                    :current-page="positions.current_page ?? 1"
                    :total-pages="positions.last_page ?? 1"
                    :is-loading="isLoading"
                    @page-changed="changePage"
                />
            </div>
        </main>

        <!-- Position Form Modal (Create) -->
        <PositionFormModal
            v-model:show="isCreateModalOpen"
            mode="create"
            :form="add"
            :options="options"
            :input-class="inputClass"
            :status-options="statusOptions"
            @close="closeCreateModal"
            @submit="addPosition"
        />

        <!-- Position Form Modal (Edit) -->
        <PositionFormModal
            v-model:show="isEditModalOpen"
            mode="edit"
            :form="edit"
            :options="options"
            :input-class="inputClass"
            :status-options="statusOptions"
            @close="closeEditModal"
            @submit="updatePosition"
        />

        <!-- Upload Modal -->
        <PositionUploadModal
            v-model:show="isUploadModalOpen"
            :has-file="!!selectedFile"
            @close="closeUploadModal"
            @file-change="handleFileChange"
            @preview="previewFile"
            @upload="uploadFile"
            @download-template="exportTemplate"
        />

        <!-- Preview Modal -->
        <PositionPreviewModal
            v-model:show="isPreviewModalOpen"
            :file-type="fileType"
            :file-preview="filePreview"
            :csv-headers="csvHeaders"
            :csv-data="csvData"
            @close="closePreviewModal"
        />

        <!-- Delete Confirmation Alert -->
        <ConfirmAlert
            :show="isDeleteModalOpen"
            type="danger"
            title="Delete Position"
            message="Are you sure you want to delete this position? This action cannot be undone."
            confirm-text="Yes, Delete"
            cancel-text="Cancel"
            @update:show="isDeleteModalOpen = $event"
            @confirm="confirmDelete"
        />

        <!-- Hidden: export template sheets -->
        <div class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 500px">POSITION</th>
                        <th style="padding: 3px; text-align: center; border: 1px solid black; width: 500px;">BUSINESS UNIT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">Airport Representative</td>
                        <td style="padding: 3px; text-align: center; border: 1px solid black;">4</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr><td>ID</td><td>DESCRIPTION</td></tr>
                    <tr v-for="pos in options.units" :key="pos.id ?? pos.value">
                        <td>{{ pos.id }}</td>
                        <td>{{ pos.text }}</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instruction: Please use ID upon entry from "BUSINESS UNIT" field from `Position Temp` sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Hidden: print / export table -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px; margin-top: -21px;">Mandaue City Cebu</p><br>
                <p style="font-weight: 600; font-size: 16px;">Positions</p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px; width: 100%;">
                <thead>
                    <tr>
                        <th style="padding: 5px; text-align: left; border: 1px solid black; width: 45%;">Position</th>
                        <th style="padding: 5px; text-align: left; border: 1px solid black; width: 40%;">Business Unit</th>
                        <th style="padding: 5px; text-align: center; border: 1px solid black; width: 15%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in positions.data" :key="p.posid">
                        <td style="padding: 5px; text-align: left; border: 1px solid black;">{{ p.position }}</td>
                        <td style="padding: 5px; text-align: left; border: 1px solid black;">{{ p.unitname }}</td>
                        <td style="padding: 5px; text-align: center; border: 1px solid black;">{{ p.status === 1 ? 'Active' : 'Inactive' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";
import ConfirmAlert from "@/src/components/ConfirmAlert.vue";
import { usePositions } from "../composables/usePositions";

import PositionsHeader from "../components/PositionsHeader.vue";
import PositionsToolbar from "../components/PositionsToolbar.vue";
import PositionsTable from "../components/PositionsTable.vue";
import PositionFormModal from "../components/PositionFormModal.vue";
import PositionUploadModal from "../components/PositionUploadModal.vue";
import PositionPreviewModal from "../components/PositionPreviewModal.vue";

const {
    isLoading,
    positions,
    options,
    entriesPerPage,
    filterPos,
    add,
    edit,
    stats,
    inputClass,
    statusOptions,
    isCreateModalOpen,
    isEditModalOpen,
    isUploadModalOpen,
    isPreviewModalOpen,
    isDeleteModalOpen,
    selectedFile,
    filePreview,
    fileType,
    csvHeaders,
    csvData,
    printContent,
    updateEntries,
    changePage,
    filterPosition,
    openCreateModal,
    closeCreateModal,
    openEditModal,
    closeEditModal,
    openUploadModal,
    closeUploadModal,
    closePreviewModal,
    promptDelete,
    confirmDelete,
    addPosition,
    updatePosition,
    exportPosition,
    exportTemplate,
    handleFileChange,
    previewFile,
    uploadFile,
} = usePositions();
</script>

<style scoped>
.print-only {
    display: none;
}
</style>
