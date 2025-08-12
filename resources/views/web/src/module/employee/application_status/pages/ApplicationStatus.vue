<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">EMPLOYEE ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Status</a></li>
                <li class="breadcrumb-item active" aria-current="page">Application Status</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Application Status</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="(ca, index) in categories" :key="index" class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <span :class="ca.icon" style="font-size: 34px; margin-right: 8px;"></span>
                        </div>
                        <div class="text-center mt-2">
                            <p class="font-size-16">{{ ca.name }}</p>
                        </div>
                        <div class="d-grid gap-2 pt-4">
                            <router-link class="btn btn-primary btn-sm" :to="ca.path">View Status</router-link>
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

    const categories = [
        { name: "Log Sheet", icon: "mdi mdi-account-check", path: "application-status/log-sheet" },
        { name: "Change Shift", icon: "mdi mdi-account-sync", path: "application-status/change-shift" },
        { name: "Overtime", icon: "mdi mdi-clock-plus", path: "application-status/overtime" },
        { name: "Official Business Trip", icon: "mdi mdi-airplane-clock", path: "application-status/official-business-trip" },
        { name: "Leaves", icon: "mdi mdi-layers-plus", path: "application-status/leaves" }
    ];
</script>