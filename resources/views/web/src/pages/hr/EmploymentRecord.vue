<style lang="scss">
@use "/public/assets/scss/hr/employee.scss";
</style>

<template>
    <Spinner :isVisible="isLoading"/>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0" id="followers">Employment Record Reports</h5>
                    </div>
                </div>
            </div>
            <div class="card-body bg-body-tertiary">
                <div class="row">
                    <div v-for="(ca, index) in categories" :key="index" class="col-xl-4 col-sm-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                    <span :class="ca.icon" style="font-size: 50px; margin-right: 8px;"></span>
                                </div>
                                <div class="text-center mt-2">
                                    <p class="font-size-16">{{ ca.name }}</p>
                                </div>
                                <div class="pt-4 text-center">
                                    <router-link class="btn btn-primary btn-sm w-auto" :to="ca.path">View Report</router-link>
                                </div>
                            </div>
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