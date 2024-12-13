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
        { name: "Educational Attainment", icon: "mdi mdi-school-outline", path: "employment-record/educational-attainment" },
        { name: "Employment History", icon: "mdi mdi-briefcase-outline", path: "employment-record/employment-history" },
        { name: "Employee Movement", icon: "mdi mdi-account-arrow-right-outline", path: "employment-record/emp-movement" },
        { name: "Examinations Taken", icon: "mdi mdi-newspaper-variant-outline", path: "employment-record/examinations-summary" },
        { name: "Licences", icon: "mdi mdi-card-account-details-outline", path: "employment-record/licences" },
        { name: "Trainings Taken", icon: "mdi mdi-account-supervisor-circle-outline", path: "employment-record/training" },
        { name: "Disciplinary Action", icon: "mdi mdi-account-question", path: "employment-record/disciplinary-action" },
        { name: "Employee Awards", icon: "mdi mdi-trophy-award", path: "employment-record/awards" }
    ];
</script>