<template>
    <div class="p-6 space-y-6">
        <!-- Header Banner -->
        <HeaderBanner
            portal="payroll"
            title="Overtime Rates"
            description="Manage overtime rate multipliers, transaction class mappings, and chart of account assignments"
            iconClass="mdi-clock-time-eight-outline"
            :breadcrumbs="[
                { label: 'Payroll Access' },
                { label: 'Maintenance' },
                { label: 'Overtime Rates' }
            ]"
        >
            <template #actions>
                <button
                    @click="exportToExcel"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 text-white font-semibold text-xs transition-all border border-white/20 flex items-center gap-2 shadow-sm backdrop-blur-md cursor-pointer"
                >
                    <i class="mdi mdi-export-variant text-base"></i>
                    <span>Export Excel</span>
                </button>

                <button
                    @click="openUploadModal"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 text-white font-semibold text-xs transition-all border border-white/20 flex items-center gap-2 shadow-sm backdrop-blur-md cursor-pointer"
                >
                    <i class="mdi mdi-upload text-base"></i>
                    <span>Import Excel</span>
                </button>

                <button
                    @click="openCreateModal"
                    class="px-4 py-2.5 rounded-xl bg-white text-cyan-900 hover:bg-cyan-50 active:bg-cyan-100 font-semibold text-xs transition-all flex items-center gap-2 shadow-md cursor-pointer"
                >
                    <i class="mdi mdi-plus text-base"></i>
                    <span>Add Rate</span>
                </button>
            </template>
        </HeaderBanner>

        <!-- Success Notification -->
        <div
            v-if="successMessage"
            class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-xs text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm"
        >
            <div class="flex items-center gap-2.5">
                <i class="mdi mdi-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
                <span>{{ successMessage }}</span>
            </div>
            <button @click="successMessage = ''" class="text-emerald-600 dark:text-emerald-400 hover:opacity-80">
                <i class="mdi mdi-close text-base"></i>
            </button>
        </div>

        <!-- Error Notification -->
        <div
            v-if="errorMessage"
            class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center justify-between shadow-sm"
        >
            <div class="flex items-center gap-2.5">
                <i class="mdi mdi-alert-circle text-lg text-rose-600 dark:text-rose-400"></i>
                <span>{{ errorMessage }}</span>
            </div>
            <button @click="errorMessage = ''" class="text-rose-600 dark:text-rose-400 hover:opacity-80">
                <i class="mdi mdi-close text-base"></i>
            </button>
        </div>

        <!-- Filters Card -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <!-- Search -->
                <div class="relative">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by code or description..."
                        class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
                    />
                    <button
                        v-if="searchQuery"
                        @click="searchQuery = ''"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                    >
                        <i class="mdi mdi-close-circle text-sm"></i>
                    </button>
                </div>

                <!-- Status Filter -->
                <CSelect
                    v-model="selectedStatus"
                    :options="statusOptions"
                    placeholder="All Statuses"
                    :searchable="false"
                    :clearable="true"
                />

                <!-- Print Button -->
                <div class="flex justify-end">
                    <button
                        @click="printTable"
                        class="h-10 px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/80 text-slate-600 dark:text-slate-300 text-xs font-medium transition-all flex items-center gap-2 cursor-pointer"
                    >
                        <i class="mdi mdi-printer-outline text-base"></i>
                        <span>Print</span>
                    </button>
                </div>
            </div>

            <!-- Entries per page & Row Count -->
            <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <span>Show</span>
                    <select
                        v-model.number="entriesPerPage"
                        class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
                    >
                        <option :value="10">10</option>
                        <option :value="20">20</option>
                        <option :value="50">50</option>
                        <option :value="100">100</option>
                    </select>
                    <span>entries per page</span>
                </div>
                <span>Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} records</span>
            </div>
        </div>

        <!-- Data Table -->
        <OvertimeRatesTable
            :items="overtimeRatesList"
            :isLoading="isLoading"
            @edit="openEditModal"
            @delete="handleDelete"
        />

        <!-- Pagination -->
        <div class="flex items-center justify-end">
            <Pagination
                :data="{ from: pagination.from, to: pagination.to, total: pagination.total }"
                :currentPage="pagination.current_page"
                :totalPages="pagination.last_page"
                :isLoading="isLoading"
                @page-changed="fetchOvertimeRates"
            />
        </div>

        <!-- Form Modal (Create / Edit) -->
        <OvertimeRateFormModal
            v-model:show="isFormModalOpen"
            :item="selectedItem"
            :transactionClasses="transactionClassOptions"
            :coaList="coaOptions"
            :isSaving="isSaving"
            @save="handleSave"
        />

        <!-- Upload Modal -->
        <OvertimeRateUploadModal
            v-model:show="isUploadModalOpen"
            @uploaded="handleUploaded"
        />

        <!-- Delete Confirm Modal -->
        <Modal :show="isDeleteModalOpen" dialogClass="max-w-md" @update:show="isDeleteModalOpen = $event">
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
                        <i class="mdi mdi-alert-outline text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Overtime Rate</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">This action is permanent and cannot be undone.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 dark:text-slate-300 bg-rose-50/60 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40 rounded-xl p-3">
                    Are you sure you want to delete this overtime rate record? All associated configurations will be lost.
                </p>

                <div class="flex items-center justify-end gap-3 pt-1">
                    <button
                        @click="isDeleteModalOpen = false"
                        class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer"
                    >
                        Cancel
                    </button>
                    <button
                        @click="confirmDelete"
                        :disabled="isLoading"
                        class="px-5 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-md shadow-rose-600/25 transition-all flex items-center gap-2 disabled:opacity-60 cursor-pointer"
                    >
                        <i v-if="isLoading" class="fa fa-spinner animate-spin"></i>
                        <span>{{ isLoading ? 'Deleting...' : 'Delete Rate' }}</span>
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import OvertimeRatesTable from './components/OvertimeRatesTable.vue';
import OvertimeRateFormModal from './components/OvertimeRateFormModal.vue';
import OvertimeRateUploadModal from './components/OvertimeRateUploadModal.vue';
import { useOvertimeRates } from './composables/useOvertimeRates';
import type { OvertimeRateItem, OvertimeRateFormData } from './types/types.overtime_rates';

const {
    isLoading,
    isSaving,
    overtimeRatesList,
    pagination,
    searchQuery,
    selectedStatus,
    entriesPerPage,
    transactionClassOptions,
    coaOptions,
    isFormModalOpen,
    isUploadModalOpen,
    selectedItem,
    fetchOvertimeRates,
    openCreateModal,
    openEditModal,
    openUploadModal,
    saveOvertimeRate,
    deleteOvertimeRate,
    exportToExcel,
    printTable
} = useOvertimeRates();

const successMessage = ref('');
const errorMessage = ref('');
const isDeleteModalOpen = ref(false);
const pendingDeleteId = ref<number | null>(null);

const statusOptions = [
    { id: 1, text: 'Active' },
    { id: 0, text: 'Disabled' }
];

function handleDelete(id: number) {
    pendingDeleteId.value = id;
    isDeleteModalOpen.value = true;
}

async function confirmDelete() {
    if (!pendingDeleteId.value) return;
    try {
        await deleteOvertimeRate(pendingDeleteId.value);
        isDeleteModalOpen.value = false;
        pendingDeleteId.value = null;
        successMessage.value = 'Overtime rate deleted successfully.';
        setTimeout(() => { successMessage.value = ''; }, 3500);
    } catch {
        errorMessage.value = 'Failed to delete overtime rate. Please try again.';
    }
}

async function handleSave(formData: OvertimeRateFormData) {
    try {
        await saveOvertimeRate(formData);
        successMessage.value = formData.id
            ? 'Overtime rate updated successfully.'
            : 'Overtime rate created successfully.';
        setTimeout(() => { successMessage.value = ''; }, 3500);
    } catch {
        errorMessage.value = 'Failed to save overtime rate. Please try again.';
    }
}

function handleUploaded() {
    fetchOvertimeRates(1);
    successMessage.value = 'Overtime rates uploaded successfully.';
    setTimeout(() => { successMessage.value = ''; }, 3500);
}
</script>