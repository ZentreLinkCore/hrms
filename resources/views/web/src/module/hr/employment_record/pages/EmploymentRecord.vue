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
                    <div v-for="(ca, index) in categories" :key="index" class="col-xl-3 col-sm-6 mb-4">
                        <div class="card border border-secondary">
                            <div class="card-body text-center">
                                <template v-if="ca.icon.includes('/assets')">
                                    <img :src="ca.icon" alt="Icon" style="height: 70px; margin-bottom: 10px;" />
                                </template>
                                <template v-else>
                                    <span :class="ca.icon" style="font-size: 50px;"></span>
                                </template>

                                <p class="font-size-16 mt-3">{{ ca.name }}</p>

                                <div class="pt-3">
                                    <router-link class="btn btn-primary btn-sm w-auto" :to="ca.path">
                                        View Report
                                    </router-link>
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
        { name: "Educational Attainment", icon: "/assets/images/illustrations/hr_educ_attain.webp", path: "employment-record/educational-attainment" },
        { name: "Employment History", icon: "/assets/images/illustrations/hr_employment_history.webp", path: "employment-record/employment-history" },
        { name: "Employee Movement", icon: "/assets/images/illustrations/hr_employee_movement.webp", path: "employment-record/employees-movement" },
        { name: "Examinations Taken", icon: "/assets/images/illustrations/hr_exams_taken.webp", path: "employment-record/examinations-taken" },
        { name: "Licences", icon: "/assets/images/illustrations/hr_licences.webp", path: "employment-record/licences" },
        { name: "Trainings Taken", icon: "/assets/images/illustrations/hr_trainings_taken.webp", path: "employment-record/training-taken" },
        { name: "Disciplinary Action", icon: "/assets/images/illustrations/hr_disciplinary_action.webp", path: "employment-record/disciplinary-action" },
        { name: "Employee Awards", icon: "/assets/images/illustrations/hr_awards.webp", path: "employment-record/awards" }
    ];
</script>