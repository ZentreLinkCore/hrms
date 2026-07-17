<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Loading overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading && !loans.length" message="Loading Loans..." />
    </Teleport>

    <!-- ── Header Banner ─────────────────────────────────────────────────── -->
    <div class="relative overflow-hidden rounded-2xl bg-linear-to-r from-cyan-700 via-cyan-600 to-sky-600 p-6 shadow-lg border border-cyan-500/20">
      <!-- Decorative rings -->
      <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full border-2 border-white/10 pointer-events-none"></div>
      <div class="absolute -right-4 -top-4 w-32 h-32 rounded-full border-2 border-white/10 pointer-events-none"></div>

      <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center shadow-sm">
              <i class="mdi mdi-bank-outline text-white text-xl"></i>
            </div>
            <div>
              <h1 class="text-lg font-black text-white leading-tight">Employee Loans</h1>
              <p class="text-[11px] text-cyan-100 font-semibold">Track and deduct employee loan amortizations across the payroll cycle.</p>
            </div>
          </div>
          <!-- Breadcrumb -->
          <nav class="flex items-center gap-1.5 text-[10px] text-cyan-200/80 font-semibold uppercase tracking-wider mt-2">
            <span>Payroll Access</span>
            <i class="mdi mdi-chevron-right text-xs"></i>
            <span>Payroll Entries</span>
            <i class="mdi mdi-chevron-right text-xs"></i>
            <span class="text-white font-black">Loans</span>
          </nav>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Generate amortizations -->
          <button
            @click="openGenerateModal"
            class="flex items-center gap-2 px-4 py-2.5 text-xs font-black bg-white/15 hover:bg-white/25 text-white rounded-xl border border-white/20 transition-all hover:shadow-sm"
          >
            <i class="mdi mdi-lightning-bolt text-sm"></i>
            Generate
          </button>
          <!-- Issue loan -->
          <button
            @click="openAddLoan"
            class="flex items-center gap-2 px-4 py-2.5 text-xs font-black bg-white text-cyan-700 hover:bg-cyan-50 rounded-xl shadow-sm transition-all hover:shadow-md"
          >
            <i class="mdi mdi-plus text-sm"></i>
            Issue Loan
          </button>
        </div>
      </div>
    </div>

    <!-- ── Filter Bar ──────────────────────────────────────────────────────── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col sm:flex-row items-center gap-3">
      <!-- Search -->
      <div class="relative flex-1 w-full">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-base pointer-events-none"></i>
        <input
          v-model="filters.search"
          type="text"
          placeholder="Search by employee name, ID, or reference..."
          class="w-full text-xs pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/20 text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 dark:focus:border-cyan-400 outline-none transition-all"
        />
      </div>

      <!-- Loan Type filter -->
      <div class="w-full sm:w-48">
        <CSelect
          v-model="filters.idloantype"
          placeholder="All loan types"
          :options="[{ id: '', name: 'All Types' }, ...loanTypes]"
          option-label="name"
          option-value="id"
        />
      </div>

      <!-- Status filter -->
      <div class="w-full sm:w-40">
        <CSelect
          v-model="filters.status"
          placeholder="All statuses"
          :options="[
            { value: '', label: 'All Statuses' },
            { value: 'active', label: 'Active' },
            { value: 'paid', label: 'Paid' },
            { value: 'suspended', label: 'Suspended' },
          ]"
          option-label="label"
          option-value="value"
        />
      </div>

      <!-- Per-page -->
      <div class="flex items-center gap-2 shrink-0">
        <label class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold whitespace-nowrap">Show</label>
        <select
          v-model="filters.per_page"
          @change="changePage(1)"
          class="text-xs px-2 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 focus:ring-2 focus:ring-cyan-500/30 outline-none"
        >
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
      </div>
    </div>

    <!-- ── Loans Table ────────────────────────────────────────────────────── -->
    <LoansTable
      :loans="loans"
      :is-loading="isLoading"
      :total="total"
      :current-page="filters.page"
      :last-page="lastPage"
      :pagination-from="paginationFrom"
      :pagination-to="paginationTo"
      @edit-loan="openEditLoan"
      @open-ledger="openLedger"
      @suspend-loan="suspendLoan"
      @page-changed="changePage"
    />

    <!-- ── Loan Form Modal ────────────────────────────────────────────────── -->
    <LoanFormModal
      v-model:show="isLoanFormOpen"
      :is-edit-mode="isEditMode"
      :is-submitting="isSubmitting"
      :form="loanForm"
      :loan-types="loanTypes"
      :periods="periods"
      @submit="submitLoanForm"
      @derive-amort="deriveAmort"
    />

    <!-- ── Ledger Modal ───────────────────────────────────────────────────── -->
    <LoanLedgerModal
      v-model:show="isLedgerOpen"
      :is-loading="isLedgerLoading"
      :loan="ledgerLoan"
      :schedule="ledgerSchedule"
    />

    <!-- ── Generate Amortizations Modal ──────────────────────────────────── -->
    <GenerateAmortizationsModal
      v-model:show="isGenerateOpen"
      v-model:periodId="generatePeriodId"
      :is-loading="isGenerateLoading"
      :is-submitting="isGenerateSubmitting"
      :periods="periods"
      :preview-items="generatePreviewItems"
      :total-amount="generateTotalAmount"
      :is-previewed="isPreviewed"
      @preview="previewGenerate"
      @confirm="confirmGenerate"
      @reset-preview="isPreviewed = false; generatePreviewItems = []; generateTotalAmount = 0"
    />

    <!-- ── Confirm Delete Modal ───────────────────────────────────────────── -->
    <Modal :show="isConfirmDeleteOpen" dialog-class="max-w-sm" @update:show="isConfirmDeleteOpen = $event">
      <div class="px-6 py-5 bg-white dark:bg-slate-900 rounded-2xl">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0">
            <i class="mdi mdi-alert-outline text-red-600 dark:text-red-400 text-xl"></i>
          </div>
          <div>
            <h3 class="text-sm font-black text-slate-800 dark:text-white">Delete Loan?</h3>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">This will permanently remove the loan record. Active posted period entries will not be affected.</p>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2">
          <button
            @click="isConfirmDeleteOpen = false"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 transition-colors"
          >
            Cancel
          </button>
          <button
            @click="confirmDelete"
            :disabled="isDeleting"
            class="px-4 py-2 text-xs font-black text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors flex items-center gap-1.5 disabled:opacity-60"
          >
            <i v-if="isDeleting" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-trash-can-outline text-sm"></i>
            {{ isDeleting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { defineAsyncComponent } from 'vue';
import { useLoans } from './composables/useLoans';
import LoansTable from './components/LoansTable.vue';
import LoanFormModal from './components/LoanFormModal.vue';
import LoanLedgerModal from './components/LoanLedgerModal.vue';
import GenerateAmortizationsModal from './components/GenerateAmortizationsModal.vue';

const Modal = defineAsyncComponent(() => import('@/src/components/Modal.vue'));
const LoadingState = defineAsyncComponent(() => import('@/src/components/LoadingState.vue'));

const {
  // list
  isLoading, loans, total, lastPage,
  // filters + pagination
  filters, changePage, paginationFrom, paginationTo,
  // supporting data
  loanTypes, periods,
  // form
  isLoanFormOpen, isEditMode, isSubmitting, loanForm,
  openAddLoan, openEditLoan, submitLoanForm, deriveAmort,
  // suspend
  suspendLoan,
  // ledger
  isLedgerOpen, isLedgerLoading, ledgerLoan, ledgerSchedule, openLedger,
  // generate
  isGenerateOpen, isGenerateLoading, isGenerateSubmitting,
  generatePeriodId, generatePreviewItems, generateTotalAmount, isPreviewed,
  openGenerateModal, previewGenerate, confirmGenerate,
  // delete
  isConfirmDeleteOpen, isDeleting, confirmDelete,
} = useLoans();
</script>