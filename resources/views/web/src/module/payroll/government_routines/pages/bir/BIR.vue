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
                <li class="breadcrumb-item active" aria-current="page">BIR</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">BIR</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(bir, index) in bircategory" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="bir.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ bir.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="bir.path">View Report</router-link>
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

    const bircategory = [
        { name: "Employer Details", icon: "mdi mdi-card-account-details-star", path: "/payroll/bir/employer-details" },
        { name: "Periodic Tax Table", icon: "mdi mdi-timetable", path: "/payroll/bir/periodic-tax-table" },
        { name: "Annual Tax Table", icon: "mdi mdi-table-arrow-up", path: "/payroll/bir/annual-tax-table" },
        { name: "Monthly ITW", icon: "mdi mdi-calendar-start", path: "/payroll/bir/monthly-ITW" },
        { name: "BIR 1601C", icon: "mdi mdi-file-clock-outline", path: "/payroll/bir/bir-1601C" },
        { name: "BIR Form 2316", icon: "mdi mdi-file-account", path: "/payroll/bir/bir-form-2316" },
        { name: "BIR 1604C", icon: "mdi mdi-file-chart", path: "/payroll/bir/bir-1604C" },
        { name: "Schedule 1 - Alphalist of Employees", icon: "mdi mdi-chart-box-outline", path: "/payroll/bir/schedule-1-alphalist-of-employees" },
        { name: "Schedule 2 - Alphalist of Minimum Wage Earners", icon: "mdi mdi-chart-line", path: "/payroll/bir/schedule-2-alphalist-of-minimum-wage-earners" }
    ];
</script>