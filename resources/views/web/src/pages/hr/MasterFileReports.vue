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
                                <div class="d-grid gap-2 pt-4">
                                    <router-link class="btn btn-primary btn-sm" :to="ca.path">View Report</router-link>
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
        { name: "Hired Dates", icon: "mdi mdi-calendar-clock", path: "master-file-reports/hiredate" },
        { name: "Hired Dates v2", icon: "mdi mdi-calendar-clock", path: "master-file-reports/hiredatev2" },
        { name: "Birthday", icon: "mdi mdi-calendar-account", path: "master-file-reports/birthday" },
        { name: "Contacts", icon: "mdi mdi-card-account-phone", path: "master-file-reports/contacts" },
        { name: "Classifications", icon: "mdi mdi-account-tie", path: "master-file-reports/classification" },
        { name: "Compensation & Benefits", icon: "mdi mdi-account-cash-outline", path: "master-file-reports/compensation-benefits" },
        { name: "Resigned Employees", icon: "mdi mdi-account-box-minus-outline", path: "master-file-reports/resignee" },
        { name: "Daily Temperature", icon: "mdi mdi-thermometer-check", path: "master-file-reports/daily-temperature" }
    ];
</script>