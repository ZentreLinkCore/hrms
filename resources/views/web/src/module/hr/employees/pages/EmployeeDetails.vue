<style lang="scss">
@use '/public/assets/scss/hr/emp_details.scss';
</style>

<template>
    <Spinner :isVisible="employeesDetailsStore.isSpinner.value" />
    <div class="page-content">
        <Toast />
        <employee-details-header />
        <div class="view-account fs-10">
            <div class="row">
                <employee-details-body :data="employeesDetailsStore.data.value" />
                <employee-details-tabs :data="employeesDetailsStore.data.value" :isLoading="employeesDetailsStore.isLoading" />
            </div>
        </div>
        
        <employee-details-modals :data="employeesDetailsStore.data.value" />
    </div>
</template>

<script setup>
import { onMounted, ref, computed, watch, reactive, createApp } from 'vue';
import { useRoute, useRouter } from "vue-router";
import { useEmployeesDetails } from "../script/useEmployeesDetails";

// Employee Details Components
import EmployeeDetailsHeader from '../components/employee_details/EmployeeDetailsHeader.vue';
import EmployeeDetailsBody from '../components/employee_details/EmployeeDetailsBody.vue';
import EmployeeDetailsTabs from '../components/employee_details/EmployeeDetailsTabs.vue';
import EmployeeDetailsModals from '../components/employee_details/EmployeeDetailsModals.vue';

const route = useRoute();
const router = useRouter();
const employeesDetailsStore = useEmployeesDetails();

</script>