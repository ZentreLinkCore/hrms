<style scoped>
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Employment Record</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Employment Record Reports</h5>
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
                            <router-link class="btn btn-primary btn-sm" :to="ca.path">View Report</router-link>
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
        { name: "Hired Dates", icon: "mdi mdi-calendar-clock", path: "master-file-reports/hiredate" },
        { name: "Birthday", icon: "mdi mdi-calendar-account", path: "master-file-reports/birthday" },
        { name: "Contacts", icon: "mdi mdi-card-account-phone", path: "master-file-reports/contacts" },
        { name: "Classifications", icon: "mdi mdi-account-tie", path: "master-file-reports/classification" },
        { name: "Compensation & Benefits", icon: "mdi mdi-account-cash-outline", path: "master-file-reports/compensation-benefits" },
        { name: "Resigned Employees", icon: "mdi mdi-account-box-minus-outline", path: "master-file-reports/resignee" },
        { name: "Daily Temperature", icon: "mdi mdi-thermometer-check", path: "master-file-reports/daily-temperature" }
    ];
</script>