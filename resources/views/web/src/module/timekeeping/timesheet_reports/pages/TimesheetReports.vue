<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">TIMEKEEPER'S ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Timesheet Reports</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Timesheet Reports</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(tsr, index) in tsreport" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="tsr.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ tsr.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="tsr.path">View Report</router-link>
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

    const tsreport = [
        { name: "Timesheet Details", icon: "mdi mdi-file-document-check-outline", path: "/timekeeping/timesheet-reports/timesheet-details" },
        { name: "Timesheet Summary", icon: "mdi mdi-file-sign", path: "/timekeeping/timesheet-reports/timesheet-summary" },
        { name: "Absences", icon: "mdi mdi-account-minus-outline", path: "/timekeeping/timesheet-reports/absences" },
        { name: "Tardiness", icon: "mdi mdi-account-alert-outline", path: "/timekeeping/timesheet-reports/tardiness" },
        { name: "Undertime", icon: "mdi mdi-account-clock-outline", path: "/timekeeping/timesheet-reports/undertime" },
        { name: "Overtime", icon: "mdi mdi-file-clock-outline", path: "/timekeeping/timesheet-reports/overtime" },
        { name: "Night Premium", icon: "mdi mdi-sun-clock-outline", path: "/timekeeping/timesheet-reports/night-premium" }
    ];
</script>