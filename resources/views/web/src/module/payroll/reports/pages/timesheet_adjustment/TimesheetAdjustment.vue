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
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Adjustment Reports</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Timekeeping Adjustment Reports</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(tka, index) in tkadj" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="tka.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ tka.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="tka.path">View Report</router-link>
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

    const tkadj = [
        { name: "Change Shift", icon: "mdi mdi-camera-switch-outline", path: "/payroll/timesheet-adjustment/change-shift" },
        { name: "Logsheet", icon: "mdi mdi-account-edit", path: "/payroll/timesheet-adjustment/logsheet" },
        { name: "Overtime", icon: "mdi mdi-clock-time-five", path: "/payroll/timesheet-adjustment/overtime" },
        { name: "Official Business Trip", icon: "mdi mdi-airplane-clock", path: "/payroll/timesheet-adjustment/official-business-trip" },
        { name: "Leaves", icon: "mdi mdi-account-arrow-right-outline", path: "/payroll/timesheet-adjustment/leaves" }
    ];
</script>