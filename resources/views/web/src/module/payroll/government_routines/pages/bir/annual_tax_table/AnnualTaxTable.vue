<template>
  <div class="space-y-6 pb-12">
    <!-- Header Banner & Metric Cards -->
    <AnnualTaxHeader
      :stats="summaryStats"
      :format-currency="formatCurrency"
    />

    <!-- Main Bracket Table Grid & Toolbar -->
    <AnnualTaxGrid
      v-model:search-query="searchQuery"
      v-model:status-filter="statusFilter"
      :brackets="filteredBrackets"
      :is-loading="isLoading"
      :format-currency="formatCurrency"
      @open-create="openCreateModal"
      @edit="openEditModal"
      @delete="handleDeleteBracket"
      @open-calculator="openCalculatorModal"
      @refresh="fetchBrackets"
    />

    <!-- Add/Edit Bracket Modal -->
    <AnnualTaxFormModal
      :is-open="isFormModalOpen"
      :bracket-data="selectedBracket"
      @close="closeFormModal"
      @save="handleSaveBracket"
    />

    <!-- Interactive Annual Tax Reconciliation Sandbox Modal -->
    <AnnualTaxCalculatorModal
      :is-open="isCalcModalOpen"
      :calc-loading="calcLoading"
      :result="calcResult"
      :format-currency="formatCurrency"
      @close="closeCalculatorModal"
      @calculate="handleRunLookup"
    />
  </div>
</template>

<script setup lang="ts">
import { useBirAnnualTaxTable } from './composables/useBirAnnualTaxTable';
import AnnualTaxHeader from './components/AnnualTaxHeader.vue';
import AnnualTaxGrid from './components/AnnualTaxGrid.vue';
import AnnualTaxFormModal from './components/AnnualTaxFormModal.vue';
import AnnualTaxCalculatorModal from './components/AnnualTaxCalculatorModal.vue';

const {
  isLoading,
  filteredBrackets,
  searchQuery,
  statusFilter,
  summaryStats,
  isFormModalOpen,
  isCalcModalOpen,
  selectedBracket,
  calcLoading,
  calcResult,
  fetchBrackets,
  openCreateModal,
  openEditModal,
  closeFormModal,
  handleSaveBracket,
  handleDeleteBracket,
  openCalculatorModal,
  closeCalculatorModal,
  handleRunLookup,
  formatCurrency,
} = useBirAnnualTaxTable();
</script>