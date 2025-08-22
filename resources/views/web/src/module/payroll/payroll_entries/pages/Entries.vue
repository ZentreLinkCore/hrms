<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Entries</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payroll Entries</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Payroll Reports</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(pe, index) in payentries" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="pe.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ pe.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="pe.path">View Report</router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref } from "vue";

    const isLoading = ref(false);

    const payentries = [
        { name: "Timesheet Summary", icon: "mdi mdi-text-box-check-outline", path: "/payroll/timesheet-summary" },
        { name: "Batch Entries", icon: "mdi mdi-file-import", path: "/payroll/batch-entries" },
        { name: "Recurring Entries", icon: "mdi mdi-file-document-refresh-outline", path: "/payroll/recurring-entries" },
        { name: "Service Charge", icon: "mdi mdi-cash-refund", path: "/payroll/service-charges" },
        { name: "Loans", icon: "mdi mdi-cash-minus", path: "/payroll/loans" },
        { name: "Bonus/Special", icon: "mdi mdi-cash-clock", path: "/payroll/bonus-special" }
    ];
</script>