<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6 overflow-y-auto">

            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <span class="font-medium">Employee</span>
                <i class="mdi mdi-chevron-right text-xs text-slate-400"></i>
                <span class="font-medium">Compensation</span>
                <i class="mdi mdi-chevron-right text-xs text-slate-400"></i>
                <span class="font-semibold text-slate-900 dark:text-white">Payslip</span>
            </nav>

            <!-- Header + Year filter -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">My Payslips</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-0.5">
                        Click any period below to view or download your payslip.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Year:</label>
                    <select v-model="selectedYear"
                        class="px-3 py-2 text-sm border border-slate-205 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-sm">
                        <option value="2026">2026</option>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                    </select>
                </div>
            </div>

            <!-- Period list + YTD summary -->
            <PayslipList
                :periods="filteredPeriods"
                :ytd="ytd"
                :selected-year="selectedYear"
                @select="openPayslip"
            />
        </div>

        <!-- Payslip viewer modal (shared component, themed emerald) -->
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
import { usePayslip } from '../composables/usePayslip';
import { useEmployeePayslipApi } from '../api/payslip.api';
import PayslipList  from '../components/PayslipList.vue';
import PayslipDocumentModal from '@/src/components/payslip/PayslipDocumentModal.vue';

const { selectedYear, filteredPeriods, ytd } = usePayslip();
const api = useEmployeePayslipApi();

const showModal = ref(false);
const selected  = ref(null);
const employeeInfo = ref(null);
const companyInfo = ref(null);
const signatoriesInfo = ref([]);
const payslipYtd = ref(null);
const isLoadingDetail = ref(false);

const openPayslip = async (period) => {
    isLoadingDetail.value = true;
    try {
        const response = await api.getPayslipDetail({ id: period.id });
        selected.value = response.period;
        employeeInfo.value = response.employee;
        companyInfo.value = response.company;
        signatoriesInfo.value = response.signatories;
        payslipYtd.value = response.ytd;
        showModal.value = true;
    } catch (e) {
        console.error("Failed to load payslip detail:", e);
    } finally {
        isLoadingDetail.value = false;
    }
};
</script>

