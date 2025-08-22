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
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Reports</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Timekeeping Reports</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(tkr, index) in tkreports" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="tkr.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ tkr.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="tkr.path">View Report</router-link>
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

    const tkreports = [
        { name: "Leave Usage", icon: "mdi mdi-account-arrow-right", path: "timekeeping-reports/leave-usage" },
        { name: "Overtime", icon: "mdi mdi-sort-clock-descending", path: "timekeeping-reports/overtime" },
        { name: "Night Differential", icon: "mdi mdi-timer-settings-outline", path: "timekeeping-reports/night-differential" },
        { name: "Absences", icon: "mdi mdi-account-minus", path: "timekeeping-reports/absences" },
        { name: "Tardiness", icon: "mdi mdi-account-minus-outline", path: "timekeeping-reports/tardiness" },
        { name: "Undertime", icon: "mdi mdi-account-convert", path: "timekeeping-reports/undertime" }
    ];
</script>