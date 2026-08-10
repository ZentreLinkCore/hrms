<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0 bg-slate-50/50 dark:bg-slate-950/50">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6 overflow-y-auto">

            <!-- Global HeaderBanner Component -->
            <HeaderBanner
                portal="employee"
                :breadcrumbs="[
                    { label: 'Compensation' },
                    { label: 'Payslip Statements' }
                ]"
                title="My Payslip Statements"
                description="Access, review, and download official monthly pay slips, tax statements, and statutory breakdown records."
                icon-class="mdi-file-document-outline"
            >
                <template #actions>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 px-1 text-white/90 text-xs font-bold uppercase tracking-wider">
                            <span>Year:</span>
                        </div>
                        <div class="w-36 text-slate-800 dark:text-slate-100">
                            <CSelect
                                v-model="selectedYear"
                                :options="yearOptions"
                                placeholder="Select Year"
                                :searchable="false"
                                :clearable="false"
                            />
                        </div>
                    </div>
                </template>
            </HeaderBanner>

            <!-- Search Bar & Filters Bar -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
                <!-- Search Input -->
                <div class="relative w-full md:w-80">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search coverage or month..."
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#CB793A]/30 focus:border-[#CB793A] transition-all"
                    />
                    <button
                        v-if="searchQuery"
                        @click="searchQuery = ''"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs"
                    >
                        <i class="mdi mdi-close-circle text-base"></i>
                    </button>
                </div>

                <!-- Status Filter Dropdown & Refresh -->
                <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                    <div class="w-full md:w-48">
                        <CSelect
                            v-model="statusFilter"
                            :options="statusOptions"
                            placeholder="Filter Status"
                            :searchable="false"
                            :clearable="false"
                        />
                    </div>
                    <button
                        type="button"
                        @click="fetchPeriods"
                        :disabled="isLoading"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-[#CB793A]/10 hover:text-[#9C5A22] dark:hover:text-[#E2A35A] transition-all shrink-0 cursor-pointer disabled:opacity-50"
                        title="Refresh List"
                    >
                        <i :class="['mdi mdi-refresh text-lg', { 'animate-spin': isLoading }]"></i>
                    </button>
                </div>
            </div>

            <!-- Period list + YTD summary -->
            <PayslipList
                :periods="filteredPeriods"
                :ytd="ytd"
                :selected-year="selectedYear"
                :is-loading="isLoading"
                @select="openPayslip"
                @reset-filters="resetFilters"
            />
        </div>

        <!-- Payslip viewer modal (shared component, themed emerald/chestnut) -->
        <PayslipDocumentModal
            v-model:show="showModal"
            :period="selected"
            :employee="employeeInfo"
            :company="companyInfo"
            :signatories="signatoriesInfo"
            accent="emerald"
            :ytd="payslipYtd"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { usePayslip } from '../composables/usePayslip';
import { useEmployeePayslipApi } from '../api/payslip.api';
import PayslipList from '../components/PayslipList.vue';
import PayslipDocumentModal from '@/src/components/payslip/PayslipDocumentModal.vue';

const {
    selectedYear,
    searchQuery,
    statusFilter,
    yearOptions,
    statusOptions,
    filteredPeriods,
    ytd,
    isLoading,
    fetchPeriods,
    resetFilters,
} = usePayslip();

const api = useEmployeePayslipApi();

const showModal = ref(false);
const selected = ref(null);
const employeeInfo = ref(null);
const companyInfo = ref(null);
const signatoriesInfo = ref([]);
const payslipYtd = ref(null);
const isLoadingDetail = ref(false);

const openPayslip = async (period) => {
    isLoadingDetail.value = true;
    try {
        const response = await api.getPayslipDetail({ id: period.id });
        selected.value = response?.period || period;
        employeeInfo.value = response?.employee || null;
        companyInfo.value = response?.company || null;
        signatoriesInfo.value = response?.signatories || [];
        payslipYtd.value = response?.ytd || null;
        showModal.value = true;
    } catch (e) {
        console.warn("Failed to load payslip detail from API, showing period details:", e);
        // Fallback to local period details if API call fails
        selected.value = period;
        showModal.value = true;
    } finally {
        isLoadingDetail.value = false;
    }
};
</script>



