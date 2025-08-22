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
                <li class="breadcrumb-item active" aria-current="page">Timekeeping Applications</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Applications</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(app, index) in tkapplication" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="app.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ app.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="app.path">View Report</router-link>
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

    const tkapplication = [
        { name: "Change Shift", icon: "mdi mdi-account-edit-outline", path: "/timekeeping/applications/change-shift" },
        { name: "Log Sheet", icon: "mdi mdi-clipboard-edit-outline", path: "/timekeeping/applications/logsheet" },
        { name: "Overtime", icon: "mdi mdi-clock-edit-outline", path: "/timekeeping/applications/overtime" },
        { name: "Official Business Trip", icon: "mdi mdi-airplane-clock", path: "/timekeeping/applications/official-business-trip" },
        { name: "Leaves", icon: "mdi mdi-car", path: "/timekeeping/applications/leaves" },
        { name: "Cancelled Applications", icon: "mdi mdi-timer-cancel-outline", path: "/timekeeping/applications/cancelled-applications" },
        { name: "Duty Roster", icon: "mdi mdi-table-clock", path: "/timekeeping/applications/duty-roster" }
    ];
</script>