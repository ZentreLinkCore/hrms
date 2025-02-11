<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">PAYROLL ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Government Routines</a></li>
                <li class="breadcrumb-item active" aria-current="page">SSS</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">SSS</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(sss, index) in ssscategory" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="sss.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ sss.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="sss.path">View Report</router-link>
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

    const ssscategory = [
        { name: "Employer Details", icon: "mdi mdi-card-account-details-star", path: "gov-routines/sss-employer-details" },
        { name: "Table", icon: "mdi mdi-table-question", path: "gov-routines/sss-table" },
        { name: "Monthly Contribution", icon: "mdi mdi-calendar-start", path: "gov-routines/sss-monthly-cont" },
        { name: "Loan Remittance", icon: "mdi mdi-calendar-export", path: "gov-routines/sss-loan-remittance" }
    ];
</script>