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
                <li class="breadcrumb-item active" aria-current="page">Timesheet Adjustment</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Timesheet Adjustment</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(tsa, index) in tsadjustment" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="tsa.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ tsa.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="tsa.path">View Report</router-link>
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

    const tsadjustment = [
        { name: "Change Shift", icon: "mdi mdi-account-multiple-outline", path: "reports/adj-change-shift" },
        { name: "Logsheet", icon: "mdi mdi-file-document-edit-outline", path: "reports/adj-logsheet" },
        { name: "Overtime", icon: "mdi mdi-file-clock-outline", path: "reports/adj_overtime" },
        { name: "Official Business Trip", icon: "mdi mdi-car", path: "reports/adj_obtrip" },
        { name: "Leaves", icon: "mdi mdi-account-arrow-down-outline", path: "reports/adj-leaves" },
    ];
</script>