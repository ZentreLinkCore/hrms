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
                        <h5 class="mb-0" id="followers">Masterfile Reports</h5>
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
        { name: "Hired Dates", icon: "/assets/images/illustrations/hiredate.png", path: "master-file-reports/hiredate" },
        { name: "Birthday", icon: "/assets/images/illustrations/birthday.png", path: "master-file-reports/birthday" },
        { name: "Contacts", icon: "/assets/images/illustrations/hr_contacts.png", path: "master-file-reports/contacts" },
        { name: "Classifications", icon: "/assets/images/illustrations/hr_classification.png", path: "master-file-reports/classification" },
        { name: "Compensation & Benefits", icon: "/assets/images/illustrations/hr_comp_benefits.png", path: "master-file-reports/compensation-benefits" },
        { name: "Resigned Employees", icon: "/assets/images/illustrations/hr_resigned_emp.png", path: "master-file-reports/resignee" },
        { name: "Daily Temperature", icon: "/assets/images/illustrations/hr_daily_temp.png", path: "master-file-reports/daily-temperature" }
    ];
</script>