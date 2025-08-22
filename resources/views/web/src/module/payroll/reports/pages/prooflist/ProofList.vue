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
                <li class="breadcrumb-item active" aria-current="page">Prooflist Reports</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Prooflist Reports</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(pf, index) in prooflist" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="pf.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ pf.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="pf.path">View Report</router-link>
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

    const prooflist = [
        { name: "Payroll Register", icon: "mdi mdi-cash-sync", path: "/payroll/prooflist/payroll-register" },
        { name: "Deduction Detail", icon: "mdi mdi-cash-remove", path: "/payroll/prooflist/deduction-detail" },
        { name: "Loan Detail", icon: "mdi mdi-cash-minus", path: "/payroll/prooflist/loan-detail" },
        { name: "Transaction Detail", icon: "mdi mdi-briefcase-minus-outline", path: "/payroll/prooflist/transaction-detail" },
        { name: "Overtime Detail", icon: "mdi mdi-account-cash", path: "/payroll/prooflist/overtime-detail" },
        { name: "Control Total Schedule", icon: "mdi mdi-store-clock-outline", path: "/payroll/prooflist/control-total-schedule" }
    ];
</script>