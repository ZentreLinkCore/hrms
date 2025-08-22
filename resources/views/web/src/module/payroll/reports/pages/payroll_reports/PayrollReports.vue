<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payroll Reports</li>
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
            <div v-for="(pr, index) in payreports" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="pr.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ pr.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="pr.path">View Report</router-link>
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

    const payreports = [
        { name: "Payroll Summary", icon: "mdi mdi-finance", path: "/payroll/payroll-reports/payroll-summary" },
        { name: "Payslip", icon: "mdi mdi-file-eye", path: "/payroll/payroll-reports/payslip" },
        { name: "YTD Report", icon: "mdi mdi-file-table-outline", path: "/payroll/payroll-reports/ytd-report" },
        { name: "13th Month Pro-rate", icon: "mdi mdi-calendar-month", path: "/payroll/payroll-reports/13th-month-pro-rate" }
    ];
</script>