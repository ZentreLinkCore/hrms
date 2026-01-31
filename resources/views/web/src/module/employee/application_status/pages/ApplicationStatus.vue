<style lang="scss">
@use "/public/assets/scss/hr/employee.scss";
</style>

<template>
    <!-- Mobile View -->
    <ApplicationStatusMobile v-if="isMobile()" />

    <!-- Desktop View -->
    <div v-else class="page-content">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0" id="followers">Application Status</h5>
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
    import { useResponsive } from "@/src/composables/useResponsive.js";
    import ApplicationStatusMobile from '@mobile/src/module/employee/application_status/pages/ApplicationStatusMobile.vue';

    const { isMobile } = useResponsive();
    const isLoading = ref(false);

    const categories = [
        { name: "Log Sheet", icon: "/assets/images/illustrations/emp_logsheet.webp", path: "application-status/log-sheet" },
        { name: "Change Shift", icon: "/assets/images/illustrations/emp_change-shift.webp", path: "application-status/change-shift" },
        { name: "Overtime", icon: "/assets/images/illustrations/emp_ot-stat.webp", path: "application-status/overtime" },
        { name: "Official Business Trip", icon: "/assets/images/illustrations/emp_obt.webp", path: "application-status/official-business-trip" },
        { name: "Leaves", icon: "/assets/images/illustrations/emp_leave.webp", path: "application-status/leaves" }
    ];
</script>