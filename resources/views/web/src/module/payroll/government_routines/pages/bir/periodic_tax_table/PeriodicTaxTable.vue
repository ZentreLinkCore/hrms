<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Processing BIR Statutory Tax Schedules..." />
    </Teleport>

    <!-- Floating Feedback Toast -->
    <Transition name="fade">
      <div
        v-if="toastMessage"
        :class="[
          'fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold shadow-xl border backdrop-blur-md transition-all',
          toastMessage.type === 'success'
            ? 'bg-emerald-900/90 text-emerald-100 border-emerald-500/40'
            : toastMessage.type === 'error'
            ? 'bg-rose-900/90 text-rose-100 border-rose-500/40'
            : 'bg-cyan-900/90 text-cyan-100 border-cyan-500/40'
        ]"
      >
        <i
          :class="[
            'mdi text-lg',
            toastMessage.type === 'success'
              ? 'mdi-check-circle-outline text-emerald-400'
              : toastMessage.type === 'error'
              ? 'mdi-alert-circle-outline text-rose-400'
              : 'mdi-information-outline text-cyan-400'
          ]"
        ></i>
        <span>{{ toastMessage.text }}</span>
      </div>
    </Transition>

    <!-- Header Banner & Statutory Metrics -->
    <PeriodicTaxHeader :stats="stats" :formatCurrency="formatCurrency" />

    <!-- Frequency Tabs Selector (Semi-Monthly, Monthly, Bi-Weekly, Weekly, Daily) -->
    <PeriodicTaxFrequencyTabs v-model:selectedFrequency="selectedFrequency" />

    <!-- Data Grid & Search Toolbar -->
    <PeriodicTaxGrid
      :bracketsList="bracketsList"
      :isLoading="isLoading"
      v-model:searchQuery="searchQuery"
      v-model:statusFilter="statusFilter"
      :formatCurrency="formatCurrency"
      @openCreate="openCreateModal"
      @openCalculator="openCalculatorModal"
      @edit="openEditModal"
      @delete="openDeleteConfirm"
      @reset="resetFilters"
    />

    <!-- Add / Edit Bracket Form Modal -->
    <PeriodicTaxFormModal
      :isOpen="isFormModalOpen"
      :bracketData="selectedBracket"
      :defaultFrequency="selectedFrequency"
      @close="isFormModalOpen = false"
      @save="handleSaveBracket"
    />

    <!-- Interactive Tax Calculator Modal -->
    <PeriodicTaxCalculatorModal
      :isOpen="isCalculatorModalOpen"
      :initialFrequency="selectedFrequency"
      :initialSalary="25000"
      @close="isCalculatorModalOpen = false"
    />

    <!-- Delete Confirmation Modal -->
    <ConfirmAlert
      :show="isConfirmDeleteOpen"
      @update:show="isConfirmDeleteOpen = $event"
      title="Delete BIR Tax Bracket"
      message="Are you sure you want to delete this BIR withholding tax bracket? This action cannot be undone."
      type="danger"
      confirmText="Yes, Delete Bracket"
      @confirm="confirmDelete"
    />
  </div>
</template>

<script setup lang="ts">
import LoadingState from '@/src/components/LoadingState.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';

import PeriodicTaxHeader from './components/PeriodicTaxHeader.vue';
import PeriodicTaxFrequencyTabs from './components/PeriodicTaxFrequencyTabs.vue';
import PeriodicTaxGrid from './components/PeriodicTaxGrid.vue';
import PeriodicTaxFormModal from './components/PeriodicTaxFormModal.vue';
import PeriodicTaxCalculatorModal from './components/PeriodicTaxCalculatorModal.vue';

import { useBirPeriodicTaxTable } from './composables/useBirPeriodicTaxTable';

const {
  isLoading,
  bracketsList,
  selectedFrequency,
  searchQuery,
  statusFilter,
  stats,
  isFormModalOpen,
  isCalculatorModalOpen,
  isConfirmDeleteOpen,
  selectedBracket,
  toastMessage,
  openCreateModal,
  openEditModal,
  openDeleteConfirm,
  confirmDelete,
  handleSaveBracket,
  openCalculatorModal,
  resetFilters,
  formatCurrency,
} = useBirPeriodicTaxTable();
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}
</style>