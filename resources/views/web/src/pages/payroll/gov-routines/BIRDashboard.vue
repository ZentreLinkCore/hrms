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
        { name: "Employer Details", icon: "mdi mdi-card-account-details-star", path: "gov-routines/bir-employer-details" },
        { name: "Periodic Tax Table", icon: "mdi mdi-timetable", path: "gov-routines/bir-periodic-table" },
        { name: "Annual Tax Table", icon: "mdi mdi-table-arrow-up", path: "gov-routines/bir-annual-table" },
        { name: "Monthly ITW", icon: "mdi mdi-calendar-start", path: "gov-routines/bir-monthly-itw" },
        { name: "BIR 1601C", icon: "mdi mdi-file-clock-outline", path: "gov-routines/bir-1601c" },
        { name: "BIR Form 2316", icon: "mdi mdi-file-account", path: "gov-routines/bir-2316" },
        { name: "BIR 1604C", icon: "mdi mdi-file-chart", path: "gov-routines/bir-1604c" },
        { name: "Schedule 1 - Alphalist of Employees", icon: "mdi mdi-chart-box-outline", path: "gov-routines/bir-schedule1" },
        { name: "Schedule 2 - Alphalist of Minimum Wage Earners", icon: "mdi mdi-chart-line", path: "gov-routines/bir-schedule2" }
    ];
</script>